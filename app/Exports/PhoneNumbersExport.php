<?php

namespace App\Exports;

use App\Models\PhoneNumber;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PhoneNumbersExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return PhoneNumber::query()->latest()->get(['phone', 'created_at'])
            ->map(fn ($p) => [$p->phone, $p->created_at?->format('Y-m-d H:i')]);
    }

    public function headings(): array
    {
        return ['شماره موبایل', 'تاریخ ثبت'];
    }
}
