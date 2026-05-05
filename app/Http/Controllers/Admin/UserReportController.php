<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserReport;
use Illuminate\Http\Request;

class UserReportController extends Controller
{
    public function index(Request $request)
    {
        $query = UserReport::with('user', 'reportable')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'LIKE', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $userReports = $query->paginate(10);
        $stats = [
            'total' => UserReport::count(),
            'pending' => UserReport::where('status', 'pending')->count(),
            'replied' => UserReport::where('status', 'replied')->count(),
            'resolved' => UserReport::where('status', 'resolved')->count(),
        ];

        return view('admin.user-reports.index', compact('userReports', 'stats'));
    }

    public function storeReply(Request $request, $id)
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $report = UserReport::findOrFail($id);
        $report->admin_reply = $request->reply;
        $report->replied_at = now();
        $report->status = 'replied';
        $report->save();
        return redirect()->back()->with('success', 'Balasan berhasil dikirim.');
    }

    public function updateReply(Request $request, $id)
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $report = UserReport::findOrFail($id);
        $report->admin_reply = $request->reply;
        $report->replied_at = now();
        $report->save();
        return redirect()->back()->with('success', 'Balasan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $report = UserReport::findOrFail($id);
        $report->delete();
        return redirect()->back()->with('success', 'Laporan user berhasil dihapus.');
    }
}
