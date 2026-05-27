<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyVerification;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class CompanyVerificationController extends Controller
{
    public function showVerificationForm()
    {
        $verification = CompanyVerification::where('user_id', Auth::id())->first();
        return view('front.company.verification', compact('verification'));
    }

    public function submitVerification(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'gst_number' => 'required|string|max:15',
            'website' => 'required|url',
            'document' => 'required|file|mimes:pdf,jpg,png|max:5120' // Max 5MB
        ]);

        $docPath = null;
        if ($request->hasFile('document')) {
            $docPath = $request->file('document')->store('company_docs', 'public');
        }

        $verification = CompanyVerification::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'company_name' => $request->company_name,
                'gst_number' => $request->gst_number,
                'website' => $request->website,
                'document_path' => $docPath,
                'status' => 'pending'
            ]
        );

        // Update the user's role to 'company' to allow posting once verified
        Auth::user()->update([
            'role' => 'company'
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action_text' => "Submitted business credentials for company verification: " . $request->company_name,
            'type' => 'verification_status'
        ]);

        return redirect()->back()->with('success', 'Your verification documents have been submitted successfully. Admin will review them within 24-48 hours.');
    }
}
