<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentYear = now()->year;

        $holidays = [
            // Fixed date holidays
            ['name' => "New Year's Day", 'date' => "{$currentYear}-01-01", 'type' => 'public', 'description' => 'Celebration of the New Year'],
            ['name' => "Independence Day", 'date' => "{$currentYear}-07-04", 'type' => 'public', 'description' => 'Independence Day Celebration'],
            ['name' => "Veterans Day", 'date' => "{$currentYear}-11-11", 'type' => 'public', 'description' => 'Honoring military veterans'],
            ['name' => "Christmas Day", 'date' => "{$currentYear}-12-25", 'type' => 'public', 'description' => 'Christmas Celebration'],
            
            // Company holidays
            ['name' => "Company Anniversary", 'date' => "{$currentYear}-03-15", 'type' => 'company', 'description' => 'Company founding anniversary'],
            ['name' => "Team Building Day", 'date' => "{$currentYear}-06-20", 'type' => 'company', 'description' => 'Annual team building event'],
            ['name' => "Year-End Party", 'date' => "{$currentYear}-12-22", 'type' => 'company', 'description' => 'Annual year-end celebration'],
            
            // Optional holidays
            ['name' => "Floating Holiday 1", 'date' => "{$currentYear}-04-15", 'type' => 'optional', 'description' => 'Optional floating holiday'],
            ['name' => "Floating Holiday 2", 'date' => "{$currentYear}-10-15", 'type' => 'optional', 'description' => 'Optional floating holiday'],
        ];

        // Add some past holidays for historical data
        $pastYear = $currentYear - 1;
        $holidays[] = ['name' => "New Year's Day", 'date' => "{$pastYear}-01-01", 'type' => 'public', 'description' => 'Celebration of the New Year', 'is_active' => false];
        $holidays[] = ['name' => "Independence Day", 'date' => "{$pastYear}-07-04", 'type' => 'public', 'description' => 'Independence Day Celebration', 'is_active' => false];
        $holidays[] = ['name' => "Christmas Day", 'date' => "{$pastYear}-12-25", 'type' => 'public', 'description' => 'Christmas Celebration', 'is_active' => false];

        foreach ($holidays as $holiday) {
            Holiday::create($holiday + ['is_recurring' => true, 'is_active' => $holiday['is_active'] ?? true]);
        }
    }
}
