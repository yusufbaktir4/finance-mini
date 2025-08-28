<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ClosingPeriod extends Model {
    protected $fillable = ['period','is_locked','locked_by','locked_at'];
    protected $casts = ['is_locked'=>'boolean','locked_at'=>'datetime'];
}
