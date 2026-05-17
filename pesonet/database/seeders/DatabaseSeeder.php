<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\MaintenanceLog;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Bhong',
            'email' => 'admin@pisosys.com',
            'password' => Hash::make('password123'),
        ]);

        Unit::create([
            'terminal_number' => 'TN-001',
            'unit_label' => 'Unit 1',
            'activation_date' => Carbon::now()->subMonths(6),
            'status' => 'Active',
        ]);

        Unit::create([
            'terminal_number' => 'TN-002',
            'unit_label' => 'Unit 2',
            'activation_date' => Carbon::now()->subMonths(4),
            'status' => 'Under Maintenance',
        ]);

        Collection::create([
            'terminal_number' => 'TN-001',
            'collection_date' => Carbon::now()->subDay(),
            'amount_collected' => 500.00,
        ]);

        Collection::create([
            'terminal_number' => 'TN-001',
            'collection_date' => Carbon::now(),
            'amount_collected' => 450.00,
        ]);

        DB::table('maintenance_logs')->delete();

        MaintenanceLog::create([
            'log_id' => 'LOG-001',
            'terminal_number' => 'TN-001',
            'status' => 'Active',
            'notes' => 'Unit activated and tested.',
            'log_date' => Carbon::now()->subMonths(6),
        ]);

        MaintenanceLog::create([
            'log_id' => 'LOG-002',
            'terminal_number' => 'TN-002',
            'status' => 'Under Maintenance',
            'notes' => 'Keyboard malfunction under repair.',
            'log_date' => Carbon::now()->subDays(5),
        ]);
    }
};
