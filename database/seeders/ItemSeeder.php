<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
         $categories = Category::all();

        foreach ($categories as $category) {

            $items = $this->getItemsForCategory($category->name);

            foreach ($items as $itemName) {
                Item::create([
                    'category_id' => $category->id,
                    'name' => $itemName,
                    'description' => 'Detailed description for ' . $itemName,
                    'price' => rand(100, 1000)
                ]);
            }
        }
    }

      private function getItemsForCategory($categoryName)
    {
        switch ($categoryName) {
            case 'Electronics':
                return [
                    'Smartphone',
                    'Laptop',
                    'Headphones',
                    'Smartwatch',
                    'Camera',
                    'Bluetooth Speaker',
                    'Tablet',
                    'Gaming Console',
                    'Charger',
                    'Router'
                ];
            case 'Books':
                return [
                    'Science Fiction Novel',
                    'History Book',
                    'Self-Help Guide',
                    'Children’s Storybook',
                    'Travel Journal',
                    'Cookbook',
                    'Mystery Thriller',
                    'Biography',
                    'Graphic Novel',
                    'Educational Textbook'
                ];
            case 'Clothing':
                return [
                    'T-shirt',
                    'Jeans',
                    'Jacket',
                    'Dress',
                    'Sweater',
                    'Shorts',
                    'Hoodie',
                    'Skirt',
                    'Blazer',
                    'Scarf'
                ];
            case 'Toys':
                return [
                    'Action Figure',
                    'Puzzle Game',
                    'Building Blocks',
                    'Doll',
                    'RC Car',
                    'Board Game',
                    'Plush Toy',
                    'Educational Toy',
                    'Water Gun',
                    'Yo-Yo'
                ];
            case 'Furniture':
                return [
                    'Sofa',
                    'Dining Table',
                    'Chair',
                    'Bed',
                    'Wardrobe',
                    'Bookshelf',
                    'Coffee Table',
                    'Desk',
                    'Recliner',
                    'Cabinet'
                ];
            default:
                return [
                    'Generic Item 1',
                    'Generic Item 2',
                    'Generic Item 3',
                    'Generic Item 4',
                    'Generic Item 5',
                    'Generic Item 6',
                    'Generic Item 7',
                    'Generic Item 8',
                    'Generic Item 9',
                    'Generic Item 10'
                ];
        }
    }
}
