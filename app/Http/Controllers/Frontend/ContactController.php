<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact', ['departments' => config('contact.departments')]);
    }

    public function send(Request $request)
    {
        $departments = config('contact.departments');
        $data = $request->validate([
            'department' => ['required', Rule::in(array_keys($departments))],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'subject' => ['required', 'string', 'max:150', 'not_regex:/[\r\n]/'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'string', 'max:0'],
        ]);
        $department = $departments[$data['department']];
        $recipient = $department['email'];
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->withErrors(['contact' => 'The contact service is temporarily unavailable. Please use another contact channel.']);
        }
        $body = "Department: {$department['label']}\nName: {$data['name']}\nEmail: {$data['email']}\nSubject: {$data['subject']}\n\n{$data['message']}";
        try {
            Mail::raw($body, function ($mail) use ($recipient, $data, $department) {
                $mail->to($recipient)->replyTo($data['email'])->subject('[ZeitOps / '.$department['label'].'] '.$data['subject']);
            });
        } catch (Throwable $exception) {
            report($exception);
            return back()->withInput()->withErrors(['contact' => 'Your message could not be sent. Please try again or use WhatsApp.']);
        }
        return redirect()->route('frontend.contact')->with('contact_success', 'Your message has been submitted successfully. Thank you for contacting ZeitOps.');
    }
}
