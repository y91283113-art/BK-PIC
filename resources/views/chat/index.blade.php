@extends('layouts.app')

@section('content')
<div class="chat-window">
    <div class="chat-header">
        Sesi Chat Konseling: 
        <strong>{{ $booking->siswa->nama ?? 'Siswa' }}</strong> 
        bersama Guru 
        <strong>{{ $booking->guru->nama ?? 'Guru' }}</strong>
    </div>
    
    <div class="chat-messages" style="max-height: 400px; overflow-y: auto; padding: 1rem; background: #f9fafb; display: flex; flex-direction: column;">
        @if($booking->chats->isEmpty())
            <p style="text-align: center; color: #9ca3af;">Belum ada pesan. Mulai kirim pesan pertama Anda sekarang.</p>
        @else
            @foreach($booking->chats as $chat)
                <div class="message {{ $chat->pengirim_id == Auth::id() ? 'sent' : 'received' }}" style="margin-bottom: 1rem; max-width: 70%; padding: 0.8rem; border-radius: 1rem; {{ $chat->pengirim_id == Auth::id() ? 'align-self: flex-end; background: var(--primary); color: white;' : 'align-self: flex-start; background: #e5e7eb; color: var(--dark);' }}">
                    <strong style="font-size: 0.75rem; display: block; opacity: 0.8;">{{ $chat->pengirim->name }}</strong>
                    <span>{{ $chat->isi_pesan }}</span>
                    <small style="font-size: 0.65rem; display: block; text-align: right; margin-top: 5px; opacity: 0.7;">{{ $chat->created_at->format('H:i') }}</small>
                </div>
            @endforeach
        @endif
    </div>
    
    <div class="chat-input-area" style="padding: 1rem; border-top: 1px solid #e5e7eb;">
        <form action="{{ route('chat.store', $booking->id) }}" method="POST" style="display: flex; gap: 1rem;">
            @csrf
            <input type="text" name="isi_pesan" placeholder="Ketik pesan disini..." required style="flex: 1; padding: 0.8rem; border: 1px solid #d1d5db; border-radius: 2rem;">
            <button type="submit" class="btn btn-primary" style="border-radius: 2rem; padding: 0.8rem 1.5rem;">Kirim</button>
        </form>
    </div>
</div>

<script>
    // Auto-scroll to bottom of chat
    const chatContainer = document.querySelector('.chat-messages');
    chatContainer.scrollTop = chatContainer.scrollHeight;
</script>
@endsection
