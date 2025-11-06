<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OfferEmail;
use App\Models\Subscription;
use App\Models\Email;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EmailController extends Controller
{
     private function authorizeAdmin()
        {
            if (Auth::user()->utype !== 'Admin') {
                abort(403);
            }
        }

     public function index(Request $request)
        {
            $this->authorizeAdmin();

            $query = Email::query();
            if ($request->filled('keyword')) {
                $query->where('name', 'like', '%' . $request->keyword . '%');
            }

            $emails = $query->latest('id')->paginate(60);

            return view('admin.email.list', compact('emails'));
        }

    public function send_email()
        {
            $this->authorizeAdmin();

            return view('admin.email.form');
        }

    public function sendEmail(Request $request)
        {
            $request->validate([
                'category'    => 'nullable|string',
                'subject'     => 'required|string|max:255',
                'email_body'  => 'required|string',
                'attachment'  => 'nullable|file|mimes:pdf,doc,docx,jpg,png,xlsx,txt|max:2048',
            ]);

            $fileName = null;
            $attachmentPath = null;

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $fileName = Str::slug($request->subject) . '_' . Carbon::now()->format('YmdHis') . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('admin-assets/uploads/emailImg'), $fileName);
                $attachmentPath = public_path('admin-assets/uploads/emailImg/' . $fileName);
            }

            // Save email record to DB
            $email = new Email();
            $email->category   = $request->input('category');
            $email->subject    = $request->input('subject');
            $email->email_body = $request->input('email_body');
            $email->file       = $fileName; // just filename
            $email->admin_name = Auth::user()->name;
            $email->save();

            // Query subscribers
            $subQuery = Subscription::query();

            if ($request->filled('category') && $request->category !== 'all') {
                $subQuery->where('category', $request->input('category'));
            }

            $customers = $subQuery->get();

            if ($customers->isEmpty()) {
                return back()->with('error', 'No company found for the specified category.');
            }

            // Send emails
            foreach ($customers as $customer) {
                $recipientName = $customer->name  ?: Str::before($customer->email, '@');
                $originalName    = $fileName; // keep clean filename

                Mail::to($customer->email)->send(
                    new OfferEmail(
                        $recipientName,
                        $request->input('email_body'),
                        $request->input('subject'),
                        $attachmentPath,
                        $originalName
                    )
                );
            }

            return back()->with('status', 'Email sent successfully!');
        }



    public function emailSent()
    {

       return view ('company.email-sent');
    }

}
