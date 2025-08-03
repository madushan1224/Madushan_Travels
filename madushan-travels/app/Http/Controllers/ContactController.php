<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Show the contact form
     */
    public function index()
    {
        return view('contact.index');
    }

    /**
     * Store a new contact message
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Create contact record
        $contact = Contact::create($validated);

        // Here you could send an email notification to admin
        // Mail::to('admin@madushantravels.lk')->send(new ContactFormSubmitted($contact));

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }

    /**
     * Show all contact messages (admin only)
     */
    public function admin()
    {
        $contacts = Contact::latest()->paginate(20);
        return view('contact.admin', compact('contacts'));
    }

    /**
     * Mark contact as read
     */
    public function markAsRead(Contact $contact)
    {
        $contact->markAsRead();
        return back()->with('success', 'Message marked as read.');
    }

    /**
     * Mark contact as replied
     */
    public function markAsReplied(Contact $contact)
    {
        $contact->markAsReplied();
        return back()->with('success', 'Message marked as replied.');
    }
}
