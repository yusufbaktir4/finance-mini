<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Models\{Invoice, Payment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller {
    public function index(){
        $list = Invoice::with('payments')->orderBy('invoice_date')->get();
        $data = $list->map(function($i){
            $paid = (float)$i->payments->sum('amount_paid');
            $grand = $i->grand_total;
            $status = $i->status;
            if($paid >= $grand) $status = 'paid';
            elseif($paid > 0) $status = 'partial';
            else $status = 'open';
            if($status !== $i->status){ $i->status = $status; $i->save(); }
            return [
                'id'=>$i->id,
                'invoice_no'=>$i->invoice_no,
                'invoice_date'=>$i->invoice_date->format('Y-m-d'),
                'customer'=>$i->customer,
                'amount'=>$i->amount,
                'tax_amount'=>$i->tax_amount,
                'grand_total'=>$grand,
                'paid'=>$paid,
                'status'=>$status
            ];
        });
        return response()->json($data);
    }
    public function store(StoreInvoiceRequest $req){
        $inv = Invoice::create($req->validated());
        return response()->json($inv,201);
    }
    public function show(Invoice $invoice){ 
        return response()->json($invoice->load('payments')); 
    }
    public function update(StoreInvoiceRequest $req, Invoice $invoice){
        $invoice->update($req->validated());
        return response()->json($invoice);
    }
    public function destroy(Invoice $invoice){
        $invoice->delete();
        return response()->json(['message'=>'deleted']);
    }
    public function payment($id, Request $request) {
        // dd($request->all());
        $request->validate([
            'payment_ref'  => 'required|string',
            'paid_at'      => 'required|date',
            'amount_paid'  => 'required|numeric|min:0',
            'method'       => 'required|string',
        ]);

        return DB::transaction(function () use ($request, $id) {
            $payment = Payment::create([
                'invoice_id'  => $id,
                'payment_ref' => $request->payment_ref,
                'paid_at'     => $request->paid_at,
                'amount_paid' => $request->amount_paid,
                'method'      => $request->method,
            ]);

            $invoice = Invoice::with('payments')->findOrFail($id);
            $totalPaid = $invoice->payments->sum('amount_paid');

            if ($totalPaid >= $invoice->total) {
                $invoice->status = 'paid';
            } elseif ($totalPaid > 0) {
                $invoice->status = 'partial';
            } else {
                $invoice->status = 'open';
            }

            $invoice->save();

            return response()->json([
                'message' => 'Payment recorded successfully',
                'payment' => $payment,
                'invoice' => $invoice,
            ]);
        });
    }
}
