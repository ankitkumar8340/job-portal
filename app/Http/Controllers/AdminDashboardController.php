<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyVerification;
use App\Models\TestAttempt;
use App\Models\ProctoringLog;
use App\Models\FraudReport;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        // Enforce that only admins can access these actions
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->role === 'admin') {
                return $next($request);
            }
            return redirect()->route('account.profile')->with('error', 'Access denied. You do not have administrator permissions.');
        });
    }

    public function index()
    {
        $pendingCompaniesCount = CompanyVerification::where('status', 'pending')->count();
        $totalTestAttempts = TestAttempt::count();
        $highRiskAttempts = TestAttempt::where('status', 'flagged')->count();
        $totalFraudReports = FraudReport::where('status', 'open')->count();
        
        $recentAttempts = TestAttempt::with(['user', 'test'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('front.admin.index', compact(
            'pendingCompaniesCount', 
            'totalTestAttempts', 
            'highRiskAttempts', 
            'totalFraudReports',
            'recentAttempts'
        ));
    }

    public function companies()
    {
        $verifications = CompanyVerification::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('front.admin.companies', compact('verifications'));
    }

    public function approveCompany($id)
    {
        $verification = CompanyVerification::findOrFail($id);
        $verification->update(['status' => 'approved']);

        ActivityLog::create([
            'user_id' => $verification->user_id,
            'action_text' => "Your company registration for '{$verification->company_name}' was APPROVED by the administrator.",
            'type' => 'verification_status'
        ]);

        return redirect()->route('admin.companies')->with('success', "Company '{$verification->company_name}' successfully approved.");
    }

    public function rejectCompany($id, Request $request)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:255'
        ]);

        $verification = CompanyVerification::findOrFail($id);
        $verification->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);

        ActivityLog::create([
            'user_id' => $verification->user_id,
            'action_text' => "Your company registration for '{$verification->company_name}' was REJECTED: {$request->rejection_reason}.",
            'type' => 'verification_status'
        ]);

        return redirect()->route('admin.companies')->with('success', "Company '{$verification->company_name}' has been rejected.");
    }

    public function proctoring()
    {
        $logs = ProctoringLog::with(['testAttempt.user', 'testAttempt.test'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('front.admin.proctoring', compact('logs'));
    }

    public function fraud()
    {
        $reports = FraudReport::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('front.admin.fraud', compact('reports'));
    }

    public function resolveFraud($id)
    {
        $report = FraudReport::findOrFail($id);
        $report->update(['status' => 'resolved']);

        return redirect()->route('admin.fraud')->with('success', "Fraud report resolved successfully.");
    }
}
