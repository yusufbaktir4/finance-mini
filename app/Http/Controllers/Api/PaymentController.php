<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\{Payment};
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller {
    public function index(){
        $list = Payment::with('invoice')->orderBy('paid_at')->get();
        $data = $list->map(function($p){
            return [
                'id'=>$p->id,
                'payment_ref'=>$p->payment_ref,
                'paid_at'=>$p->paid_at->format('Y-m-d'),
                'amount_paid'=>$p->amount_paid,
                'method'=>$p->method,
                'invoice_no'=>$p->invoice?->invoice_no,
                'invoice_id'=>$p->invoice_id,
            ];
        });
        return response()->json($data);
    }

    public function show(Payment $payment){ return response()->json($payment->load('invoice')); }

    public function destroy(Payment $payment){
        return DB::transaction(function () use ($payment) {
            $invoice = $payment->invoice;
            $payment->delete();
            $totalPaid = $invoice->payments()->sum('amount_paid');

            if ($totalPaid == 0) {
                $invoice->status = 'open';
            } elseif ($totalPaid < $invoice->total_amount) {
                $invoice->status = 'partial';
            } else {
                $invoice->status = 'paid';
            }

            $invoice->save();

            return response()->json(['message'=>'deleted']); 
        });
    }
}
