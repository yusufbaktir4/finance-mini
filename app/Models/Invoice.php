<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model {
    protected $fillable = ['invoice_no','invoice_date','customer','amount','tax_amount','status'];
    protected $casts = ['invoice_date'=>'date'];
    public function payments(){ return $this->hasMany(Payment::class); }
    public function getGrandTotalAttribute(){ return (float)$this->amount + (float)$this->tax_amount; }
}
