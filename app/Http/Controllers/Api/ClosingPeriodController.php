<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{ClosingPeriod};
use Illuminate\Http\Request;

class ClosingPeriodController extends Controller {
    public function index(){ return response()->json(ClosingPeriod::orderBy('period','desc')->get()); }
    public function store(Request $req){
        $data = $req->validate([
            'period'=>'required|date_format:Y-m',
            'is_locked'=>'boolean',
        ]);
        $cp = ClosingPeriod::create($data);
        return response()->json($cp,201);
    }
    public function update(Request $req, ClosingPeriod $closing_period){
        $data = $req->validate([
            'is_locked'=>'boolean',
        ]);
        $closing_period->update($data);
        return response()->json($closing_period);
    }
    public function destroy(ClosingPeriod $closing_period){
        $closing_period->delete();
        return response()->json(['message'=>'deleted']);
    }
}
