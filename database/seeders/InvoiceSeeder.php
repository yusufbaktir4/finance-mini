<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Invoice;

class InvoiceSeeder extends Seeder {
    public function run(): void {
        Invoice::firstOrCreate(['invoice_no'=>'INV-2025-0005'], [
            'invoice_no'=>'INV-2025-0005','invoice_date'=>'2025-07-10','customer'=>'PT Maju Jaya',
            'amount'=>1800000,'tax_amount'=>198000,'status'=>'partial'
        ]);
        Invoice::firstOrCreate(['invoice_no'=>'INV-2025-0006'], [
            'invoice_no'=>'INV-2025-0006','invoice_date'=>'2025-07-18','customer'=>'CV Cemerlang',
            'amount'=>900000,'tax_amount'=>99000,'status'=>'open'
        ]);
        Invoice::firstOrCreate(['invoice_no'=>'INV-2025-0007'], [
            'invoice_no'=>'INV-2025-0007','invoice_date'=>'2025-07-25','customer'=>'PT Sejahtera',
            'amount'=>500000,'tax_amount'=>55000,'status'=>'paid'
        ]);
    }
}
