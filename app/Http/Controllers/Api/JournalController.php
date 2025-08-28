<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJournalRequest;
use App\Models\{Journal, JournalLine};
use Illuminate\Support\Facades\DB;

class JournalController extends Controller {
    public function index(){
        $list = Journal::withCount('lines')->orderBy('posting_date')->orderBy('id')->get();
        $data = $list->map(function($j){
            $sumDebit = $j->lines()->sum('debit');
            $sumCredit= $j->lines()->sum('credit');
            return [
                'id'=>$j->id,
                'posting_date'=>$j->posting_date->format('Y-m-d'),
                'ref_no'=>$j->ref_no,
                'memo'=>$j->memo,
                'debit'=>$sumDebit,
                'credit'=>$sumCredit,
                'status'=>$j->status,
            ];
        });
        return response()->json($data);
    }

    public function store(StoreJournalRequest $req){
        $data = $req->validated();
        return DB::transaction(function() use ($data){
            $lines = $data['lines']; unset($data['lines']);
            $j = Journal::create($data);
            foreach($lines as $ln){
                JournalLine::create([
                    'journal_id'=>$j->id,
                    'account_id'=>$ln['account_id'],
                    'dept_id'=>$ln['dept_id'] ?? null,
                    'debit'=>$ln['debit'] ?? 0,
                    'credit'=>$ln['credit'] ?? 0,
                ]);
            }
            return response()->json($j->load('lines'),201);
        });
    }

    public function show(Journal $journal){
        $journal->load(['lines.account']);
        return response()->json($journal);
    }

    public function update(StoreJournalRequest $req, Journal $journal){
        $data = $req->validated();
        return DB::transaction(function() use ($journal,$data){
            $lines = $data['lines']; unset($data['lines']);
            $journal->update($data);
            $journal->lines()->delete();
            foreach($lines as $ln){
                JournalLine::create([
                    'journal_id'=>$journal->id,
                    'account_id'=>$ln['account_id'],
                    'dept_id'=>$ln['dept_id'] ?? null,
                    'debit'=>$ln['debit'] ?? 0,
                    'credit'=>$ln['credit'] ?? 0,
                ]);
            }
            return response()->json($journal->load('lines'));
        });
    }

    public function destroy(Journal $journal){
        $journal->delete();
        return response()->json(['message'=>'deleted']);
    }
}
