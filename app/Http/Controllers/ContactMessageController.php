<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Http\Requests\StoreContactMessageRequest;
use Inertia\Inertia;

class ContactMessageController extends Controller
{
    // Display all received messages
    public function index()
    {
        return Inertia::render('admin/Messages', [
            'messages' => ContactMessage::latest()->get(),

            'totalMessages' => ContactMessage::count(),

            'unreadMessages' => ContactMessage::where(
                'is_read', false
            )->count(),

            'readMessages' => ContactMessage::where(
                'is_read', true
            )->count(),
        ]);
    }

    // Save message from public contact form
    public function store(StoreContactMessageRequest $request)
    {
        ContactMessage::create($request->validated());

        return back()->with(
            'success',
            'Your message has been sent successfully.'
        );
    }

    // Mark message as read
    public function markAsRead(ContactMessage $contactMessage)
    {
        $contactMessage->is_read = true;
        $contactMessage->save();

        return back()->with(
            'success',
            'Message marked as read.'
        );
    }

    // Mark message as unread
    public function markAsUnread(ContactMessage $contactMessage)
    {
        $contactMessage->is_read = false;
        $contactMessage->save();

        return back()->with(
            'success',
            'Message marked as unread.'
        );
    }

    // Delete message
    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return back()->with(
            'success',
            'Message deleted successfully.'
        );
    }
}