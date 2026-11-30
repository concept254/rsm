<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Support\Images;
use App\Support\Resources;
use App\Support\Search;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/** One controller for every list-and-form screen described in App\Support\Resources. */
class ResourceController extends Controller
{
    public function index(Request $request, string $resource): Response|RedirectResponse
    {
        [$area, $def] = $this->resolve($request, $resource);
        if ($redirect = $this->needsStore($request, $area, $resource)) {
            return $redirect;
        }
        $q = is_string($request->query('q')) ? $request->query('q') : '';
        $rows = Search::apply($this->query($request, $area, $def), $q, $def['search'])
            ->orderBy(...$def['sort'])->orderByDesc('id')->paginate(15)->withQueryString()
            ->through(function (Model $record) use ($def) {
                $row = ['id' => $record->getKey()];
                foreach ($def['columns'] as $name => $column) {
                    $type = $column[1] ?? 'text';
                    $value = $record->getAttribute($name);
                    $row[$name] = match (true) {
                        $type === 'image' => Images::url($value),
                        $value instanceof CarbonInterface => $value->format($type === 'datetime' ? 'Y-m-d\TH:i' : 'Y-m-d'),
                        default => $value,
                    };
                }

                return $row;
            });

        return Inertia::render('ManageIndex', [
            'area' => $area,
            'resource' => $this->meta($def, $request, $area),
            'columns' => collect($def['columns'])->map(fn ($c, $name) => ['name' => $name, 'label' => $c[0], 'type' => $c[1] ?? 'text'])->values(),
            'rows' => $rows,
            'q' => $q,
        ]);
    }

    public function create(Request $request, string $resource): Response|RedirectResponse
    {
        [$area, $def] = $this->resolve($request, $resource);
        if ($redirect = $this->needsStore($request, $area, $resource)) {
            return $redirect;
        }
        abort_unless($this->canCreate($def, $request, $area), 403);

        return $this->form($request, $area, $def, null);
    }

    public function edit(Request $request, string $resource, int $id): Response
    {
        [$area, $def] = $this->resolve($request, $resource, $id);

        return $this->form($request, $area, $def, $this->find($request, $area, $def, $id));
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        [$area, $def] = $this->resolve($request, $resource);
        abort_unless($this->canCreate($def, $request, $area), 403);

        return $this->save($request, $area, $def, new $def['model']);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        [$area, $def] = $this->resolve($request, $resource, $id);

        return $this->save($request, $area, $def, $this->find($request, $area, $def, $id));
    }

    public function destroy(Request $request, string $resource, int $id): RedirectResponse
    {
        [$area, $def] = $this->resolve($request, $resource, $id);
        abort_if(($def['no_delete'] ?? false) || ($area === 'trader' && $resource === 'stores'), 403);
        // Staff may prepare content but only managers remove what is already live.
        $record = $this->find($request, $area, $def, $id);
        abort_if($area === 'admin' && ! $this->isApprover($request) && $record->status === 'approved', 403);
        if ($resource === 'users' && $record->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $files = $this->imagePaths($def, $record);

        try {
            $record->delete();
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'This record has orders or bookings linked to it, so it cannot be deleted. Switch it off instead.');
        }
        array_map([Images::class, 'delete'], $files);
        ActivityLog::record("Deleted {$def['singular']} #$id");

        return redirect("/$area/manage/$resource")->with('success', ucfirst($def['singular']).' deleted.');
    }

    private function save(Request $request, string $area, array $def, Model $record): RedirectResponse
    {
        $isNew = ! $record->exists;
        $approver = $this->isApprover($request);
        $fields = collect($def['fields'])->reject(fn ($f) => ($f['approver_only'] ?? false) && ! $approver);
        $data = $request->validate(
            $fields->mapWithKeys(fn ($f) => [$f['name'] => $f['rules']])->all(),
            [],
            $fields->mapWithKeys(fn ($f) => [$f['name'] => strtolower($f['label'])])->all(),
        );

        $values = [];
        $newFiles = [];
        $oldFiles = [];
        foreach ($fields as $field) {
            $name = $field['name'];
            if ($field['type'] === 'image') {
                if ($request->hasFile($name)) {
                    $oldFiles[] = $record->getAttribute($name);
                    $values[$name] = $newFiles[] = $name;
                } elseif ($request->boolean("remove_$name") && ! in_array('required', $field['rules'], true)) {
                    $oldFiles[] = $record->getAttribute($name);
                    $values[$name] = null;
                }

                continue;
            }
            if (! array_key_exists($name, $data)) {
                continue;
            }
            $value = $data[$name];
            if ($field['type'] === 'password' && ! $value) {
                continue;
            }
            if ($field['type'] === 'money' && $value !== null) {
                $value = (int) round($value * 100);
            }
            if ($field['type'] === 'number') {
                $value = (int) $value;
            }
            $values[$name] = $value;
        }

        $this->guard($request, $area, $def, $record, $values);

        // Files are written only after every check has passed.
        foreach ($newFiles as $name) {
            $values[$name] = Images::store($request->file($name), $def['key']);
        }

        // Only the declared fields are written, so extra input is ignored.
        $record->forceFill($values);

        if ($area === 'trader') {
            if ($isNew && $def['key'] !== 'stores') {
                $record->store_id = $request->user()->store->id;
            }
            if ($isNew && $def['key'] === 'stores') {
                $record->owner_id = $request->user()->id;
            }
        }
        if ($isNew && $def['key'] === 'posts') {
            $record->author_id = $request->user()->id;
        }

        // Anyone who cannot approve sends new or changed content back to the queue.
        if (($def['moderated'] ?? false) && ! $approver) {
            $changed = array_keys($record->getDirty());
            $needsReview = $isNew
                || $record->status === 'declined'
                || (! ($def['keep_live'] ?? false) && array_intersect($changed, $def['reapprove'] ?? $changed));
            if ($needsReview) {
                $record->status = 'pending';
                $record->review_note = null;
            }
        }

        $record->save();
        array_map([Images::class, 'delete'], $oldFiles);
        ActivityLog::record(($isNew ? 'Created ' : 'Updated ')."{$def['singular']} #{$record->getKey()}");

        $message = ($def['moderated'] ?? false) && $record->status === 'pending'
            ? 'Saved. It will show on the website once the market approves it.'
            : 'Saved.';

        return redirect("/$area/manage/{$def['key']}")->with('success', $message);
    }

    /** Rules that depend on who is saving what. */
    private function guard(Request $request, string $area, array $def, Model $record, array $values): void
    {
        if ($def['key'] === 'specials' && ! empty($values['product_id'])) {
            $storeId = $area === 'trader' ? $request->user()->store->id : $values['store_id'];
            $product = Product::where('store_id', $storeId)->find($values['product_id']);
            if (! $product) {
                throw ValidationException::withMessages(['product_id' => 'Choose a product from this store.']);
            }
            if (! empty($values['special_price_cents']) && $values['special_price_cents'] >= $product->price_cents) {
                throw ValidationException::withMessages(['special_price_cents' => 'The special price must be lower than the normal price.']);
            }
        }
        if ($def['key'] === 'users' && $record->exists && $record->is($request->user())
            && ($values['role'] !== $record->role || ! filter_var($values['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN))) {
            throw ValidationException::withMessages(['role' => 'You cannot change your own role or switch yourself off.']);
        }
    }

    private function form(Request $request, string $area, array $def, ?Model $record): Response
    {
        $approver = $this->isApprover($request);
        $fields = collect($def['fields'])->reject(fn ($f) => ($f['approver_only'] ?? false) && ! $approver)->values();
        $values = [];
        foreach ($fields as $field) {
            $name = $field['name'];
            $value = $record ? $record->getAttribute($name) : ($field['default'] ?? null);
            $values[$name] = match (true) {
                $field['type'] === 'password' => '',
                $field['type'] === 'image' => Images::url($value),
                $field['type'] === 'money' && $value !== null => number_format($value / 100, 2, '.', ''),
                $field['type'] === 'boolean' => (bool) $value,
                $value instanceof CarbonInterface => $value->format($field['type'] === 'datetime' ? 'Y-m-d\TH:i' : 'Y-m-d'),
                default => $value,
            };
        }

        return Inertia::render('ManageForm', [
            'area' => $area,
            'resource' => $this->meta($def, $request, $area),
            // Validation rules stay on the server.
            'fields' => $fields->map(fn ($f) => collect($f)->except('rules', 'default', 'approver_only')->all() + ['required' => in_array('required', $f['rules'], true)]),
            'values' => $values,
            'id' => $record?->getKey(),
            'reviewNote' => $record?->review_note,
        ]);
    }

    /** @return array{0: string, 1: array} */
    private function resolve(Request $request, string $resource, ?int $id = null): array
    {
        $area = $request->segment(1) === 'trader' ? 'trader' : 'admin';
        abort_unless(in_array($resource, Resources::KEYS, true), 404);
        abort_unless(in_array($resource, Resources::allowed($request->user(), $area), true), 403);

        return [$area, Resources::get($resource, $area, $request->user(), $id)];
    }

    /** Traders can only ever reach records that belong to their own store. */
    private function query(Request $request, string $area, array $def): Builder
    {
        $query = $def['model']::query();
        if ($area === 'trader') {
            $def['key'] === 'stores'
                ? $query->where('owner_id', $request->user()->id)
                : $query->where('store_id', $request->user()->store?->id ?? 0);
        }

        return $query;
    }

    private function find(Request $request, string $area, array $def, int $id): Model
    {
        return $this->query($request, $area, $def)->findOrFail($id);
    }

    private function needsStore(Request $request, string $area, string $resource): ?RedirectResponse
    {
        return $area === 'trader' && $resource !== 'stores' && ! $request->user()->store
            ? redirect('/trader/manage/stores/create')->with('error', 'Set up your store first.')
            : null;
    }

    private function canCreate(array $def, Request $request, string $area): bool
    {
        if ($def['no_create'] ?? false) {
            return false;
        }
        if ($area === 'trader') {
            return $def['key'] === 'stores' ? ! $request->user()->store : (bool) $request->user()->store;
        }

        return true;
    }

    private function isApprover(Request $request): bool
    {
        return $request->user()->hasRole('super_admin', 'manager');
    }

    private function meta(array $def, Request $request, string $area): array
    {
        return [
            'key' => $def['key'], 'label' => $def['label'], 'singular' => $def['singular'],
            'canCreate' => $this->canCreate($def, $request, $area),
            'canDelete' => ! ($def['no_delete'] ?? false) && ! ($area === 'trader' && $def['key'] === 'stores'),
        ];
    }

    private function imagePaths(array $def, Model $record): array
    {
        return collect($def['fields'])->where('type', 'image')->map(fn ($f) => $record->getAttribute($f['name']))->filter()->all();
    }
}
