@extends('layouts.admin.app')

@section('title', 'Edit Feedback')

@section('content')
<div class="rating-wrapper">
    <div class="rating-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="header-left">
                <h1 class="page-title">Edit Feedback</h1>
                <p class="page-subtitle">Update rating and feedback information</p>
            </div>
            <div class="header-right">
                <a href="{{ route('admin.rating.index') }}" class="btn-back">
                    <span class="material-icons">arrow_back</span>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <form method="POST" action="{{ route('admin.rating.update', $feedback->id) }}" class="rating-form">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="alert alert-danger">
                        <span class="material-icons">error</span>
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="form-grid">
                    <!-- Left Column -->
                    <div class="form-left">
                        <!-- Unit (readonly) -->
                        <div class="form-group">
                            <label class="form-label">Unit</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <span class="material-icons">apartment</span>
                                </span>
                                <input type="text" class="form-control" value="{{ $feedback->unit->nama ?? '-' }} ({{ $feedback->unit->kode ?? '-' }})" readonly disabled>
                                <input type="hidden" name="unit_id" value="{{ $feedback->unit_id }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Reviewer Name</label>
                                    <div class="input-wrapper">
                                        <span class="input-icon">
                                            <span class="material-icons">person</span>
                                        </span>
                                        <input type="text" name="reviewer_name" class="form-control" value="{{ old('reviewer_name', $feedback->reviewer_name) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <div class="input-wrapper">
                                        <span class="input-icon">
                                            <span class="material-icons">email</span>
                                        </span>
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $feedback->email) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Feedback Comment</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <span class="material-icons">comment</span>
                                </span>
                                <textarea name="comment" class="form-control" rows="4">{{ old('comment', $feedback->comment) }}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Admin Reply</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <span class="material-icons">reply</span>
                                </span>
                                <textarea name="admin_reply" class="form-control" rows="3">{{ old('admin_reply', $feedback->admin_reply) }}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_anonymous" id="isAnonymous" value="1" {{ $feedback->is_anonymous ? 'checked' : '' }}>
                                <label class="form-check-label" for="isAnonymous">
                                    Post as Anonymous
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="form-right">
                        <!-- Rating Stars (half-star support) -->
                        <div class="form-group">
                            <label class="form-label">Overall Rating <span class="text-danger">*</span></label>
                            <div class="rating-stars-edit" id="ratingStarsEdit">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="star-rating-edit far fa-star" data-value="{{ $i }}" style="font-size: 2rem; cursor: pointer; color: #d1d5db;"></i>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="ratingValue" value="{{ old('rating', $feedback->rating) }}">
                            <small class="form-text">Click left/right side of star to set half rating (max 5.0)</small>
                        </div>

                        <!-- Status -->
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <div class="status-options">
                                <label class="status-option">
                                    <input type="radio" name="status" value="Pending" {{ old('status', $feedback->status) == 'Pending' ? 'checked' : '' }}>
                                    <span class="status-indicator pending"></span>
                                    <span class="status-label">Pending</span>
                                </label>
                                <label class="status-option">
                                    <input type="radio" name="status" value="Responded" {{ old('status', $feedback->status) == 'Responded' ? 'checked' : '' }}>
                                    <span class="status-indicator responded"></span>
                                    <span class="status-label">Responded</span>
                                </label>
                                <label class="status-option">
                                    <input type="radio" name="status" value="Archived" {{ old('status', $feedback->status) == 'Archived' ? 'checked' : '' }}>
                                    <span class="status-indicator archived"></span>
                                    <span class="status-label">Archived</span>
                                </label>
                            </div>
                        </div>

                        <!-- Feedback Information Card -->
                        <div class="info-card">
                            <h6 class="info-title">Feedback Information</h6>
                            <div class="info-item">
                                <span class="info-label">Created:</span>
                                <span class="info-value">{{ $feedback->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Last Updated:</span>
                                <span class="info-value">{{ $feedback->updated_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Helpful Votes:</span>
                                <span class="info-value">{{ $feedback->helpful }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">IP Address:</span>
                                <span class="info-value">{{ $feedback->ip_address ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <span class="material-icons">update</span>
                        Update Feedback
                    </button>
                    <a href="{{ route('admin.rating.index') }}" class="btn-cancel">
                        <span class="material-icons">cancel</span>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* ===== STYLE SAMA PERSIS DENGAN EDIT TYPE UNIT ===== */
.rating-wrapper {
    padding: 24px;
    background: #f8fafc;
    min-height: 100vh;
}

.rating-container {
    max-width: 1000px;
    margin: 0 auto;
}

/* Header Section */
.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 20px;
}

.page-title {
    font-size: 1.8rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0 0 4px 0;
    letter-spacing: -0.02em;
}

.page-subtitle {
    color: #64748b;
    margin: 0;
    font-size: 0.95rem;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: white;
    color: #64748b;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-back:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #0f172a;
}

/* Form Card */
.form-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 32px;
}

.alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 10px;
    margin-bottom: 24px;
}

.alert-danger {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

.alert .material-icons {
    font-size: 20px;
    flex-shrink: 0;
}

.alert ul {
    padding-left: 20px;
    margin-top: 8px;
}

/* Form Grid */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
    margin-bottom: 32px;
}

.form-group {
    margin-bottom: 24px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-label {
    display: block;
    font-weight: 500;
    color: #0f172a;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.text-danger {
    color: #ef4444;
}

.input-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    display: flex;
    align-items: center;
}

.input-icon .material-icons {
    font-size: 18px;
}

.form-control {
    width: 100%;
    height: 44px;
    padding: 0 16px 0 44px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.95rem;
    color: #0f172a;
    background: white;
    transition: all 0.2s ease;
}

textarea.form-control {
    height: auto;
    padding: 12px 16px 12px 44px;
    resize: vertical;
    min-height: 100px;
}

.form-control:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1);
}

.form-check {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 0;
}

.form-check-input {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.form-check-label {
    color: #0f172a;
    cursor: pointer;
}

/* Status Options (Radio) */
.status-options {
    display: flex;
    gap: 20px;
    padding: 8px 0;
    flex-wrap: wrap;
}

.status-option {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.status-option input[type="radio"] {
    display: none;
}

.status-indicator {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid transparent;
    transition: all 0.2s ease;
}

.status-indicator.pending {
    background: #f59e0b;
}
.status-indicator.responded {
    background: #10b981;
}
.status-indicator.archived {
    background: #64748b;
}

.status-option input[type="radio"]:checked + .status-indicator {
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.3);
}

.status-label {
    color: #0f172a;
    font-size: 0.95rem;
}

/* Info Card */
.info-card {
    background: #f8fafc;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 24px;
    border: 1px solid #e2e8f0;
}

.info-title {
    font-weight: 600;
    font-size: 0.9rem;
    color: #0f172a;
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.info-item {
    display: flex;
    justify-content: space-between;
    font-size: 0.85rem;
    margin-bottom: 8px;
}

.info-item:last-child {
    margin-bottom: 0;
}

.info-label {
    color: #64748b;
}

.info-value {
    color: #0f172a;
    font-weight: 500;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 24px;
    border-top: 1px solid #e2e8f0;
}

.btn-submit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: #38bdf8;
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-submit:hover {
    background: #0284c7;
}

.btn-cancel {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: white;
    color: #64748b;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-cancel:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #0f172a;
}

.btn-submit .material-icons,
.btn-cancel .material-icons {
    font-size: 18px;
}

/* Star Rating */
.rating-stars-edit {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
}

.star-rating-edit {
    transition: color 0.2s;
}

.form-text {
    display: block;
    color: #94a3b8;
    font-size: 0.8rem;
    margin-top: 4px;
}

/* Responsive */
@media (max-width: 768px) {
    .rating-wrapper {
        padding: 16px;
    }
    .form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }
    .form-card {
        padding: 20px;
    }
    .form-actions {
        flex-direction: column;
    }
    .btn-submit, .btn-cancel {
        width: 100%;
        justify-content: center;
    }
    .status-options {
        flex-direction: column;
        gap: 12px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.star-rating-edit');
    const ratingInput = document.getElementById('ratingValue');
    let currentRating = parseFloat(ratingInput.value) || 0;

    function updateStars(rating) {
        stars.forEach((star, idx) => {
            const starValue = idx + 1;
            if (rating >= starValue) {
                star.classList.remove('far', 'fa-star-half-alt');
                star.classList.add('fas');
            } else if (rating >= starValue - 0.5 && rating < starValue) {
                star.classList.remove('far', 'fas');
                star.classList.add('fas', 'fa-star-half-alt');
            } else {
                star.classList.remove('fas', 'fa-star-half-alt');
                star.classList.add('far');
            }
        });
    }

    stars.forEach((star, idx) => {
        star.addEventListener('click', (e) => {
            const starNumber = idx + 1;
            const rect = star.getBoundingClientRect();
            const isHalf = (e.clientX - rect.left) < rect.width / 2;
            let newRating = starNumber;
            if (isHalf) newRating = starNumber - 0.5;
            if (newRating < 0) newRating = 0;
            if (newRating > 5) newRating = 5;
            currentRating = newRating;
            ratingInput.value = currentRating;
            updateStars(currentRating);
        });

        star.addEventListener('mouseenter', (e) => {
            const starNumber = idx + 1;
            const rect = star.getBoundingClientRect();
            const isHalf = (e.clientX - rect.left) < rect.width / 2;
            let hoverRating = starNumber;
            if (isHalf) hoverRating = starNumber - 0.5;
            stars.forEach((s, i) => {
                const sVal = i + 1;
                if (hoverRating >= sVal) {
                    s.classList.remove('far', 'fa-star-half-alt');
                    s.classList.add('fas');
                } else if (hoverRating >= sVal - 0.5 && hoverRating < sVal) {
                    s.classList.remove('far', 'fas');
                    s.classList.add('fas', 'fa-star-half-alt');
                } else {
                    s.classList.remove('fas', 'fa-star-half-alt');
                    s.classList.add('far');
                }
            });
        });
    });

    document.getElementById('ratingStarsEdit').addEventListener('mouseleave', () => {
        updateStars(currentRating);
    });

    updateStars(currentRating);
});
</script>
@endsection
