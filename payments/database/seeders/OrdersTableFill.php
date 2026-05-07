<?php

namespace Database\Seeders;

use App\Enums\Currency;
use App\Enums\OrderStatus;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrdersTableFill extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var User $user */
        $user = User::firstOrCreate([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $now = new Carbon();

        $orders = [];

        for ($i = 0; $i < 5; $i++) {
            $orders[] = [
                'user_id' => $user->id,
                'status' => OrderStatus::PENDING,
                'total_amount' => rand(100, 1000),
                'currency' => Currency::USD,
                'notes' => 'Test order ' . rand(1, 100),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('orders')->insert($orders);
    }
}
