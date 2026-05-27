@extends('front.layouts.app')

@section('content')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            
            <!-- Admin Navigation Sidebar -->
            <div class="col-lg-3">
                @include('front.account.sidebar')
            </div>

            <!-- Admin Stats & Recent Activities Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="fs-4 fw-bold text-dark mb-0"><i class="fa fa-dashboard text-primary me-2"></i>Admin Control Panel</h1>
                    <span class="badge bg-danger px-3 py-2 fw-semibold">Security Level: High</span>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Stats Widgets -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm p-4 text-center bg-white">
                            <span class="text-muted small uppercase fw-bold d-block mb-1">Pending Vettings</span>
                            <strong class="fs-2 text-warning d-block">{{ $pendingCompaniesCount }}</strong>
                            <a href="{{ route('admin.companies') }}" class="text-primary text-xs d-inline-block mt-2 font-monospace" style="text-decoration: none;">
                                Moderate Companies <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm p-4 text-center bg-white">
                            <span class="text-muted small uppercase fw-bold d-block mb-1">High Risk Proctor Flags</span>
                            <strong class="fs-2 text-danger d-block">{{ $highRiskAttempts }}</strong>
                            <a href="{{ route('admin.proctoring') }}" class="text-primary text-xs d-inline-block mt-2 font-monospace" style="text-decoration: none;">
                                Audit Proctor Logs <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm p-4 text-center bg-white">
                            <span class="text-muted small uppercase fw-bold d-block mb-1">Open Fraud Reports</span>
                            <strong class="fs-2 text-dark d-block">{{ $totalFraudReports }}</strong>
                            <a href="{{ route('admin.fraud') }}" class="text-primary text-xs d-inline-block mt-2 font-monospace" style="text-decoration: none;">
                                Resolve Fraud Alerts <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Assessment Log Attempts -->
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h4 class="fs-5 fw-bold mb-4"><i class="fa fa-clock-o text-primary me-2"></i>Recent Proctored Attempts Log</h4>
                        
                        @if($recentAttempts->isEmpty())
                            <p class="text-muted small mb-0">No active test attempts registered yet.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0">User</th>
                                            <th class="border-0">Technology</th>
                                            <th class="border-0">Grade</th>
                                            <th class="border-0">Status</th>
                                            <th class="border-0">Completed</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentAttempts as $attempt)
                                            <tr>
                                                <td>
                                                    <strong class="text-dark d-block" style="font-size: 14px;">{{ $attempt->user->name }}</strong>
                                                    <span class="text-muted text-xs" style="font-size: 11px;">{{ $attempt->user->email }}</span>
                                                </td>
                                                <td>{{ $attempt->test->title }}</td>
                                                <td>
                                                    <span class="fw-bold text-primary">{{ $attempt->score ?? 0 }}%</span>
                                                </td>
                                                <td>
                                                    @if($attempt->status === 'completed')
                                                        <span class="badge bg-success">Passed</span>
                                                    @elseif($attempt->status === 'failed')
                                                        <span class="badge bg-secondary">Failed</span>
                                                    @elseif($attempt->status === 'flagged')
                                                        <span class="badge bg-danger">Flagged / High Risk</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">In Progress</span>
                                                    @endif
                                                </td>
                                                <td class="text-muted" style="font-size: 12px;">
                                                    {{ $attempt->completed_at ? \Carbon\Carbon::parse($attempt->completed_at)->diffForHumans() : 'N/A' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection
