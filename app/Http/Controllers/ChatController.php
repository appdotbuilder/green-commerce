<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChatController extends Controller
{
    /**
     * Display a listing of conversations.
     */
    public function index()
    {
        $user = auth()->user();
        $query = ChatConversation::with(['customer', 'staff', 'messages' => function ($q) {
            $q->latest()->limit(1);
        }]);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        } elseif ($user->isStoreEmployee() || $user->isAdmin() || $user->isSuperAdmin()) {
            // Show all conversations or assigned ones
        }

        $conversations = $query->latest('last_message_at')->paginate(15);

        return Inertia::render('chat/index', [
            'conversations' => $conversations,
        ]);
    }

    /**
     * Show the form for creating a new conversation.
     */
    public function create()
    {
        if (!auth()->user()->isCustomer()) {
            return redirect()->route('chat.index');
        }

        return Inertia::render('chat/create');
    }

    /**
     * Store a newly created conversation.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isCustomer()) {
            return redirect()->route('chat.index');
        }

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $conversation = ChatConversation::create([
            'customer_id' => auth()->id(),
            'subject' => $validated['subject'],
            'status' => 'open',
            'last_message_at' => now(),
        ]);

        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        return redirect()->route('chat.show', $conversation)
            ->with('success', 'Percakapan berhasil dibuat.');
    }

    /**
     * Display the specified conversation.
     */
    public function show(ChatConversation $conversation)
    {
        // Check authorization
        $user = auth()->user();
        if ($user->isCustomer() && $conversation->customer_id !== $user->id) {
            abort(403);
        }

        $conversation->load([
            'customer',
            'staff',
            'messages.sender',
        ]);

        // Mark messages as read
        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return Inertia::render('chat/show', [
            'conversation' => $conversation,
        ]);
    }

    /**
     * Update the specified conversation (for sending messages).
     */
    public function update(Request $request, ChatConversation $conversation)
    {
        // Check authorization
        $user = auth()->user();
        if ($user->isCustomer() && $conversation->customer_id !== $user->id) {
            abort(403);
        }

        // Handle different update actions
        $action = $request->input('action');

        switch ($action) {
            case 'send_message':
                $validated = $request->validate([
                    'message' => 'required|string',
                ]);

                ChatMessage::create([
                    'conversation_id' => $conversation->id,
                    'sender_id' => auth()->id(),
                    'message' => $validated['message'],
                ]);

                $conversation->update([
                    'last_message_at' => now(),
                    'status' => 'in_progress',
                ]);

                // Auto-assign to staff if not assigned
                if (!$conversation->staff_id && !auth()->user()->isCustomer()) {
                    $conversation->update(['staff_id' => auth()->id()]);
                }

                return back()->with('success', 'Pesan terkirim.');

            case 'assign':
                if (!auth()->user()->isStoreEmployee() && !auth()->user()->isAdmin() && !auth()->user()->isSuperAdmin()) {
                    abort(403);
                }

                $validated = $request->validate([
                    'staff_id' => 'nullable|exists:users,id',
                ]);

                $conversation->update([
                    'staff_id' => $validated['staff_id'] ?? auth()->id(),
                    'status' => 'in_progress',
                ]);

                return back()->with('success', 'Percakapan berhasil diassign.');

            case 'close':
                if (!auth()->user()->isStoreEmployee() && !auth()->user()->isAdmin() && !auth()->user()->isSuperAdmin()) {
                    abort(403);
                }

                $conversation->update(['status' => 'closed']);

                return back()->with('success', 'Percakapan ditutup.');

            default:
                return back()->with('error', 'Action tidak valid.');
        }
    }
}