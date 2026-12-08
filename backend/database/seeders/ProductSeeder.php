<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Espresso Double',
                'category' => 'Espresso Based',
                'price' => 22000,
                'asset' => 'product-espresso.png',
            ],
            [
                'name' => 'Caffe Latte',
                'category' => 'Espresso Based',
                'price' => 28000,
                'asset' => 'product-latte.png',
            ],
            [
                'name' => 'Kopi Susu Gula Aren',
                'category' => 'Espresso Based',
                'price' => 25000,
                'asset' => 'product-kopisusu.png',
            ],
            [
                'name' => 'Matcha Latte',
                'category' => 'Non-Coffee',
                'price' => 30000,
                'asset' => 'product-matcha.png',
            ],
            [
                'name' => 'V60 Single Origin',
                'category' => 'Manual Brew',
                'price' => 32000,
                'asset' => 'product-v60.png',
            ],
            [
                'name' => 'Butter Croissant',
                'category' => 'Pastry & Food',
                'price' => 24000,
                'asset' => 'product-croissant.png',
            ],
        ];

        $frontendAssetsDir = base_path('../frontend/src/assets');

        foreach ($products as $product) {
            $category = Category::firstOrCreate(['name' => $product['category']]);
            $code = 'SEED-'.Str::upper(Str::slug($product['name'], '-'));

            $sourceFile = $frontendAssetsDir.'/'.$product['asset'];
            $storageRelPath = 'products/'.$product['asset'];

            if (File::exists($sourceFile)) {
                Storage::disk('public')->put($storageRelPath, File::get($sourceFile));
            }

            $imagePath = Storage::disk('public')->exists($storageRelPath)
                ? $storageRelPath
                : null;

            Product::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'price' => $product['price'],
                    'category_id' => $category->id,
                    'image_path' => $imagePath,
                    'active' => true,
                ],
            );
        }
    }
}