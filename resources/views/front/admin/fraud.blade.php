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
                    <h1 class="fs-4 fw-bold text-dark mb-0"><i class="fa fa-shield text-primary me-2"></i>Fraud & Vetting Reviews</h1>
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
                        <h4 class="fs-5 fw-bold mb-4">Open Security Vetting Audits</h4>

                        @if($reports->isEmpty())
                            <p class="text-muted small mb-0">No active fraud reports listed.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0">User Account</th>
                                            <th class="border-0">Flag Type</th>
                                            <th class="border-0">Detailed Description</th>
                                            <th class="border-0">Risk Profile</th>
                                            <th class="border-0">Status</th>
                                            <th class="border-0 text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($reports as $r)
                                            <tr>
                                                <td>
                                                    <strong class="text-dark d-block" style="font-size: 14px;">{{ $r->user->name }}</strong>
                                                    <span class="text-muted text-xs" style="font-size: 11px;">{{ $r->user->email }}</span>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold text-danger">{{ $r->type }}</span>
                                                </td>
                                                <td>
                                                    <span class="text-muted small d-block" style="font-size: 12px; line-height: 1.4;">{{ $r->details }}</span>
                                                </td>
                                                <td>
                                                    @if($r->risk_level === 'High')
                                                        <span class="badge bg-danger">Critical Risk</span>
                                                    @elseif($r->risk_level === 'Medium')
                                                        <span class="badge bg-warning text-dark">Medium Risk</span>
                                                    @else
                                                        <span class="badge bg-secondary">Low Risk</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($r->status === 'open')
                                                        <span class="badge bg-warning text-dark">Open Vetting</span>
                                                    @else
                                                        <span class="badge bg-success">Resolved</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @if($r->status === 'open')
                                                        <form action="{{ route('admin.fraud.resolve', $r->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-success btn-sm fw-semibold" onclick="return confirm('Dismiss and resolve this cheating flag?')">
                                                                <i class="fa fa-check me-1"></i> Resolve Flag
                                                            </button>
                                                        </form>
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
                                {{ $reports->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection
