<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChartOfAccountRequest;
use App\Models\ChartOfAccount;

class ChartOfAccountController extends Controller {
    public function index(){ 
        return response()->json(ChartOfAccount::orderBy('code')->get()); 
    }

    public function store(StoreChartOfAccountRequest $req){
        $coa = ChartOfAccount::create($req->validated());
        return response()->json($coa, 201);
    }

    public function show(ChartOfAccount $chart_of_account){ 
        return response()->json($chart_of_account); 
    }

    public function update(StoreChartOfAccountRequest $req, ChartOfAccount $chart_of_account){
        $chart_of_account->update($req->validated());
        return response()->json($chart_of_account);
    }

    public function destroy(ChartOfAccount $chart_of_account){
        $chart_of_account->delete();
        return response()->json(['message'=>'deleted']);
    }
}
