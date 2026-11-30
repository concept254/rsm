<?php

namespace App\Support;

use App\Models;
use App\Models\Store;
use App\Models\User;
use Illuminate\Validation\Rule;

/**
 * Describes every list-and-form screen in the admin and trader dashboards.
 * To add a field, add a column in a migration and one line here.
 *
 * Field types: text, textarea, richtext, email, url, number, money, date,
 * datetime, select, boolean, image, password.
 */
class Resources
{
    private const LINK = 'regex:#^(/(?![/\\\\])|https?://)#i';

    private const ROLES = [['super_admin', 'Super admin'], ['manager', 'Manager'], ['staff', 'Staff'], ['trader', 'Trader'], ['customer', 'Customer']];

    private const STATUSES = [['pending', 'Pending'], ['approved', 'Approved'], ['declined', 'Declined']];

    public const KEYS = ['slides', 'announcements', 'events', 'market-days', 'posts', 'pages', 'stores', 'products', 'specials', 'gallery', 'charities', 'ads', 'users'];

    /** Which screens a person may open in an area ("admin" or "trader"). */
    public static function allowed(User $user, string $area): array
    {
        if ($area === 'trader') {
            return $user->role === 'trader' ? ['stores', 'products', 'specials', 'gallery'] : [];
        }

        return match ($user->role) {
            'super_admin' => self::KEYS,
            'manager' => array_values(array_diff(self::KEYS, ['users'])),
            'staff' => ['announcements', 'events', 'posts', 'gallery'],
            default => [],
        };
    }

    public static function get(string $key, string $area, User $user, ?int $id = null): array
    {
        $f = fn (string $name, string $label, string $type = 'text', array $rules = [], array $extra = []) => compact('name', 'label', 'type', 'rules') + $extra;
        $req = fn (int $max = 160) => ['required', 'string', "max:$max"];
        $opt = fn (int $max = 160) => ['nullable', 'string', "max:$max"];
        $yes = fn (string $name, string $label, bool $default = true) => $f($name, $label, 'boolean', ['boolean'], ['default' => $default]);
        $image = fn (string $name = 'image', string $label = 'Image') => $f($name, $label, 'image', array_merge(['nullable'], Images::RULES));
        $link = fn (string $name, string $label) => $f($name, $label, 'text', ['nullable', 'string', 'max:255', self::LINK], ['help' => 'A page such as /traders, or a full https:// address.']);
        $web = fn (string $name, string $label) => $f($name, $label, 'url', ['nullable', 'url:http,https', 'max:255']);
        $options = fn (array $values) => array_map(fn ($v) => [$v, $v], $values);
        $select = fn (string $name, string $label, array $opts, array $extra = []) => $f($name, $label, 'select', ['required', Rule::in(array_column($opts, 0))], ['options' => $opts] + $extra);
        $category = $select('category', 'Category', $options(config('rsm.categories')));
        $from = $f('starts_on', 'Starts', 'date', ['required', 'date'], ['default' => today()->toDateString()]);
        $until = $f('ends_on', 'Ends', 'date', ['required', 'date', 'after_or_equal:starts_on'], ['default' => today()->addWeeks(2)->toDateString()]);
        $order = $f('sort_order', 'Order', 'number', ['required', 'integer', 'min:0', 'max:9999'], ['default' => 0, 'help' => 'Lower numbers show first.']);
        $status = $select('status', 'Status', self::STATUSES, ['approver_only' => true, 'default' => 'approved']);

        // Admins pick the store; traders are tied to their own.
        $storeField = fn (bool $optional = false) => $area === 'admin'
            ? [$f('store_id', 'Store', 'select', [$optional ? 'nullable' : 'required', 'exists:stores,id'], ['options' => Store::orderBy('name')->get(['id', 'name'])->map(fn ($s) => [$s->id, $s->name])->all()])]
            : [];

        $definition = match ($key) {
            'slides' => [
                'model' => Models\Slide::class, 'label' => 'Home slideshow', 'singular' => 'slide', 'sort' => ['sort_order', 'asc'],
                'search' => ['title'], 'columns' => ['image' => ['Image', 'image'], 'title' => ['Title'], 'sort_order' => ['Order'], 'is_active' => ['Showing', 'bool']],
                'fields' => [$f('title', 'Headline', 'text', $req(90)), $f('subtitle', 'Supporting text', 'text', $opt(220)), $image(),
                    $f('image_url', 'Or an online image address', 'url', ['nullable', 'url:http,https', 'max:500'], ['help' => 'Used when no image is uploaded.']),
                    $f('cta_label', 'Main button text', 'text', $opt(40)), $link('cta_url', 'Main button link'),
                    $f('cta2_label', 'Second button text', 'text', $opt(40)), $link('cta2_url', 'Second button link'), $order, $yes('is_active', 'Show this slide')],
            ],
            'announcements' => [
                'model' => Models\Announcement::class, 'label' => 'Announcements', 'singular' => 'announcement', 'sort' => ['starts_on', 'desc'],
                'search' => ['title', 'message'], 'columns' => ['title' => ['Title'], 'type' => ['Type'], 'starts_on' => ['From', 'date'], 'ends_on' => ['Until', 'date'], 'is_active' => ['On', 'bool']],
                'fields' => [$f('title', 'Title', 'text', $req(100)), $f('message', 'Message', 'text', $opt(250)),
                    $select('type', 'Type', [['notice', 'Notice'], ['event', 'Event'], ['holiday', 'Holiday'], ['alert', 'Urgent']]),
                    $link('link_url', 'Link'), $from, $until, $yes('is_active', 'Show on the website')],
            ],
            'events' => [
                'model' => Models\Event::class, 'label' => 'Events', 'singular' => 'event', 'sort' => ['starts_at', 'desc'],
                'search' => ['title', 'summary'], 'columns' => ['title' => ['Title'], 'type' => ['Type'], 'starts_at' => ['Starts', 'datetime'], 'is_published' => ['Published', 'bool']],
                'fields' => [$f('title', 'Title', 'text', $req()), $select('type', 'Type', [['event', 'Event'], ['market', 'Market day'], ['boot_sale', 'Car boot sale'], ['holiday', 'Holiday']]),
                    $f('starts_at', 'Starts', 'datetime', ['required', 'date']), $f('ends_at', 'Ends', 'datetime', ['nullable', 'date', 'after_or_equal:starts_at']),
                    $f('location', 'Location', 'text', $opt()), $f('summary', 'Short summary', 'text', $opt(280)), $f('description', 'Details', 'richtext', $opt(10000)), $image(), $yes('is_published', 'Published')],
            ],
            'market-days' => [
                'model' => Models\MarketDay::class, 'label' => 'Market Sundays', 'singular' => 'market Sunday', 'sort' => ['date', 'asc'],
                'search' => ['notes'], 'columns' => ['date' => ['Date', 'date'], 'is_open' => ['Open', 'bool'], 'has_boot_sale' => ['Boot sale', 'bool'], 'notes' => ['Notes']],
                'fields' => [$f('date', 'Date', 'date', ['required', 'date_format:Y-m-d', function ($attribute, $value, $fail) use ($id) {
                    if (Models\MarketDay::whereDate('date', $value)->when($id, fn ($q) => $q->whereKeyNot($id))->exists()) {
                        $fail('That date is already listed.');
                    }
                }]), $yes('is_open', 'Market is open'), $yes('has_boot_sale', 'Includes a car boot sale', false), $f('notes', 'Notes', 'text', $opt(200))],
            ],
            'posts' => [
                'model' => Models\Post::class, 'label' => 'News', 'singular' => 'story', 'sort' => ['created_at', 'desc'], 'moderated' => true,
                'search' => ['title', 'excerpt'], 'columns' => ['image' => ['Image', 'image'], 'title' => ['Title'], 'category' => ['Category'], 'status' => ['Status', 'status']],
                'fields' => [$f('title', 'Headline', 'text', $req()), $select('category', 'Category', $options(['Market news', 'Trader stories', 'Events', 'Community'])),
                    $f('excerpt', 'Short summary', 'text', $opt(280)), $f('body', 'Story', 'richtext', $req(30000)), $image(), $status],
            ],
            'pages' => [
                'model' => Models\Page::class, 'label' => 'Pages', 'singular' => 'page', 'sort' => ['title', 'asc'], 'no_create' => true, 'no_delete' => true,
                'search' => ['title'], 'columns' => ['title' => ['Page'], 'slug' => ['Address'], 'is_published' => ['Published', 'bool']],
                'fields' => [$f('title', 'Title', 'text', $req()), $f('summary', 'Introduction', 'textarea', $opt(280)), $f('body', 'Content', 'richtext', $opt(30000)), $image(), $yes('is_published', 'Published')],
            ],
            'stores' => [
                'model' => Store::class, 'label' => $area === 'trader' ? 'My store' : 'Stores', 'singular' => 'store', 'sort' => ['name', 'asc'], 'moderated' => true,
                // An approved store stays online while its owner edits the profile.
                'keep_live' => true, 'search' => ['name', 'category'],
                'columns' => ['logo' => ['Logo', 'image'], 'name' => ['Store'], 'category' => ['Category'], 'status' => ['Status', 'status']],
                'fields' => array_merge(
                    $area === 'admin' ? [$f('owner_id', 'Owner', 'select', ['required', Rule::exists('users', 'id')->where('role', 'trader'), Rule::unique('stores', 'owner_id')->ignore($id)], ['options' => User::where('role', 'trader')->orderBy('name')->get(['id', 'name'])->map(fn ($u) => [$u->id, $u->name])->all()])] : [],
                    [$f('name', 'Store name', 'text', $req(120)), $category, $f('tagline', 'Tagline', 'text', $opt()), $f('about', 'About your store', 'richtext', $opt(8000)),
                        $image('logo', 'Logo'), $image('cover', 'Cover photo'), $f('phone', 'Phone', 'text', $opt(30)), $f('email', 'Email', 'email', ['nullable', 'email', 'max:255']),
                        $f('whatsapp', 'WhatsApp number', 'text', ['nullable', 'regex:/^\+?[0-9 ]{9,20}$/'], ['help' => 'With country code, for example +27 82 000 0000.']),
                        $web('instagram', 'Instagram link'), $web('facebook', 'Facebook link'), $web('website', 'Website')],
                    $area === 'admin' ? [$yes('is_featured', 'Feature on the home page', false), $status] : [],
                ),
            ],
            'products' => [
                'model' => Models\Product::class, 'label' => 'Products', 'singular' => 'product', 'sort' => ['created_at', 'desc'], 'moderated' => true,
                'reapprove' => ['name', 'description', 'category', 'image'], 'search' => ['name', 'category'],
                'columns' => ['image' => ['Image', 'image'], 'name' => ['Product'], 'price_cents' => ['Price', 'money'], 'stock' => ['Stock'], 'status' => ['Status', 'status']],
                'fields' => array_merge($storeField(), [$f('name', 'Product name', 'text', $req(120)), $category, $f('description', 'Description', 'textarea', $opt(4000)),
                    $f('price_cents', 'Price (R)', 'money', ['required', 'numeric', 'min:1', 'max:1000000']),
                    $f('stock', 'Number in stock', 'number', ['required', 'integer', 'min:0', 'max:100000'], ['default' => 1]), $image()], $area === 'admin' ? [$status] : []),
            ],
            'specials' => [
                'model' => Models\Special::class, 'label' => 'Specials', 'singular' => 'special', 'sort' => ['starts_on', 'desc'], 'moderated' => true,
                'reapprove' => ['title', 'description', 'special_price_cents', 'product_id', 'image', 'starts_on', 'ends_on'], 'search' => ['title'],
                'columns' => ['title' => ['Special'], 'special_price_cents' => ['Price', 'money'], 'starts_on' => ['From', 'date'], 'ends_on' => ['Until', 'date'], 'status' => ['Status', 'status']],
                'fields' => array_merge($storeField(), [$f('title', 'Title', 'text', $req(100)), $f('description', 'Details', 'text', $opt(250)),
                    $f('product_id', 'Product on special', 'select', ['nullable', 'integer'], ['options' => Models\Product::with('store')
                        ->when($area === 'trader', fn ($q) => $q->where('store_id', $user->store?->id ?? 0))->orderBy('name')->get()
                        ->map(fn ($p) => [$p->id, $area === 'admin' ? "{$p->store->name}: {$p->name}" : $p->name])->all()]),
                    $f('special_price_cents', 'Special price (R)', 'money', ['nullable', 'numeric', 'min:1', 'max:1000000'], ['help' => 'Charged at checkout while the special runs.']),
                    $from, $until, $image()], $area === 'admin' ? [$status] : []),
            ],
            'gallery' => [
                'model' => Models\GalleryImage::class, 'label' => 'Gallery', 'singular' => 'photo', 'sort' => ['created_at', 'desc'], 'moderated' => true,
                'reapprove' => ['caption', 'album', 'image'], 'search' => ['caption', 'album'],
                'columns' => ['image' => ['Photo', 'image'], 'caption' => ['Caption'], 'album' => ['Album'], 'status' => ['Status', 'status']],
                'fields' => array_merge($storeField(true), [$f('caption', 'Caption', 'text', $req()), $f('album', 'Album', 'text', $req(60), ['default' => 'Market']),
                    $f('image', 'Photo', 'image', array_merge([$id ? 'nullable' : 'required'], Images::RULES))], $area === 'admin' ? [$status] : []),
            ],
            'charities' => [
                'model' => Models\Charity::class, 'label' => 'Charities', 'singular' => 'charity', 'sort' => ['sort_order', 'asc'],
                'search' => ['name'], 'columns' => ['logo' => ['Logo', 'image'], 'name' => ['Charity'], 'sort_order' => ['Order'], 'is_active' => ['Showing', 'bool']],
                'fields' => [$f('name', 'Name', 'text', $req()), $f('summary', 'What they do', 'textarea', $opt(280)), $web('website', 'Website'),
                    $f('email', 'Email', 'email', ['nullable', 'email']), $image('logo', 'Logo'), $order, $yes('is_active', 'Show on the website')],
            ],
            'ads' => [
                'model' => Models\Ad::class, 'label' => 'Advertising', 'singular' => 'advert', 'sort' => ['created_at', 'desc'],
                'search' => ['title', 'advertiser'], 'columns' => ['image' => ['Art', 'image'], 'title' => ['Advert'], 'placement' => ['Space'], 'ends_on' => ['Until', 'date'], 'clicks' => ['Clicks'], 'is_active' => ['On', 'bool']],
                'fields' => [$f('title', 'Headline', 'text', $req(90)), $f('advertiser', 'Advertiser', 'text', $opt()),
                    $select('placement', 'Advertising space', collect(config('rsm.ad_placements'))->map(fn ($label, $value) => [$value, $label])->values()->all()),
                    $f('image', 'Artwork', 'image', array_merge(['nullable'], Images::RULES), ['help' => 'Wide images work best, about 1200 x 300.']), $web('link_url', 'Link'), $from, $until, $yes('is_active', 'Running')],
            ],
            'users' => [
                'model' => User::class, 'label' => 'Users and staff', 'singular' => 'user', 'sort' => ['name', 'asc'],
                'search' => ['name', 'email'], 'columns' => ['name' => ['Name'], 'email' => ['Email'], 'role' => ['Role'], 'is_active' => ['Active', 'bool']],
                'fields' => [$f('name', 'Full name', 'text', $req(120)), $f('email', 'Email', 'email', ['required', 'email', 'max:255', Rule::unique('users')->ignore($id)]),
                    $f('phone', 'Phone', 'text', $opt(30)), $select('role', 'Role', self::ROLES, ['default' => 'staff']), $yes('is_active', 'Can sign in'),
                    $f('password', 'Password', 'password', [$id ? 'nullable' : 'required', 'string', 'min:8'], ['help' => $id ? 'Leave empty to keep the current password.' : 'At least 8 characters.'])],
            ],
        };

        return $definition + ['key' => $key];
    }
}
