<?php
namespace app\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;
use App\Services\TrialBalanceService;
use Illuminate\Support\Collection;

class TrialBalanceExport implements FromCollection, WithHeadings, WithEvents
{
    protected $service;
    protected $from;
    protected $to;

    public function __construct(TrialBalanceService $service, $from, $to)
    {
        $this->service = $service;
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $data = collect($this->service->compute($this->from, $this->to));

        // Tambahkan total
        $totalOpening = $data->sum('opening');
        $totalDebit   = $data->sum('debit');
        $totalCredit  = $data->sum('credit');
        $totalClosing = $data->sum('closing');

        $data = $data->map(function($item){
            return [
                'code'    => $item['code'],
                'name'    => $item['name'],
                'opening' => (string)$item['opening'],
                'debit'   => (string)$item['debit'],
                'credit'  => (string)$item['credit'],
                'closing' => (string)$item['closing'],
            ];
        });

        $data->push([
            'code'    => 'TOTAL',
            'name'    => '',
            'opening' => (string)round($totalOpening,2),
            'debit'   => (string)round($totalDebit,2),
            'credit'  => (string)round($totalCredit,2),
            'closing' => (string)round($totalClosing,2),
        ]);

        return $data; // collection hanya data & total
    }

    public function headings(): array
    {
        return ['Code', 'Account Name', 'Opening', 'Debit', 'Credit', 'Closing'];
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function(BeforeSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->insertNewRowBefore(1, 2);
                $sheet->setCellValue('A1', 'Trial Balance');
                $sheet->setCellValue('A2', 'Periode: ' . $this->from . ' - ' . $this->to);
            },
        ];
    }
}
