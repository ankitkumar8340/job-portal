@extends('front.layouts.app')

@section('content')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            
            <div class="col-lg-3">
                @include('front.account.sidebar')
            </div>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="fs-4 fw-bold text-dark mb-0"><i class="fa fa-building text-primary me-2"></i>Company Verifications</h1>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-chevron-left me-1"></i> Dashboard</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h4 class="fs-5 fw-bold mb-4">Employer Vetting Requests</h4>

                        @if($verifications->isEmpty())
                            <p class="text-muted small mb-0">No company verification requests logged yet.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0">User Account</th>
                                            <th class="border-0">Company Details</th>
                                            <th class="border-0">Documents</th>
                                            <th class="border-0">Status</th>
                                            <th class="border-0 text-end">Vetting Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($verifications as $v)
                                            <tr>
                                                <td>
                                                    <strong class="text-dark d-block" style="font-size: 14px;">{{ $v->user->name }}</strong>
                                                    <span class="text-muted text-xs" style="font-size: 11px;">{{ $v->user->email }}</span>
                                                </td>
                                                <td>
                                                    <strong class="text-dark" style="font-size: 14px;">{{ $v->company_name }}</strong>
                                                    <div class="text-muted text-xs leading-relaxed" style="font-size: 11px;">
                                                        GST/ID: <code>{{ $v->gst_number ?? 'N/A' }}</code><br>
                                                        Web: <a href="{{ $v->website }}" target="_blank">{{ $v->website }}</a>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($v->document_path)
                                                        <a href="{{ asset('storage/' . $v->document_path) }}" target="_blank" class="btn btn-outline-secondary btn-xs py-1 px-2 font-monospace" style="font-size: 10px;">
                                                            <i class="fa fa-download me-1"></i> View Doc File
                                                        </a>
                                                    @else
                                                        <span class="text-muted text-xs">No Uploads</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($v->status === 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                    @elseif($v->status === 'rejected')
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">Pending Audit</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @if($v->status === 'pending')
                                                        <div class="d-flex justify-content-end gap-1.5">
                                                            <!-- Approve Form -->
                                                            <form action="{{ route('admin.companies.approve', $v->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-success btn-sm px-2.5 py-1.5 fw-bold" onclick="return confirm('Approve this organization?')">
                                                                    <i class="fa fa-check"></i>
                                                                </button>
                                                            </form>

                                                            <!-- Reject Trigger modal -->
                                                            <button type="button" class="btn btn-danger btn-sm px-2.5 py-1.5 fw-bold" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $v->id }}">
                                                                <i class="fa fa-times"></i>
                                                            </button>
                                                        </div>

                                                        <!-- Reject Modal dialog -->
                                                        <div class="modal fade" id="rejectModal{{ $v->id }}" tabindex="-1" aria-hidden="true" style="text-align: left;">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <form action="{{ route('admin.companies.reject', $v->id) }}" method="POST">
                                                                        @csrf
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title fw-bold">Reject Verification</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <p class="text-muted small">Please state the rejection reasoning clearly. This message will be logged to their candidate dashboard.</p>
                                                                            <div class="mb-3">
                                                                                <label class="form-label text-dark fw-semibold">Rejection Explanation</label>
                                                                                <textarea name="rejection_reason" required class="form-control" rows="3" placeholder="e.g. Invalid GSTIN registration number, or document scan illegible."></textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                            <button type="submit" class="btn btn-danger fw-bold">Confirm Reject</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <span class="text-muted text-xs italic">— Completed</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-4">
                                {{ $verifications->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection
