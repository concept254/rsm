<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\GalleryImage;
use App\Models\Post;
use App\Models\Product;
use App\Models\Special;
use App\Models\Store;
use App\Models\TraderApplication;
use App\Support\Images;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class ApprovalController extends Controller
{
    private const TYPES = [
        'application' => TraderApplication::class,
        'store' => Store::class,
        'product' => Product::class,
        'special' => Special::class,
        'photo' => GalleryImage::class,
        'story' => Post::class,
    ];

    public static function pendingCount(): int
    {
        // map() passes the key to the callback; sum() on its own would not.
        return collect(self::TYPES)
            ->map(fn ($model, $type) => $model::whereIn('status', $type === 'application' ? ['pending', 'waitlisted'] : ['pending'])->count())
            ->sum();
    }

    public function index(): Response
    {
        $items = collect();
        foreach (self::TYPES as $type => $model) {
            $statuses = $type === 'application' ? ['pending', 'waitlisted'] : ['pending'];
            foreach ($model::whereIn('status', $statuses)->oldest()->take(30)->get() as $record) {
                $items->push($this->describe($type, $record));
            }
        }

        return Inertia::render('Approvals', ['items' => $items->values()]);
    }

    public function decide(Request $request, string $type, int $id): RedirectResponse
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        $allowed = $type === 'application' ? ['approved', 'declined', 'waitlisted'] : ['approved', 'declined'];
        $data = $request->validate([
            'decision' => ['required', Rule::in($allowed)],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $record = DB::transaction(function () use ($type, $id, $data) {
            $record = self::TYPES[$type]::whereKey($id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($record->status, ['pending', 'waitlisted'], true), 422, 'Already reviewed.');
            $record->forceFill(['status' => $data['decision'], 'review_note' => $data['note'] ?? null])->save();

            if ($type === 'application' && $data['decision'] === 'approved') {
                $this->onboard($record);
            }

            return $record;
        });

        ActivityLog::record(ucfirst($data['decision'])." $type #$id");
        if ($type === 'application') {
            $this->notify($record);
        }

        return back()->with('success', 'Decision saved.');
    }

    /** Turns an approved applicant into a trader with a draft store. */
    private function onboard(TraderApplication $application): void
    {
        $user = $application->user;
        if ($user->role === 'customer') {
            $user->forceFill(['role' => 'trader'])->save();
        }
        if (! $user->store) {
            Store::create([
                'owner_id' => $user->id, 'name' => $application->business_name, 'category' => $application->category,
                'about' => $application->description, 'status' => 'pending',
            ]);
        }
    }

    private function notify(TraderApplication $application): void
    {
        $message = "Hello {$application->user->name},\n\nYour trader application for {$application->business_name} is now: {$application->status}."
            .($application->review_note ? "\n\nNote from the market: {$application->review_note}" : '')
            ."\n\nSign in to see the details: ".url('/account');
        try {
            Mail::raw($message, fn ($m) => $m->to($application->user->email)->subject('Your Rosebank Sunday Market application'));
        } catch (Throwable $e) {
            report($e); // A mail problem must not undo the decision.
        }
    }

    private function describe(string $type, $r): array
    {
        $details = match ($type) {
            'application' => [
                'From' => "{$r->user->name}, {$r->user->email}, {$r->user->phone}",
                'Category' => $r->category, 'Goods' => $r->product_type === 'new' ? 'New' : 'Second hand',
                'Description' => $r->description, 'Why us' => $r->motivation, 'Online' => $r->online_links,
                'Alternate contact' => trim("{$r->alternate_name} {$r->alternate_phone}"),
            ],
            'store' => ['Owner' => $r->owner?->name, 'Category' => $r->category, 'Tagline' => $r->tagline, 'About' => $r->about],
            'product' => ['Store' => $r->store?->name, 'Price' => 'R'.number_format($r->price_cents / 100, 2), 'Stock' => $r->stock, 'Description' => $r->description],
            'special' => ['Store' => $r->store?->name, 'Runs' => $r->starts_on->format('j M').' to '.$r->ends_on->format('j M Y'), 'Special price' => $r->special_price_cents ? 'R'.number_format($r->special_price_cents / 100, 2) : null, 'Description' => $r->description],
            'photo' => ['Store' => $r->store?->name ?? 'Market', 'Album' => $r->album],
            'story' => ['Category' => $r->category, 'Summary' => $r->excerpt, 'Story' => $r->body],
        };
        $images = match ($type) {
            'application' => $r->photos ?? [],
            'store' => [$r->logo, $r->cover],
            default => [$r->image],
        };

        return [
            'type' => $type, 'id' => $r->id, 'status' => $r->status,
            'title' => $r->business_name ?? $r->title ?? $r->name ?? $r->caption,
            'date' => $r->created_at->toDateString(),
            'details' => array_filter($details, fn ($v) => $v !== null && $v !== ''),
            'images' => array_values(array_map(fn ($p) => Images::url($p), array_filter($images))),
        ];
    }
}
