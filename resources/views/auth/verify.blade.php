@extends('layouts.bootstrap')

@section('title', 'Verify Your Account')

@section('content')
<div class="row justify-content-center pt-5">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0" style="border-radius: 20px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="h4 mb-4 text-center fw-bold">Verify Your Account</h2>
                
                <div class="alert alert-info small text-center mb-4">
                    Please verify your account to continue accessing the portal.
                </div>

                <div id="otp-section">
                    <form id="sendOtpForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-semibold">Verification Method</label>
                            <select class="form-select mb-3" id="verification_type" name="type" required>
                                <option value="email">Email</option>
                                <option value="phone">Phone Number</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-secondary fw-semibold" id="value-label">Email Address</label>
                            <input type="text" class="form-control form-control-lg" id="verification_value" name="value" required placeholder="Enter your email">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="sendBtn">
                            Send OTP
                        </button>
                    </form>
                </div>

                <div id="verify-section" class="d-none">
                    <form id="verifyOtpForm">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label text-secondary fw-semibold">Enter OTP</label>
                            <input type="text" class="form-control form-control-lg text-center fw-bold letter-spacing-wide" id="otp_code" name="code" required placeholder="• • • • • •" maxlength="6">
                            <div class="form-text text-center mt-2">Enter the 6-digit code sent to you.</div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold mb-3" id="verifyBtn">
                            Verify & Continue
                        </button>
                        
                        <div class="text-center">
                            <button type="button" class="btn btn-link text-decoration-none small text-muted" id="resendBtn">
                                Didn't receive it? Try again
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('verification_type');
        const valueLabel = document.getElementById('value-label');
        const valueInput = document.getElementById('verification_value');
        
        typeSelect.addEventListener('change', function() {
            if (this.value === 'phone') {
                valueLabel.textContent = 'Phone Number';
                valueInput.placeholder = 'Enter your phone number';
                valueInput.type = 'tel';
            } else {
                valueLabel.textContent = 'Email Address';
                valueInput.placeholder = 'Enter your email';
                valueInput.type = 'email';
            }
        });

        document.getElementById('sendOtpForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('sendBtn');
            const type = document.getElementById('verification_type').value;
            const value = document.getElementById('verification_value').value;
            
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...';

            try {
                const response = await fetch('{{ route('verify.send-otp') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ type, value })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('otp-section').classList.add('d-none');
                    document.getElementById('verify-section').classList.remove('d-none');
                    if (data.debug_otp) {
                        alert('Test OTP (from debug mode): ' + data.debug_otp);
                    }
                } else {
                    alert(data.message || 'Error sending OTP');
                }
            } catch (err) {
                alert('An error occurred');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Send OTP';
            }
        });

        document.getElementById('verifyOtpForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('verifyBtn');
            const type = document.getElementById('verification_type').value;
            const code = document.getElementById('otp_code').value;
            
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Verifying...';

            try {
                const response = await fetch('{{ route('verify.check-otp') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ type, code })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = '{{ url('/') }}'; // Redirect back to home/dashboard route
                } else {
                    alert(data.message || 'Invalid OTP');
                    btn.disabled = false;
                    btn.textContent = 'Verify & Continue';
                }
            } catch (err) {
                alert('An error occurred');
                btn.disabled = false;
                btn.textContent = 'Verify & Continue';
            }
        });
        
        document.getElementById('resendBtn').addEventListener('click', function() {
            document.getElementById('verify-section').classList.add('d-none');
            document.getElementById('otp-section').classList.remove('d-none');
            document.getElementById('otp_code').value = '';
        });
    });
</script>

<style>
    .letter-spacing-wide {
        letter-spacing: 0.5em;
    }
</style>
@endsection
