<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Shipment;
use App\Models\Order;
use App\Models\Vehicle;
use App\Models\MaintenanceLog;
use App\Models\Driver;
use App\Models\Warehouse;
use App\Models\Inventory;
use App\Models\RestockRequest;
use App\Models\Vendor;
use App\Models\Feedback;
use App\Models\Ticket;
use App\Models\Notification;
use App\Models\Quote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@transport.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Customer User
        User::create([
            'name' => 'Customer User',
            'email' => 'customer@transport.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
    }
}
