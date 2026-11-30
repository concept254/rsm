<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MarketDay;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\Subscriber;
use App\Models\TraderApplication;
use App\Models\User;
use App\Support\Resources;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoSeeder::class);
    }

    private function role(string $role): User
    {
        return User::where('role', $role)->orderBy('id')->firstOrFail();
    }

    public function test_public_pages_load(): void
    {
        $paths = ['/', '/the-market', '/food-and-entertainment', '/car-boot-sale', '/new-traders', '/charities-we-support',
            '/traders', '/traders/sample-candle-studio', '/shop', '/shop/soy-candle-in-a-tin', '/specials', '/news',
            '/news/plan-your-visit', '/events', '/events?month=2026-12', '/gallery', '/search?q=candle', '/contact',
            '/basket', '/basket/items?ids=1,2', '/login', '/register', '/forgot-password',
            '/about', '/faqs', '/getting-here', '/privacy-policy', '/terms',
            '/traders?all=1', '/events?when=week', '/events?when=sunday&type=boot_sale', '/events?when=month&all=1',
            '/events?when=dates&from=2026-12-01&to=2026-12-31', '/events?when=dates&from=2026-02-31&type[]=x'];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/no-such-page')->assertNotFound();
    }

    public function test_every_dashboard_screen_loads_for_the_right_person(): void
    {
        $admin = $this->role('super_admin');
        foreach (['', '/approvals', '/bookings', '/orders', '/enquiries', '/subscribers', '/settings'] as $path) {
            $this->actingAs($admin)->get("/admin$path")->assertOk();
        }
        foreach (Resources::KEYS as $key) {
            $this->actingAs($admin)->get("/admin/manage/$key")->assertOk();
            if ($key !== 'pages') {
                $this->actingAs($admin)->get("/admin/manage/$key/create")->assertOk();
            }
        }
        $trader = $this->role('trader');
        foreach (['/trader', '/trader/orders', '/trader/manage/stores', '/trader/manage/products', '/trader/manage/products/create', '/trader/manage/specials/create', '/trader/manage/gallery', '/bookings', '/account', '/apply'] as $path) {
            $this->actingAs($trader)->get($path)->assertOk();
        }
    }

    public function test_staff_and_manager_dashboards_load(): void
    {
        $this->actingAs($this->role('staff'))->get('/admin')->assertOk();
        $this->actingAs($this->role('staff'))->get('/admin/manage/posts/create')->assertOk();
        $this->actingAs($this->role('manager'))->get('/admin/approvals')->assertOk();
    }

    public function test_a_shopper_can_open_the_signed_order_page(): void
    {
        $product = Product::live()->orderBy('id')->firstOrFail();
        $response = $this->post('/checkout', ['name' => 'A', 'email' => 'a@example.com', 'phone' => '082', 'market_day_id' => MarketDay::upcoming()->value('id'), 'items' => [['id' => $product->id, 'quantity' => 1]]]);
        $this->get($response->headers->get('Location'))->assertOk();
    }

    public function test_an_admin_can_add_an_event_without_a_picture(): void
    {
        $this->actingAs($this->role('super_admin'))->post('/admin/manage/events', ['title' => 'Spring fair', 'type' => 'event', 'starts_at' => now()->addWeek()->format('Y-m-d H:i'), 'is_published' => true])
            ->assertSessionHasNoErrors();
        $this->get('/events/spring-fair')->assertOk();
    }

    public function test_roles_are_enforced(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs($this->role('customer'))->get('/admin')->assertForbidden();
        $this->actingAs($this->role('trader'))->get('/admin/manage/users')->assertForbidden();
        $this->actingAs($this->role('staff'))->get('/admin/manage/users')->assertForbidden();
        $this->actingAs($this->role('staff'))->get('/admin/approvals')->assertForbidden();
        $this->actingAs($this->role('manager'))->get('/admin/settings')->assertForbidden();
    }

    public function test_registration_cannot_choose_a_role(): void
    {
        $this->post('/register', ['name' => 'New', 'email' => 'new@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123', 'role' => 'super_admin'])
            ->assertRedirect('/account');
        $this->assertSame('customer', User::where('email', 'new@example.com')->value('role'));
    }

    public function test_a_trader_cannot_touch_another_store(): void
    {
        $other = Product::where('store_id', 2)->firstOrFail();
        $this->actingAs($this->role('trader'))->get("/trader/manage/products/{$other->id}/edit")->assertNotFound();
        $this->actingAs($this->role('trader'))->delete("/trader/manage/products/{$other->id}")->assertNotFound();
    }

    public function test_trader_content_waits_for_approval(): void
    {
        $trader = $this->role('trader');
        $this->actingAs($trader)->post('/trader/manage/products', ['name' => 'New wick', 'category' => 'Home & Decor', 'price_cents' => '45.50', 'stock' => 3, 'status' => 'approved', 'store_id' => 2])
            ->assertSessionHasNoErrors();
        $product = Product::where('name', 'New wick')->firstOrFail();
        $this->assertSame('pending', $product->status);
        $this->assertSame(4550, $product->price_cents);
        $this->assertSame($trader->store->id, $product->store_id);
        $this->get('/shop/new-wick')->assertNotFound();

        $this->actingAs($this->role('manager'))->post("/admin/approvals/product/{$product->id}", ['decision' => 'approved'])->assertSessionHasNoErrors();
        $this->get('/shop/new-wick')->assertOk();

        // Stock changes stay live. A new name goes back to review.
        $data = ['name' => 'New wick', 'category' => 'Home & Decor', 'price_cents' => '45.50', 'stock' => 9];
        $this->actingAs($trader)->put("/trader/manage/products/{$product->id}", $data);
        $this->assertSame('approved', $product->fresh()->status);
        $this->actingAs($trader)->put("/trader/manage/products/{$product->id}", ['name' => 'Renamed'] + $data);
        $this->assertSame('pending', $product->fresh()->status);
    }

    public function test_approving_an_application_creates_a_trader(): void
    {
        $user = $this->role('customer');
        $this->actingAs($user)->post('/apply', ['business_name' => 'Bead Bench', 'phone' => '082 111 2222', 'category' => 'Arts & Crafts', 'product_type' => 'new', 'description' => 'Beadwork', 'acknowledge' => true])
            ->assertSessionHasNoErrors();
        $application = TraderApplication::firstOrFail();
        $this->actingAs($this->role('manager'))->post("/admin/approvals/application/{$application->id}", ['decision' => 'approved'])->assertSessionHasNoErrors();
        $this->assertSame('trader', $user->fresh()->role);
        $this->assertDatabaseHas('stores', ['owner_id' => $user->id, 'status' => 'pending']);
    }

    public function test_checkout_uses_server_prices_and_reduces_stock(): void
    {
        $product = Product::live()->orderBy('id')->firstOrFail();
        $price = $product->currentPriceCents();
        $this->assertLessThan($product->price_cents, $price); // the seeded special applies

        $order = ['name' => 'A', 'email' => 'a@example.com', 'phone' => '082', 'market_day_id' => MarketDay::upcoming()->value('id'),
            'items' => [['id' => $product->id, 'quantity' => 2, 'price_cents' => 1]]];
        $this->post('/checkout', $order)->assertRedirect();
        $this->assertSame($price * 2, Order::firstOrFail()->total_cents);
        $this->assertSame(10, $product->fresh()->stock);

        $order['items'][0]['quantity'] = 50;
        $this->post('/checkout', $order)->assertSessionHasErrors('items');
        $this->get('/orders/'.Order::first()->reference)->assertForbidden(); // needs the signed link
    }

    public function test_cancelling_an_order_line_restocks_once(): void
    {
        $product = Product::live()->orderBy('id')->firstOrFail();
        $this->post('/checkout', ['name' => 'A', 'email' => 'a@example.com', 'phone' => '082', 'market_day_id' => MarketDay::upcoming()->value('id'), 'items' => [['id' => $product->id, 'quantity' => 3]]]);
        $item = Order::firstOrFail()->items()->firstOrFail();
        $trader = $this->role('trader');
        $this->actingAs($trader)->patch("/trader/order-items/{$item->id}", ['status' => 'cancelled']);
        $this->actingAs($trader)->patch("/trader/order-items/{$item->id}", ['status' => 'cancelled'])->assertStatus(422);
        $this->assertSame(12, $product->fresh()->stock);
    }

    public function test_bookings_are_priced_on_the_server(): void
    {
        $day = MarketDay::upcoming()->firstOrFail();
        $this->actingAs($this->role('trader'))->post('/bookings', ['market_day_id' => $day->id, 'type' => 'stall', 'extra_tables' => 2, 'amount_cents' => 1])
            ->assertSessionHasNoErrors();
        $this->assertSame(59500, Booking::firstOrFail()->amount_cents);
        $this->actingAs($this->role('customer'))->post('/bookings', ['market_day_id' => $day->id, 'type' => 'stall'])->assertSessionHasErrors('type');
    }

    public function test_subscribing_needs_consent(): void
    {
        $this->post('/subscribe', ['email' => 'x@example.com'])->assertSessionHasErrors('consent');
        $this->post('/subscribe', ['email' => 'x@example.com', 'consent' => true])->assertSessionHasNoErrors();
        $this->assertSame(1, Subscriber::count());
    }

    public function test_event_filters_narrow_the_cards(): void
    {
        \App\Models\Event::query()->delete();
        \App\Models\Event::create(['title' => 'Far away', 'type' => 'event', 'starts_at' => now()->addMonths(4), 'is_published' => true]);
        \App\Models\Event::create(['title' => 'Soon', 'type' => 'boot_sale', 'starts_at' => now()->addDay(), 'is_published' => true]);

        $titles = function (string $query): array {
            $page = $this->get("/events?$query")->assertOk()->viewData('page');

            return array_column(json_decode(json_encode($page), true)['props']['listing']['items'], 'title');
        };
        $this->assertSame(['Soon', 'Far away'], $titles(''));
        $this->assertSame(['Soon'], $titles('type=boot_sale'));
        $this->assertSame(['Soon'], $titles('when=dates&from='.now()->toDateString().'&to='.now()->addWeek()->toDateString()));
    }

    public function test_a_subscriber_first_name_is_kept(): void
    {
        $this->post('/subscribe', ['first_name' => 'Thandi', 'email' => 'T@example.com', 'consent' => true])->assertSessionHasNoErrors();
        $this->post('/subscribe', ['first_name' => '', 'email' => 't@example.com', 'consent' => true])->assertSessionHasNoErrors();
        $this->assertSame('Thandi', Subscriber::sole()->first_name);
    }

    public function test_search_treats_wildcards_as_text(): void
    {
        $page = $this->get('/traders?q=%25')->assertOk()->viewData('page');
        $this->assertCount(0, json_decode(json_encode($page), true)['props']['stores']['data']);
        $this->assertSame(5, Store::count());
    }
}
