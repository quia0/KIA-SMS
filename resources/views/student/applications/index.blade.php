<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - ScholarSys</title>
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
        .badge-pending{background:#fff3cd;color:#856404;padding:4px 10px;border-radius:20px;font-size:.8rem;}
        .badge-approved{background:#d1e7dd;color:#0a3622;padding:4px 10px;border-radius:20px;font-size:.8rem;}
        .badge-rejected{background:#f8d7da;color:#58151c;padding:4px 10px;border-radius:20px;font-size:.8rem;}
    </style>
</head>
<body>
<div class="sidebar d-flex flex-column">
    <div class="brand"><i class="bi bi-mortarboard-fill me-2"></i>ScholarSys</div>
    <nav class="nav flex-column mt-3 flex-grow-1">
        <a href="/sim/public/student/scholarships"  class="nav-link"><i class="bi bi-award me-2"></i>Scholarships</a>
        <a href="/sim/public/student/applications"  class="nav-link active"><i class="bi bi-file-earmark-text me-2"></i>My Applications</a>
        <a href="/sim/public/student/notifications" class="nav-link"><i class="bi bi-bell me-2"></i>Notifications</a>
        <a href="/sim/public/student/profile"       class="nav-link"><i class="bi bi-person me-2"></i>Profile</a>
    </nav>
    <div class="p-3"><form method="POST" action="/sim/public/logout">@csrf<button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button></form></div>
</div>
<div class="topbar">
    <span class="fw-semibold text-muted">My Applications</span>
    <span class="text-muted small"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</span>
</div>
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Scholarship</th><th>GPA</th><th>Submitted</th><th>Status</th><th>Remarks</th></tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                    <tr>
                        <td class="fw-semibold small">{{ $app->scholarship->name }}</td>
                        <td class="small">{{ $app->gpa_at_application ?? '—' }}</td>
                        <td class="text-muted small">{{ $app->created_at->format('M d, Y') }}</td>
                        <td>
                            @if($app->status==='pending') <span class="badge-pending">⏳ Pending</span>
                            @elseif($app->status==='approved') <span class="badge-approved">✅ Approved</span>
                            @else <span class="badge-rejected">❌ Rejected</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $app->remarks ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">You have no applications yet. <a href="/sim/public/student/scholarships">Browse scholarships</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 