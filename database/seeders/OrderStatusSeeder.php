<?php

namespace Database\Seeders;

use App\Enums\OrderStatusEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (OrderStatusEnum::cases() as $case) {
            DB::table('order_statuses')->upsert(
                [
                    'id' => $case->value,
                    'name' => $case->name,
                ],
                ['id'],
                ['name']
            );
        }
    }
}
