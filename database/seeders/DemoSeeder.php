<?php

namespace Database\Seeders;

use DateTimeImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Launch catalogue for local development: invented traders and products in the same
 * categories the real market has. The business names, owners and products are made up
 * and must NOT be published as if they were real traders. Never runs on a live site
 * (DatabaseSeeder only calls it in the "local" environment).
 *
 * Sign in with any account below, password: password
 *   manager@rsm.test, staff@rsm.test, shopper@rsm.test, trader@rsm.test, trader2@rsm.test ... trader16@rsm.test
 */
class DemoSeeder extends Seeder
{
    private string $now;

    public function run(): void
    {
        if (DB::table('stores')->count() > 0) {
            return;
        }
        $this->now = date('Y-m-d H:i:s');
        $hash = Hash::make('password');

        $user = function (string $name, string $email, string $role) use ($hash): int {
            $existing = DB::table('users')->where('email', $email)->value('id');
            if ($existing) {
                return $existing;
            }

            return DB::table('users')->insertGetId([
                'name' => $name, 'email' => $email, 'password' => $hash, 'role' => $role, 'is_active' => 1,
                'created_at' => $this->now, 'updated_at' => $this->now,
            ]);
        };
        $user('Market Manager', 'manager@rsm.test', 'manager');
        $user('Market Staff', 'staff@rsm.test', 'staff');
        $user('Sample Shopper', 'shopper@rsm.test', 'customer');

        // [store name, category, tagline, about, [[product, rand price, stock, description], ...]]
        $stores = [
            ['Rooftop Wick & Wax', 'Home & Decor', 'Hand-poured soy candles', "Small-batch soy candles and diffusers, poured by hand in Johannesburg.\n\nPick up your favourite scent on Sunday, or order ahead and collect at the stall.", [
                ['Soy candle in a tin', 150, 24, 'Hand-poured soy wax in a reusable tin. Around 30 hours of burn time.'],
                ['Amber and cedar jar candle', 245, 14, 'A warm, woody scent in a glass jar with a cotton wick.'],
                ['Reed diffuser', 220, 12, 'Fills a room with a gentle fragrance for up to eight weeks.'],
                ['Wax melt set', 95, 30, 'Six scented melts for any oil burner.'],
            ]],
            ['Maple & Moss Home', 'Home & Decor', 'Linen, cushions and cosy corners', "Soft furnishings in natural fibres, designed to make a house feel like a home.\n\nEverything is made in small runs, so styles change from Sunday to Sunday.", [
                ['Linen cushion cover', 220, 18, 'Stonewashed linen with a hidden zip. Fits a 45 cm cushion.'],
                ['Hand-dyed table runner', 340, 8, 'Naturally dyed cotton, each one slightly different.'],
                ['Macramé wall hanging', 380, 6, 'Knotted cotton cord on a driftwood branch.'],
            ]],
            ['Stitch & Seam Studio', 'Fashion', 'Upcycled and locally designed clothing', "A local design studio that gives denim and offcuts a new life.\n\nFind the studio at The Trend Set on the first two Sundays of the month.", [
                ['Patchwork denim jacket', 950, 4, 'One of a kind, stitched from reclaimed denim.'],
                ['Printed bandana', 80, 40, 'Soft cotton in bold prints. Wear it as a scarf or headband.'],
                ['Linen shirt', 420, 10, 'Relaxed fit in breathable linen. Sizes S to XL.'],
            ]],
            ['Second Sunday Wardrobe', 'Fashion', 'Pre-loved fashion, fairly priced', "A rail of pre-loved clothing, cleaned, checked and priced to go.\n\nIdeal for the Dress for Less Sundays when the whole rooftop is hunting for a bargain.", [
                ['Pre-loved summer dress', 180, 15, 'Picked for quality and condition. Sizes vary, ask at the stall.'],
                ['Vintage denim jacket', 320, 6, 'Classic wash with plenty of life left.'],
                ['Silk scarf', 120, 12, 'Lightweight and bright, in good condition.'],
            ]],
            ['Baker Street Leather Co.', 'Fashion', 'Small leather goods made to last', "Wallets, belts and key rings cut and stitched by hand.\n\nEach piece ages well and can be repaired for years.", [
                ['Card wallet', 280, 16, 'Slim vegetable-tanned leather wallet with four card slots.'],
                ['Leather belt', 350, 14, 'Full-grain leather with a solid brass buckle.'],
                ['Leather key ring', 90, 35, 'A simple, sturdy key ring that softens with use.'],
            ]],
            ["Gogo's Pantry", 'Food & Drink', 'Sauces, relishes and preserves', "Home-style sauces and preserves made from family recipes, in small jars.\n\nPerfect for a braai, a cheese board or a gift hamper.", [
                ['Peri-peri sauce 250 ml', 65, 30, 'Bright, garlicky and with a proper kick.'],
                ['Chakalaka jar', 55, 28, 'Mildly spicy vegetable relish. Great with pap and braai meat.'],
                ['Apricot jam', 70, 22, 'Slow-cooked with a touch of lemon.'],
                ['Mango atchar', 60, 20, 'Tangy and spiced, made the traditional way.'],
            ]],
            ['The Sourdough Table', 'Food & Drink', 'Slow-fermented bread, baked fresh', "Bread baked the night before and brought to the rooftop still fragrant.\n\nArrive early on Sunday, the loaves go quickly.", [
                ['Sourdough loaf', 65, 20, 'Crisp crust, open crumb and a gentle tang.'],
                ['Seeded rye loaf', 75, 12, 'Dense, nutty and full of seeds.'],
                ['Cinnamon buns (box of 4)', 80, 16, 'Soft, sticky and baked that morning.'],
            ]],
            ['Craddock Cured', 'Food & Drink', 'Biltong, droëwors and cured meats', "Traditional dried and cured meats, seasoned and hung in small batches.\n\nAsk for a taste before you choose.", [
                ['Beef biltong 250 g', 120, 25, 'Sliced thin, lightly spiced and air-dried.'],
                ['Droëwors 250 g', 110, 25, 'Coriander-forward dried sausage.'],
                ['Chilli biltong 250 g', 125, 18, 'Beef biltong with a warm chilli finish.'],
            ]],
            ['Saffron & Salt', 'Food & Drink', 'Spice blends for every kitchen', "Whole and ground spices, blended in small batches and packed to order.\n\nTell us what you are cooking and we will point you to the right blend.", [
                ['Braai spice blend', 55, 40, 'Smoky, salty and made for the fire.'],
                ['Curry masala', 60, 35, 'A rounded, mild-to-medium blend for everyday curries.'],
                ['Smoked paprika', 50, 30, 'Sweet and smoky, ideal for stews and roast vegetables.'],
            ]],
            ['Pressed & Poured', 'Food & Drink', 'Cold-pressed juices and iced drinks', "Fresh juices, shots and iced teas to keep you going while you browse.\n\nMade fresh, so stock is limited and sells out on warm Sundays.", [
                ['Cold-pressed juice 500 ml', 45, 30, 'Seasonal fruit and vegetables, pressed fresh.'],
                ['Ginger and lemon shot', 25, 40, 'A small, fiery pick-me-up.'],
                ['Iced rooibos 500 ml', 35, 30, 'Lightly sweetened and served cold.'],
            ]],
            ['Rooftop Relics', 'Vintage & Antiques', 'Cameras, glassware and curios', "A table of carefully chosen vintage pieces, from cameras to cut glass.\n\nStock changes every week, so it pays to come back.", [
                ['Film camera', 850, 3, 'Fully checked 35 mm camera in working order.'],
                ['Cut glass bowl', 240, 5, 'Heavy crystal-style bowl with a bright finish.'],
                ['Brass desk lamp', 480, 2, 'Rewired and ready to use.'],
            ]],
            ['Vinyl & Verse', 'Vintage & Antiques', 'Second-hand records and books', "Crates of records and shelves of well-loved books, sorted by genre.\n\nBring a bag and leave some time to dig.", [
                ['Vinyl record, classic rock', 150, 30, 'Graded and cleaned. Ask at the stall for the current selection.'],
                ['Jazz LP', 220, 12, 'Collectable pressings in good condition.'],
                ['Second-hand paperback', 40, 80, 'Fiction, non-fiction and cookery. Three for R100 on Sundays.'],
            ]],
            ['Old Joburg Curios', 'Vintage & Antiques', 'Treasures with a story', "Enamel signs, copper and silver-plate pieces collected over the years.\n\nEvery item comes with whatever we know about where it began.", [
                ['Vintage enamel sign', 360, 4, 'Weathered and full of character.'],
                ['Copper kettle', 520, 3, 'Polished, sound and ready for display or use.'],
                ['Silver-plate tea set', 780, 2, 'Teapot, milk jug and sugar bowl.'],
            ]],
            ['Clay & Kiln Studio', 'Arts & Crafts', 'Stoneware for everyday use', "Wheel-thrown stoneware, glazed and fired in a small Johannesburg studio.\n\nEvery piece is dishwasher and microwave safe.", [
                ['Glazed mug', 210, 20, 'Hand-thrown with a comfortable handle. Holds about 350 ml.'],
                ['Serving bowl', 390, 8, 'Wide, shallow and made for sharing.'],
                ['Stoneware planter', 260, 10, 'Drainage hole and saucer included.'],
            ]],
            ['Brushwork Print Co.', 'Arts & Crafts', 'Illustrated prints and cards', "Illustrations of Johannesburg and its people, printed on thick, textured paper.\n\nCommissions and framing are available on request.", [
                ['A4 art print', 180, 25, 'Giclée print on 250 gsm cotton paper.'],
                ['A3 art print', 320, 15, 'Giclée print on 250 gsm cotton paper.'],
                ['Greeting card set (6)', 95, 30, 'Blank inside, with envelopes.'],
            ]],
            ['Little Hands Craft Corner', 'Arts & Crafts', 'Craft kits and wooden toys', "Simple, screen-free kits and toys for curious children.\n\nA good Sunday stop for birthday presents and school-holiday projects.", [
                ['Wooden toy set', 260, 10, 'Smooth, sanded wood with a non-toxic finish.'],
                ['Felt animal kit', 140, 16, 'Everything needed to sew a small felt animal.'],
                ['Beaded bracelet kit', 90, 24, 'Beads, cord and instructions. Recommended for ages 7 and up.'],
            ]],
        ];

        $firstProductByStore = [];
        $productIds = [];

        foreach ($stores as $i => [$name, $category, $tagline, $about, $products]) {
            $n = $i + 1;
            $email = $n === 1 ? 'trader@rsm.test' : "trader$n@rsm.test";
            $ownerId = $user("Trader $n", $email, 'trader');
            $slug = SeedImages::slug($name);

            $storeId = DB::table('stores')->insertGetId([
                'owner_id' => $ownerId, 'name' => $name, 'slug' => $slug, 'category' => $category, 'tagline' => $tagline,
                'about' => $about, 'logo' => SeedImages::find('stores', "$slug-logo"), 'cover' => SeedImages::find('stores', "$slug-cover"),
                'email' => $email, 'is_featured' => $i < 6 ? 1 : 0, 'status' => 'approved',
                'created_at' => $this->now, 'updated_at' => $this->now,
            ]);

            foreach ($products as $j => [$product, $price, $stock, $description]) {
                $productSlug = SeedImages::slug($product);
                $id = DB::table('products')->insertGetId([
                    'store_id' => $storeId, 'name' => $product, 'slug' => $productSlug, 'category' => $category,
                    'description' => $description, 'price_cents' => $price * 100, 'stock' => $stock,
                    'image' => SeedImages::find('products', $productSlug), 'status' => 'approved',
                    'created_at' => $this->now, 'updated_at' => $this->now,
                ]);
                if ($j === 0) {
                    $firstProductByStore[$storeId] = [$id, $product, $price];
                }
                $productIds[$product] = $id;
            }
        }

        // Sunday specials on the first product of a handful of stores.
        $today = new DateTimeImmutable('today');
        $specials = 0;
        foreach ($firstProductByStore as $storeId => [$productId, $product, $price]) {
            if ($specials++ >= 6) {
                break;
            }
            DB::table('specials')->insert([
                'store_id' => $storeId, 'product_id' => $productId, 'title' => "Sunday special: $product",
                'description' => 'While stocks last.', 'special_price_cents' => (int) ($price * 85),
                'starts_on' => $today->format('Y-m-d'), 'ends_on' => $today->modify('+3 weeks')->format('Y-m-d'),
                'status' => 'approved', 'created_at' => $this->now, 'updated_at' => $this->now,
            ]);
        }

        // One product waiting for approval, so the approvals screen has something to show.
        DB::table('products')->insert([
            'store_id' => DB::table('stores')->orderBy('id')->value('id'), 'name' => 'Festive candle set', 'slug' => 'festive-candle-set',
            'category' => 'Home & Decor', 'description' => 'Three festive scents in tins, boxed as a gift.',
            'price_cents' => 32000, 'stock' => 6, 'status' => 'pending', 'created_at' => $this->now, 'updated_at' => $this->now,
        ]);

        // Advert slot.
        DB::table('ads')->insert([
            'title' => 'Your business could be here', 'advertiser' => 'Advertise with us', 'placement' => 'home_top',
            'link_url' => '/contact?topic=Advertising', 'starts_on' => $today->format('Y-m-d'),
            'ends_on' => $today->modify('+1 year')->format('Y-m-d'), 'is_active' => 1,
            'created_at' => $this->now, 'updated_at' => $this->now,
        ]);
    }
}
