@extends('layouts.bootstrap')

@section('title', 'Patient intake')

@section('content')
    <style>
        .intake-card {
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            border-radius: 32px !important;
            overflow: hidden;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-control {
            border-radius: 16px;
            padding: 0.8rem 1.2rem;
            border: 2px solid #bae6fd;
            background: #f0f9ff;
            transition: all 0.3s;
        }
        .form-control:focus {
            background: #fff;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
            transform: translateY(-2px);
        }
        .input-group .btn {
            border-radius: 0 16px 16px 0 !important;
            padding: 0 1.5rem;
        }
        .btn-success {
            padding: 1rem 2rem;
            border-radius: 18px;
            font-weight: 800;
            letter-spacing: 0.02em;
            background: linear-gradient(135deg, #0ea5e9, #38bdf8);
            border: none;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .btn-success:hover:not(:disabled) {
            transform: scale(1.05) translateY(-3px);
            box-shadow: 0 12px 24px rgba(14, 165, 233, 0.3);
        }
        .verification-badge {
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: scale(0);
        }
        .verification-badge.show {
            transform: scale(1);
        }
        .step-indicator {
            height: 6px;
            background: #e0f2fe;
            border-radius: 3px;
            margin-bottom: 2rem;
            overflow: hidden;
        }
        .step-progress {
            height: 100%;
            background: linear-gradient(90deg, #0ea5e9, #38bdf8);
            width: 0%;
            transition: width 0.5s ease;
        }
    </style>

    <div class="row justify-content-center pt-4">
        <div class="col-lg-7">
            <div class="step-indicator">
                <div class="step-progress" id="form-progress"></div>
            </div>

            <div class="card intake-card shadow-lg border-0">
                <div class="card-header bg-white border-0 pt-5 px-5">
                    <h1 class="display-6 fw-800 mb-2">Registration Form</h1>
                    <p class="text-secondary lead mb-0">Your health is our priority. Please provide your information to book an appointment.</p>
                </div>
                <div class="card-body p-5">
                    <form method="post" action="{{ route('patients.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Full Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                   name="name" value="{{ old('name') }}" required placeholder="e.g., John Doe">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">Mobile Number</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                       name="phone" value="{{ old('phone') }}" required placeholder="e.g., +1 234 567 890">
                                @error('phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                       name="email" value="{{ old('email') }}" required placeholder="e.g., patient@example.com">
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Your Age</label>
                            <input type="number" class="form-control @error('age') is-invalid @enderror" id="age"
                                   name="age" value="{{ old('age') }}" min="0" max="150" required placeholder="e.g., 25">
                            @error('age')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="health_problem" class="form-label">What is your health concern today?</label>
                            <textarea class="form-control @error('health_problem') is-invalid @enderror"
                                      id="health_problem" name="health_problem" rows="4"
                                      required>{{ old('health_problem') }}</textarea>
                            @error('health_problem')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="report_files" class="form-label">Previous Laboratory Reports <span class="text-muted">(Optional PDF)</span></label>
                            <input type="file" class="form-control @error('report_files') is-invalid @enderror" 
                                   id="report_files" name="report_files[]" accept=".pdf" multiple>
                            <small class="text-muted">You can upload multiple PDF reports if available.</small>
                            @error('report_files')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-calendar-check me-1"></i> Book My Appointment
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-white border-0 px-5 pb-4 pt-0 text-center">
                    <a href="{{ route('home') }}" style="color:#64748b; font-size:0.875rem; text-decoration:none;">
                        <i class="bi bi-arrow-left me-1"></i> Back to Homepage
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const progress = document.getElementById('form-progress');
            const inputs = form.querySelectorAll('input, textarea');
            const submitBtn = form.querySelector('button[type="submit"]');

            // Progress tracking
            function updateProgress() {
                let filled = 0;
                let total = 0;
                inputs.forEach(input => {
                    if (input.required) {
                        total++;
                        if (input.value.trim() !== '') filled++;
                    }
                });
                // Count inputs
                total += 0; // Just for spacing reference

                const percent = (filled / total) * 100;
                progress.style.width = percent + '%';
            }

            inputs.forEach(input => {
                input.addEventListener('input', updateProgress);
            });
            updateProgress();
            
            form.addEventListener('submit', function(e) {
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
            });
        });
    </script>
@endsection
