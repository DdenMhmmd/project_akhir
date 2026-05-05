<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    public function index(Request $request)
    {
        $query = Rating::with('unit');

        // Filter berdasarkan unit
        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan rating range
        if ($request->filled('rating_filter')) {
            switch ($request->rating_filter) {
                case '5':
                    $query->where('rating', '>=', 4.5);
                    break;
                case '4':
                    $query->whereBetween('rating', [3.5, 4.49]);
                    break;
                case '3':
                    $query->whereBetween('rating', [2.5, 3.49]);
                    break;
                case '2':
                    $query->whereBetween('rating', [1.5, 2.49]);
                    break;
                case '1':
                    $query->where('rating', '<', 1.5);
                    break;
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reviewer_name', 'like', "%{$search}%")
                  ->orWhere('comment', 'like', "%{$search}%")
                  ->orWhereHas('unit', function($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%")
                         ->orWhere('kode', 'like', "%{$search}%");
                  });
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $feedbacks = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();

        // Statistik untuk card
        $totalRatings = Rating::count();
        $averageRating = Rating::avg('rating');
        $averageRating = $averageRating ? min($averageRating, 4.5) : 0;
        $pendingCount = Rating::where('status', 'Pending')->count();
        $respondedCount = Rating::where('status', 'Responded')->count();

        // Rating distribution
        $ratingDistribution = [
            '5_star' => Rating::where('rating', '>=', 4.5)->count(),
            '4_star' => Rating::whereBetween('rating', [3.5, 4.49])->count(),
            '3_star' => Rating::whereBetween('rating', [2.5, 3.49])->count(),
            '2_star' => Rating::whereBetween('rating', [1.5, 2.49])->count(),
            '1_star' => Rating::where('rating', '<', 1.5)->count(),
        ];

        // Top & lowest rated unit (berdasarkan rata-rata rating per unit)
        $topRated = Unit::withAvg('ratings', 'rating')
            ->having('ratings_avg_rating', '>', 0)
            ->orderByDesc('ratings_avg_rating')
            ->first();
        $lowestRated = Unit::withAvg('ratings', 'rating')
            ->having('ratings_avg_rating', '>', 0)
            ->orderBy('ratings_avg_rating')
            ->first();

        $stats = [
            'total_ratings' => $totalRatings,
            'average_rating' => number_format($averageRating, 1),
            'user_feedback' => $pendingCount,
            'top_rated_unit' => $topRated ? $topRated->nama : '-',
            'top_rated_value' => $topRated ? number_format($topRated->ratings_avg_rating, 1) : 0,
            'lowest_rated_unit' => $lowestRated ? $lowestRated->nama : '-',
            'lowest_rated_value' => $lowestRated ? number_format($lowestRated->ratings_avg_rating, 1) : 0,
        ];

        // Data untuk dropdown filter unit
        $units = Unit::select('id', 'nama', 'kode')->orderBy('nama')->get();

        return view('admin.rating.index', compact('feedbacks', 'stats', 'ratingDistribution', 'units'));
    }

    public function create()
    {
        $units = Unit::select('id', 'nama', 'kode')->orderBy('nama')->get();
        return view('admin.rating.create', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'rating' => 'required|numeric|min:0|max:5',
            'reviewer_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'comment' => 'nullable|string|max:1000',
            'is_anonymous' => 'nullable|boolean',
            'service_aspects' => 'nullable|array',
        ]);

        $validated['is_anonymous'] = $request->has('is_anonymous');
        $validated['status'] = 'Pending';
        $validated['service_aspects'] = json_encode($request->service_aspects ?? []);
        $validated['ip_address'] = $request->ip();
        $validated['user_agent'] = $request->userAgent();

        Rating::create($validated);

        return redirect()->route('admin.rating.index')->with('success', 'Feedback created successfully.');
    }

    public function show($id)
    {
        $feedback = Rating::with('unit')->findOrFail($id);
        return view('admin.rating.show', compact('feedback'));
    }

    public function edit($id)
    {
        $feedback = Rating::with('unit')->findOrFail($id);
        $units = Unit::select('id', 'nama', 'kode')->orderBy('nama')->get();
        return view('admin.rating.edit', compact('feedback', 'units'));
    }

    public function update(Request $request, $id)
    {
        $feedback = Rating::findOrFail($id);

        $validated = $request->validate([
            'rating' => 'required|numeric|min:0|max:5',
            'reviewer_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'comment' => 'nullable|string|max:1000',
            'is_anonymous' => 'nullable|boolean',
            'status' => 'required|in:Pending,Responded,Archived',
            'admin_reply' => 'nullable|string|max:1000',
        ]);

        $validated['is_anonymous'] = $request->has('is_anonymous');
        $feedback->update($validated);

        return redirect()->route('admin.rating.index')->with('success', 'Feedback updated successfully.');
    }

    public function destroy($id)
    {
        $feedback = Rating::findOrFail($id);
        $feedback->delete();

        return redirect()->route('admin.rating.index')->with('success', 'Feedback deleted successfully.');
    }

    public function reply(Request $request, $id)
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $feedback = Rating::findOrFail($id);
        $feedback->update([
            'admin_reply' => $request->reply,
            'status' => 'Responded'
        ]);

        return back()->with('success', 'Reply sent successfully.');
    }

    public function archive($id)
    {
        $feedback = Rating::findOrFail($id);
        $feedback->update(['status' => 'Archived']);
        return back()->with('success', 'Feedback archived successfully.');
    }

    public function restore($id)
    {
        $feedback = Rating::findOrFail($id);
        $feedback->update(['status' => 'Pending']);
        return back()->with('success', 'Feedback restored successfully.');
    }

    public function markHelpful($id)
    {
        $feedback = Rating::findOrFail($id);
        $feedback->increment('helpful');
        return response()->json(['success' => true]);
    }
}
