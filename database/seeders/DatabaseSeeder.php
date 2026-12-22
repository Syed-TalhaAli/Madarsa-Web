<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Course;
use App\Models\PrayerTime;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@madarsa.local'],
            [
                'name' => 'Madarsa Admin',
                'password' => bcrypt('password123'),
            ]
        );

        $courses = [
            [
                'title' => 'Nazra-e-Quran & Qaida',
                'title_ur' => 'ناظرہ قرآن و قاعدہ',
                'description' => 'Foundational Quran reading with proper pronunciation (Makharij) and basic Tajweed rules.',
                'duration' => '1 - 2 Years',
                'timing' => 'Morning (8:00 AM - 11:00 AM)',
                'age_group' => '5 - 10 Years',
                'monthly_fee' => 1500,
            ],
            [
                'title' => 'Hifz-ul-Quran',
                'title_ur' => 'حفظ القرآن الکریم',
                'description' => 'Structured memorization of the Holy Quran with daily Sabaq, Sabqi, and Manzil revision.',
                'duration' => '2.5 - 4 Years',
                'timing' => 'Morning & Afternoon',
                'age_group' => '7 - 14 Years',
                'monthly_fee' => 2500,
            ],
            [
                'title' => 'Dars-e-Nizami (Alimiyyah)',
                'title_ur' => 'درس نظامی (عالمیت)',
                'description' => 'Comprehensive Islamic scholarship covering Arabic grammar, Fiqh, Hadith, Tafsir, and Aqeedah.',
                'duration' => '6 - 8 Years',
                'timing' => 'Full Day',
                'age_group' => '12+ Years',
                'monthly_fee' => 3000,
            ],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(
                ['slug' => Str::slug($course['title'])],
                array_merge($course, ['slug' => Str::slug($course['title'])])
            );
        }

        $prayers = [
            ['prayer_name' => 'Fajr', 'adhan_time' => '05:35 AM', 'jamaat_time' => '06:00 AM', 'sort_order' => 1],
            ['prayer_name' => 'Dhuhr', 'adhan_time' => '12:25 PM', 'jamaat_time' => '01:15 PM', 'sort_order' => 2],
            ['prayer_name' => 'Asr', 'adhan_time' => '04:45 PM', 'jamaat_time' => '05:15 PM', 'sort_order' => 3],
            ['prayer_name' => 'Maghrib', 'adhan_time' => '05:45 PM', 'jamaat_time' => '05:50 PM', 'sort_order' => 4],
            ['prayer_name' => 'Isha', 'adhan_time' => '07:15 PM', 'jamaat_time' => '08:00 PM', 'sort_order' => 5],
            ['prayer_name' => 'Jummah', 'adhan_time' => '01:00 PM', 'jamaat_time' => '01:30 PM', 'sort_order' => 6],
        ];

        foreach ($prayers as $prayer) {
            PrayerTime::firstOrCreate(['prayer_name' => $prayer['prayer_name']], $prayer);
        }

        Announcement::firstOrCreate(
            ['title' => 'New Admission Session Open'],
            [
                'body' => 'Applications are now open for Nazra, Hifz-ul-Quran, and Dars-e-Nizami. Submit online and track your application number.',
                'is_featured' => true,
                'published_at' => now()->toDateString(),
            ]
        );
    }
}