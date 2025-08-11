<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\ChatMessage;
use App\Models\Message;

class ChatController extends Controller
{
    public function sender()
    {
        $messages = Message::orderBy('created_at', 'asc')->get();
        $currentUser = 'User1'; // sender page username
        return view('sender', compact('messages', 'currentUser'));
    }

    public function receiver()
    {
        $messages = Message::orderBy('created_at', 'asc')->get();
        $currentUser = 'User2'; // receiver page username
        return view('receiver', compact('messages', 'currentUser'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'message'  => 'required|string|max:1000',
        ]);

        $msg = Message::create([
            'sender' => $request->username,
            'message'  => $request->message
        ]);

        // broadcast to all (including sender) so both pages receive the message
        broadcast(new ChatMessage($msg->sender, $msg->message))->toOthers();

        return response()->json(['status' => 'Message sent!']);
    }
}
