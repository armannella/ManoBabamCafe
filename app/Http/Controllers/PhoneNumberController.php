<?php

namespace App\Http\Controllers;

use App\Exports\PhoneNumbersExport;
use App\Models\PhoneNumber;
use Maatwebsite\Excel\Facades\Excel;

class PhoneNumberController extends Controller
{
    public function index()
    {
        return view('admin.phone-numbers', ['phones' => PhoneNumber::latest()->get()]);
    }

    public function export()
    {
        return Excel::download(new PhoneNumbersExport, 'phone-numbers.xlsx');
    }

    public function destroy(PhoneNumber $phone)
    {
        $phone->delete();

        return redirect()->route('admin.phone.index')->with('success', 'شماره با موفقیت حذف شد.');
    }
}
