<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Charity;
use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\MarketDay;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Slide;
use App\Models\Special;
use App\Models\Store;
use App\Support\Images;
use App\Support\Present;
use App\Support\Search;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class PublicController extends Controller
{
    public function home(): Response
    {
        $next = MarketDay::upcoming()->first();

        return Inertia::render('Home', [
            'slides' => Slide::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($s) => [
                'id' => $s->id, 'title' => $s->title, 'subtitle' => $s->subtitle,
                'image' => Images::url($s->image) ?: $s->image_url,
                'cta_label' => $s->cta_label, 'cta_url' => $s->cta_url, 'cta2_label' => $s->cta2_label, 'cta2_url' => $s->cta2_url,
            ]),
            'nextMarket' => $next ? ['date' => $next->date->toDateString(), 'has_boot_sale' => $next->has_boot_sale, 'notes' => $next->notes] : null,
            'events' => $this->upcomingEvents(3),
            'specials' => $this->liveSpecials()->take(3)->get()->map(fn ($s) => Present::special($s)),
            'stores' => $this->liveStores()->orderByDesc('is_featured')->latest()->take(6)->get()->map(fn ($s) => Present::store($s)),
            'products' => $this->liveProducts()->latest()->take(8)->get()->map(fn ($p) => Present::product($p)),
            'posts' => Post::live()->latest('published_at')->take(6)->get()->map(fn ($p) => Present::post($p)),
            'photo' => Images::url($this->livePhotos()->latest()->first()?->image),
        ]);
    }

    /** Editable pages, each with the live content that belongs beside it. */
    public function page(string $slug): Response
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $component = match ($slug) {
            'about' => 'Story',
            'faqs', 'getting-here', 'privacy-policy', 'terms' => 'Guide',
            default => 'Content',
        };
        $extra = match ($slug) {
            'the-market' => [
                'stores' => $this->liveStores()->orderByDesc('is_featured')->latest()->take(2)->get()->map(fn ($s) => Present::store($s)),
                'photos' => $this->livePhotos()->latest()->take(8)->get()->map(fn ($g) => Present::photo($g)),
                'posts' => Post::live()->latest('published_at')->take(3)->get()->map(fn ($p) => Present::post($p)),
            ],
            'about' => ['photos' => $this->livePhotos()->latest()->take(6)->get()->map(fn ($g) => Present::photo($g))],
            'food-and-entertainment' => [
                'stores' => $this->liveStores()->where('category', 'Food & Drink')->orderBy('name')->get()->map(fn ($s) => Present::store($s)),
                'events' => $this->upcomingEvents(3),
            ],
            'car-boot-sale' => [
                'dates' => MarketDay::upcoming()->where('has_boot_sale', true)->take(6)->get()->map(fn ($d) => $d->date->toDateString()),
                'cta' => ['label' => 'Book a boot sale bay', 'url' => '/bookings'],
            ],
            'new-traders' => ['cta' => ['label' => 'Start your application', 'url' => '/apply']],
            default => [],
        };
        if ($component === 'Content') {
            $next = MarketDay::upcoming()->first();
            $extra['nextMarket'] = $next ? ['date' => $next->date->toDateString()] : null;
        }

        return Inertia::render($component, [
            'page' => ['title' => $page->title, 'slug' => $page->slug, 'summary' => $page->summary, 'body' => $page->body, 'image' => Images::url($page->image)],
            'meta' => ['title' => $page->title, 'description' => $page->summary],
        ] + $extra);
    }

    public function charities(): Response
    {
        return Inertia::render('Charities', [
            'page' => Page::where('slug', 'charities-we-support')->first()?->only('title', 'summary', 'body'),
            'charities' => Charity::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get()->map(fn ($c) => [
                'id' => $c->id, 'name' => $c->name, 'summary' => $c->summary, 'website' => $c->website, 'email' => $c->email, 'logo' => Images::url($c->logo),
            ]),
        ]);
    }

    public function traders(Request $request): Response
    {
        $filters = $this->filters($request);
        $query = Search::apply($this->liveStores(), $filters['q'], ['name', 'tagline', 'about', 'category']);
        if ($filters['category']) {
            $query->where('category', $filters['category']);
        }

        return Inertia::render('Traders', [
            'filters' => $filters,
            'stores' => $query->orderByDesc('is_featured')->orderBy('name')->paginate($this->perPage($request, 12))->withQueryString()->through(fn ($s) => Present::store($s)),
            'featured' => Store::live()->orderByDesc('is_featured')->latest()->take(3)->get()->map(fn ($s) => Present::store($s)),
        ]);
    }

    public function trader(Store $store): Response
    {
        abort_unless($store->status === 'approved', 404);

        return Inertia::render('Store', [
            'store' => Present::store($store, true),
            'products' => $this->liveProducts()->where('store_id', $store->id)->latest()->get()->map(fn ($p) => Present::product($p)),
            'specials' => $this->liveSpecials()->where('store_id', $store->id)->get()->map(fn ($s) => Present::special($s)),
            'photos' => $store->gallery()->where('status', 'approved')->latest()->get()->map(fn ($g) => Present::photo($g)),
            'meta' => ['title' => $store->name, 'description' => $store->tagline],
        ]);
    }

    public function shop(Request $request): Response
    {
        $filters = $this->filters($request);
        $query = Search::apply($this->liveProducts(), $filters['q'], ['name', 'description', 'category']);
        if ($filters['category']) {
            $query->where('category', $filters['category']);
        }
        match ($filters['sort']) {
            'price_low' => $query->orderBy('price_cents'),
            'price_high' => $query->orderByDesc('price_cents'),
            default => $query->latest(),
        };

        return Inertia::render('Shop', [
            'filters' => $filters,
            'products' => $query->paginate($this->perPage($request, 12))->withQueryString()->through(fn ($p) => Present::product($p)),
            'featured' => $this->liveSpecials()->take(3)->get()->map(fn ($s) => Present::special($s)),
        ]);
    }

    public function product(Product $product): Response
    {
        $product->load('store', 'activeSpecial');
        abort_unless($product->status === 'approved' && $product->store->status === 'approved', 404);

        return Inertia::render('Product', [
            'product' => Present::product($product),
            'related' => $this->liveProducts()->where('store_id', $product->store_id)->whereKeyNot($product->id)->take(4)->get()->map(fn ($p) => Present::product($p)),
            'meta' => ['title' => $product->name, 'description' => str($product->description)->limit(150)->toString()],
        ]);
    }

    public function specials(): Response
    {
        return Inertia::render('Specials', ['specials' => $this->liveSpecials()->get()->map(fn ($s) => Present::special($s))]);
    }

    public function news(Request $request): Response
    {
        $filters = $this->filters($request);
        $query = Search::apply(Post::live(), $filters['q'], ['title', 'excerpt', 'body']);

        return Inertia::render('News', [
            'filters' => $filters,
            'posts' => $query->latest('published_at')->paginate($this->perPage($request, 9))->withQueryString()->through(fn ($p) => Present::post($p)),
        ]);
    }

    public function article(Post $post): Response
    {
        abort_unless($post->status === 'approved' && $post->published_at?->isPast(), 404);

        return Inertia::render('Article', [
            'post' => Present::post($post, true),
            'more' => Post::live()->whereKeyNot($post->id)->latest('published_at')->take(4)->get()->map(fn ($p) => Present::post($p)),
            'meta' => ['title' => $post->title, 'description' => $post->excerpt],
        ]);
    }

    public function events(Request $request): Response
    {
        $input = (string) $request->query('month');
        $month = preg_match('/^20\d\d-(0[1-9]|1[0-2])$/', $input) ? Carbon::parse("$input-01") : today()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        // Events that touch this month, including ones that started earlier.
        $events = Event::where('is_published', true)
            ->where('starts_at', '<=', $end)
            ->where(fn ($q) => $q->where('starts_at', '>=', $month)->orWhere('ends_at', '>=', $month))
            ->orderBy('starts_at')->get();

        return Inertia::render('Events', [
            'month' => $month->format('Y-m'),
            'events' => $events->map(fn ($e) => Present::event($e)),
            'marketDays' => MarketDay::whereBetween('date', [$month->toDateString(), $end->toDateString().' 23:59:59'])->orderBy('date')->get()
                ->map(fn ($d) => ['date' => $d->date->toDateString(), 'is_open' => $d->is_open, 'has_boot_sale' => $d->has_boot_sale, 'notes' => $d->notes]),
            'upcoming' => $this->upcomingEvents(5),
        ] + $this->eventListing($request));
    }

    /** The cards above the calendar: what is coming up, narrowed by date and type. */
    private function eventListing(Request $request): array
    {
        $pick = fn (string $key, array $allowed) => in_array($request->query($key), $allowed, true) ? $request->query($key) : '';
        $day = function (string $key) use ($request): ?Carbon {
            $value = $request->query($key);
            if (! is_string($value) || ! preg_match('/^(20\d\d)-(\d\d)-(\d\d)$/', $value, $m) || ! checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
                return null;
            }

            return Carbon::parse($value);
        };
        $when = $pick('when', ['week', 'sunday', 'month', 'dates']);
        $type = $pick('type', ['event', 'market', 'boot_sale', 'holiday']);
        $sunday = today()->isSunday() ? today() : today()->next(Carbon::SUNDAY);
        [$from, $to] = match ($when) {
            'week' => [today(), today()->endOfWeek(Carbon::SUNDAY)],
            'sunday' => [$sunday, $sunday->copy()->endOfDay()],
            'month' => [today(), today()->endOfMonth()],
            'dates' => [$day('from') ?? today(), $day('to')?->endOfDay()],
            default => [today(), null],
        };

        $query = Event::where('is_published', true)
            ->where(fn ($q) => $q->where('starts_at', '>=', $from)->orWhere('ends_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('starts_at', '<=', $to))
            ->when($type, fn ($q) => $q->where('type', $type));

        return [
            'filters' => ['when' => $when, 'type' => $type, 'from' => $day('from')?->toDateString(), 'to' => $day('to')?->toDateString()],
            'listing' => [
                'total' => (clone $query)->count(),
                'items' => $query->orderBy('starts_at')->take($this->perPage($request, 9))->get()->map(fn ($e) => Present::event($e)),
            ],
        ];
    }

    public function event(Event $event): Response
    {
        abort_unless($event->is_published, 404);

        return Inertia::render('EventShow', ['event' => Present::event($event), 'meta' => ['title' => $event->title, 'description' => $event->summary]]);
    }

    public function gallery(Request $request): Response
    {
        $album = mb_substr((string) $request->query('album'), 0, 60);
        $query = $this->livePhotos();
        if ($album !== '') {
            $query->where('album', $album);
        }

        return Inertia::render('Gallery', [
            'album' => $album,
            'albums' => $this->livePhotos()->distinct()->orderBy('album')->pluck('album'),
            'photos' => $query->latest()->paginate(24)->withQueryString()->through(fn ($g) => Present::photo($g)),
        ]);
    }

    public function search(Request $request): Response
    {
        $q = $this->filters($request)['q'];
        $results = ['stores' => [], 'products' => [], 'posts' => [], 'events' => [], 'specials' => []];

        if (mb_strlen($q) >= 2) {
            $results = [
                'stores' => Search::apply($this->liveStores(), $q, ['name', 'tagline', 'about', 'category'])->take(9)->get()->map(fn ($s) => Present::store($s)),
                'products' => Search::apply($this->liveProducts(), $q, ['name', 'description', 'category'])->take(12)->get()->map(fn ($p) => Present::product($p)),
                'posts' => Search::apply(Post::live(), $q, ['title', 'excerpt', 'body'])->latest('published_at')->take(6)->get()->map(fn ($p) => Present::post($p)),
                'events' => Search::apply(Event::where('is_published', true), $q, ['title', 'summary', 'description'])->where('starts_at', '>=', today())->orderBy('starts_at')->take(6)->get()->map(fn ($e) => Present::event($e)),
                'specials' => Search::apply($this->liveSpecials(), $q, ['title', 'description'])->take(6)->get()->map(fn ($s) => Present::special($s)),
            ];
        }

        return Inertia::render('SearchResults', ['q' => $q, 'results' => $results]);
    }

    public function adClick(Ad $ad)
    {
        abort_unless($ad->is_active && $ad->link_url, 404);
        $ad->increment('clicks');

        return redirect()->away($ad->link_url);
    }

    private function filters(Request $request): array
    {
        // Casting guards against array input such as ?q[]=x.
        $get = fn (string $key) => is_string($request->query($key)) ? mb_substr(trim($request->query($key)), 0, 80) : '';

        return ['q' => $get('q'), 'category' => $get('category'), 'sort' => $get('sort')];
    }

    /** "Show all" asks for everything at once, up to a safe ceiling. */
    private function perPage(Request $request, int $usual): int
    {
        return $request->boolean('all') ? 200 : $usual;
    }

    /** Approved stores, each with the number of offers running now. */
    private function liveStores()
    {
        return Store::live()->withCount(['specials' => fn ($q) => $q->current()]);
    }

    private function livePhotos()
    {
        return GalleryImage::where('status', 'approved')
            ->where(fn ($q) => $q->whereNull('store_id')->orWhereHas('store', fn ($s) => $s->where('status', 'approved')));
    }

    private function liveProducts()
    {
        return Product::live()->with('store', 'activeSpecial');
    }

    private function liveSpecials()
    {
        return Special::current()->whereHas('store', fn ($s) => $s->where('status', 'approved'))->with('store', 'product')->orderBy('ends_on');
    }

    private function upcomingEvents(int $limit)
    {
        return Event::where('is_published', true)
            ->where(fn ($q) => $q->where('starts_at', '>=', today())->orWhere('ends_at', '>=', now()))
            ->orderBy('starts_at')->take($limit)->get()->map(fn ($e) => Present::event($e));
    }
}
