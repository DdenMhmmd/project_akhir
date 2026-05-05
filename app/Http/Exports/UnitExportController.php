<?php

namespace App\Http\Controllers;

use App\Exports\UnitsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class UnitsController extends Controller
{
    public function export()
    {
        return Excel::download(new UnitsExport, 'units.xlsx');
    }
}
