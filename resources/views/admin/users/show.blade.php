@extends('admin.layouts.app')

@section('title', 'User Details')
@section('page-title', 'User: ' . $user->name)

@section('page-actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary me-2">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Users
    </a>
    @if(auth()->id() !== $user->id)
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>
            Edit User
        </a>
    @endif
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white me-3" 
                         style="width: 40px; height: 40px; font-size: 1.2rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    User Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <p class="form-control-plaintext">{{ $user->name }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p class="form-control-plaintext">
                                {{ $user->email }}
                                @if($user->email_verified_at)
                                    <span class="badge bg-success ms-2">Verified</span>
                                @else
                                    <span class="badge bg-warning ms-2">Unverified</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone</label>
                            <p class="form-control-plaintext">
                                {{ $user->phone ?? 'Not provided' }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Role</label>
                            <p class="form-control-plaintext">
                                @if($user->is_admin)
                                    <span class="badge bg-danger">Administrator</span>
                                @else
                                    <span class="badge bg-secondary">User</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Joined</label>
                            <p class="form-control-plaintext">{{ $user->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Last Updated</label>
                            <p class="form-control-plaintext">{{ $user->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>

                @if($user->email_verified_at)
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Verified</label>
                            <p class="form-control-plaintext">{{ $user->email_verified_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Statistics</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Properties Listed</span>
                    <span class="badge bg-primary rounded-pill">{{ $user->properties_count ?? 0 }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Account Age</span>
                    <span class="badge bg-secondary rounded-pill">{{ $user->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">User Avatar</h6>
            </div>
            <div class="card-body text-center">
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-gradient mx-auto mb-3" 
                     style="width: 80px; height: 80px; font-size: 2rem; background: linear-gradient(45deg, #007bff, #6610f2);">
                    <span class="text-white fw-bold">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                </div>
                <h6>{{ $user->name }}</h6>
                <p class="text-muted">{{ $user->email }}</p>
            </div>
        </div>

        @if(auth()->id() !== $user->id)
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i>
                        Edit User
                    </a>
                    @if($user->is_admin)
                        <button class="btn btn-outline-warning btn-sm" onclick="toggleAdminStatus({{ $user->id }}, false)">
                            <i class="bi bi-person-dash me-1"></i>
                            Remove Admin
                        </button>
                    @else
                        <button class="btn btn-outline-success btn-sm" onclick="toggleAdminStatus({{ $user->id }}, true)">
                            <i class="bi bi-person-plus me-1"></i>
                            Make Admin
                        </button>
                    @endif
                    @if(!$user->email_verified_at)
                        <button class="btn btn-outline-info btn-sm" onclick="verifyEmail({{ $user->id }})">
                            <i class="bi bi-check-circle me-1"></i>
                            Verify Email
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function toggleAdminStatus(id, isAdmin) {
    const action = isAdmin ? 'make admin' : 'remove admin privileges from';
    if (confirm(`Are you sure you want to ${action} this user?`)) {
        // You can implement AJAX admin toggle here
        console.log('Toggle admin status for user ' + id + ' to ' + isAdmin);
    }
}

function verifyEmail(id) {
    if (confirm('Are you sure you want to mark this email as verified?')) {
        // You can implement AJAX email verification here
        console.log('Verify email for user ' + id);
    }
}
</script>
@endpush
@endsection 