<?php
namespace App\Http\Controllers\Api;

use App\Exports\TrialBalanceExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TrialBalanceService;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller {
    public function trialBalance(Request $req, TrialBalanceService $svc){
        $data = $req->validate([
            'from'=>'required|date',
            'to'=>'required|date'
        ]);
        $rows = $svc->compute($data['from'],$data['to']);
        return response()->json($rows);
    }

    public function exportTrialBalance(Request $request, TrialBalanceService $svc){
        // $data = $req->validate([
        //     'from'=>'required|date',
        //     'to'=>'required|date'
        // ]);
        // $rows = $svc->compute($data['from'],$data['to']);
        // $csv = "Account Code,Account Name,Opening Balance,Debit,Credit,Closing Balance\n";
        // foreach($rows as $r){
        //     $csv .= sprintf("%s,"%s",%.2f,%.2f,%.2f,%.2f\n",
        //         $r['code'],$r['name'],$r['opening'],$r['debit'],$r['credit'],$r['closing']);
        // }
        // $filename = "trial_balance_{$data['from']}_to_{$data['to']}.csv";
        // return response($csv,200,[
        //     'Content-Type'=>'text/csv',
        //     'Content-Disposition'=>"attachment; filename=\"$filename\""
        // ]);

        return Excel::download(new TrialBalanceExport($svc, $request->from, $request->to), 'trial_balance.xlsx');
    }
}
