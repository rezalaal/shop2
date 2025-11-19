<?php

namespace Database\Seeders;

use App\Models\AttributeValue;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributeValueIds = AttributeValue::pluck('id')->toArray();

        Product::all()->each(function ($product) use ($attributeValueIds) {
            $product->attributes()->sync($attributeValueIds);
        });
    }
}
