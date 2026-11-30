<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

/** South African public holidays for the calendar. */
class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        $holidays = [
            '2026-12-16' => 'Day of Reconciliation', '2026-12-25' => 'Christmas Day', '2026-12-26' => 'Day of Goodwill',
            '2027-01-01' => "New Year's Day", '2027-03-21' => 'Human Rights Day', '2027-03-22' => 'Public holiday (Human Rights Day)',
            '2027-03-26' => 'Good Friday', '2027-03-29' => 'Family Day', '2027-04-27' => 'Freedom Day', '2027-05-01' => "Workers' Day",
            '2027-06-16' => 'Youth Day', '2027-08-09' => "National Women's Day", '2027-09-24' => 'Heritage Day',
            '2027-12-16' => 'Day of Reconciliation', '2027-12-25' => 'Christmas Day', '2027-12-26' => 'Day of Goodwill', '2027-12-27' => 'Public holiday (Day of Goodwill)',
        ];

        foreach ($holidays as $date => $title) {
            if (! Event::where('type', 'holiday')->whereDate('starts_at', $date)->exists()) {
                Event::create(['title' => $title, 'type' => 'holiday', 'summary' => 'South African public holiday.', 'starts_at' => "$date 00:00:00", 'is_published' => true]);
            }
        }
    }
}
