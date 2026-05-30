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
        $admin = User::updateOrCreate([
            'email' => 'kotonirina45@gmail.com',
        ], [
            'name' => 'Nidot',
            'password' => bcrypt('Koto2004@nidot'),
            'role' => 'admin',
        ]);

        // categories
        $categories = ['Fruits','Légumes','Artisanat','Épices','Boissons'];
        foreach ($categories as $cat) {
            \App\Models\Category::firstOrCreate(['name' => $cat]);
        }

        // sellers and products
        for ($i = 1; $i <= 5; $i++) {
            $user = User::updateOrCreate([
                'email' => "vendeur$i@test.com",
            ], [
                'name' => "Vendeur $i",
                'password' => bcrypt('password'),
                'role' => 'seller',
            ]);

            $seller = \App\Models\Seller::updateOrCreate([
                'user_id' => $user->id,
            ], [
                'shop_name' => "Boutique $i",
                'latitude'  => -18.9 + ($i * 0.01),
                'longitude' => 47.5 + ($i * 0.01),
            ]);

            for ($j = 1; $j <= 6; $j++) {
                \App\Models\Product::updateOrCreate([
                    'seller_id' => $seller->id,
                    'name' => "Produit $i-$j",
                ], [
                    'category_id' => rand(1, 5),
                    'price'       => rand(5, 100),
                    'stock'       => rand(10, 100),
                    'latitude'    => -18.9 + ($i * 0.01),
                    'longitude'   => 47.5 + ($i * 0.01),
                ]);
            }
        }
    }
}
