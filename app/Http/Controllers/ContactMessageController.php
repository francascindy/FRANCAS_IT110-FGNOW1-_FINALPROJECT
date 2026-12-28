<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    /**
     * Show the owner's private inbox.
     */
    public function index(): Response
    {
        return Inertia::render('messages/Index', [
            'messages' => ContactMessage::latest('id')->get(),
        ]);
    }

    /**
     * Save a message sent from the public portfolio.
     */
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create($request->validated());

        return back()->with('success', 'Thank you! Your message was sent.');
    }

    /**
     * Mark a message as read.
     */
    public function markAsRead(ContactMessage $message): RedirectResponse
    {
        if ($message->read_at === null) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return to_route('messages.index')->with('success', 'Message marked as read.');
    }
}
