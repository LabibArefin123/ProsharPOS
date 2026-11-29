<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $invoices = Invoice::whereIn('invoice_id', [
            'INV-2026-00001',
            'INV-2026-00002',
            'INV-2026-00003',
            'INV-2026-00004',
            'INV-2026-00005',
            'INV-2026-00006',
            'INV-2026-00007',
            'INV-2026-00008',
            'INV-2026-00009',
            'INV-2026-00010',
        ])->get();

        if ($invoices->isEmpty()) {
            $this->command->warn('No seeded invoices found. Run SalesSeeder first.');
            return;
        }

        $methods = [
            'cash',
            'bkash',
            'nagad',
            'bank',
            'transfer',
        ];

        DB::transaction(function () use ($invoices, $methods) {
            foreach ($invoices as $index => $invoice) {
                $paidAmount = (float) $invoice->paid_amount;

                if ($paidAmount <= 0) {
                    continue;
                }

                $totalAmount = (float) $invoice->total;
                $dueAmount = max(0, round($totalAmount - $paidAmount, 2));

                $paymentNumber = 'PAY-' . $invoice->invoice_id;

                Payment::updateOrCreate(
                    ['payment_id' => $paymentNumber],
                    [
                        'payment_name' => 'Payment for ' . $invoice->invoice_id,
                        'invoice_id' => $invoice->id,
                        'paid_amount' => $paidAmount,
                        'due_amount' => $dueAmount,

                        // USD equivalent using the same 120 BDT rate
                        // used by the existing InvoiceSeeder.
                        'dollar_amount' => round($paidAmount / 120, 2),
                        'due_amount_in_dollar' => round($paidAmount / 120, 2),

                        'paid_by' => $invoice->paid_by,
                        'payment_type' => 'invoice',
                        'payment_method' => $methods[$index % count($methods)],
                        'transaction_id' => 'TXN-' . str_pad(
                            $index + 1,
                            6,
                            '0',
                            STR_PAD_LEFT
                        ),
                        'note' => 'Sample payment against invoice ' . $invoice->invoice_id,
                    ]
                );
            }
        });

        $this->command->info('Sample invoice payments seeded successfully.');
    }
}
