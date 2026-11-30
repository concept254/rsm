<?php

namespace App\Support;

use App\Models\Ad;
use App\Models\Booking;
use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\Special;
use App\Models\Store;

/** Turns models into exactly the data the Vue pages receive. */
class Present
{
    public static function ad(Ad $ad): array
    {
        return ['id' => $ad->id, 'title' => $ad->title, 'advertiser' => $ad->advertiser, 'image' => Images::url($ad->image), 'has_link' => (bool) $ad->link_url];
    }

    public static function store(Store $s, bool $full = false): array
    {
        $data = [
            'id' => $s->id, 'name' => $s->name, 'slug' => $s->slug, 'category' => $s->category, 'tagline' => $s->tagline,
            'logo' => Images::url($s->logo), 'cover' => Images::url($s->cover), 'specials_count' => (int) ($s->specials_count ?? 0),
        ];

        return $full ? $data + $s->only('about', 'phone', 'email', 'whatsapp', 'instagram', 'facebook', 'website') : $data;
    }

    public static function product(Product $p): array
    {
        return [
            'id' => $p->id, 'name' => $p->name, 'slug' => $p->slug, 'category' => $p->category, 'description' => $p->description,
            'price_cents' => $p->price_cents, 'current_price_cents' => $p->currentPriceCents(), 'stock' => $p->stock,
            'image' => Images::url($p->image),
            'store' => $p->store ? ['name' => $p->store->name, 'slug' => $p->store->slug, 'logo' => Images::url($p->store->logo)] : null,
        ];
    }

    public static function special(Special $s): array
    {
        return [
            'id' => $s->id, 'title' => $s->title, 'description' => $s->description, 'special_price_cents' => $s->special_price_cents,
            'ends_on' => $s->ends_on->toDateString(), 'image' => Images::url($s->image ?: $s->product?->image),
            'store' => ['name' => $s->store->name, 'slug' => $s->store->slug],
            'product_slug' => $s->product?->status === 'approved' ? $s->product->slug : null,
        ];
    }

    public static function post(Post $p, bool $full = false): array
    {
        $data = [
            'id' => $p->id, 'title' => $p->title, 'slug' => $p->slug, 'category' => $p->category, 'excerpt' => $p->excerpt,
            'image' => Images::url($p->image), 'date' => $p->published_at?->toDateString(),
        ];

        return $full ? $data + ['body' => $p->body] : $data;
    }

    public static function event(Event $e): array
    {
        return [
            'id' => $e->id, 'title' => $e->title, 'slug' => $e->slug, 'type' => $e->type, 'summary' => $e->summary,
            'description' => $e->description, 'location' => $e->location, 'image' => Images::url($e->image),
            'starts_at' => $e->starts_at->format('Y-m-d\TH:i'), 'ends_at' => $e->ends_at?->format('Y-m-d\TH:i'),
        ];
    }

    public static function photo(GalleryImage $g): array
    {
        return ['id' => $g->id, 'caption' => $g->caption, 'album' => $g->album, 'image' => Images::url($g->image)];
    }

    public static function booking(Booking $b): array
    {
        return [
            'id' => $b->id, 'date' => $b->marketDay->date->toDateString(),
            'type' => config("rsm.booking_types.$b->type.label", $b->type), 'extra_tables' => $b->extra_tables,
            'amount_cents' => $b->amount_cents, 'status' => $b->status, 'payment_status' => $b->payment_status,
            'has_proof' => (bool) $b->proof_path, 'note' => $b->note,
            'reference' => 'BK'.str_pad((string) $b->id, 5, '0', STR_PAD_LEFT),
            'trader' => $b->user ? ['name' => $b->user->name, 'phone' => $b->user->phone, 'store' => $b->user->store?->name] : null,
        ];
    }

    /** Pass a store id to show a trader only their own lines. */
    public static function order(Order $o, ?int $storeId = null): array
    {
        $items = $storeId ? $o->items->where('store_id', $storeId) : $o->items;

        return [
            'id' => $o->id, 'reference' => $o->reference, 'name' => $o->name, 'email' => $o->email, 'phone' => $o->phone,
            'notes' => $o->notes, 'placed' => $o->created_at->toDateString(), 'collect' => $o->marketDay->date->toDateString(),
            'total_cents' => $items->where('status', '!=', 'cancelled')->sum(fn ($i) => $i->price_cents * $i->quantity),
            'items' => $items->map(fn ($i) => [
                'id' => $i->id, 'name' => $i->name, 'quantity' => $i->quantity, 'price_cents' => $i->price_cents,
                'status' => $i->status, 'store' => $i->store?->name,
            ])->values(),
        ];
    }
}
