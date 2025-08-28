<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model {
    protected $fillable = ['invoice_id','payment_ref','paid_at','amount_paid','method'];
    protected $casts = ['paid_at'=>'date'];
    public function invoice(){ return $this->belongsTo(Invoice::class); }
}
