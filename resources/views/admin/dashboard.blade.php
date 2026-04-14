<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ScholarSys</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .sidebar { min-height: 100vh; background: #1a237e; width: 240px; position: fixed; top: 0; left: 0; }
        .sidebar .brand { padding: 1.5rem 1.25rem; font-size: 1.1rem; font-weight: 700; color: #fff; border-bottom: 1px solid rgba(255,255,255,.15); }
        .sidebar .nav-link { color: rgba(255,255,255,.8); padding: .6rem 1.25rem; border-radius: 8px; margin: 2px 8px; font-size: .92rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,.15); color: #fff; }
        .main-content { margin-left: 240px; padding: 2rem; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: .75rem 2rem; margin-left: 240px; display: flex; align-items: center; justify-content: space-between; }
        .stat-card { border-radius: 14px; padding: 1.25rem 1.5rem; color: #fff; border: none; }
        .badge-pending  { background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 20px; font-size:.8rem; }
        .badge-approved { background: #d1e7dd; color: #0a3622; padding: 4px 10px; border-radius: 20px; font-size:.8rem; }
        .badge-rejected { background: #f8d7da; color: #58151c; padding: 4px 10px; border-radius: 20px; font-size:.8rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.07); }
    </style>
</head>
<body>
<div class="sidebar d-flex flex-column">
    <div class="brand"><i class="bi bi-mortarboard-fill me-2"></i>ScholarSys</div>
    <nav class="nav flex-column mt-3 flex-grow-1">
        <a href="/sim/public/admin/dashboard"          class="nav-link active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a href="/sim/public/admin/scholarships"       class="nav-link"><i class="bi bi-award me-2"></i>Scholarships</a>
        <a href="/sim/public/admin/applications"       class="nav-link"><i class="bi bi-file-earmark-text me-2"></i>Applications</a>
        <a href="/sim/public/admin/notifications"      class="nav-link"><i class="bi bi-bell me-2"></i>Notifications</a>
    </nav>
    <div class="p-3">
        <form method="POST" action="/sim/public/logout">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button>
        </form>
    </div>
</div>

<div class="topbar">
    <span class="fw-semibold text-muted">Dashboard</span>
    <span class="text-muted small"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }} <span class="badge bg-secondary ms-1">Admin</span></span>
</div>

<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card" style="background:#1a237e;">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="small opacity-75">Total Students</div><h2 class="fw-bold mb-0">{{ $stats['total_students'] }}</h2></div>
                    <i class="bi bi-people-fill opacity-50" style="font-size:2.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card" style="background:#1565c0;">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="small opacity-75">Open Scholarships</div><h2 class="fw-bold mb-0">{{ $stats['open_scholarships'] }}</h2></div>
                    <i class="bi bi-award-fill opacity-50" style="font-size:2.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card" style="background:#e65100;">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="small opacity-75">Pending</div><h2 class="fw-bold mb-0">{{ $stats['pending'] }}</h2></div>
                    <i class="bi bi-hourglass-split opacity-50" style="font-size:2.5rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card" style="background:#2e7d32;">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="small opacity-75">Approved</div><h2 class="fw-bold mb-0">{{ $stats['approved'] }}</h2></div>
                    <i class="bi bi-check-circle-fill opacity-50" style="font-size:2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mb-4">
        <a href="/sim/public/admin/scholarships/create" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Scholarship</a>
        <a href="/sim/public/admin/applications?status=pending" class="btn btn-warning"><i class="bi bi-list-check me-1"></i>Review Pending ({{ $stats['pending'] }})</a>
        <a href="/sim/public/admin/notifications/create" class="btn btn-outline-primary"><i class="bi bi-megaphone me-1"></i>Send Announcement</a>
    </div>

    <div class="card">
        <div class="card-header bg-white fw-semibold">Recent Applications</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Student</th><th>Scholarship</th><th>Date</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($recent as $app)
                    <tr>
                        <td><div class="fw-semibold small">{{ $app->user->name }}</div><div class="text-muted" style="font-size:.75rem;">{{ $app->user->email }}</div></td>
                        <td class="small">{{ Str::limit($app->scholarship->name, 40) }}</td>
                        <td class="text-muted small">{{ $app->created_at->format('M d, Y') }}</td>
                        <td>
                            @if($app->status === 'pending') <span class="badge-pending">Pending</span>
                            @elseif($app->status === 'approved') <span class="badge-approved">Approved</span>
                            @else <span class="badge-rejected">Rejected</span>
                            @endif
                        </td>
                        <td><a href="/sim/public/admin/applications/{{ $app->id }}" class="btn btn-sm btn-outline-primary">Review</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No applications yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
