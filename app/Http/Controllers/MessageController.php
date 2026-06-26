<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;


class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->get();

        return view('dashbord.pages.messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        $message->update(['view' => 'read']);

        $messages = Message::orderBy('created_at', 'desc')->get();

        return view('dashbord.pages.messages.index', compact('messages', 'message'));
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return to_route('message.index');
    }
}
