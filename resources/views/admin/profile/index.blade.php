@extends('layouts.admin.app')

@section('title', 'My Profile')

@section('content')
<div class="dashboard-wrapper">
    <div class="dashboard-container">
        <div class="welcome-section">
            <div>
                <h1 class="welcome-title">My Profile</h1>
                <p class="welcome-subtitle">Manage your account information</p>
            </div>
        </div>

        <div class="card-modern">
            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card-modern {
    background: white;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    padding: 32px;
    max-width: 600px;
    margin-top: 20px;
}
.form-group {
    margin-bottom: 24px;
}
.form-group label {
    display: block;
    font-weight: 500;
    margin-bottom: 8px;
    color: #0f172a;
}
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.95rem;
    transition: all 0.2s;
}
.form-control:focus {
    outline: none;
    border-color: #a04100;
    box-shadow: 0 0 0 3px rgba(160,65,0,0.1);
}
.form-actions {
    margin-top: 32px;
}
.btn-primary {
    background: #a04100;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-primary:hover {
    background: #ff6b00;
    transform: translateY(-1px);
}
</style>
@endsection
