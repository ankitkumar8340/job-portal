        <div class="card border-0 shadow mb-4 p-3">
            <div class="s-body text-center mt-3">

                @if (Auth::user()->image != '')
                    <img src="{{ asset('profile_img/thumb/'.Auth::user()->image) }}" alt="avatar"  class="rounded-circle img-fluid" style="width: 150px;">
                @else
                    <img src="{{ asset('assets/images/avatar7.png') }}" alt="avatar"  class="rounded-circle img-fluid" style="width: 150px;">
                @endif

                <h5 class="mt-3 pb-0">{{ Auth::user()->name }}</h5>
                <p class="text-muted mb-1 fs-6">{{ Auth::user()->designation }}</p>
                <div class="d-flex justify-content-center mb-2">
                    <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="btn btn-primary">Change Profile Picture</button>
                </div>
            </div>
        </div>

        <div class="card account-nav border-0 shadow mb-4 mb-lg-0">
            <div class="card-body p-0">
                <ul class="list-group list-group-flush ">
                    <li class="list-group-item d-flex justify-content-between p-3">
                        <a class="{{ Request::is('account/profile') ? 'light-green' : '' }}" href="{{ route('account.profile') }}">Account Settings</a>
                    </li>
                    
                    @if(Auth::user()->role === 'admin')
                        <!-- Admin Specific Sidebar Menu -->
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('admin/dashboard') ? 'light-green' : '' }}" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('admin/companies*') ? 'light-green' : '' }}" href="{{ route('admin.companies') }}">Verify Companies Queue</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('admin/proctoring*') ? 'light-green' : '' }}" href="{{ route('admin.proctoring') }}">Proctor Infraction Logs</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('admin/fraud*') ? 'light-green' : '' }}" href="{{ route('admin.fraud') }}">Fraud Vetting Reports</a>
                        </li>
                    @else
                        <!-- Simplified Candidate User Sidebar Menu -->
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('account/my-jobs-applications') ? 'light-green' : '' }}" href="{{ route('account.myJobApplications') }}">Jobs Applied</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('account/saved-jobs') ? 'light-green' : '' }}" href="{{ route('account.savedJobs') }}">Saved Jobs</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('skills*') ? 'light-green' : '' }}" href="{{ route('account.skills') }}">Skills Verification</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('mock-interviews*') ? 'light-green' : '' }}" href="{{ route('mock-interviews.index') }}">AI Mock Interviews</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <a class="{{ Request::is('company/verify*') ? 'light-green' : '' }}" href="{{ route('company.verify') }}">Verify Company Tax ID</a>
                        </li>
                    @endif

                    <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                        <a href="{{ route('account.logout') }}">Logout</a>
                    </li>
                </ul>
            </div>
        </div>


