<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Real starting content, safe to run on the live site. Running it again does
 * not overwrite anything edited in the dashboard.
 *
 *   LiveContentSeeder  pages, slides, market Sundays, events, notice, charities, news
 *   HolidaySeeder      South African public holidays
 *   DemoSeeder         invented traders and products, local machines only
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->admin();

        $this->call([
            LiveContentSeeder::class,
            HolidaySeeder::class,
        ]);

        if (app()->environment('local')) {
            $this->call(DemoSeeder::class);
        }
    }

    private function admin(): void
    {
        if (User::where('role', 'super_admin')->exists()) {
            return;
        }
        $local = app()->environment('local', 'testing');
        // Set RSM_ADMIN_EMAIL and RSM_ADMIN_PASSWORD in .env before seeding a live site.
        $email = config('rsm.admin_email') ?: 'admin@rsm.test';
        $password = config('rsm.admin_password') ?: ($local ? 'password' : Str::password(20, symbols: false));
        $user = User::create(['name' => 'Market Administrator', 'email' => $email, 'password' => $password]);
        $user->forceFill(['role' => 'super_admin', 'is_active' => true])->save();
        $this->command?->warn("Admin account: $email".(config('rsm.admin_password') ? '' : "  password: $password"));
    }
}
