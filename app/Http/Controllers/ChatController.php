<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use App\Models\ChatMessage;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $rooms = ChatRoom::with(['customer', 'chemist', 'latestMessage'])
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('is_read', false)
                      ->where('user_id', '!=', Auth::id());
            }])
            ->where('customer_id', $user->id)
            ->orWhere('chemist_id', $user->id)
            ->orderBy('last_message_at', 'desc')
            ->get();

        if ($user->isChemist()) {
            return view('chemist.chat.index', compact('rooms'));
        }

        return view('customer.chat.index', compact('rooms'));
    }

    public function show(ChatRoom $room)
    {
        $this->authorizeAccess($room);

        $messages = $room->messages()->with('user')->oldest()->get();
        
        // Mark messages as read
        $room->messages()->where('user_id', '!=', Auth::id())->update(['is_read' => true]);

        $otherUser = Auth::id() === $room->customer_id ? $room->chemist : $room->customer;

        return response()->json([
            'room' => $room->load(['customer', 'chemist']),
            'messages' => $messages,
            'other_user_online' => $otherUser->isOnline(),
        ]);
    }

    public function sendMessage(Request $request, ChatRoom $room)
    {
        $this->authorizeAccess($room);

        $request->validate([
            'message' => 'required|string',
        ]);

        $message = $room->messages()->create([
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        $room->update(['last_message_at' => now()]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'status' => 'Message sent!',
            'message' => $message->load('user'),
        ]);
    }

    public function initiateChat(Request $request)
    {
        $request->validate([
            'chemist_id' => 'required|exists:users,id',
        ]);

        $room = ChatRoom::firstOrCreate([
            'customer_id' => Auth::id(),
            'chemist_id' => $request->chemist_id,
        ]);

        return redirect()->route('chat.index', ['room' => $room->id]);
    }

    protected function authorizeAccess(ChatRoom $room)
    {
        $user = Auth::user();
        if ($room->customer_id !== $user->id && $room->chemist_id !== $user->id) {
            abort(403);
        }
    }
}
