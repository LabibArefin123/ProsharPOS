<?php

namespace Database\Seeders;

use App\Models\ProductExpiry;
use App\Models\Storage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductExpirySeeder extends Seeder
{
    public function run(): void
    {
        $storages = Storage::where('stock_quantity', '>', 0)
            ->orderBy('id')
            ->skip(2)
            ->take(3)
            ->get();

        if ($storages->isEmpty()) {
            $storages = Storage::where('stock_quantity', '>', 0)
                ->orderBy('id')
                ->take(3)
                ->get();
        }

        if ($storages->isEmpty()) {
            throw new RuntimeException(
                'Storage records not found. Run StorageSeeder first.'
            );
        }

        $records = [
            [
                'description' => 'Product identified as expired during stock review.',
                'solution' => 'Remove from available inventory.',
                'note' => 'Sample expired product record.',
            ],
            [
                'description' => 'Product has exceeded its usable shelf period.',
                'solution' => 'Keep separated from saleable stock.',
                'note' => 'Sample expiry inspection record.',
            ],
            [
                'description' => 'Expired product discovered during warehouse inspection.',
                'solution' => 'Prepare product for disposal.',
                'note' => 'Sample warehouse expiry record.',
            ],
        ];

        DB::transaction(function () use ($storages, $records) {
            foreach ($records as $index => $data) {
                $storage = $storages->get($index % $storages->count());

                ProductExpiry::updateOrCreate(
                    [
                        'storage_id' => $storage->id,
                        'expiry_description' => $data['description'],
                    ],
                    [
                        'product_id' => $storage->product_id,
                        'expired_qty' => 1,
                        'expiry_description' => $data['description'],
                        'expiry_image' => null,
                        'error_solution' => $data['solution'],
                        'expiry_note' => $data['note'],
                    ]
                );
            }
        });

        $this->command->info('Sample product expiry records seeded successfully.');
    }
}
