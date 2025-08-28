<?php
namespace App\Services;
use App\Models\{ChartOfAccount, JournalLine};

class TrialBalanceService {
    public function compute(string $from, string $to): array {
        $accounts = ChartOfAccount::orderBy('code')->get();
        $rows = [];
        foreach($accounts as $acc){
            $openingLines = JournalLine::whereHas('journal', function($q) use ($from){
                    $q->where('posting_date','<',$from);
                })->where('account_id',$acc->id)->get(['debit','credit']);
            $periodLines = JournalLine::whereHas('journal', function($q) use ($from,$to){
                    $q->whereBetween('posting_date', [$from,$to]);
                })->where('account_id',$acc->id)->get(['debit','credit']);

            $openDebit = (float)$openingLines->sum('debit');
            $openCredit= (float)$openingLines->sum('credit');
            $openingRaw = ($acc->normal_balance === 'DR')
                ? ($openDebit + $openCredit)
                : ($openDebit - $openCredit);
            $opening = $acc->normal_balance === 'DR' ? $openingRaw : -$openingRaw;
            if($opening == -0) $opening *= -1;

            $debit = (float)$periodLines->sum('debit');
            $credit= (float)$periodLines->sum('credit');

            $movement = $debit - $credit;
            $closingRaw = ($acc->normal_balance === 'DR')
                ? ($opening + $movement)
                : ($opening - $movement);
            $closing = $closingRaw;

            $rows[] = [
                'code'=>$acc->code,
                'name'=>$acc->name,
                'opening'=>round($opening,2),
                'debit'=>round($debit,2),
                'credit'=>round($credit,2),
                'closing'=>round($closing,2),
            ];
        }
        return $rows;
    }
}
