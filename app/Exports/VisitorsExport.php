<?php

namespace App\Exports;

use App\Models\Visitor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class VisitorsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Visitor::whereMonth('created_at', Carbon::now()->month)
                    ->select('name', 'email', 'phone_number', 'created_at')
                    ->get();
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'No. HP',
            'Tanggal',
        ];
    }
}
