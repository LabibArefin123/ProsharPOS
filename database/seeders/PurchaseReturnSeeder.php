<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PurchaseReturnSeeder extends Seeder
{
    public function run(): void
    {
        $returns = [
            [
                'reference_no' => 'PRET-2026-0001',
                'purchase_ref' => 'PUR-2026-0001',
                'date' => '2026-06-18',
                'note' => 'Returned units due to damaged packaging.',
                'items' => [
                    ['sku' => 'LAP-DELL-3530-I5', 'quantity' => 1],
                ],
            ],
            [
                'reference_no' => 'PRET-2026-0002',
                'purchase_ref' => 'PUR-2026-0003',
                'date' => '2026-08-25',
                'note' => 'Returned defective laptop unit.',
                'items' => [
                    ['sku' => 'LAP-HP-PB450-G10', 'quantity' => 1],
                ],
            ],
            [
                'reference_no' => 'PRET-2026-0003',
                'purchase_ref' => 'PUR-2026-0005',
                'date' => '2026-10-28',
                'note' => 'Returned product for supplier replacement.',
                'items' => [
                    ['sku' => 'LAP-ACER-A515-I5', 'quantity' => 1],
                ],
            ],
        ];

        DB::transaction(function () use ($returns) {
            foreach ($returns as $data) {
                $purchase = Purchase::with('items.product')
                    ->where('reference_no', $data['purchase_ref'])
                    ->first();

                if (!$purchase) {
                    throw new RuntimeException(
                        "Purchase {$data['purchase_ref']} not found. Run PurchaseSeeder first."
                    );
                }

                $returnLines = [];
                $total = 0;

                foreach ($data['items'] as $item) {
                    $purchaseItem = $purchase->items
                        ->first(fn($line) => $line->product?->sku === $item['sku']);

                    if (!$purchaseItem) {
                        throw new RuntimeException(
                            "Product {$item['sku']} was not found in purchase {$data['purchase_ref']}."
                        );
                    }

                    if ($item['quantity'] > $purchaseItem->quantity) {
                        throw new RuntimeException(
                            "Return quantity exceeds purchased quantity for {$item['sku']}."
                        );
                    }

                    $unitPrice = (float) $purchaseItem->unit_price;
                    $subtotal = round($unitPrice * $item['quantity'], 2);

                    $total += $subtotal;

                    $returnLines[] = [
                        'product_id' => $purchaseItem->product_id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                    ];
                }

                $purchaseReturn = PurchaseReturn::updateOrCreate(
                    ['reference_no' => $data['reference_no']],
                    [
                        'purchase_id' => $purchase->id,
                        'supplier_id' => $purchase->supplier_id,
                        'return_date' => $data['date'],
                        'note' => $data['note'],
                        'total_amount' => round($total, 2),
                    ]
                );

                $purchaseReturn->items()->delete();

                foreach ($returnLines as $line) {
                    PurchaseReturnItem::create([
                        'purchase_return_id' => $purchaseReturn->id,
                        'product_id' => $line['product_id'],
                        'quantity' => $line['quantity'],
                        'unit_price' => $line['unit_price'],
                        'subtotal' => $line['subtotal'],
                    ]);
                }
            }
        });

        $this->command->info('3 sample purchase returns seeded successfully.');
    }
}
