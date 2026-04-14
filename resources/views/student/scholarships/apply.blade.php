<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply - ScholarSys</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body{background:#f4f6fb;}
        .sidebar{min-height:100vh;background:#1a237e;width:240px;position:fixed;top:0;left:0;}
        .sidebar .brand{padding:1.5rem 1.25rem;font-size:1.1rem;font-weight:700;color:#fff;border-bottom:1px solid rgba(255,255,255,.15);}
        .sidebar .nav-link{color:rgba(255,255,255,.8);padding:.6rem 1.25rem;border-radius:8px;margin:2px 8px;}
        .sidebar .nav-link:hover,.sidebar .nav-link.active{background:rgba(255,255,255,.15);color:#fff;}
        .main-content{margin-left:240px;padding:2rem;}
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:.75rem 2rem;margin-left:240px;display:flex;align-items:center;justify-content:space-between;}
        .card{border:none;border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.07);}
    </style>
</head>
<body>
<div class="sidebar d-flex flex-column">
    <div class="brand"><i class="bi bi-mortarboard-fill me-2"></i>ScholarSys</div>
    <nav class="nav flex-column mt-3 flex-grow-1">
        <a href="/sim/public/student/scholarships" class="nav-link active"><i class="bi bi-award me-2"></i>Scholarships</a>
        <a href="/sim/public/student/applications" class="nav-link"><i class="bi bi-file-earmark-text me-2"></i>My Applications</a>
        <a href="/sim/public/student/notifications" class="nav-link"><i class="bi bi-bell me-2"></i>Notifications</a>
        <a href="/sim/public/student/profile" class="nav-link"><i class="bi bi-person me-2"></i>Profile</a>
    </nav>
    <div class="p-3"><form method="POST" action="/sim/public/logout">@csrf<button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button></form></div>
</div>
<div class="topbar">
    <span class="fw-semibold text-muted">Apply for Scholarship</span>
    <span class="text-muted small"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</span>
</div>
<div class="main-content">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-1">{{ $scholarship->name }}</h5>
            <p class="text-muted small mb-2">{{ $scholarship->description }}</p>
            <div class="d-flex gap-3 flex-wrap">
                <span class="small"><i class="bi bi-star me-1 text-warning"></i>Min GPA: <strong>{{ $scholarship->min_gpa ?? 'N/A' }}</strong></span>
                <span class="small"><i class="bi bi-people me-1 text-primary"></i>Slots: <strong>{{ $scholarship->remainingSlots() }}</strong></span>
                <span class="small"><i class="bi bi-cash me-1 text-success"></i>Amount: <strong>₱{{ number_format($scholarship->amount, 2) }}</strong></span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-4"><i class="bi bi-pencil-square me-2"></i>Application Form</h6>
            <form method="POST" action="/sim/public/student/scholarships/{{ $scholarship->id }}/apply" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">GPA <span class="text-danger">*</span></label>
                    <input type="number" name="gpa_at_application" step="0.01" min="1.00" max="4.00" class="form-control @error('gpa_at_application') is-invalid @enderror" placeholder="e.g. 1.75" value="{{ old('gpa_at_application') }}" required>
                    @error('gpa_at_application')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Essay / Letter of Intent</label>
                    <textarea name="essay" rows="5" class="form-control @error('essay') is-invalid @enderror" placeholder="Tell us why you deserve this scholarship...">{{ old('essay') }}</textarea>
                    @error('essay')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Upload Requirements <span class="text-danger">*</span></label>
                    <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('document') is-invalid @enderror" required>
                    <div class="form-text">Accepted: PDF, JPG, PNG (max 5MB)</div>
                    @error('document')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-2"></i>Submit Application</button>
                    <a href="/sim/public/student/scholarships" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>