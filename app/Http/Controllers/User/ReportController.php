<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserReport;
use App\Models\Unit;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function reportUnitForm()
    {
        $units = Unit::orderBy('nama')->get();
        return view('user.report.unit', compact('units'));
    }

    public function storeUnitReport(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'reason' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $ip = $request->ip();
        $existing = UserReport::where('ip_address', $ip)
            ->where('reportable_type', 'App\Models\Unit')
            ->where('reportable_id', $request->unit_id)
            ->where('created_at', '>=', now()->subDay())
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already reported this unit recently.');
        }

        UserReport::create([
            'user_id' => null,
            'reportable_type' => 'App\Models\Unit',
            'reportable_id' => $request->unit_id,
            'reason' => $request->reason,
            'description' => $request->description,
            'ip_address' => $ip,
            'status' => 'pending',
        ]);

        return redirect()->route('user.rating')->with('success', 'Thank you for reporting. Admin will review it.');
    }
}
