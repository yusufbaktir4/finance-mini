<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreJournalRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $obj = $this->route('journal');
        $id = $obj->id ?? '';
        return [
            'ref_no' => 'required|max:20|unique:journals,ref_no,' . $id,
            'posting_date' => 'required|date',
            'memo' => 'nullable|max:255',
            'status' => 'required|in:posted',
            'lines' => 'required|array|min:1',
            'lines.*.account_id' => 'required|exists:chart_of_accounts,id',
            'lines.*.debit' => 'numeric|min:0',
            'lines.*.credit' => 'numeric|min:0',
        ];
    }
}
