<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'invoice_id' => 'required|exists:invoices,id',
            'payment_ref' => 'nullable|max:30|unique:payments,payment_ref,' . ($this->route('payment') ?? 'NULL'),
            'paid_at' => 'required|date',
            'amount_paid' => 'required|numeric|min:0',
            'method' => 'nullable|max:50',
        ];
    }
}
