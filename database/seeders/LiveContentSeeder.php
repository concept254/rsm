<?php

namespace Database\Seeders;

use DateTimeImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Real starting content for the Rosebank Sunday Market website. Safe on the live site:
 * every record is added only if it is not already there, so edits made in the dashboard
 * are never overwritten when this runs again.
 *
 * Source facts: Level 4 rooftop of Rosebank Mall, 50 Bath Ave; every Sunday 09:00 to 16:00;
 * free entry; Trend Set and Dress for Less on the first two Sundays; vintage bootsale on the
 * last two Sundays; Stand for Hope (charity and community groups) every Sunday. The market
 * office should still confirm hours, fees and parking before launch.
 */
class LiveContentSeeder extends Seeder
{
    private string $now;

    public function run(): void
    {
        $this->now = date('Y-m-d H:i:s');

        $this->pages();
        $this->slides();
        $this->marketDays();
        $this->events();
        $this->announcements();
        $this->charities();
        $this->posts();
    }

    private function insertOnce(string $table, string $uniqueColumn, array $row): ?int
    {
        if (DB::table($table)->where($uniqueColumn, $row[$uniqueColumn])->exists()) {
            return null;
        }

        return DB::table($table)->insertGetId($row + ['created_at' => $this->now, 'updated_at' => $this->now]);
    }

    /** @return DateTimeImmutable[] the next $count Sundays, starting today if today is Sunday */
    private function sundays(int $count): array
    {
        $first = new DateTimeImmutable('today');
        if ($first->format('w') !== '0') {
            $first = $first->modify('next sunday');
        }
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = $first->modify("+$i weeks");
        }

        return $out;
    }

    /** First two Sundays of the month have the Trend Set; the last two have the vintage bootsale. */
    private function isFirstTwo(DateTimeImmutable $d): bool
    {
        return (int) $d->format('j') <= 14;
    }

    private function isLastTwo(DateTimeImmutable $d): bool
    {
        return $d->modify('+14 days')->format('n') !== $d->format('n');
    }

    // ---------------------------------------------------------------- pages

    private function pages(): void
    {
        $pages = [
            'the-market' => ['The Market', 'A Sunday market on the Rosebank Mall rooftop in Johannesburg.',
                "## What you will find\nLocal fashion and independent design, vintage and pre-loved finds, antiques, handmade crafts, second-hand books and vinyl, and organic produce, homemade sauces, fresh bread, spices and cured meats. Come for a browse and stay for lunch.\n\n## When and where\n- Every Sunday, 09:00 to 16:00\n- Level 4, Rosebank Mall, 50 Bath Ave, Rosebank, Johannesburg\n- Entry is free\n- A short walk from the Rosebank Gautrain station\n\n## What happens on which Sunday\n- **The Trend Set** (local designers) and **Dress for Less** (pre-loved clothing): the first two Sundays of the month\n- **Vintage bootsale**: the last two Sundays of the month\n- **Stand for Hope** (charity and community groups): every Sunday\n- Food traders: every Sunday\n\n## For the family\nThere is a kids' play area, face painting and a jumping castle.\n\n## Good to know\nPlease confirm parking and entry details with the market office before your visit."],
            'food-and-entertainment' => ['Food and entertainment', 'Eat, relax and enjoy the music.',
                "Food traders are here every Sunday. Expect street food, Thai, Malaysian and Indian-inspired dishes, sweet treats and fresh juices, plus bars serving local craft beer and wine.\n\n## Entertainment\nLook out for live music and special Sundays on the events calendar.\n\n## For the little ones\nThe kids' play area, face painting and jumping castle keep the family busy while you browse."],
            'car-boot-sale' => ['Car Boot Sale', 'Sell your pre-loved goods straight from your car.',
                "The vintage bootsale runs on the last two Sundays of every month. Clear out the garage, the wardrobe or the bookshelf and sell it straight from your car.\n\n## How it works\n1. Create an account and choose a boot sale Sunday.\n2. Request your bay.\n3. Pay and upload your proof of payment.\n4. Wait for the market office to confirm.\n5. Arrive early to set up.\n\n## Please note\nThe market office confirms dates, fees and set-up times. Payments are non-refundable."],
            'new-traders' => ['New traders', 'Join the market.',
                "## Before you apply\n- Most applications join a waiting list.\n- No applications are currently taken for new African products, jewellery or bags.\n- We aim to respond within 48 hours.\n\n## Fees\n- General stall: R495\n- Table: R360\n- Extra table: R50 a day\n- Trader parking: R10 a day\n- Card machine sales carry a 5% deduction\n\n## Market day\n- Set-up: 06:00 to 07:50\n- Market opens: 09:00\n- Pack-up: from 16:00\n\n## Payment\nPay by close of business on the Wednesday before your market day. Payments are non-refundable."],
            'charities-we-support' => ['Support our Charities', 'The market is proud to give space to good causes.',
                "Our motto is Trading for change. Every Sunday the Stand for Hope section gives charity and community groups a place on the rooftop to meet shoppers and share their work.\n\nMeet the organisations we support and find out how to help."],
            'about' => ['Our story', 'Every Sunday the Rosebank Mall rooftop fills with traders, shoppers and neighbours.',
                "The Rosebank Sunday Market brings independent traders together on the rooftop of Rosebank Mall in Johannesburg. Our motto is Trading for change.\n\n## What you will find\nLocal fashion and design, vintage and pre-loved goods, antiques, handmade crafts, second-hand books and vinyl, fresh produce and a good plate of food. Come for a browse and stay for lunch.\n\n## Trading for change\nThe market gives space to charities and community causes every Sunday through Stand for Hope. Meet the organisations we support on our charities page.\n\n## Take part\nNew traders can apply online. If you have pre-loved goods to sell, book a bay at the vintage bootsale."],
            'faqs' => ['Questions and answers', 'The things visitors and traders ask most.',
                "## When is the market open?\nEvery Sunday, 09:00 to 16:00. Check the notices on this site for holiday changes.\n\n## Where is it?\nOn the rooftop of Rosebank Mall (Level 4), 50 Bath Ave, Rosebank. There are mall entrances on Baker St, Bath Ave and Craddock Ave. See the Getting here page.\n\n## Is there an entry fee?\nNo, entry is free. Please confirm parking details with the market office before your visit.\n\n## What is on each Sunday?\nThe Trend Set and Dress for Less run on the first two Sundays of the month, and the vintage bootsale on the last two. Stand for Hope and the food traders are here every Sunday.\n\n## Can I order online?\nYes. Add products to your basket and choose a market Sunday. Collect from each trader and pay at their stall. No payment is taken online.\n\n## How do I become a trader?\nApply online from the New traders page. Most applications join a waiting list, and we aim to respond within 48 hours.\n\n## What does it cost to trade?\n- General stall: R495\n- Table: R360\n- Extra table: R50 a day\n- Trader parking: R10 a day\n- Card machine sales carry a 5% deduction\n\n## How do I book a car boot sale bay?\n1. Create an account and choose a boot sale Sunday.\n2. Request your bay.\n3. Pay and upload your proof of payment.\n4. Wait for the market office to confirm.\n\n## Are trading fees refundable?\nPayments are non-refundable.\n\n## Is it child friendly?\nYes. There is a kids' play area, face painting and a jumping castle.\n\n## May I bring my dog?\nPlease ask the market office before bringing pets.\n\n## How do I advertise or involve my charity?\nSend us a message from the Contact page and choose the matching topic."],
            'getting-here' => ['Getting here', 'Find us on the rooftop of Rosebank Mall, 50 Bath Ave, Johannesburg.',
                "The market is open every Sunday from 09:00 to 16:00. It is on the rooftop level of Rosebank Mall (Level 4).\n\n## By Gautrain\nRosebank Gautrain station is a short walk away. Check the Sunday timetable before you travel.\n\n## By car\nEnter 50 Bath Ave, Rosebank, in your map app. The mall has entrances on Baker St, Bath Ave and Craddock Ave. Please confirm parking entrances and rates with the market office.\n\n## By taxi or ride-hailing\nAsk to be dropped at Rosebank Mall on Bath Ave.\n\n## Accessibility\nPlease contact the market office before your visit to ask about step-free access to the rooftop."],
            'privacy-policy' => ['Privacy policy', 'How this website collects and uses your personal information.',
                "This is a draft. The market must review it before the site goes live.\n\n## What we collect\n- Account details: name, email address and phone number\n- Orders: your contact details, items and collection date\n- Bookings and trader applications: what you send us, including photos and proof of payment\n- Messages sent through the contact form\n- Newsletter sign-ups: first name, email address and the date you agreed\n\n## How we use it\nTo run your account, pass orders to the traders concerned, manage bookings and applications, answer you, and send market emails if you asked for them.\n\n## Who sees it\nMarket staff see what they need for their work. A trader sees the contact details on orders for their own goods. We do not sell your information.\n\n## Cookies and outside services\nA session cookie keeps you signed in and protects forms. Your basket is kept in your own browser. Maps come from Google, and a background photo may load from an outside image service. Those services receive your internet address.\n\n## Your rights\nUnder the Protection of Personal Information Act (POPIA) you may ask to see, correct or delete your information, or object to its use. Send your request from the Contact page. You may also complain to the Information Regulator.\n\n## Market emails\nYou can unsubscribe at any time."],
            'terms' => ['Terms of use', 'The rules for using this website.',
                "This is a draft. The market must review it before the site goes live.\n\n## Using this website\nGive accurate details, keep your password private and do not misuse the site.\n\n## Orders\nAn online order reserves goods for collection on the chosen Sunday. You pay the trader at the stall. The trader is responsible for the goods sold.\n\n## Bookings and trading\nA booking is confirmed only when the market office approves it. Payments are non-refundable. Applying to trade does not guarantee a space.\n\n## Listings and photos\nTraders are responsible for the accuracy of their listings and must have the right to use the photos they upload. The market may edit or remove content.\n\n## Changes\nMarket dates, fees and these terms may change. Check this site for the current version."],
        ];

        foreach ($pages as $slug => [$title, $summary, $body]) {
            $this->insertOnce('pages', 'slug', [
                'slug' => $slug, 'title' => $title, 'summary' => $summary, 'body' => $body,
                'image' => SeedImages::find('pages', $slug), 'is_published' => 1,
            ]);
        }
    }

    // --------------------------------------------------------------- slides

    private function slides(): void
    {
        if (DB::table('slides')->count() > 0) {
            return;
        }

        $slides = [
            ['Discover something new every Sunday', 'Local design, vintage finds, fresh food and live entertainment on the Rosebank Mall rooftop.', 'Browse traders', '/traders', 'Plan your visit', '/the-market'],
            ['Shop from our traders', 'Order online and collect at the market on Sunday.', 'Visit the shop', '/shop', 'See specials', '/specials'],
            ['Trade with us', 'Apply for a stall, or clear out the garage at the vintage bootsale.', 'Become a trader', '/new-traders', 'Boot sale', '/car-boot-sale'],
        ];
        foreach ($slides as $i => [$title, $subtitle, $cta, $url, $cta2, $url2]) {
            DB::table('slides')->insert([
                'title' => $title, 'subtitle' => $subtitle, 'image' => SeedImages::find('slides', 'slide-'.($i + 1)),
                'cta_label' => $cta, 'cta_url' => $url, 'cta2_label' => $cta2, 'cta2_url' => $url2,
                'sort_order' => $i, 'is_active' => 1, 'created_at' => $this->now, 'updated_at' => $this->now,
            ]);
        }
    }

    // ----------------------------------------------------------- market days

    private function marketDays(): void
    {
        foreach ($this->sundays(26) as $sunday) {
            $date = $sunday->format('Y-m-d');
            if (DB::table('market_days')->whereDate('date', $date)->exists()) {
                continue;
            }
            $bootSale = $this->isLastTwo($sunday);
            $notes = $bootSale ? 'Vintage bootsale' : ($this->isFirstTwo($sunday) ? 'The Trend Set and Dress for Less' : null);
            DB::table('market_days')->insert([
                'date' => $date, 'has_boot_sale' => $bootSale ? 1 : 0, 'is_open' => 1,
                'notes' => $notes, 'created_at' => $this->now, 'updated_at' => $this->now,
            ]);
        }
    }

    // ---------------------------------------------------------------- events

    private function events(): void
    {
        $location = 'Rosebank Mall rooftop, Level 4';

        foreach ($this->sundays(26) as $sunday) {
            $date = $sunday->format('Y-m-d');
            if ($this->isFirstTwo($sunday)) {
                $this->insertOnce('events', 'slug', [
                    'title' => 'The Trend Set and Dress for Less', 'slug' => "trend-set-dress-for-less-$date", 'type' => 'event',
                    'summary' => 'Local designers and pre-loved fashion.',
                    'description' => "Shop local designers at The Trend Set and hunt for bargains at Dress for Less, the pre-loved clothing section.\n\nThis runs on the first two Sundays of each month.",
                    'image' => SeedImages::find('events', 'trend-set'), 'starts_at' => "$date 09:00:00", 'ends_at' => "$date 16:00:00",
                    'location' => $location, 'is_published' => 1,
                ]);
            }
            if ($this->isLastTwo($sunday)) {
                $this->insertOnce('events', 'slug', [
                    'title' => 'Vintage Bootsale', 'slug' => "vintage-bootsale-$date", 'type' => 'event',
                    'summary' => 'Pre-loved treasures sold straight from the boot.',
                    'description' => "Browse vintage and pre-loved goods sold straight from the boot of the car.\n\nThis runs on the last two Sundays of each month. Want a bay? Book from the Car boot sale page.",
                    'image' => SeedImages::find('events', 'vintage-bootsale'), 'starts_at' => "$date 09:00:00", 'ends_at' => "$date 16:00:00",
                    'location' => $location, 'is_published' => 1,
                ]);
            }
        }
    }

    // --------------------------------------------------------- announcements

    private function announcements(): void
    {
        $title = 'Festive season at the market';
        if (DB::table('announcements')->where('title', $title)->exists()) {
            return;
        }
        $today = new DateTimeImmutable('today');
        DB::table('announcements')->insert([
            'title' => $title,
            'message' => 'We trade every Sunday, 09:00 to 16:00. Check the events calendar for special Sundays and public holiday hours.',
            'type' => 'holiday', 'link_url' => '/events',
            'starts_on' => $today->format('Y-m-d'), 'ends_on' => $today->modify('+6 weeks')->format('Y-m-d'),
            'is_active' => 1, 'created_at' => $this->now, 'updated_at' => $this->now,
        ]);
    }

    // -------------------------------------------------------------- charities

    private function charities(): void
    {
        // Names and links come from the current website. Descriptions are kept general; the
        // market office should replace them with each organisation's own words.
        $charities = [
            ['Woodrock Animal Rescue', 'A Gauteng animal rescue that gives abandoned and neglected animals shelter, care and a second chance at a home.', 'https://woodrockanimalrescue.co.za/'],
            ['Santa Paws', 'An animal welfare charity supporting dogs and cats in need.', 'https://www.santapaws.co.za/'],
            ['Cluny Animal Trust', 'An animal welfare organisation that cares for animals and supports pet owners in local communities.', 'https://www.clunyanimaltrust.co.za/'],
            ['Childhood Roads Institute', 'A community organisation supported by the market. Visit their website to find out about their work.', 'https://childhoodroadsinstitute.org/'],
            ['Lions Clubs International', 'A worldwide volunteer service organisation. Local clubs serve their communities through hands-on projects and fundraising.', 'https://www.lionsclubs.org/en'],
            ['BeAFriend', 'A community organisation supported by the market. Visit their website to find out how to get involved.', 'https://beafriend.co.za/'],
            ['Reaboka', 'A community organisation supported by the market. Visit their website to find out about their work.', 'https://reaboka.org.za/'],
            ['Universal Peace Federation', 'An international non-governmental organisation that promotes peace, understanding and service between communities.', 'https://www.upf.org/'],
        ];

        foreach ($charities as $i => [$name, $summary, $website]) {
            $this->insertOnce('charities', 'name', [
                'name' => $name, 'summary' => $summary, 'website' => $website,
                'logo' => SeedImages::find('charities', SeedImages::slug($name)), 'sort_order' => $i, 'is_active' => 1,
            ]);
        }
    }

    // ------------------------------------------------------------------ news

    private function posts(): void
    {
        $author = DB::table('users')->where('role', 'super_admin')->value('id');

        $posts = [
            ['Plan your visit to the Rosebank Sunday Market', 'Market news', 'Where to find us, when we open and how to get here.',
                "The Rosebank Sunday Market is on the rooftop of Rosebank Mall, 50 Bath Ave, Rosebank. We open every Sunday from 09:00 to 16:00 and entry is free.\n\n## Finding us\nThe market is on Level 4. The mall has entrances on Baker St, Bath Ave and Craddock Ave. The Rosebank Gautrain station is a short walk away.\n\n## What to bring\n- Cash and your card. Some traders accept cards, but small change helps.\n- A tote bag for your finds.\n- Sunscreen and a hat. The rooftop is open to the sky.\n\nPlease confirm parking details with the market office before you travel.", 2],
            ['What is on each Sunday', 'Market news', 'How the market sections rotate through the month.',
                "Every Sunday is different on the rooftop.\n\n## First two Sundays\nThe Trend Set brings local designers together, and Dress for Less is the place for pre-loved clothing.\n\n## Last two Sundays\nThe vintage bootsale fills the rooftop with treasures sold straight from the boot of the car.\n\n## Every Sunday\n- Food traders, with street food, sweet treats, fresh juices and local craft beer and wine\n- Stand for Hope, where charity and community groups share their work\n- A kids' play area, face painting and a jumping castle\n\nOpen the events calendar to see what is on for each date.", 6],
            ['Festive Sundays on the rooftop', 'Events', 'Find gifts, good food and good company this December.',
                "The festive season is a lovely time to browse the rooftop. Look for handmade gifts, vintage finds, homemade sauces and fresh bread for the table.\n\n## Before you come\nCheck the events calendar for special Sundays, and confirm public holiday hours with the market office.\n\n## Gift ideas\n- Handmade crafts and ceramics\n- Second-hand books and vinyl\n- Preserves, spices and cured meats for the food lover\n- A voucher for lunch at one of our food traders", 10],
            ['Trading for change: Stand for Hope', 'Community', 'Every Sunday, charity and community groups share the rooftop.',
                "Our motto is Trading for change. Stand for Hope gives charities and community groups a place at the market every Sunday, so shoppers can meet the people behind the causes.\n\n## How you can help\n- Stop by and say hello\n- Donate goods or time\n- Tell a friend about the work you saw\n\nFind the organisations we support on the charities page. If you run a charity and would like to join us, send a message from the Contact page.", 14],
            ['How to become a trader', 'Market news', 'What to know before you apply for a stall.',
                "We welcome applications from independent traders. Here is what to expect.\n\n## Before you apply\n- Most applications join a waiting list.\n- No applications are currently taken for new African products, jewellery or bags.\n- We aim to respond within 48 hours.\n\n## Fees\n- General stall: R495\n- Table: R360\n- Extra table: R50 a day\n- Trader parking: R10 a day\n\nApply online from the New traders page.", 18],
            ['Clear out the garage at the vintage bootsale', 'Market news', 'Book a bay on the last two Sundays of the month.',
                "Have pre-loved goods you no longer need? The vintage bootsale runs on the last two Sundays of every month.\n\n## How to book\n1. Create an account and choose a boot sale Sunday.\n2. Request your bay.\n3. Pay and upload your proof of payment.\n4. Wait for the market office to confirm.\n\nArrive early to set up, and price your items clearly. Payments are non-refundable.", 22],
        ];

        foreach ($posts as [$title, $category, $excerpt, $body, $daysAgo]) {
            $slug = SeedImages::slug($title);
            $published = (new DateTimeImmutable('today 09:00'))->modify("-$daysAgo days")->format('Y-m-d H:i:s');
            $this->insertOnce('posts', 'slug', [
                'author_id' => $author, 'title' => $title, 'slug' => $slug, 'category' => $category, 'excerpt' => $excerpt,
                'body' => $body, 'image' => SeedImages::find('posts', $slug), 'status' => 'approved', 'published_at' => $published,
            ]);
        }
    }
}
