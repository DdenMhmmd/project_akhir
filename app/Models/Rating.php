<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    protected $table = 'ratings';

    protected $fillable = [
        'unit_id',
        'rating',
        'reviewer_name',
        'email',
        'comment',
        'is_anonymous',
        'service_aspects',
        'improvement_suggestion',
        'status',
        'admin_reply',
        'helpful',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'service_aspects' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke Unit
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    // Scope untuk rating yang sudah direspon
    public function scopeResponded($query)
    {
        return $query->where('status', 'Responded');
    }

    // Scope untuk rating pending
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    // Scope untuk rating yang diarsipkan
    public function scopeArchived($query)
    {
        return $query->where('status', 'Archived');
    }

    // Accessor untuk bintang rating (dalam bentuk array)
    public function getStarsAttribute()
    {
        $rating = $this->rating;
        $fullStars = floor($rating);
        $halfStar = ($rating - $fullStars) >= 0.5;
        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

        return [
            'full' => $fullStars,
            'half' => $halfStar,
            'empty' => $emptyStars,
        ];
    }

    // Accessor untuk menampilkan nama reviewer (jika anonymous)
    public function getDisplayNameAttribute()
    {
        if ($this->is_anonymous) {
            return 'Anonymous';
        }
        return $this->reviewer_name ?? 'Anonymous';
    }
}
