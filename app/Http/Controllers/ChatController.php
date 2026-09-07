<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'customer') {

            $conversations = Conversation::where(
                'customer_id',
                $user->id
            )
                ->with('provider')
                ->latest('updated_at')
                ->get();

        } else {

            $conversations = Conversation::where(
                'provider_id',
                $user->id
            )
                ->with('customer')
                ->latest('updated_at')
                ->get();
        }

        return view(
            'chat.index',
            compact('conversations')
        );
    }

    public function show(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $conversation->load([
            'customer',
            'provider',
            'messages.sender',
        ]);

        return view(
            'chat.show',
            compact('conversation')
        );
    }

    public function start(User $provider)
    {
        abort_unless(
            $provider->role === 'provider',
            404
        );

        abort_unless(
            $provider->providerProfile?->status_verifikasi === 'verified',
            404
        );

        abort_unless(
            Auth::user()->role === 'customer',
            403
        );

        $conversation = Conversation::firstOrCreate([
            'customer_id' => Auth::id(),
            'provider_id' => $provider->id,
        ]);

        return redirect()->route(
            'chat.show',
            $conversation
        );
    }

    public function send(
        Request $request,
        Conversation $conversation
    ) {
        $this->authorizeConversation($conversation);

        $validated = $request->validate([
            'isi_pesan' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $conversation->messages()->create([
            'sender_id' => Auth::id(),
            'isi_pesan' => $validated['isi_pesan'],
            'waktu_kirim' => now(),
            'status' => 'sent',
        ]);

        $conversation->touch();

        return redirect()
            ->route('chat.show', $conversation)
            ->with('success', 'Pesan berhasil dikirim.');
    }

    private function authorizeConversation(
        Conversation $conversation
    ): void {
        abort_unless(
            $conversation->customer_id === Auth::id()
            || $conversation->provider_id === Auth::id(),
            403
        );
    }
}