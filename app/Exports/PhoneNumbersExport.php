<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PhoneNumbersExport implements FromCollection , WithHeadings
{
    public function collection(): Collection
    {
        
        return DB::table('phone_numbers')
            ->select('phone', 'created_at')
            ->orderByDesc('created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'شماره موبایل',
            'تاریخ ثبت',
        ];
    }
}
