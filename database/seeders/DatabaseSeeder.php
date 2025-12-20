<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\DB;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        DB::table('mst_item_statuses')->insert([
            ['item_status_id' => 1, 'status_name' => 'Available'],
            ['item_status_id' => 2, 'status_name' => 'Loaned'],
            ['item_status_id' => 3, 'status_name' => 'Repair'],
            ['item_status_id' => 4, 'status_name' => 'Missing'],
        ]);
    }
}
