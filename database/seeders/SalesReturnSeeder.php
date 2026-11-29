<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SalesReturnSeeder extends Seeder
{
    public function run(): void
    {
        $cashier = User::where('username', 'cashier')->first();

        if (!$cashier) {
            throw new RuntimeException('Cashier user not found. Run UserSeeder first.');
        }

        $returns = [
            [
                'return_no' => 'SR-2026-0001',
                'invoice_no' => 'INV-2026-00001',
                'date' => '2026-07-05',
                'refund_method' => 'cash',
                'status' => 'approved',
                'note' => 'Customer returned one product due to a minor issue.',
            ],
            [
                'return_no' => 'SR-2026-0002',
                'invoice_no' => 'INV-2026-00004',
                'date' => '2026-08-05',
                'refund_method' => 'bkash',
                'status' => 'approved',
                'note' => 'Product returned after customer inspection.',
            ],
            [
                'return_no' => 'SR-2026-0003',
                'invoice_no' => 'INV-2026-00007',
                'date' => '2026-10-01',
                'refund_method' => 'bank',
                'status' => 'pending',
                'note' => 'Return request awaiting management confirmation.',
            ],
        ];

        DB::transaction(function () use ($returns, $cashier) {
            foreach ($returns as $index => $data) {
                $invoice = Invoice::with('invoiceItems')
                    ->where('invoice_id', $data['invoice_no'])
                    ->first();

                if (!$invoice) {
                    throw new RuntimeException(
                        "Invoice {$data['invoice_no']} not found. Run SalesSeeder first."
                    );
                }

                $invoiceItem = $invoice->invoiceItems->first();

                if (!$invoiceItem) {
                    throw new RuntimeException(
                        "Invoice items missing for {$data['invoice_no']}. Run SalesItemSeeder first."
                    );
                }

                $quantity = min(1, (int) $invoiceItem->quantity);
                $price = (float) $invoiceItem->price;
                $subTotal = round($price * $quantity, 2);

                $refundAmount = $data['status'] === 'approved'
                    ? $subTotal
                    : 0;

                $salesReturn = SalesReturn::updateOrCreate(
                    ['return_no' => $data['return_no']],
                    [
                        'invoice_id' => $invoice->id,
                        'customer_id' => $invoice->customer_id,
                        'branch_id' => $invoice->branch_id,
                        'return_date' => $data['date'],
                        'sub_total' => $subTotal,
                        'discount_type' => 'flat',
                        'discount_value' => 0,
                        'total_return_amount' => $subTotal,
                        'refund_method' => $data['refund_method'],
                        'refund_amount' => $refundAmount,
                        'status' => $data['status'],
                        'note' => $data['note'],
                        'created_by' => $cashier->id,
                    ]
                );

                $salesReturn->items()->delete();

                SalesReturnItem::create([
                    'sales_return_id' => $salesReturn->id,
                    'product_id' => $invoiceItem->product_id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subTotal,
                ]);
            }
        });

        $this->command->info('3 sample sales returns seeded successfully.');
    }
}
