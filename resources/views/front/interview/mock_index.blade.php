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
                        <li class="breadcrumb-item active">AI Interviews</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <!-- Account Sidebar Column -->
            <div class="col-lg-3">
                @include('front.account.sidebar')
            </div>

            <!-- AI Interviews Main Column -->
            <div class="col-lg-9">
                @include('front.message')

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Overview Card -->
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="fs-4 mb-1 fw-bold">AI Mock Interview Simulator</h3>
                                <p class="text-muted mb-0">Prepare for real engineering and behavioral interviews with simulated technical queries graded dynamically.</p>
                            </div>
                            <div class="mt-3 mt-md-0">
                                <a href="{{ route('account.skills') }}" class="btn btn-outline-secondary">
                                    <i class="fa fa-shield me-1"></i> Skills Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Session Launcher Card -->
                    <div class="col-md-5 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4 d-flex flex-col justify-content-between">
                                <div>
                                    <h4 class="fs-5 fw-bold mb-3"><i class="fa fa-play text-primary me-2"></i>New Simulation</h4>
                                    <p class="text-muted small mb-4">Select your assessment category below to start a live split-screen interview loop.</p>
                                    
                                    <form action="{{ route('mock-interviews.start') }}" method="POST">
                                        @csrf
                                        <div class="mb-4">
                                            <label class="form-label mb-2 fw-semibold">Interview Category*</label>
                                            <select name="interview_type" class="form-control form-select-lg">
                                                <option value="Technical">Technical (Algorithms & Systems)</option>
                                                <option value="HR">HR Behavior (Scenarios & Values)</option>
                                            </select>
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fa fa-terminal me-2"></i> Start Interview Session
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="mt-4 pt-3 border-top text-muted small">
                                    <i class="fa fa-info-circle text-primary me-1"></i> Submissions are run through analysis assessing communication structure, language confidence, and correct syntax concepts.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sessions History List -->
                    <div class="col-md-7 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h4 class="fs-5 fw-bold mb-4"><i class="fa fa-history text-primary me-2"></i>Past Attempts</h4>

                                @if($interviews->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="fa fa-laptop fa-3x text-muted mb-3"></i>
                                        <p class="text-muted small mb-0">No past mock sessions found. Launch a simulation to start training!</p>
                                    </div>
                                @else
                                    <div class="space-y-4">
                                        @foreach($interviews as $session)
                                            <div class="p-3 border rounded mb-3 bg-light hover-bg-white transition-all">
                                                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                                                    <strong class="fs-6 text-dark">{{ $session->title }}</strong>
                                                    <span class="badge bg-success">Grade Ready</span>
                                                </div>
                                                <div class="row text-center bg-white p-2 rounded border mx-0 mb-3 text-xs">
                                                    <div class="col-6 border-end">
                                                        <span class="text-muted d-block small">Technical</span>
                                                        <strong>{{ $session->technical_score ?? 0 }}%</strong>
                                                    </div>
                                                    <div class="col-6">
                                                        <span class="text-muted d-block small">Communication</span>
                                                        <strong>{{ $session->communication_score ?? 0 }}%</strong>
                                                    </div>
                                                </div>
                                                @if($session->feedback)
                                                    <p class="mb-0 text-muted small bg-white p-2 border rounded" style="font-size: 11px;">
                                                        <strong>AI Feedback:</strong> {{ $session->feedback }}
                                                    </p>
                                                @endif
                                            </div>
                                        @endforeach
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
