<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Category, Product, Branch, Table};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Sample Customer for API testing
        User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'mobile' => '9876543210',
            'address' => '123 Main Street, City',
            'is_verified' => true
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Burgers', 'image' => null],
            ['name' => 'Pizza', 'image' => null],
            ['name' => 'Pasta', 'image' => null],
            ['name' => 'Desserts', 'image' => null],
            ['name' => 'Beverages', 'image' => null],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample Products
        $products = [
            [
                'category_id' => 1,
                'name' => 'Spicy Chicken Burger',
                'description' => 'Juicy grilled chicken with spicy sauce, lettuce, and tomatoes',
                'price' => 12.99,
                'image' => null,
                'carbs' => '45g',
                'grams' => '350g',
                'fats' => '18g',
                'protein' => '32g',
                'is_popular' => true
            ],
            [
                'category_id' => 1,
                'name' => 'Classic Beef Burger',
                'description' => 'Premium beef patty with cheese, pickles, and special sauce',
                'price' => 14.99,
                'image' => null,
                'carbs' => '42g',
                'grams' => '380g',
                'fats' => '22g',
                'protein' => '35g',
                'is_popular' => true
            ],
            [
                'category_id' => 2,
                'name' => 'Margherita Pizza',
                'description' => 'Fresh mozzarella, tomato sauce, and basil',
                'price' => 16.99,
                'image' => null,
                'carbs' => '55g',
                'grams' => '450g',
                'fats' => '15g',
                'protein' => '28g',
                'is_popular' => true
            ],
            [
                'category_id' => 2,
                'name' => 'Pepperoni Pizza',
                'description' => 'Classic pepperoni with mozzarella and tomato sauce',
                'price' => 18.99,
                'image' => null,
                'carbs' => '58g',
                'grams' => '480g',
                'fats' => '20g',
                'protein' => '30g',
                'is_popular' => false
            ],
            [
                'category_id' => 3,
                'name' => 'Creamy Alfredo Pasta',
                'description' => 'Fettuccine in rich creamy alfredo sauce',
                'price' => 13.99,
                'image' => null,
                'carbs' => '62g',
                'grams' => '400g',
                'fats' => '25g',
                'protein' => '22g',
                'is_popular' => false
            ],
            [
                'category_id' => 4,
                'name' => 'Chocolate Lava Cake',
                'description' => 'Warm chocolate cake with molten center',
                'price' => 7.99,
                'image' => null,
                'carbs' => '48g',
                'grams' => '180g',
                'fats' => '18g',
                'protein' => '6g',
                'is_popular' => true
            ],
            [
                'category_id' => 5,
                'name' => 'Fresh Orange Juice',
                'description' => 'Freshly squeezed orange juice',
                'price' => 4.99,
                'image' => null,
                'carbs' => '26g',
                'grams' => '300ml',
                'fats' => '0g',
                'protein' => '2g',
                'is_popular' => false
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create Branches
        $branches = [
            [
                'name' => 'Downtown Branch',
                'address' => '123 Main Street, Downtown, City 12345',
                'image' => null
            ],
            [
                'name' => 'Mall Location',
                'address' => '456 Shopping Mall, Level 2, City 67890',
                'image' => null
            ],
        ];

        foreach ($branches as $branchData) {
            $branch = Branch::create($branchData);

            // Create tables for each branch
            for ($i = 1; $i <= 10; $i++) {
                Table::create([
                    'branch_id' => $branch->id,
                    'table_number' => 'T' . $i,
                    'capacity' => rand(2, 6),
                    'type' => $i <= 2 ? 'VIP' : ($i <= 8 ? 'Regular' : 'Outdoor')
                ]);
            }
        }
    }
}
