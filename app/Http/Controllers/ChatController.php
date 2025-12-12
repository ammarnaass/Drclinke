<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Message::class);

        $me = Auth::user();

        $users = User::query()
            ->where('id', '!=', $me->id)
            ->orderBy('name')
            ->get();

        $selectedUser = null;
        $messages = collect();

        if ($request->filled('user')) {
            $selectedUser = User::find($request->integer('user'));

            if ($selectedUser) {
                $messages = Message::query()
                    ->where(function ($q) use ($me, $selectedUser) {
                        $q->where('sender_id', $me->id)->where('recipient_id', $selectedUser->id);
                    })
                    ->orWhere(function ($q) use ($me, $selectedUser) {
                        $q->where('sender_id', $selectedUser->id)->where('recipient_id', $me->id);
                    })
                    ->orderBy('created_at')
                    ->get();

                Message::query()
                    ->where('sender_id', $selectedUser->id)
                    ->where('recipient_id', $me->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            }
        }

        return view('chat.index', [
            'users' => $users,
            'selectedUser' => $selectedUser,
            'messages' => $messages,
        ]);
    }

    public function send(Request $request, User $user)
    {
        $this->authorize('create', Message::class);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $user->id,
            'body' => $data['body'],
        ]);

        return redirect()->route('chat.index', ['user' => $user->id])->with('success', __('Message sent.'));
    }
}
