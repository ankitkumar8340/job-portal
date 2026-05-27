@extends('front.layouts.app')

@section('content')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4 bg-white shadow-sm border">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('account.profile') }}">Account Settings</a></li>
                        <li class="breadcrumb-item active">Verify Company</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <!-- Account Sidebar Column -->
            <div class="col-lg-3">
                @include('front.account.sidebar')
            </div>

            <!-- Onboarding Verification Main Dashboard Column -->
            <div class="col-lg-9">
                @include('front.message')

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <!-- Left: Upload Credentials Form -->
                    <div class="col-md-8">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body p-4">
                                <h3 class="fs-4 mb-1 fw-bold">Company Verification Credentials</h3>
                                <p class="text-muted mb-4">To unlock recruiter rights and begin posting jobs, provide your official corporate details for administrative review.</p>
                                
                                <form action="{{ route('company.verify.submit') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <div class="mb-4">
                                        <label class="form-label mb-2 fw-semibold">Company Legal Name*</label>
                                        <input type="text" name="company_name" required value="{{ $verification->company_name ?? '' }}" class="form-control form-control-lg" placeholder="Legal organization name">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label mb-2 fw-semibold">GSTIN / Tax ID*</label>
                                            <input type="text" name="gst_number" required value="{{ $verification->gst_number ?? '' }}" class="form-control form-control-lg" placeholder="e.g. 27AAAAA1111A1Z1">
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label mb-2 fw-semibold">Official Website*</label>
                                            <input type="url" name="website" required value="{{ $verification->website ?? '' }}" class="form-control form-control-lg" placeholder="https://example.com">
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label mb-2 fw-semibold">Upload Business Registration Certificate*</label>
                                        <input type="file" name="document" required class="form-control form-control-lg">
                                        <span class="text-muted small mt-1 d-block"><i class="fa fa-info-circle"></i> File type requirements: PDF, PNG, or JPG format. Max size: 5MB.</span>
                                    </div>

                                    <div class="d-grid pt-2">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fa fa-shield me-2"></i> Submit Document Verification
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Current Verification Status Panel -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body p-4">
                                <h4 class="fs-5 fw-bold mb-3"><i class="fa fa-info-circle text-primary me-2"></i>Status Log</h4>
                                
                                @if($verification)
                                    <div class="space-y-4">
                                        <div class="mb-3">
                                            <span class="text-muted d-block small uppercase mb-1">Current State</span>
                                            @if($verification->status === 'approved')
                                                <span class="badge bg-success px-3 py-2 fs-6 w-100 d-block text-center">
                                                    <i class="fa fa-check-circle me-1"></i> Active / Approved
                                                </span>
                                            @elseif($verification->status === 'pending')
                                                <span class="badge bg-warning text-dark px-3 py-2 fs-6 w-100 d-block text-center animate-pulse">
                                                    <i class="fa fa-clock-o me-1"></i> Pending Verification
                                                </span>
                                            @else
                                                <span class="badge bg-danger px-3 py-2 fs-6 w-100 d-block text-center">
                                                    <i class="fa fa-times-circle me-1"></i> Rejected
                                                </span>
                                            @endif
                                        </div>

                                        <div class="border-top pt-3 mb-3">
                                            <span class="text-muted d-block small uppercase">Registered Company</span>
                                            <strong class="text-dark">{{ $verification->company_name }}</strong>
                                        </div>

                                        <div class="border-top pt-3">
                                            <span class="text-muted d-block small uppercase">GST Number</span>
                                            <strong class="text-dark font-monospace">{{ $verification->gst_number }}</strong>
                                        </div>

                                        @if($verification->rejection_reason)
                                            <div class="alert alert-danger mt-3 p-3 small mb-0">
                                                <strong>Reason:</strong> {{ $verification->rejection_reason }}
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-center py-3">
                                        <i class="fa fa-shield fa-3x text-muted mb-3"></i>
                                        <p class="text-muted small">No active business credentials submitted yet. Complete the form to establish your company credentials.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
