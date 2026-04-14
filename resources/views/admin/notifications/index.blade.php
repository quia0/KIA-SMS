<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - ScholarSys</title>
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
        <a href="/sim/public/admin/scholarships"  class="nav-link"><i class="bi bi-award me-2"></i>Scholarships</a>
        <a href="/sim/public/admin/applications"  class="nav-link"><i class="bi bi-file-earmark-text me-2"></i>Applications</a>
        <a href="/sim/public/admin/notifications" class="nav-link active"><i class="bi bi-bell me-2"></i>Notifications</a>
    </nav>
    <div class="p-3"><form method="POST" action="/sim/public/logout">@csrf<button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button></form></div>
</div>
<div class="topbar">
    <span class="fw-semibold text-muted">Notifications</span>
    <span class="text-muted small"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</span>
</div>
<div class="main-content">
    @if(session("success"))<div class="alert alert-success">{{ session("success") }}</div>@endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted small">{{ $notifications->total() }} total sent</span>
        <a href="/sim/public/admin/notifications/create" class="btn btn-primary"><i class="bi bi-megaphone me-1"></i>Send Announcement</a>
    </div>
    <div class="card">
        <div class="list-group list-group-flush">
            @forelse($notifications as $notif)
            <div class="list-group-item px-4 py-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <strong class="small">{{ $notif->title }}</strong>
                            @if($notif->is_broadcast)
                                <span class="badge bg-info-subtle text-info" style="font-size:.7rem;">Broadcast</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary" style="font-size:.7rem;">{{ $notif->user->name ?? "Unknown" }}</span>
                            @endif
                        </div>
                        <p class="mb-0 text-muted small">{{ $notif->message }}</p>
                    </div>
                    <span class="text-muted ms-3" style="font-size:.75rem;">{{ $notif->created_at->format("M d, Y") }}</span>
                </div>
            </div>
            @empty
            <div class="list-group-item text-center text-muted py-4">No notifications sent yet.</div>
            @endforelse
        </div>
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
