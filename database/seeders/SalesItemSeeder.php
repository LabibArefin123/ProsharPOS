<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalesItemSeeder extends Seeder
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
            $this->command->warn('No seeded sales found. Run SalesSeeder first.');
            return;
        }

        DB::transaction(function () use ($invoices) {
            foreach ($invoices as $invoice) {
                $items = $invoice->items ?? [];

                $invoice->invoiceItems()->delete();

                foreach ($items as $item) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'discount' => $item['discount'] ?? 0,
                        'amount' => $item['amount'],
                    ]);
                }
            }
        });

        $this->command->info('Sales items seeded successfully.');
    }
}
