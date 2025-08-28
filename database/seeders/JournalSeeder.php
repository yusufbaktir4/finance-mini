<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Journal, JournalLine, ChartOfAccount};

class JournalSeeder extends Seeder {
    public function run(): void {
        $id = fn($code) => ChartOfAccount::where('code',$code)->first()->id;

        $j1 = Journal::create([
            'ref_no'=>'JV-2025-0001','posting_date'=>'2025-07-01','memo'=>'Opening accrual','status'=>'posted','created_by'=>null
        ]);
        JournalLine::create(['journal_id'=>$j1->id,'account_id'=>$id('5101'),'debit'=>100000,'credit'=>0]);
        JournalLine::create(['journal_id'=>$j1->id,'account_id'=>$id('6101'),'debit'=>0,'credit'=>100000]);

        $j2 = Journal::create([
            'ref_no'=>'JV-2025-0002','posting_date'=>'2025-07-15','memo'=>'Sales cash','status'=>'posted','created_by'=>null
        ]);
        JournalLine::create(['journal_id'=>$j2->id,'account_id'=>$id('1101'),'debit'=>2800000,'credit'=>0]);
        JournalLine::create(['journal_id'=>$j2->id,'account_id'=>$id('4101'),'debit'=>0,'credit'=>3000000]);
        JournalLine::create(['journal_id'=>$j2->id,'account_id'=>$id('1201'),'debit'=>200000,'credit'=>0]);

        $j3 = Journal::create([
            'ref_no'=>'JV-2025-0003','posting_date'=>'2025-07-20','memo'=>'Utilities expense','status'=>'posted','created_by'=>null
        ]);
        JournalLine::create(['journal_id'=>$j3->id,'account_id'=>$id('5101'),'debit'=>1200000,'credit'=>0]);
        JournalLine::create(['journal_id'=>$j3->id,'account_id'=>$id('1101'),'debit'=>0,'credit'=>1200000]);
    }
}
