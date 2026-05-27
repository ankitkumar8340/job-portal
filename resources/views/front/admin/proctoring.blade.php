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
                    <h1 class="fs-4 fw-bold text-dark mb-0"><i class="fa fa-eye text-primary me-2"></i>Security Proctoring Audit</h1>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-chevron-left me-1"></i> Dashboard</a>
                </div>

                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h4 class="fs-5 fw-bold mb-4">Live Proctor Infraction Streams</h4>

                        @if($logs->isEmpty())
                            <p class="text-muted small mb-0">No security proctor violations logged yet.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0">User Account</th>
                                            <th class="border-0">Assessed Exam</th>
                                            <th class="border-0">Infraction Event</th>
                                            <th class="border-0">Infraction Details</th>
                                            <th class="border-0">Log Timestamp</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($logs as $log)
                                            <tr>
                                                <td>
                                                    <strong class="text-dark d-block" style="font-size: 14px;">{{ $log->testAttempt->user->name }}</strong>
                                                    <span class="text-muted text-xs" style="font-size: 11px;">{{ $log->testAttempt->user->email }}</span>
                                                </td>
                                                <td>
                                                    <span class="d-block fw-semibold text-dark" style="font-size: 13px;">{{ $log->testAttempt->test->title }}</span>
                                                    <span class="text-muted text-xs" style="font-size: 10px;">Attempt #{{ $log->test_attempt_id }}</span>
                                                </td>
                                                <td>
                                                    @if($log->event_type === 'tab_switch')
                                                        <span class="badge bg-warning text-dark"><i class="fa fa-window-restore me-1"></i> Tab Swapped</span>
                                                    @elseif($log->event_type === 'fullscreen_exit')
                                                        <span class="badge bg-danger"><i class="fa fa-expand me-1"></i> Fullscreen Exit</span>
                                                    @elseif($log->event_type === 'camera_disabled')
                                                        <span class="badge bg-dark text-white"><i class="fa fa-eye-slash me-1"></i> Camera Closed</span>
                                                    @else
                                                        <span class="badge bg-secondary"><i class="fa fa-warning me-1"></i> {{ ucfirst(str_replace('_', ' ', $log->event_type)) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="text-muted small" style="font-size: 12px;">{{ $log->details }}</span>
                                                </td>
                                                <td class="text-muted font-monospace" style="font-size: 11px;">
                                                    {{ $log->created_at->format('M d, Y H:i:s') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                {{ $logs->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection
