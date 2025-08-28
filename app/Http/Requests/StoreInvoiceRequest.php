<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'invoice_no' => 'required|max:20|unique:invoices,invoice_no,' . ($this->route('invoice') ?? 'NULL'),
            'invoice_date' => 'required|date',
            'customer' => 'required|max:120',
            'amount' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:open,partial,paid',
        ];
    }
}
