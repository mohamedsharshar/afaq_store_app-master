<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class CouponsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $coupons = [
            [
                'name' => 'WELCOME10',
                'max_users' => 1000,
                'users_used' => 0,
                'discount' => 10,
                'discount_type' => 'percentage',
                'code' => 'WELCOME10',
                'is_active' => 1,
                'user_ip' => null,
                'user_pc_info' => null,
                'user_added' => 1,
                'expiry_date' => $now->copy()->addMonths(6)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'FLAT25',
                'max_users' => 500,
                'users_used' => 0,
                'discount' => 25,
                'discount_type' => 'fixed',
                'code' => 'FLAT25',
                'is_active' => 1,
                'user_ip' => null,
                'user_pc_info' => null,
                'user_added' => 1,
                'expiry_date' => $now->copy()->addMonths(3)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'SUMMER50',
                'max_users' => 200,
                'users_used' => 0,
                'discount' => 50,
                'discount_type' => 'percentage',
                'code' => 'SUMMER50',
                'is_active' => 0,
                'user_ip' => null,
                'user_pc_info' => null,
                'user_added' => 1,
                'expiry_date' => $now->copy()->addMonth()->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($coupons as $data) {
            Coupon::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }
    }
}


