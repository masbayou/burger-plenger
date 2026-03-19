<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menuItems = [
            // Burger Menu
            [
                'name' => 'Juragan Cheese',
                'description' => 'Lezatnya keju premium berlapis dua yang meleleh sempurna di setiap gigitan.',
                'price' => 25000,
                'image_url' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80',
                'category' => 'burger',
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Bangor Nugget',
                'description' => 'Nugget renyah gurih yang dibuat dari ayam asli tanpa bahan pengawet.',
                'price' => 18000,
                'image_url' => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=400&q=80',
                'category' => 'burger',
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Sausage Grill',
                'description' => 'Sosis sapi panggang dengan bumbu rempah khas yang menggugah selera makan.',
                'price' => 15000,
                'image_url' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400&q=80',
                'category' => 'burger',
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Bangor Fries',
                'description' => 'Kentang goreng crispy pilihan yang renyah dan gurih sempurna sebagai pendamping.',
                'price' => 12000,
                'image_url' => 'https://images.unsplash.com/photo-1630384060421-cb20d0e0649d?w=400&q=80',
                'category' => 'side',
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 4,
            ],

            // Promo Menu
            [
                'name' => 'Spicy Lava Series',
                'description' => 'Ledakan rasa mendebarkan dengan saus lava pedas eksklusif dalam menu edisi khusus ini.',
                'price' => 35000,
                'image_url' => 'https://images.unsplash.com/photo-1553979459-d2229ba7433b?w=500&q=80',
                'category' => 'promo',
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Bangor Fest',
                'description' => 'Rayakan momen spesial dengan paket hemat spesial festival yang tidak boleh dilewatkan.',
                'price' => 42000,
                'image_url' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500&q=80',
                'category' => 'promo',
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }

        $this->command->info('Menu items seeded successfully!');
    }
}
