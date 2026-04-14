<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarships - ScholarSys</title>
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
        .scholarship-card:hover{transform:translateY(-2px);transition:.2s;}
    </style>
</head>
<body>
<div class="sidebar d-flex flex-column">
    <div class="brand"><i class="bi bi-mortarboard-fill me-2"></i>ScholarSys</div>
    <nav class="nav flex-column mt-3 flex-grow-1">
        <a href="/sim/public/student/scholarships"  class="nav-link active"><i class="bi bi-award me-2"></i>Scholarships</a>
        <a href="/sim/public/student/applications"  class="nav-link"><i class="bi bi-file-earmark-text me-2"></i>My Applications</a>
        <a href="/sim/public/student/notifications" class="nav-link"><i class="bi bi-bell me-2"></i>Notifications</a>
        <a href="/sim/public/student/profile"       class="nav-link"><i class="bi bi-person me-2"></i>Profile</a>
    </nav>
    <div class="p-3"><form method="POST" action="/sim/public/logout">@csrf<button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button></form></div>
</div>
<div class="topbar">
    <span class="fw-semibold text-muted">Scholarships</span>
    <span class="text-muted small"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</span>
</div>
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row g-3">
        @forelse($scholarships as $scholarship)
        <div class="col-md-6 col-lg-4">
            <div class="card scholarship-card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0">{{ $scholarship->name }}</h6>
                        @if($scholarship->status === 'open' && $scholarship->deadline->isFuture())
                            <span class="badge bg-success">Open</span>
                        @else
                            <span class="badge bg-secondary">Closed</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-3">{{ Str::limit($scholarship->description, 80) }}</p>
                    <div class="row g-1 small mb-3">
                        <div class="col-6"><i class="bi bi-cash text-success me-1"></i>₱{{ number_format($scholarship->amount, 2) }}</div>
                        <div class="col-6"><i class="bi bi-star text-warning me-1"></i>Min GPA: {{ $scholarship->min_gpa ?? 'N/A' }}</div>
                        <div class="col-6"><i class="bi bi-people text-primary me-1"></i>Slots: {{ $scholarship->remainingSlots() }}</div>
                        <div class="col-6"><i class="bi bi-calendar text-danger me-1"></i>{{ $scholarship->deadline->format('M d, Y') }}</div>
                    </div>
                    <div class="mt-auto">
                        @if(in_array($scholarship->id, $appliedIds))
                            <button class="btn btn-sm btn-success w-100" disabled><i class="bi bi-check-circle me-1"></i>Applied</button>
                        @elseif($scholarship->status === 'open' && $scholarship->deadline->isFuture() && $scholarship->remainingSlots() > 0)
                            <a href="/sim/public/student/scholarships/{{ $scholarship->id }}/apply" class="btn btn-sm btn-primary w-100"><i class="bi bi-send me-1"></i>Apply Now</a>
                        @else
                            <button class="btn btn-sm btn-secondary w-100" disabled>Not Available</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5"><i class="bi bi-award" style="font-size:2rem;"></i><p class="mt-2">No scholarships available.</p></div></div></div>
        @endforelse
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>