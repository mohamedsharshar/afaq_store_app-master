<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\WeeklyDiscount;
use App\Models\WeeklyDiscountItems;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WeeklyDiscountSeeder extends Seeder
{
    public function run(): void
    {
     
        $products = Product::limit(10)->get();
        
      
        $weeklyDiscount = WeeklyDiscount::create([
            'title' => 'Summer Sale 2024',
            'start_date' => Carbon::now()->startOfWeek(),
            'end_date' => Carbon::now()->endOfWeek(),
            'status' => true,
        ]);

        foreach ($products as $product) {
            WeeklyDiscountItems::create([
                'weekly_discount_id' => $weeklyDiscount->id,
                'item_id' => $product->id,
                'type' => 1, 
                'discount' => rand(10, 30), 
            ]);
        }

        $moreProducts = Product::whereNotIn('id', $products->pluck('id'))->limit(5)->get();
        
        if ($moreProducts->isNotEmpty()) {
            $weeklyDiscount2 = WeeklyDiscount::create([
                'title' => 'Weekend Special',
                'start_date' => Carbon::now()->next(Carbon::FRIDAY),
                'end_date' => Carbon::now()->next(Carbon::SUNDAY)->endOfDay(),
                'status' => true,
            ]);

            foreach ($moreProducts as $product) {
                WeeklyDiscountItems::create([
                    'weekly_discount_id' => $weeklyDiscount2->id,
                    'item_id' => $product->id,
                    'type' => 1,
                    'discount' => rand(15, 40),
                ]);
            }
        }

        $this->command->info('Weekly discounts seeded successfully!');
    }
}
