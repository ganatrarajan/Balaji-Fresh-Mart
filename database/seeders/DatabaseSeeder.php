<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Admin User
        User::updateOrCreate(
            ['phone' => '9999999999'],
            [
                'name' => 'Balaji Fresh Mart Admin',
                'email' => 'admin@balajifreshmart.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'address' => 'Gundavadi Main Market, Rajkot, Gujarat',
            ]
        );

        // 2. Default Store & Delivery Configurations (Gundavadi, Rajkot Hub)
        Setting::set('whatsapp_number', '9876543210');
        Setting::set('support_phone', '9876543210');
        Setting::set('store_location', 'Gundavadi, Rajkot, Gujarat (ગુંદાવડી, રાજકોટ)');
        Setting::set('delivery_notice', 'તાજા શાકભાજી: મોર્નિંગ ૭:૩૦-૧૦:૦૦ અને નાઇટ ૭:૦૦-૧૦:૦૦ ડિલિવરી');
        Setting::set('hub_name', 'Gundavadi Hub, Rajkot');
        Setting::set('hub_latitude', '22.2925');
        Setting::set('hub_longitude', '70.8035');
        Setting::set('delivery_base_km', '2.0');
        Setting::set('delivery_base_fee', '20.0');
        Setting::set('delivery_per_km_fee', '10.0');
        Setting::set('free_delivery_min_order', '499.0');
        Setting::set('same_day_cutoff_time', '18:30');
        Setting::set('delivery_slots', json_encode([
            ['id' => 'slot_morning', 'name' => 'Morning Slot (7:30 AM - 10:00 AM)', 'cutoff' => '07:00', 'active' => true],
            ['id' => 'slot_evening', 'name' => 'Evening Slot (4:30 PM - 7:00 PM)', 'cutoff' => '18:30', 'active' => true],
        ]));

        // 3. Seed Main Categories: Vegetables & Fruits
        $categories = [
            [
                'slug' => 'vegetables',
                'name' => 'Vegetables (શાકભાજી)',
                'icon' => '🥬',
                'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=500&q=80',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'fruits',
                'name' => 'Fruits (ફળો)',
                'icon' => '🍎',
                'image' => 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?auto=format&fit=crop&w=500&q=80',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 4. Products with Multi-Weight Options (500g, 1kg etc.)
        Product::truncate();

        $products = [
            // --- VEGETABLES ---
            [
                'name' => 'Desi Fresh Tomato (ટામેટા)',
                'category_id' => 'vegetables',
                'category_name' => 'Vegetables (શાકભાજી)',
                'unit' => '1 kg',
                'price' => 35,
                'original_price' => 48,
                'discount' => 27,
                'icon' => '🍅',
                'image' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 20, 'original_price' => 25],
                    ['unit' => '1 kg', 'price' => 35, 'original_price' => 48],
                ],
            ],
            [
                'name' => 'Farm Fresh Potato / Bataka (બટાકા)',
                'category_id' => 'vegetables',
                'category_name' => 'Vegetables (શાકભાજી)',
                'unit' => '1 kg',
                'price' => 30,
                'original_price' => 40,
                'discount' => 25,
                'icon' => '🥔',
                'image' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 16, 'original_price' => 22],
                    ['unit' => '1 kg', 'price' => 30, 'original_price' => 40],
                    ['unit' => '2 kg', 'price' => 58, 'original_price' => 80],
                    ['unit' => '5 kg', 'price' => 135, 'original_price' => 180],
                ],
            ],
            [
                'name' => 'Nashik Red Onion / Dungli (ડુંગળી)',
                'category_id' => 'vegetables',
                'category_name' => 'Vegetables (શાકભાજી)',
                'unit' => '1 kg',
                'price' => 42,
                'original_price' => 55,
                'discount' => 23,
                'icon' => '🧅',
                'image' => 'https://images.unsplash.com/photo-1618512496248-a07fe83aa8cb?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 22, 'original_price' => 30],
                    ['unit' => '1 kg', 'price' => 42, 'original_price' => 55],
                    ['unit' => '2 kg', 'price' => 80, 'original_price' => 110],
                    ['unit' => '5 kg', 'price' => 190, 'original_price' => 260],
                ],
            ],
            [
                'name' => 'Tender Palak / Spinach (પાલક)',
                'category_id' => 'vegetables',
                'category_name' => 'Vegetables (શાકભાજી)',
                'unit' => '1 bunch (250g)',
                'price' => 20,
                'original_price' => 30,
                'discount' => 33,
                'icon' => '🥬',
                'image' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '250 g', 'price' => 20, 'original_price' => 30],
                    ['unit' => '500 g', 'price' => 36, 'original_price' => 55],
                ],
            ],
            [
                'name' => 'Fresh Bhinda / Lady Finger (ભીંડા)',
                'category_id' => 'vegetables',
                'category_name' => 'Vegetables (શાકભાજી)',
                'unit' => '500 g',
                'price' => 32,
                'original_price' => 45,
                'discount' => 28,
                'icon' => '🥒',
                'image' => 'https://images.unsplash.com/photo-1525607551316-4a8e16d1f9ba?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 32, 'original_price' => 45],
                    ['unit' => '1 kg', 'price' => 60, 'original_price' => 85],
                ],
            ],
            [
                'name' => 'Crisp Fulavar / Cauliflower (ફુલાવર)',
                'category_id' => 'vegetables',
                'category_name' => 'Vegetables (શાકભાજી)',
                'unit' => '1 pc (approx 500g)',
                'price' => 35,
                'original_price' => 45,
                'discount' => 22,
                'icon' => '🥦',
                'image' => 'https://images.unsplash.com/photo-1568584711075-3d021a7c3ca3?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 35, 'original_price' => 45],
                    ['unit' => '1 kg', 'price' => 65, 'original_price' => 85],
                ],
            ],
            [
                'name' => 'Green Capsicum / Simla Marcha (કેપ્સીકમ)',
                'category_id' => 'vegetables',
                'category_name' => 'Vegetables (શાકભાજી)',
                'unit' => '500 g',
                'price' => 38,
                'original_price' => 50,
                'discount' => 24,
                'icon' => '🫑',
                'image' => 'https://images.unsplash.com/photo-1563565375-f3fdfdbefa83?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 38, 'original_price' => 50],
                    ['unit' => '1 kg', 'price' => 70, 'original_price' => 95],
                ],
            ],
            [
                'name' => 'Green Fresh Dudhi / Bottle Gourd (દૂધી)',
                'category_id' => 'vegetables',
                'category_name' => 'Vegetables (શાકભાજી)',
                'unit' => '1 pc (approx 500g)',
                'price' => 25,
                'original_price' => 35,
                'discount' => 28,
                'icon' => '🥒',
                'image' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 25, 'original_price' => 35],
                    ['unit' => '1 kg', 'price' => 45, 'original_price' => 60],
                ],
            ],

            // --- FRUITS ---
            [
                'name' => 'Sweet Juicy Mosambi / Sweet Lime (મોસંબી)',
                'category_id' => 'fruits',
                'category_name' => 'Fruits (ફળો)',
                'unit' => '1 kg',
                'price' => 85,
                'original_price' => 110,
                'discount' => 23,
                'icon' => '🍋',
                'image' => 'https://images.unsplash.com/photo-1582281298055-e25b84a30b0b?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 45, 'original_price' => 60],
                    ['unit' => '1 kg', 'price' => 85, 'original_price' => 110],
                ],
            ],
            [
                'name' => 'Shimla Royal Apple (સફરજન)',
                'category_id' => 'fruits',
                'category_name' => 'Fruits (ફળો)',
                'unit' => '1 kg',
                'price' => 150,
                'original_price' => 190,
                'discount' => 21,
                'icon' => '🍎',
                'image' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 80, 'original_price' => 100],
                    ['unit' => '1 kg', 'price' => 150, 'original_price' => 190],
                ],
            ],
            [
                'name' => 'Fresh Yellow Banana / Kela (કેળા)',
                'category_id' => 'fruits',
                'category_name' => 'Fruits (ફળો)',
                'unit' => '1 Dozen (12 pcs)',
                'price' => 55,
                'original_price' => 75,
                'discount' => 26,
                'icon' => '🍌',
                'image' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '6 pcs (Half Dozen)', 'price' => 30, 'original_price' => 40],
                    ['unit' => '12 pcs (1 Dozen)', 'price' => 55, 'original_price' => 75],
                ],
            ],
            [
                'name' => 'Nagpur Fresh Santra / Orange (સંતરા)',
                'category_id' => 'fruits',
                'category_name' => 'Fruits (ફળો)',
                'unit' => '1 kg',
                'price' => 80,
                'original_price' => 105,
                'discount' => 24,
                'icon' => '🍊',
                'image' => 'https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 42, 'original_price' => 55],
                    ['unit' => '1 kg', 'price' => 80, 'original_price' => 105],
                ],
            ],
            [
                'name' => 'Ruby Red Dadam / Pomegranate (દાડમ)',
                'category_id' => 'fruits',
                'category_name' => 'Fruits (ફળો)',
                'unit' => '1 kg',
                'price' => 140,
                'original_price' => 180,
                'discount' => 22,
                'icon' => '🫐',
                'image' => 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 75, 'original_price' => 95],
                    ['unit' => '1 kg', 'price' => 140, 'original_price' => 180],
                ],
            ],
            [
                'name' => 'Sweet Papaya / Papiyu (પપૈયું)',
                'category_id' => 'fruits',
                'category_name' => 'Fruits (ફળો)',
                'unit' => '1 pc (approx 1kg)',
                'price' => 45,
                'original_price' => 60,
                'discount' => 25,
                'icon' => '🥭',
                'image' => 'https://images.unsplash.com/photo-1517282009859-f000ec3b26fe?auto=format&fit=crop&w=500&q=80',
                'in_stock' => true,
                'is_fresh_today' => true,
                'unit_options' => [
                    ['unit' => '500 g', 'price' => 25, 'original_price' => 35],
                    ['unit' => '1 kg', 'price' => 45, 'original_price' => 60],
                ],
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
