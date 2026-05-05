<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RatingController extends Controller
{
    public function index()
    {
        $units = Unit::where('status', 'Open')->orderBy('nama')->get();
        return view('user.rating.index', compact('units'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unit_id' => 'required|exists:units,id',
            'rating' => 'required|numeric|min:0|max:4.5',
            'reviewer_name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'comment' => 'nullable|string|max:1000',
            'is_anonymous' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = [
            'unit_id' => $request->unit_id,
            'rating' => $request->rating,
            'reviewer_name' => $request->is_anonymous ? 'Anonymous' : ($request->reviewer_name ?? 'Anonymous'),
            'email' => $request->email,
            'comment' => $request->comment,
            'is_anonymous' => $request->is_anonymous ?? false,
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ];

        Rating::create($data);

        return redirect()->route('user.rating.thank-you')
            ->with('success', 'Terima kasih atas feedback Anda!');
    }

    public function thankYou()
    {
        return view('user.thx.index');
    }
}
