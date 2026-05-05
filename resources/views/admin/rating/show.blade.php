@extends('layouts.admin.app')

@section('title', 'Feedback Detail')

@section('content')
<div class="rating-wrapper">
    <div class="rating-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="header-left">
                <h1 class="page-title">Feedback Detail</h1>
                <p class="page-subtitle">View complete rating and feedback information</p>
            </div>
            <div class="header-right">
                <a href="{{ route('admin.rating.index') }}" class="btn-back">
                    <span class="material-icons">arrow_back</span>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="form-card">
            <div class="form-grid">
                <!-- LEFT COLUMN: Main Information -->
                <div class="form-left">
                    <!-- Unit Information (readonly) -->
                    <div class="form-group">
                        <label class="form-label">Unit</label>
                        <div class="input-wrapper readonly">
                            <span class="input-icon">
                                <span class="material-icons">apartment</span>
                            </span>
                            <input type="text" class="form-control" value="{{ $feedback->unit->nama ?? '-' }} ({{ $feedback->unit->kode ?? '-' }})" readonly>
                        </div>
                    </div>

                    <!-- Reviewer Details -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Reviewer Name</label>
                                <div class="input-wrapper readonly">
                                    <span class="input-icon">
                                        <span class="material-icons">person</span>
                                    </span>
                                    <input type="text" class="form-control"
                                        value="{{ $feedback->is_anonymous ? 'Anonymous' : ($feedback->reviewer_name ?? '-') }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <div class="input-wrapper readonly">
                                    <span class="input-icon">
                                        <span class="material-icons">email</span>
                                    </span>
                                    <input type="text" class="form-control" value="{{ $feedback->email ?? '-' }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">NIM</label>
                                <div class="input-wrapper readonly">
                                    <span class="input-icon">
                                        <span class="material-icons">badge</span>
                                    </span>
                                    <input type="text" class="form-control" value="{{ $feedback->nim ?? '-' }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Department</label>
                                <div class="input-wrapper readonly">
                                    <span class="input-icon">
                                        <span class="material-icons">school</span>
                                    </span>
                                    <input type="text" class="form-control" value="{{ $feedback->department ?? '-' }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Comment -->
                    <div class="form-group">
                        <label class="form-label">Feedback Comment</label>
                        <div class="comment-box">
                            <span class="comment-icon material-icons">format_quote</span>
                            <p class="comment-text">{{ $feedback->comment ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Attachments (if any) -->
                    @if(isset($feedback->attachments) && !empty($feedback->attachments))
                    <div class="form-group">
                        <label class="form-label">Attachments</label>
                        <div class="attachments-list">
                            @php
                                $attachments = is_array($feedback->attachments) ? $feedback->attachments : json_decode($feedback->attachments, true);
                            @endphp
                            @if($attachments)
                                @foreach($attachments as $attachment)
                                <a href="{{ asset('storage/' . $attachment) }}" class="attachment-item" target="_blank">
                                    <span class="material-icons">attach_file</span>
                                    <span>{{ basename($attachment) }}</span>
                                </a>
                                @endforeach
                            @else
                                <span class="text-muted small">No attachments</span>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Rating Breakdowns (Facility, Service, Cleanliness) -->
                    @php
                        $hasBreakdown = isset($feedback->facility_rating) || isset($feedback->service_rating) || isset($feedback->cleanliness_rating);
                    @endphp
                    @if($hasBreakdown)
                    <div class="breakdown-section">
                        <label class="form-label">Rating Breakdown</label>
                        <div class="breakdown-grid">
                            @if(isset($feedback->facility_rating))
                            <div class="breakdown-item">
                                <span class="breakdown-label">Facility</span>
                                <div class="rating-stars-display">
                                    @php $br = (float)($feedback->facility_rating ?? 0); @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($br))
                                            <i class="fas fa-star"></i>
                                        @elseif($i == ceil($br) && ($br - floor($br)) >= 0.25)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                    <span class="breakdown-value">{{ number_format($br, 1) }}</span>
                                </div>
                            </div>
                            @endif
                            @if(isset($feedback->service_rating))
                            <div class="breakdown-item">
                                <span class="breakdown-label">Service</span>
                                <div class="rating-stars-display">
                                    @php $br = (float)($feedback->service_rating ?? 0); @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($br))
                                            <i class="fas fa-star"></i>
                                        @elseif($i == ceil($br) && ($br - floor($br)) >= 0.25)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                    <span class="breakdown-value">{{ number_format($br, 1) }}</span>
                                </div>
                            </div>
                            @endif
                            @if(isset($feedback->cleanliness_rating))
                            <div class="breakdown-item">
                                <span class="breakdown-label">Cleanliness</span>
                                <div class="rating-stars-display">
                                    @php $br = (float)($feedback->cleanliness_rating ?? 0); @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($br))
                                            <i class="fas fa-star"></i>
                                        @elseif($i == ceil($br) && ($br - floor($br)) >= 0.25)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                    <span class="breakdown-value">{{ number_format($br, 1) }}</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                <!-- RIGHT COLUMN: Status, Metadata, Admin Reply -->
                <div class="form-right">
                    <!-- Overall Rating Card -->
                    <div class="info-card rating-summary">
                        <h6 class="info-title">Overall Rating</h6>
                        <div class="overall-rating-display">
                            @php
                                $rating = (float)($feedback->rating ?? 0);
                                $fullStars = floor($rating);
                                $halfStar = ($rating - $fullStars) >= 0.25;
                            @endphp
                            <div class="large-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $fullStars)
                                        <i class="fas fa-star fa-2x"></i>
                                    @elseif($i == $fullStars + 1 && $halfStar)
                                        <i class="fas fa-star-half-alt fa-2x"></i>
                                    @else
                                        <i class="far fa-star fa-2x"></i>
                                    @endif
                                @endfor
                            </div>
                            <div class="rating-number">{{ number_format($rating, 1) }} <span class="text-muted">/ 5.0</span></div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label class="form-label">Current Status</label>
                        @php
                            $statusClass = match ($feedback->status) {
                                'Pending' => 'status-pending',
                                'Responded' => 'status-responded',
                                'Archived' => 'status-archived',
                                default => 'status-default'
                            };
                        @endphp
                        <div class="status-badge-large {{ $statusClass }}">
                            {{ $feedback->status ?? 'Pending' }}
                        </div>
                    </div>

                    <!-- Admin Reply -->
                    <div class="form-group">
                        <label class="form-label">Admin Reply</label>
                        <div class="admin-reply-box">
                            @if(!empty($feedback->admin_reply))
                                <div class="reply-content">
                                    <span class="material-icons reply-icon">reply_all</span>
                                    <p>{{ $feedback->admin_reply }}</p>
                                </div>
                            @else
                                <div class="empty-reply">
                                    <span class="material-icons">chat_bubble_outline</span>
                                    <span>No admin reply yet</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Meta Information Card -->
                    <div class="info-card">
                        <h6 class="info-title">Submission Metadata</h6>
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
                            <span class="info-value">{{ $feedback->helpful ?? 0 }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">IP Address:</span>
                            <span class="info-value">{{ $feedback->ip_address ?? '-' }}</span>
                        </div>
                        @if(isset($feedback->user_agent))
                        <div class="info-item">
                            <span class="info-label">User Agent:</span>
                            <span class="info-value small">{{ Str::limit($feedback->user_agent, 50) }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons-group">
                        <a href="{{ route('admin.rating.edit', $feedback->id) }}" class="btn-edit-full">
                            <span class="material-icons">edit</span>
                            Edit Feedback
                        </a>
                        <form action="{{ route('admin.rating.destroy', $feedback->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Delete this feedback permanently?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete-full">
                                <span class="material-icons">delete_outline</span>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* ===== ORANGE THEME - MODERN SHOW PAGE ===== */
    .rating-wrapper {
        padding: 24px;
        background: #f8fafc;
        min-height: 100vh;
    }

    .rating-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header */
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
        border-color: #a04100;
        color: #a04100;
    }

    /* Form Card */
    .form-card {
        background: white;
        border-radius: 24px;
        border: 1px solid #e2e8f0;
        padding: 32px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 10px;
        font-size: 0.9rem;
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #a04100;
        display: flex;
        align-items: center;
        z-index: 1;
    }

    .input-icon .material-icons {
        font-size: 18px;
    }

    .form-control {
        width: 100%;
        height: 46px;
        padding: 0 16px 0 44px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.95rem;
        background: #f9fafb;
        color: #1e293b;
    }

    .form-control[readonly] {
        background: #f9fafb;
        cursor: default;
    }

    /* Comment Box */
    .comment-box {
        background: #fefaf5;
        border-radius: 16px;
        padding: 20px;
        border-left: 4px solid #a04100;
        position: relative;
    }

    .comment-icon {
        position: absolute;
        top: 20px;
        right: 20px;
        color: #a04100;
        opacity: 0.4;
        font-size: 32px;
    }

    .comment-text {
        margin: 0;
        font-size: 1rem;
        line-height: 1.5;
        color: #1e293b;
        white-space: pre-wrap;
        padding-right: 40px;
    }

    /* Attachments */
    .attachments-list {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .attachment-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #f1f5f9;
        border-radius: 30px;
        text-decoration: none;
        color: #a04100;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .attachment-item:hover {
        background: #fff0e6;
        transform: translateY(-1px);
    }

    /* Breakdown Section */
    .breakdown-section {
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px solid #eef2ff;
    }

    .breakdown-grid {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .breakdown-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        background: #f8fafc;
        border-radius: 14px;
    }

    .breakdown-label {
        font-weight: 500;
        color: #475569;
        width: 100px;
    }

    .rating-stars-display {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .rating-stars-display i {
        color: #fbbf24;
        font-size: 1rem;
    }

    .breakdown-value {
        margin-left: 8px;
        font-weight: 600;
        color: #a04100;
        font-size: 0.85rem;
    }

    /* Right Column Cards */
    .info-card {
        background: #f8fafc;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #eef2ff;
    }

    .info-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #0f172a;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ffe0cc;
        display: inline-block;
    }

    .rating-summary {
        text-align: center;
        background: linear-gradient(135deg, #fffaf5 0%, #ffffff 100%);
    }

    .overall-rating-display {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .large-stars i {
        font-size: 2rem;
        color: #fbbf24;
        margin: 0 2px;
    }

    .rating-number {
        font-size: 1.6rem;
        font-weight: 700;
        color: #a04100;
    }

    /* Status Badge */
    .status-badge-large {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 0.9rem;
        width: 100%;
        text-align: center;
    }

    .status-pending {
        background: #fff0e6;
        color: #a04100;
    }

    .status-responded {
        background: #e0f2e9;
        color: #10b981;
    }

    .status-archived {
        background: #f1f5f9;
        color: #475569;
    }

    /* Admin Reply Box */
    .admin-reply-box {
        background: #fefce8;
        border-radius: 16px;
        padding: 16px;
        border: 1px solid #fee2b5;
    }

    .reply-content {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .reply-icon {
        color: #a04100;
        font-size: 20px;
    }

    .reply-content p {
        margin: 0;
        line-height: 1.5;
        color: #1e293b;
    }

    .empty-reply {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #94a3b8;
        font-size: 0.9rem;
    }

    .empty-reply .material-icons {
        font-size: 20px;
    }

    /* Action Buttons */
    .action-buttons-group {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .btn-edit-full, .btn-delete-full {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 0;
        border-radius: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
        border: none;
        font-size: 0.9rem;
    }

    .btn-edit-full {
        background: #a04100;
        color: white;
    }

    .btn-edit-full:hover {
        background: #ff6b00;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(160, 65, 0, 0.25);
    }

    .btn-delete-full {
        background: white;
        color: #dc2626;
        border: 1px solid #fee2e2;
    }

    .btn-delete-full:hover {
        background: #fff5f5;
        border-color: #dc2626;
        color: #b91c1c;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        font-size: 0.85rem;
        margin-bottom: 12px;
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

    /* Responsive */
    @media (max-width: 900px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .rating-wrapper {
            padding: 16px;
        }

        .form-card {
            padding: 20px;
        }
    }

    @media (max-width: 560px) {
        .action-buttons-group {
            flex-direction: column;
        }
        .comment-text {
            font-size: 0.9rem;
        }
        .large-stars i {
            font-size: 1.5rem;
        }
    }
</style>
@endsection
