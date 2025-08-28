<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Payment, Invoice};

class PaymentSeeder extends Seeder {
    public function run(): void {
        $i5 = Invoice::where('invoice_no','INV-2025-0005')->first();
        $i7 = Invoice::where('invoice_no','INV-2025-0007')->first();

        Payment::firstOrCreate(['payment_ref'=>'PAY-2025-001'], [
            'invoice_id'=>$i5->id, 'payment_ref'=>'PAY-2025-001','paid_at'=>'2025-07-12',
            'amount_paid'=>1000000,'method'=>'Bank Transfer'
        ]);
        Payment::firstOrCreate(['payment_ref'=>'PAY-2025-002'], [
            'invoice_id'=>$i5->id, 'payment_ref'=>'PAY-2025-002','paid_at'=>'2025-07-22',
            'amount_paid'=>800000,'method'=>'Cash'
        ]);
        Payment::firstOrCreate(['payment_ref'=>'PAY-2025-003'], [
            'invoice_id'=>$i7->id, 'payment_ref'=>'PAY-2025-003','paid_at'=>'2025-07-28',
            'amount_paid'=>555000,'method'=>'Bank Transfer'
        ]);
    }
}
