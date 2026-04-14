<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ScholarSys</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg,#1a237e,#283593); min-height:100vh;" class="d-flex align-items-center justify-content-center py-5">
<div class="card p-4 shadow" style="width:100%;max-width:520px;border-radius:16px;">
    <div class="text-center mb-4">
        <i class="bi bi-mortarboard-fill text-primary" style="font-size:2rem;"></i>
        <h5 class="fw-bold mt-2 mb-0">Create Student Account</h5>
    </div>
    <form method="POST" action="/sim/public/register">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">School / University</label>
                <input type="text" name="school" class="form-control @error('school') is-invalid @enderror"
                       value="{{ old('school') }}" required>
                @error('school')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Course</label>
                <input type="text" name="course" class="form-control @error('course') is-invalid @enderror"
                       value="{{ old('course') }}" required>
                @error('course')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Contact Number</label>
                <input type="text" name="contact_number" class="form-control"
                       value="{{ old('contact_number') }}" placeholder="09XXXXXXXXX">
            </div>
            <div class="col-12 mt-2">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-person-plus me-1"></i>Create Account
                </button>
            </div>
        </div>
    </form>
    <hr class="my-3">
    <p class="text-center text-muted small mb-0">
        Already have an account? <a href="/sim/public/login" class="fw-semibold">Login here</a>
    </p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
