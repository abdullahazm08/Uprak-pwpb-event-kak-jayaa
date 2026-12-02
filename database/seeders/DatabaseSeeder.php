<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Enums\UserRole;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@sportevent.test'],
            [
                'name' => 'Admin SportEvent',
                'password' => 'password',
                'role' => UserRole::Admin,
            ],
        );

        User::firstOrCreate(
            ['email' => 'user@sportevent.test'],
            [
                'name' => 'Demo Pengguna',
                'password' => 'password',
                'role' => UserRole::User,
            ],
        );

        if (Event::query()->exists()) {
            return;
        }

        $events = [
            [
                'title' => 'SportEvent 10K City Run 2026',
                'sport_type' => 'Lari',
                'description' => 'Lari 10 kilometer mengelilingi pusat kota dengan rute yang cepat dan ramah pemula. Tersedia water station, medali finisher, dan hiburan di garis akhir.',
                'location' => 'Lapangan Banteng, Jakarta',
                'start_at' => now()->addDays(14)->setTime(6, 0),
                'end_at' => now()->addDays(14)->setTime(10, 0),
                'quota' => 250,
                'price' => 75000,
            ],
            [
                'title' => 'Turnamen Futsal Antar Komunitas',
                'sport_type' => 'Futsal',
                'description' => 'Turnamen futsal 5 lawan 5 untuk komunitas dan tim umum. Format grup dilanjutkan sistem gugur, dengan hadiah untuk juara pertama dan pemain terbaik.',
                'location' => 'GOR Ciracas, Jakarta Timur',
                'start_at' => now()->addDays(21)->setTime(8, 0),
                'end_at' => now()->addDays(21)->setTime(17, 0),
                'quota' => 16,
                'price' => 150000,
            ],
            [
                'title' => 'Fun Bike 25K Bareng Komunitas',
                'sport_type' => 'Sepeda',
                'description' => 'Gowes santai sejauh 25 kilometer dengan rute landai dan pemandangan hijau. Cocok untuk keluarga dan pesepeda pemula.',
                'location' => 'Bundaran HI, Jakarta',
                'start_at' => now()->addDays(30)->setTime(6, 30),
                'end_at' => now()->addDays(30)->setTime(10, 30),
                'quota' => 150,
                'price' => 50000,
            ],
            [
                'title' => 'Kejuaraan Bulu Tangkis SportEvent',
                'sport_type' => 'Bulu Tangkis',
                'description' => 'Kejuaraan bulu tangkis nomor tunggal dan ganda. Pertandingan menggunakan sistem best of three dengan wasit berlisensi.',
                'location' => 'GOR Bulungan, Jakarta Selatan',
                'start_at' => now()->addDays(45)->setTime(9, 0),
                'end_at' => now()->addDays(45)->setTime(18, 0),
                'quota' => 32,
                'price' => 100000,
            ],
        ];

        foreach ($events as $event) {
            Event::create([
                ...$event,
                'slug' => Event::uniqueSlug($event['title']),
                'bank_name' => 'BCA',
                'bank_account_number' => '1234567890',
                'bank_account_holder' => 'SportEvent Indonesia',
                'payment_instructions' => 'Transfer sesuai nominal pendaftaran ke rekening di atas, lalu unggah bukti transfer pada halaman pendaftaran Anda.',
                'status' => EventStatus::Published,
                'created_by' => $admin->id,
            ]);
        }
    }
}
