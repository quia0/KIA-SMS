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
    </style>
</head>
<body>
<div class="sidebar d-flex flex-column">
    <div class="brand"><i class="bi bi-mortarboard-fill me-2"></i>ScholarSys</div>
    <nav class="nav flex-column mt-3 flex-grow-1">
        <a href="/sim/public/admin/dashboard"     class="nav-link"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a href="/sim/public/admin/scholarships"  class="nav-link active"><i class="bi bi-award me-2"></i>Scholarships</a>
        <a href="/sim/public/admin/applications"  class="nav-link"><i class="bi bi-file-earmark-text me-2"></i>Applications</a>
        <a href="/sim/public/admin/notifications" class="nav-link"><i class="bi bi-bell me-2"></i>Notifications</a>
    </nav>
    <div class="p-3">
        <form method="POST" action="/sim/public/logout">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button>
        </form>
    </div>
</div>
<div class="topbar">
    <span class="fw-semibold text-muted">Scholarships</span>
    <span class="text-muted small"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</span>
</div>
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted small">{{ $scholarships->total() }} total</span>
        <a href="/sim/public/admin/scholarships/create" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add New</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Name</th><th>Provider</th><th>Deadline</th><th>Status</th><th>Slots</th><th>Apps</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($scholarships as $s)
                    <tr>
                        <td class="fw-semibold">{{ $s->name }}</td>
                        <td class="text-muted small">{{ $s->provider }}</td>
                        <td class="small {{ $s->deadline->isPast() ? 'text-danger' : '' }}">{{ $s->deadline->format('M d, Y') }}</td>
                        <td><span class="badge {{ $s->status==='open' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($s->status) }}</span></td>
                        <td class="small">{{ $s->slots }}</td>
                        <td class="small">{{ $s->applications_count }}</td>
                        <td>
                            <a href="/sim/public/admin/scholarships/{{ $s->id }}/edit" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                            <form method="POST" action="/sim/public/admin/scholarships/{{ $s->id }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No scholarships yet. <a href="/sim/public/admin/scholarships/create">Add one!</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $scholarships->links() }}</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>