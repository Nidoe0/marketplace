<?php

namespace Database\Seeders;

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
        // admin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // categories
        $categories = ['Fruits','Légumes','Artisanat','Épices','Boissons'];
        foreach ($categories as $cat) {
            \App\Models\Category::create(['name' => $cat]);
        }

        // sellers and products
        for ($i = 1; $i <= 5; $i++) {
            $user = User::create([
                'name'     => "Vendeur $i",
                'email'    => "vendeur$i@test.com",
                'password' => bcrypt('password'),
                'role'     => 'seller',
            ]);
            $seller = \App\Models\Seller::create([
                'user_id'   => $user->id,
                'shop_name' => "Boutique $i",
                'latitude'  => -18.9 + ($i * 0.01),
                'longitude' => 47.5 + ($i * 0.01),
            ]);

            for ($j = 1; $j <= 6; $j++) {
                \App\Models\Product::create([
                    'seller_id'   => $seller->id,
                    'category_id' => rand(1, 5),
                    'name'        => "Produit $i-$j",
                    'price'       => rand(5, 100),
                    'stock'       => rand(10, 100),
                    'latitude'    => -18.9 + ($i * 0.01),
                    'longitude'   => 47.5 + ($i * 0.01),
                ]);
            }
        }
    }
}
