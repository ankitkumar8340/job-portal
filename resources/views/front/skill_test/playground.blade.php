@extends('front.layouts.app')

@section('content')
<section class="section-5 bg-2 select-none" id="test-container">
    <div class="container py-5">
        <div class="row">
            
            <!-- Left Side: Assessment Questions -->
            <div class="col-lg-8">
                <!-- Test Info Header Card -->
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h3 class="fs-4 mb-1 fw-bold">{{ $test->title }}</h3>
                            <p class="text-muted mb-0">Answer all questions. Exiting fullscreen or swapping tabs logs proctor alerts.</p>
                        </div>
                        <div class="text-end bg-light p-3 border rounded mt-3 mt-md-0">
                            <span class="text-muted d-block small uppercase">Time Remaining</span>
                            <strong class="fs-3 text-primary font-monospace" id="timer">--:--</strong>
                        </div>
                    </div>
                </div>

                <!-- Quiz Form -->
                <form action="{{ route('skill-test.submit', $attempt->id) }}" method="POST" id="quizForm" class="space-y-4">
                    @csrf
                    @foreach($test->questions as $index => $question)
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-light text-primary border border-primary px-3 py-2 fs-6 me-3">
                                        Q{{ $index + 1 }}
                                    </span>
                                    <h4 class="fs-5 fw-bold text-dark mb-0 leading-relaxed">{{ $question->question_text }}</h4>
                                </div>

                                <div class="row pt-2">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-check-label w-100 d-block p-3 border rounded bg-light hover-bg-light cursor-pointer">
                                            <input type="radio" name="question_{{ $question->id }}" value="A" required class="form-check-input me-2">
                                            <span class="fs-6 text-dark">{{ $question->option_a }}</span>
                                        </label>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-check-label w-100 d-block p-3 border rounded bg-light hover-bg-light cursor-pointer">
                                            <input type="radio" name="question_{{ $question->id }}" value="B" class="form-check-input me-2">
                                            <span class="fs-6 text-dark">{{ $question->option_b }}</span>
                                        </label>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-check-label w-100 d-block p-3 border rounded bg-light hover-bg-light cursor-pointer">
                                            <input type="radio" name="question_{{ $question->id }}" value="C" class="form-check-input me-2">
                                            <span class="fs-6 text-dark">{{ $question->option_c }}</span>
                                        </label>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-check-label w-100 d-block p-3 border rounded bg-light hover-bg-light cursor-pointer">
                                            <input type="radio" name="question_{{ $question->id }}" value="D" class="form-check-input me-2">
                                            <span class="fs-6 text-dark">{{ $question->option_d }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Cognitive Verbal/Written Validation Check -->
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body p-4">
                            <h4 class="fs-5 fw-bold mb-2 text-danger">
                                <i class="fa fa-shield me-2"></i> Cognitive Validation Check
                            </h4>
                            <p class="text-muted small mb-3">
                                <strong>Anti-AI Action:</strong> In at least 30-50 words, verbally explain the core concepts (models, controllers, variables, loops, etc.) or development experiences you have had using this technology. Our dynamic AI verification engine evaluates your syntax density to prevent ChatGPT copy-paste fraud.
                            </p>
                            <textarea 
                                name="cognitive_explanation" 
                                required 
                                rows="3" 
                                class="form-control" 
                                placeholder="Explain key concepts in your own words..."
                                oninput="document.getElementById('cog-char-count').innerText = this.value.length"></textarea>
                            <div class="d-flex justify-content-between mt-2 small text-muted">
                                <span>Minimum requirement: 40 characters.</span>
                                <span>Characters: <strong id="cog-char-count" class="text-dark">0</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                            <i class="fa fa-send me-2"></i> Submit and Complete Proctored Exam
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Side: Webcam Feed & Violation Tracking -->
            <div class="col-lg-4">
                <div class="card border-0 shadow mb-4 sticky-top" style="top: 24px;">
                    <div class="card-body p-4">
                        
                        <!-- Webcam block -->
                        <h4 class="fs-6 fw-bold mb-3 text-muted uppercase">Live Webcam Feed</h4>
                        <div class="position-relative bg-dark border rounded aspect-video overflow-hidden mb-4" style="height: 200px;">
                            <video id="webcam" autoplay playsinline muted class="w-100 h-100 object-fit-cover scale-x-[-1]"></video>
                            <div class="position-absolute top-50 start-50 translate-middle text-center text-white" id="camera-placeholder">
                                <i class="fa fa-video-camera fa-2x mb-2 text-primary animate-pulse"></i>
                                <span class="d-block small text-muted">Activating Camera...</span>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-2 px-2 py-1 bg-black bg-opacity-70 text-white rounded small font-monospace" style="font-size: 10px;">
                                Status: Active
                            </div>
                        </div>

                        <!-- Violations logger -->
                        <h4 class="fs-6 fw-bold mb-3 border-top pt-3 text-muted uppercase">Security Monitoring</h4>
                        <div class="d-flex justify-content-between mb-2 text-sm border-bottom pb-2">
                            <span class="text-muted">Tab Switches:</span>
                            <strong class="font-monospace text-dark" id="tab-violation-count">0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-sm border-bottom pb-2">
                            <span class="text-muted">Fullscreen Exits:</span>
                            <strong class="font-monospace text-dark" id="fullscreen-violation-count">0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-4 text-sm">
                            <span class="text-muted">Risk Assessment:</span>
                            <strong class="text-success" id="risk-level">Low Risk</strong>
                        </div>

                        <!-- Real-time Alerts Panel -->
                        <div id="proctor-toast" class="alert alert-danger d-none flex items-center gap-2 mb-0" role="alert">
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            <span id="toast-message">Proctor Alert: Tab switch detected!</span>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-3 border-top text-muted small">
                        <i class="fa fa-info-circle text-primary me-1"></i> Leaving the browser page or attempting keyboard shortcuts (Alt+Tab, Ctrl+C/V) will trigger real-time infraction flags.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Inline CSS to handle scales and cursor pointers -->
<style>
    .hover-bg-light:hover {
        background-color: #e9ecef !important;
        border-color: #28a745 !important;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .scale-x-\[-1\] {
        transform: scaleX(-1);
    }
</style>

<script>
    // 1. Webcam Stream Initiation
    const video = document.getElementById('webcam');
    const placeholder = document.getElementById('camera-placeholder');

    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(function(stream) {
                video.srcObject = stream;
                placeholder.classList.add('d-none');
            })
            .catch(function(error) {
                console.error("Camera access blocked: ", error);
                placeholder.innerHTML = `<span class="text-danger"><i class="fa fa-eye-slash fa-2x mb-2"></i><br>Camera disabled!</span>`;
                logProctorViolation('camera_disabled', 'Webcam was disabled or access was rejected.');
            });
    }

    // 2. Proctoring Violation Logging Function
    let tabSwitches = 0;
    let fullscreenExits = 0;

    function logProctorViolation(eventType, details = '') {
        const payload = {
            attempt_id: "{{ $attempt->id }}",
            event_type: eventType,
            details: details
        };

        // Show Alert Toast
        const toast = document.getElementById('proctor-toast');
        const toastMsg = document.getElementById('toast-message');
        toastMsg.innerText = `Violation: ${eventType.replace('_', ' ').toUpperCase()} flagged!`;
        toast.classList.remove('d-none');
        setTimeout(() => toast.classList.add('d-none'), 5000);

        fetch("{{ route('skill-test.log-violation') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('risk-level').innerText = `${data.risk_level} Risk`;
                if (data.risk_level === 'High') {
                    document.getElementById('risk-level').className = 'text-danger font-bold';
                } else if (data.risk_level === 'Medium') {
                    document.getElementById('risk-level').className = 'text-warning font-bold';
                } else {
                    document.getElementById('risk-level').className = 'text-success font-bold';
                }
            }
        });
    }

    // 3. Tab Focus / Switch Trackers
    window.addEventListener('blur', () => {
        tabSwitches++;
        document.getElementById('tab-violation-count').innerText = tabSwitches;
        logProctorViolation('tab_switch', `User left focus of browser tab. Count: ${tabSwitches}`);
    });

    // 4. Fullscreen Enforcement
    document.addEventListener('fullscreenchange', () => {
        if (!document.fullscreenElement) {
            fullscreenExits++;
            document.getElementById('fullscreen-violation-count').innerText = fullscreenExits;
            logProctorViolation('fullscreen_exit', `User exited fullscreen mode. Count: ${fullscreenExits}`);
        }
    });

    // Trigger fullscreen mode when clicking the first option
    document.addEventListener('click', () => {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch((err) => {
                console.log("Fullscreen request failed: ", err);
            });
        }
    }, { once: true });

    // 5. Block Copy, Paste, Right Click, & Shortcuts
    document.addEventListener('contextmenu', e => e.preventDefault()); // Right Click
    document.addEventListener('copy', e => {
        e.preventDefault();
        logProctorViolation('tab_switch', 'User attempted to COPY code/content');
    });
    document.addEventListener('paste', e => {
        e.preventDefault();
        logProctorViolation('tab_switch', 'User attempted to PASTE code/content');
    });
    document.addEventListener('cut', e => e.preventDefault());

    document.addEventListener('keydown', e => {
        if (e.key === "Meta" || e.key === "Alt" || e.key === "F12" || (e.ctrlKey && (e.key === 'c' || e.key === 'v' || e.key === 'i' || e.key === 'u'))) {
            e.preventDefault();
            logProctorViolation('tab_switch', `Blocked key combination: ${e.key}`);
        }
    });

    // 6. Timer Management
    let duration = {{ $test->duration_minutes }} * 60; // to seconds
    const timerEl = document.getElementById('timer');

    const interval = setInterval(() => {
        const mins = Math.floor(duration / 60);
        const secs = duration % 60;
        timerEl.innerText = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        
        if (duration <= 0) {
            clearInterval(interval);
            alert("Time limit reached! Submitting your responses.");
            document.getElementById('quizForm').submit();
        }
        duration--;
    }, 1000);
</script>
@endsection
