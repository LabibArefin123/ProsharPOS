<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = Supplier::query()
            ->orderBy('id')
            ->take(5)
            ->get();

        if ($suppliers->count() < 5) {
            throw new RuntimeException(
                'At least 5 suppliers are required. Run SupplierSeeder first.'
            );
        }

        $admin = User::where('username', 'admin')->first();

        if (!$admin) {
            throw new RuntimeException(
                'Admin user not found. Run UserSeeder first.'
            );
        }

        $productSkus = [
            'LAP-DELL-3530-I5',
            'LAP-HP-15S-I5',
            'LAP-LEN-SLIM3-I5',
            'LAP-ASUS-X1504-I5',
            'LAP-HP-PB450-G10',
            'LAP-DELL-3440-I5',
            'LAP-HP-250-G10-I3',
            'LAP-LEN-E14-G5',
            'LAP-LEN-V15-G4-I3',
            'LAP-ACER-A515-I5',
        ];

        $products = Product::whereIn('sku', $productSkus)
            ->get()
            ->keyBy('sku');

        if ($products->count() !== count($productSkus)) {
            throw new RuntimeException(
                'Some products are missing. Run ProductSeeder first.'
            );
        }

        $purchases = [
            [
                'reference_no' => 'PUR-2026-0001',
                'date' => '2026-06-10',
                'supplier_index' => 0,
                'note' => 'Initial laptop stock purchase.',
                'items' => [
                    ['sku' => 'LAP-DELL-3530-I5', 'quantity' => 5],
                    ['sku' => 'LAP-HP-15S-I5', 'quantity' => 4],
                ],
            ],
            [
                'reference_no' => 'PUR-2026-0002',
                'date' => '2026-07-15',
                'supplier_index' => 1,
                'note' => 'Monthly laptop stock replenishment.',
                'items' => [
                    ['sku' => 'LAP-LEN-SLIM3-I5', 'quantity' => 6],
                    ['sku' => 'LAP-ASUS-X1504-I5', 'quantity' => 3],
                ],
            ],
            [
                'reference_no' => 'PUR-2026-0003',
                'date' => '2026-08-20',
                'supplier_index' => 2,
                'note' => 'Business laptop inventory purchase.',
                'items' => [
                    ['sku' => 'LAP-HP-PB450-G10', 'quantity' => 3],
                    ['sku' => 'LAP-DELL-3440-I5', 'quantity' => 4],
                ],
            ],
            [
                'reference_no' => 'PUR-2026-0004',
                'date' => '2026-09-18',
                'supplier_index' => 3,
                'note' => 'Office laptop stock purchase.',
                'items' => [
                    ['sku' => 'LAP-HP-250-G10-I3', 'quantity' => 5],
                    ['sku' => 'LAP-LEN-E14-G5', 'quantity' => 2],
                ],
            ],
            [
                'reference_no' => 'PUR-2026-0005',
                'date' => '2026-10-22',
                'supplier_index' => 4,
                'note' => 'Additional laptop inventory purchase.',
                'items' => [
                    ['sku' => 'LAP-LEN-V15-G4-I3', 'quantity' => 4],
                    ['sku' => 'LAP-ACER-A515-I5', 'quantity' => 3],
                ],
            ],
        ];

        DB::transaction(function () use ($purchases, $suppliers, $products, $admin) {
            foreach ($purchases as $data) {
                $total = 0;
                $lines = [];

                foreach ($data['items'] as $item) {
                    $product = $products->get($item['sku']);

                    $unitPrice = (float) $product->purchase_price;
                    $subtotal = round($unitPrice * $item['quantity'], 2);

                    $total += $subtotal;

                    $lines[] = [
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                    ];
                }

                $purchase = Purchase::updateOrCreate(
                    ['reference_no' => $data['reference_no']],
                    [
                        'supplier_id' => $suppliers
                            ->values()
                            ->get($data['supplier_index'])->id,
                        'purchase_date' => $data['date'],
                        'total_amount' => round($total, 2),
                        'note' => $data['note'],
                        'status' => 'received',
                        'stock_synced' => false,
                    ]
                );

                $purchase->items()->delete();

                foreach ($lines as $line) {
                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $line['product_id'],
                        'quantity' => $line['quantity'],
                        'unit_price' => $line['unit_price'],
                        'subtotal' => $line['subtotal'],
                    ]);
                }
            }
        });

        $this->command->info('5 sample purchases seeded successfully.');
    }
}
