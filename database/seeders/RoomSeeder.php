<?php
namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            // Basic Rooms
            ['name' => 'Harbor View Basic', 'room_number' => '101', 'tier' => 'basic',
             'price_monthly' => 500, 'floor' => 1,
             'amenities' => ['WiFi', 'Shared bath', 'Community kitchen'],
             'stripe_price_id' => env('STRIPE_PRICE_BASIC')],

            ['name' => 'Garden View Basic', 'room_number' => '102', 'tier' => 'basic',
             'price_monthly' => 500, 'floor' => 1,
             'amenities' => ['WiFi', 'Shared bath', 'Community kitchen'],
             'stripe_price_id' => env('STRIPE_PRICE_BASIC')],

            // Standard Rooms
            ['name' => 'City Standard Suite', 'room_number' => '201', 'tier' => 'standard',
             'price_monthly' => 800, 'floor' => 2,
             'amenities' => ['En-suite bath', 'Smart TV', 'Mini fridge', 'High-speed WiFi'],
             'stripe_price_id' => env('STRIPE_PRICE_STANDARD')],

            ['name' => 'Park Standard Suite', 'room_number' => '202', 'tier' => 'standard',
             'price_monthly' => 800, 'floor' => 2,
             'amenities' => ['En-suite bath', 'Smart TV', 'Mini fridge', 'High-speed WiFi'],
             'stripe_price_id' => env('STRIPE_PRICE_STANDARD')],

            // Premium Rooms
            ['name' => 'Penthouse Premium', 'room_number' => '301', 'tier' => 'premium',
             'price_monthly' => 1200, 'floor' => 3,
             'amenities' => ['Private balcony', 'Full kitchen', 'Gym access', 'Pool', 'Concierge'],
             'stripe_price_id' => env('STRIPE_PRICE_PREMIUM')],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(['room_number' => $room['room_number']], $room);
        }
    }
}