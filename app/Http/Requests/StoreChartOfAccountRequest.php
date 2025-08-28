<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreChartOfAccountRequest extends FormRequest {
    public function authorize(): bool { return true; }
    
    public function rules(): array {
        $obj = $this->route('chart_of_account');
        $id = $obj->id ?? '';
        return [
            'code' => 'required|max:10|unique:chart_of_accounts,code,'.$id,
            'name' => 'required|max:100',
            'normal_balance' => 'required|in:DR,CR',
            'is_active' => 'required'
        ];
    }
}
