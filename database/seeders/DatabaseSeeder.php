<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Resource;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (Resource::count() === 0) {
            $resources = [
                [
                    'name' => 'Habitación Simple A',
                    'type' => 'hotel_room',
                    'description' => 'Habitación cómoda con cama simple y wifi.',
                    'image_url' => 'https://images.unsplash.com/photo-1505692794403-34d4982f88aa?w=800&q=80&auto=format&fit=crop',
                    'price_per_hour' => 25,
                    'capacity' => 2,
                ],
                [
                    'name' => 'Habitación Doble B',
                    'type' => 'hotel_room',
                    'description' => 'Habitación doble, ideal para parejas.',
                    'image_url' => 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?w=800&q=80&auto=format&fit=crop',
                    'price_per_hour' => 40,
                    'capacity' => 3,
                ],
                [
                    'name' => 'Cancha de Fútbol 7',
                    'type' => 'field',
                    'description' => 'Cancha sintética iluminada.',
                    'image_url' => 'https://images.unsplash.com/photo-1521417531030-1dc62804a1e1?w=800&q=80&auto=format&fit=crop',
                    'price_per_hour' => 60,
                    'capacity' => 14,
                    'sport_type' => 'futbol',
                    'status' => 'disponible',
                ],
                [
                    'name' => 'Cancha de Tenis',
                    'type' => 'field',
                    'description' => 'Superficie rápida, ideal para entrenar.',
                    'image_url' => 'https://images.unsplash.com/photo-1527095816-7c68d76f24e6?w=800&q=80&auto=format&fit=crop',
                    'price_per_hour' => 35,
                    'capacity' => 4,
                    'sport_type' => 'tenis',
                    'status' => 'mantenimiento',
                ],
            ];
            foreach ($resources as $r) {
                Resource::create($r);
            }
        }

        $r = Resource::where('type','field')->first();
        if ($r && Booking::count() === 0) {
            $start = Carbon::now()->addDay()->setTime(10, 0);
            $end = Carbon::now()->addDay()->setTime(12, 0);
            Booking::create([
                'resource_id' => $r->id,
                'start_at' => $start,
                'end_at' => $end,
                'customer_name' => 'Cliente Demo',
                'customer_email' => 'demo@example.com',
                'customer_phone' => '999999999',
                'status' => 'confirmed',
                'total_price' => 2 * $r->price_per_hour,
            ]);
        }

        if (User::count() === 0) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]);
            User::create([
                'name' => 'Recepcion',
                'email' => 'recepcion@example.com',
                'password' => bcrypt('recep123'),
                'role' => 'receptionist',
            ]);
            User::create([
                'name' => 'Cliente Demo',
                'email' => 'cliente@example.com',
                'password' => bcrypt('cliente123'),
                'role' => 'client',
            ]);
        }
    }
}
