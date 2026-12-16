<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Phones & tablets', 'icon' => '▯'], ['name' => 'Audio', 'icon' => '♫'],
            ['name' => 'Computing', 'icon' => '⌘'], ['name' => 'Accessories', 'icon' => '◈'], ['name' => 'Home tech', 'icon' => '⌂'],
        ];
        $items = [
            'Phones & tablets' => [
                ['B24-PH-001', 'Nova X Pro Smartphone', 'A bright, fast everyday phone with a crisp display and a camera ready for the moments worth keeping.', 389000, 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?auto=format&fit=crop&w=700&q=85'],
                ['B24-PH-002', 'AirTab 11 Tablet', 'A light, versatile tablet for reading, creating, and staying in touch wherever the day takes you.', 245000, 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=700&q=85'],
            ],
            'Audio' => [
                ['B24-AU-001', 'Studio Wireless Headphones', 'Comfortable over-ear listening with rich sound for commutes, focus time, and winding down.', 89000, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=700&q=85'],
                ['B24-AU-002', 'Pocket Bluetooth Speaker', 'Big, balanced sound in a grab-and-go size. Your soundtrack, wherever you end up.', 54000, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=700&q=85'],
            ],
            'Computing' => [
                ['B24-CO-001', 'Everyday 14 Laptop', 'A dependable lightweight laptop for work, study, and everything in between.', 529000, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=700&q=85'],
                ['B24-CO-002', 'Compact Wireless Mouse', 'A comfortable, quiet mouse that keeps your desk simple and your workflow moving.', 24000, 'https://images.unsplash.com/photo-1527814050087-3793815479db?auto=format&fit=crop&w=700&q=85'],
            ],
            'Accessories' => [
                ['B24-AC-001', 'Everyday Smart Watch', 'A thoughtful daily companion to keep your health, notifications, and schedule in view.', 119000, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=700&q=85'],
                ['B24-AC-002', 'Fast Charge Power Bank', 'Extra power for long days out, with a compact shape that slips easily into your bag.', 35000, 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&w=700&q=85'],
            ],
            'Home tech' => [
                ['B24-HT-001', 'Smart LED Living Room TV', 'Bring film nights and weekend sport to life with vivid detail and beautifully clear sound.', 649000, 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?auto=format&fit=crop&w=700&q=85'],
                ['B24-HT-002', 'Smart Home Assistant', 'A friendly little hub for music, timers, reminders, and the small routines that help a home run.', 78000, 'https://images.unsplash.com/photo-1543512214-318c7553f230?auto=format&fit=crop&w=700&q=85'],
            ],
        ];
        foreach ($categories as $data) {
            $category = Category::firstOrCreate(['name' => $data['name']], ['slug' => str($data['name'])->slug(), 'icon' => $data['icon'], 'is_active' => true]);
            foreach ($items[$category->name] as $index => $item) {
                Product::firstOrCreate(['name' => $item[1]], ['category_id' => $category->id, 'sku' => $item[0], 'slug' => str($item[1])->slug(), 'description' => $item[2], 'price' => $item[3], 'stock' => 8 + $index * 3, 'image_url' => $item[4], 'is_featured' => $index === 0, 'is_active' => true]);
            }
        }
        if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')) {
            User::updateOrCreate(['email' => env('ADMIN_EMAIL')], ['name' => env('ADMIN_NAME', 'BEK24Store Admin'), 'password' => Hash::make(env('ADMIN_PASSWORD'))]);
        }
    }
}
