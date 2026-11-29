<?php

namespace Database\Seeders;

use App\Models\ProductDamage;
use App\Models\Storage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductDamageSeeder extends Seeder
{
    public function run(): void
    {
        $storages = Storage::where('stock_quantity', '>', 0)
            ->orderBy('id')
            ->take(3)
            ->get();

        if ($storages->isEmpty()) {
            throw new RuntimeException(
                'Storage records not found. Run StorageSeeder first.'
            );
        }

        $records = [
            [
                'description' => 'Minor physical damage on product packaging.',
                'solution' => 'Product separated for quality review.',
                'note' => 'Sample damaged inventory record.',
            ],
            [
                'description' => 'Product casing has visible scratches.',
                'solution' => 'Sent for technical assessment.',
                'note' => 'Sample damage inspection record.',
            ],
            [
                'description' => 'Product accessory found damaged during inspection.',
                'solution' => 'Accessory replacement required.',
                'note' => 'Sample accessory damage record.',
            ],
        ];

        DB::transaction(function () use ($storages, $records) {
            foreach ($records as $index => $data) {
                $storage = $storages->get($index % $storages->count());

                ProductDamage::updateOrCreate(
                    [
                        'storage_id' => $storage->id,
                        'damage_description' => $data['description'],
                    ],
                    [
                        'product_id' => $storage->product_id,
                        'damage_qty' => 1,
                        'damage_description' => $data['description'],
                        'damage_image' => null,
                        'damage_solution' => $data['solution'],
                        'damage_note' => $data['note'],
                    ]
                );
            }
        });

        $this->command->info('Sample product damage records seeded successfully.');
    }
}
