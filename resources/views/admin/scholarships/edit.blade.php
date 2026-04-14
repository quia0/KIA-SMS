<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Scholarship - ScholarSys</title>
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
    <div class="p-3"><form method="POST" action="/sim/public/logout">@csrf<button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button></form></div>
</div>
<div class="topbar">
    <span class="fw-semibold text-muted">Edit Scholarship</span>
    <span class="text-muted small"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</span>
</div>
<div class="main-content">
    <div class="card">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-4"><i class="bi bi-pencil-square me-2"></i>Edit Scholarship</h6>
            <form method="POST" action="/sim/public/admin/scholarships/{{ $scholarship->id }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Scholarship Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $scholarship->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Provider <span class="text-danger">*</span></label>
                        <input type="text" name="provider" class="form-control @error('provider') is-invalid @enderror" value="{{ old('provider', $scholarship->provider) }}" required>
                        @error('provider')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $scholarship->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Amount (₱) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" step="0.01" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $scholarship->amount) }}" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Minimum GPA</label>
                        <input type="number" name="min_gpa" step="0.01" min="1" max="4" class="form-control @error('min_gpa') is-invalid @enderror" value="{{ old('min_gpa', $scholarship->min_gpa) }}">
                        @error('min_gpa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Slots</label>
                        <input type="number" name="slots" min="1" class="form-control @error('slots') is-invalid @enderror" value="{{ old('slots', $scholarship->slots) }}">
                        @error('slots')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Course Requirement</label>
                        <input type="text" name="course_requirement" class="form-control" value="{{ old('course_requirement', $scholarship->course_requirement) }}" placeholder="e.g. BSCS, BSIT or leave blank for all">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" class="form-control @error('deadline') is-invalid @enderror" value="{{ old('deadline', $scholarship->deadline->format('Y-m-d')) }}" required>
                        @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="open" {{ old('status', $scholarship->status)=='open' ? 'selected' : '' }}>Open</option>
                            <option value="closed" {{ old('status', $scholarship->status)=='closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Requirements Notes</label>
                        <textarea name="requirements_notes" rows="2" class="form-control">{{ old('requirements_notes', $scholarship->requirements_notes) }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Update Scholarship</button>
                    <a href="/sim/public/admin/scholarships" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>