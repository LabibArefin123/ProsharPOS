<?php

namespace Database\Seeders;

use App\Models\ProductInspection;
use App\Models\Storage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductInspectionSeeder extends Seeder
{
    public function run(): void
    {
        $storages = Storage::orderBy('id')->take(10)->get();
        $users = User::orderBy('id')->get();

        if ($storages->isEmpty()) {
            throw new RuntimeException(
                'Storage records not found. Run StorageSeeder first.'
            );
        }

        if ($users->isEmpty()) {
            throw new RuntimeException(
                'No users found. Run UserSeeder first.'
            );
        }

        $types = ['purchase', 'routine', 'return'];
        $statuses = ['passed', 'partial', 'failed'];

        DB::transaction(function () use ($storages, $users, $types, $statuses) {
            for ($i = 1; $i <= 15; $i++) {
                $storage = $storages->get(($i - 1) % $storages->count());
                $user = $users->get(($i - 1) % $users->count());

                $status = $statuses[($i - 1) % count($statuses)];
                $checkedQuantity = 10 + ($i * 2);

                $defectiveQuantity = match ($status) {
                    'passed' => 0,
                    'partial' => 2,
                    'failed' => 5,
                };

                $date = Carbon::create(2026, 6, 1)
                    ->addDays($i * 7);

                $note = 'SEED-INSPECTION-' . str_pad(
                    $i,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                ProductInspection::updateOrCreate(
                    [
                        'storage_id' => $storage->id,
                        'notes' => $note,
                    ],
                    [
                        'user_id' => $user->id,
                        'inspection_type' => $types[($i - 1) % count($types)],
                        'status' => $status,
                        'checked_quantity' => $checkedQuantity,
                        'defective_quantity' => $defectiveQuantity,
                        'notes' => $note,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]
                );
            }
        });

        $this->command->info('15 product inspections seeded successfully.');
    }
}
