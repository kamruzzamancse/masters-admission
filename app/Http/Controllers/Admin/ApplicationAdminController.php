<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use Illuminate\Support\Str;
use PDF;
use App\Mail\AdmissionApproved;
use Mail;
use Carbon\Carbon;

class ApplicationAdminController extends Controller
{
    public function index()
    {
        $applications = Application::with('user')->latest()->paginate(20);
        return view('admin.applications.index', compact('applications'));
    }

    public function show(Application $application)
    {
        return view('admin.applications.show', compact('application'));
    }

    // verify transaction - admin can mark verified or not
    public function verify(Request $request, Application $application)
    {
        // e.g. admin checks transaction id on bank site manually then marks verified flag by updating status
        $action = $request->input('action'); // 'mark_verified' or 'mark_unverified'
        if($action === 'mark_verified'){
            $application->update(['status' => 'submitted']);
            return back()->with('success','Transaction verified, application marked as submitted.');
        }
        return back();
    }

    public function approve(Application $application)
    {
        // set admission card number & approved_at & status
        $cardNumber = 'DU-ARTS-'.strtoupper(Str::random(6)).'-'.now()->format('Y');
        $application->update([
            'status' => 'approved',
            'admission_card_number' => $cardNumber,
            'approved_at' => Carbon::now(),
        ]);

        // generate PDF for admission card and attach to email
        $pdf = PDF::loadView('applications.admission_card_pdf', compact('application'));

        // send mail
        Mail::to($application->user->email)->send(new AdmissionApproved($application, $pdf->output()));

        return redirect()->route('admin.applications.show', $application)->with('success','Application approved and applicant notified.');
    }

    public function reject(Request $request, Application $application)
    {
        $reason = $request->input('reason');
        $application->update(['status' => 'rejected']);
        // optionally send email with reason
        return back()->with('success','Application rejected.');
    }
}
