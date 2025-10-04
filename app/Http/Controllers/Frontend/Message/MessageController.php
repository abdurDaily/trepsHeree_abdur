<?php

namespace App\Http\Controllers\Frontend\Message;

use Illuminate\Http\Request;
use App\Models\Message\Message;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    /**
     * Display list of messages for admin with search and filter.
     */
    public function index(Request $request)
    {
        $query = Message::query();

        // Search by name, email, phone, message, remark
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('message', 'like', "%$search%")
                  ->orWhere('remark', 'like', "%$search%");
            });
        }

        // Filter messages
        if ($request->filter === 'unread') {
            $query->whereNull('remark');
        } elseif ($request->filter === 'read') {
            $query->whereNotNull('remark');
        }

        $messages = $query->orderBy('created_at', 'desc')
                          ->paginate(10)
                          ->withQueryString();

        return view('backend.message.index', compact('messages'));
    }

    /**
     * Save or update a remark for a message and mark as read.
     */
    public function saveRemark(Request $request, $id)
    {
        $request->validate([
            'remark' => 'nullable|string|max:1000',
        ]);

        $message = Message::findOrFail($id);
        $message->remark = $request->remark;

        // Automatically mark as read if a remark is added
        if ($request->remark && !$message->is_read) {
            $message->is_read = true;
        }

        $message->save();

        return redirect()->back()->with('success', 'Remark saved and message marked as read!');
    }

    /**
     * Toggle read/unread status of a message.
     */
    public function toggleRead($id)
    {
        $message = Message::findOrFail($id);
        $message->is_read = !$message->is_read;
        $message->save();

        return redirect()->back()->with('success', 'Message status updated!');
    }

    /**
     * Delete a message.
     */
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return redirect()->back()->with('success', 'Message deleted successfully!');
    }

    /**
     * Store message from frontend (optional if messages are submitted by users).
     */
    public function storeMessage(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        Message::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'message' => $request->message,
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
