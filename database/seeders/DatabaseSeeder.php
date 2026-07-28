<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $org = Organization::firstOrCreate(
            ['slug' => 'amikom-pusat'],
            [
                'name' => 'Amikom Pusat',
                'description' => 'Organisasi penyelenggara event resmi Universitas Amikom.',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@amikom.ac.id'],
            [
                'name' => 'Admin Amikom',
                'password' => bcrypt('password'),
                'role' => 'super_admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'organizer@amikom.ac.id'],
            [
                'name' => 'Organizer Amikom',
                'password' => bcrypt('password'),
                'role' => 'organizer',
                'organization_id' => $org->id,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'seminar-it'],
            ['name' => 'Seminar IT']
        );

        Category::firstOrCreate(
            ['slug' => 'entertaiment'],
            ['name' => 'Entertaiment']
        );

        $category = Category::where('slug', 'seminar-it')->first();
        $category2 = Category::where('slug', 'entertaiment')->first();

        $events = [
            [
                'title' => 'Jazz Night 2025',
                'category_id' => $category2->id,
                'description' => 'Nikmati malam yang indah dengan alunan musik jazz yang merdu.',
                'date' => '2026-06-15 19:00:00',
                'location' => 'Amikom Baru',
                'price' => 50000,
                'stock' => 100,
                'poster_path' => 'posters/event-1.png',
            ],
            [
                'title' => 'Hackaton - Unleash Your Inner Developer',
                'category_id' => $category->id,
                'description' => 'Ayo asah skill coding kamu dan ciptakan solusi inovatif untuk tantangan masa depan!',
                'date' => '2026-06-10 10:00:00',
                'location' => 'Inkubator Amikom',
                'price' => 50000,
                'stock' => 100,
                'poster_path' => 'posters/event-2.png',
            ],
            [
                'title' => 'AI & FUTURE TECH SUMMIT 2026',
                'category_id' => $category->id,
                'description' => 'Jelajahi tren terkini dalam kecerdasan buatan dan teknologi masa depan bersama para ahli di bidangnya.',
                'date' => '2026-06-20 13:00:00',
                'location' => 'Cinema Unit 6',
                'price' => 50000,
                'stock' => 100,
                'poster_path' => 'posters/event-3.png',
            ],
        ];

        foreach ($events as $event) {
            \App\Models\Event::firstOrCreate(
                ['title' => $event['title']],
                array_merge($event, ['organization_id' => $org->id])
            );
        }
    }
}
