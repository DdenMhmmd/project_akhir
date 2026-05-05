@extends('layouts.app')

@section('title', 'Create New Feedback')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid px-4 py-5">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('ratings.index') }}" class="text-decoration-none text-muted">Ratings</a></li>
                        <li class="breadcrumb-item active text-dark" aria-current="page">Create New Feedback</li>
                    </ol>
                </nav>
                <h1 class="display-6 fw-semibold mt-2 mb-1 text-dark">Create New Feedback</h1>
                <p class="text-muted mb-0 small">Add new rating and feedback for a unit</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="{{ route('ratings.index') }}" class="btn btn-outline-secondary border-0 bg-light text-dark px-4 py-2 rounded-3">
                    <i class="fas fa-arrow-left me-2"></i>Back to List
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card border-0 rounded-4 shadow-hover transition-all">
            <div class="card-body p-4 p-xl-5">
                <form action="{{ route('ratings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <!-- Left Column -->
                        <div class="col-lg-8">
                            <!-- Unit Selection -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Select Unit <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg rounded-3 @error('unit_id') is-invalid @enderror" name="unit_id" required>
                                    <option value="" selected disabled>Choose a unit...</option>
                                    <option value="1">Fakultas Seni (U001)</option>
                                    <option value="2">Dewan Perwakilan Mahasiswa (U002)</option>
                                    <option value="3">Lapangan Kampus (U003)</option>
                                    <option value="4">Fakultas Psikologi (U004)</option>
                                    <option value="5">Fakultas Teknik (U005)</option>
                                </select>
                                @error('unit_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Reviewer Info -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Reviewer Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control rounded-3 @error('reviewer_name') is-invalid @enderror"
                                           name="reviewer_name" value="{{ old('reviewer_name') }}" placeholder="e.g., John Doe">
                                    @error('reviewer_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control rounded-3 @error('email') is-invalid @enderror"
                                           name="email" value="{{ old('email') }}" placeholder="reviewer@example.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">NIM (optional)</label>
                                    <input type="text" class="form-control rounded-3" name="nim" value="{{ old('nim') }}" placeholder="e.g., 2024-01-001">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Department</label>
                                    <input type="text" class="form-control rounded-3" name="department" value="{{ old('department') }}" placeholder="e.g., Teknik Informatika">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="is_anonymous" id="isAnonymous" value="1">
                                        <label class="form-check-label" for="isAnonymous">
                                            Post as Anonymous
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Overall Rating -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Overall Rating <span class="text-danger">*</span></label>
                                <div class="rating-stars mb-2">
                                    <div class="d-flex gap-2">
                                        <div class="rating-star" data-value="1">
                                            <i class="far fa-star fa-2x text-warning"></i>
                                        </div>
                                        <div class="rating-star" data-value="2">
                                            <i class="far fa-star fa-2x text-warning"></i>
                                        </div>
                                        <div class="rating-star" data-value="3">
                                            <i class="far fa-star fa-2x text-warning"></i>
                                        </div>
                                        <div class="rating-star" data-value="4">
                                            <i class="far fa-star fa-2x text-warning"></i>
                                        </div>
                                        <div class="rating-star" data-value="5">
                                            <i class="far fa-star fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="rating" id="ratingValue" value="{{ old('rating', 0) }}">
                                @error('rating')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Feedback Comment -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Feedback Comment <span class="text-danger">*</span></label>
                                <textarea class="form-control rounded-3 @error('comment') is-invalid @enderror"
                                          name="comment" rows="5" placeholder="Write your feedback here...">{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-muted small">Max 1000 characters</div>
                            </div>

                            <!-- Attachments -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Attachments (optional)</label>
                                <input type="file" class="form-control rounded-3" name="attachments[]" multiple accept="image/*,.pdf">
                                <div class="form-text text-muted small">Allowed: images, PDF (max 5MB per file)</div>
                            </div>
                        </div>

                        <!-- Right Column - Additional Details -->
                        <div class="col-lg-4">
                            <div class="bg-light rounded-4 p-4">
                                <h6 class="fw-semibold mb-3">Rating Breakdown</h6>

                                <!-- Facility Rating -->
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Facility</label>
                                    <div class="rating-stars-small d-flex gap-1">
                                        <span class="star" data-aspect="facility" data-value="1"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="facility" data-value="2"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="facility" data-value="3"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="facility" data-value="4"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="facility" data-value="5"><i class="far fa-star"></i></span>
                                    </div>
                                    <input type="hidden" name="facility_rating" id="facilityRating" value="0">
                                </div>

                                <!-- Service Rating -->
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Service</label>
                                    <div class="rating-stars-small d-flex gap-1">
                                        <span class="star" data-aspect="service" data-value="1"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="service" data-value="2"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="service" data-value="3"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="service" data-value="4"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="service" data-value="5"><i class="far fa-star"></i></span>
                                    </div>
                                    <input type="hidden" name="service_rating" id="serviceRating" value="0">
                                </div>

                                <!-- Cleanliness Rating -->
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Cleanliness</label>
                                    <div class="rating-stars-small d-flex gap-1">
                                        <span class="star" data-aspect="cleanliness" data-value="1"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="cleanliness" data-value="2"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="cleanliness" data-value="3"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="cleanliness" data-value="4"><i class="far fa-star"></i></span>
                                        <span class="star" data-aspect="cleanliness" data-value="5"><i class="far fa-star"></i></span>
                                    </div>
                                    <input type="hidden" name="cleanliness_rating" id="cleanlinessRating" value="0">
                                </div>
                            </div>

                            <!-- Quick Tips -->
                            <div class="bg-primary bg-opacity-10 rounded-4 p-4 mt-4">
                                <h6 class="fw-semibold mb-2"><i class="fas fa-lightbulb text-primary me-2"></i>Quick Tips</h6>
                                <ul class="small text-muted ps-3 mb-0">
                                    <li>Be specific and constructive</li>
                                    <li>Mention both positives and areas for improvement</li>
                                    <li>Include photos if relevant</li>
                                    <li>Your feedback helps improve campus facilities</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex gap-3 justify-content-end mt-5 pt-3 border-top">
                        <a href="{{ route('ratings.index') }}" class="btn btn-outline-secondary rounded-3 px-5 py-2">Cancel</a>
                        <button type="submit" class="btn btn-primary rounded-3 px-5 py-2">
                            <i class="fas fa-save me-2"></i>Save Feedback
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .rating-star, .star {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .rating-star:hover, .star:hover {
        transform: scale(1.1);
    }
    .rating-star.active i, .star.active i {
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
    }
    .shadow-hover {
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }
    .shadow-hover:hover {
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.05) !important;
        transform: translateY(-2px);
    }
    .transition-all {
        transition: all 0.2s ease;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Overall Rating Stars
        const stars = document.querySelectorAll('.rating-star');
        const ratingInput = document.getElementById('ratingValue');

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const value = this.dataset.value;
                ratingInput.value = value;

                stars.forEach((s, index) => {
                    const icon = s.querySelector('i');
                    if (index < value) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                });
            });

            star.addEventListener('mouseover', function() {
                const value = this.dataset.value;
                stars.forEach((s, index) => {
                    const icon = s.querySelector('i');
                    if (index < value) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    }
                });
            });

            star.addEventListener('mouseout', function() {
                const currentValue = ratingInput.value;
                stars.forEach((s, index) => {
                    const icon = s.querySelector('i');
                    if (index < currentValue) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                });
            });
        });

        // Aspect Ratings (Facility, Service, Cleanliness)
        const aspectStars = document.querySelectorAll('.star');
        aspectStars.forEach(star => {
            star.addEventListener('click', function() {
                const aspect = this.dataset.aspect;
                const value = this.dataset.value;
                const inputId = aspect + 'Rating';
                document.getElementById(inputId).value = value;

                const aspectGroup = document.querySelectorAll(`.star[data-aspect="${aspect}"]`);
                aspectGroup.forEach((s, index) => {
                    const icon = s.querySelector('i');
                    if (index < value) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                });
            });
        });
    });
</script>
@endpush
