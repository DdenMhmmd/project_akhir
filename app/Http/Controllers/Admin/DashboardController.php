<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\Type;
use App\Models\Rating;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\DashboardReportMail;

class DashboardController extends Controller
{
    public function index()
    {
        $typeCount = Type::count();
        $unitCount = Unit::count();
        $ratingCount = Rating::count();
        $reportCount = Report::count();
        $averageRating = Rating::avg('rating') ?? 0;
        $recentRatings = Rating::with('unit')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'typeCount', 'unitCount', 'ratingCount', 'reportCount', 'averageRating', 'recentRatings'
        ));
    }

    public function sendEmailReport(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'nullable|string',
        ]);

        $data = [
            'total_units' => Unit::count(),
            'total_types' => Type::count(),
            'total_ratings' => Rating::count(),
            'average_rating' => Rating::avg('rating') ?? 0,
            'recent_ratings' => Rating::with('unit')->latest()->take(5)->get(),
            'user_message' => $request->message,
        ];

        Mail::to($request->email)->send(new DashboardReportMail($data, $request->subject));

        if (Mail::failures()) {
            return redirect()->back()->with('error', 'Failed to send email. Please check mail configuration.');
        }

        return redirect()->back()->with('success', 'Dashboard report sent successfully to ' . $request->email);
    }
}
