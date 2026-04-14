<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Application - ScholarSys</title>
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
        <a href="/sim/public/admin/dashboard"     class="nav-link"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a href="/sim/public/admin/scholarships"  class="nav-link"><i class="bi bi-award me-2"></i>Scholarships</a>
        <a href="/sim/public/admin/applications"  class="nav-link active"><i class="bi bi-file-earmark-text me-2"></i>Applications</a>
        <a href="/sim/public/admin/notifications" class="nav-link"><i class="bi bi-bell me-2"></i>Notifications</a>
    </nav>
    <div class="p-3"><form method="POST" action="/sim/public/logout">@csrf<button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button></form></div>
</div>
<div class="topbar">
    <span class="fw-semibold text-muted">Review Application</span>
    <span class="text-muted small"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</span>
</div>
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    {{-- Student Info --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="fw-bold mb-1">{{ $application->user->name }}</h5>
                    <p class="text-muted small mb-1">{{ $application->user->email }}</p>
                    <p class="text-muted small mb-0">{{ $application->user->school ?? 'N/A' }} — {{ $application->user->course ?? 'N/A' }}</p>
                </div>
                <div>
                    @if($application->status==='pending') <span class="badge-pending">⏳ Pending</span>
                    @elseif($application->status==='approved') <span class="badge-approved">✅ Approved</span>
                    @else <span class="badge-rejected">❌ Rejected</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Application Details --}}
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-text me-2"></i>Application Details</h6>
                    <p class="small mb-1"><strong>Scholarship:</strong> {{ $application->scholarship->name }}</p>
                    <p class="small mb-1"><strong>GPA:</strong> {{ $application->gpa_at_application }}</p>
                    <p class="small mb-1"><strong>Submitted:</strong> {{ $application->created_at->format('M d, Y') }}</p>
                    @if($application->remarks)
                    <p class="small mb-0"><strong>Remarks:</strong> {{ $application->remarks }}</p>
                    @endif
                    @if($application->essay)
                    <hr>
                    <p class="small fw-bold mb-1">Essay / Letter of Intent:</p>
                    <p class="small text-muted">{{ $application->essay }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Document --}}
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-paperclip me-2"></i>Uploaded Document</h6>
                    @if($application->document_path)
                        <a href="{{ '/sim/public/storage/' . $application->document_path }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye me-1"></i>View Document</a>
                    @else
                        <p class="text-muted small">No document uploaded.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    @if($application->status === 'pending')
    <div class="card mt-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="bi bi-check2-circle me-2"></i>Review Action</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <form method="POST" action="/sim/public/admin/applications/{{ $application->id }}/approve">
                        @csrf
                        <div class="mb-2">
                            <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Remarks (optional)">
                        </div>
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Approve</button>
                    </form>
                </div>
                <div class="col-md-6">
                    <form method="POST" action="/sim/public/admin/applications/{{ $application->id }}/reject">
                        @csrf
                        <div class="mb-2">
                            <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Reason for rejection">
                        </div>
                        <button type="submit" class="btn btn-danger w-100"><i class="bi bi-x-circle me-1"></i>Reject</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="mt-3">
        <a href="/sim/public/admin/applications" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Applications</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
