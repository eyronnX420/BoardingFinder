
@extends('layouts.app')

@section('content')
<style>
    .conversation-page {
        max-width: 950px;
        margin: 35px auto;
        padding: 0 18px;
    }

    .conversation-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .conversation-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0,0,0,.04);
    }

    .conversation-info {
        padding: 20px 24px;
        background: #f8faf9;
        border-bottom: 1px solid #e5e7eb;
    }

    .conversation-info h2 {
        margin: 0 0 6px;
        font-size: 20px;
    }

    .conversation-info p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .messages-list {
        min-height: 300px;
        max-height: 520px;
        overflow-y: auto;
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        background: #fff;
    }

    .message-row {
        display: flex;
        flex-direction: column;
        max-width: 75%;
        align-self: flex-start;
    }

    .message-row.mine {
        align-self: flex-end;
        align-items: flex-end;
    }

    .message-sender {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 5px;
    }

    .message-bubble {
        padding: 12px 16px;
        border-radius: 14px;
        background: #f1f5f9;
        color: #1e293b;
        line-height: 1.6;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .message-row.mine .message-bubble {
        background: #16834a;
        color: #fff;
        border-bottom-right-radius: 4px;
    }

    .message-time {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
    }

    .message-form {
        padding: 20px 24px;
        border-top: 1px solid #e5e7eb;
        background: #f8faf9;
    }

    .message-form textarea {
        width: 100%;
        min-height: 95px;
        padding: 13px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        resize: vertical;
        font: inherit;
        margin-bottom: 12px;
        box-sizing: border-box;
    }

    .message-form textarea:focus {
        outline: none;
        border-color: #16834a;
        box-shadow: 0 0 0 3px rgba(22,131,74,.1);
    }

    .message-form button {
        border: none;
        cursor: pointer;
    }

    .empty-messages {
        text-align: center;
        color: #64748b;
        margin: auto;
        padding: 45px 15px;
    }

    @media(max-width: 600px) {
        .message-row {
            max-width: 90%;
        }

        .conversation-info,
        .messages-list,
        .message-form {
            padding: 16px;
        }
    }
</style>

<div class="conversation-page">
    <div class="conversation-header">
        <div>
            <span class="eyebrow">BOARDINGFINDER MESSAGES</span>
            <h1>Conversation</h1>
            <p>Communicate about the rental application.</p>
        </div>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.applications.index') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Back to Applications
            </a>
        @elseif(auth()->user()->role === 'owner')
            <a href="{{ route('owner.messages.index') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Back to Inbox
            </a>
        @else
            <a href="{{ route('renter.applications') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> My Applications
            </a>
        @endif
    </div>

    <div class="conversation-card">
        <div class="conversation-info">
            <h2>{{ $application->listing->name ?? 'Boarding House' }}</h2>
            <p>
                Application with
                {{ auth()->user()->role === 'renter'
                    ? ($application->listing->owner_name ?? 'Landlord')
                    : ($application->applicant->name ?? 'Renter') }}
            </p>
            <p style="margin-top: 6px;">
                Application status:
                <strong>{{ ucfirst($application->status ?? 'pending') }}</strong>
            </p>
        </div>

        <div class="messages-list" id="messagesList">
            @forelse($application->messages as $message)
                @php
                    $isMine = (int) $message->sender_id === (int) auth()->id();
                @endphp

                <div class="message-row {{ $isMine ? 'mine' : '' }}">
                    <span class="message-sender">
                        {{ $isMine ? 'You' : ($message->sender->name ?? 'User') }}
                    </span>

                    <div class="message-bubble">{{ $message->message }}</div>

                    <span class="message-time">
                        {{ $message->created_at->format('M d, Y • h:i A') }}
                        @if($isMine && $message->read_at)
                            · Read
                        @endif
                    </span>
                </div>
            @empty
                <div class="empty-messages">
                    <i class="fa-regular fa-comments" style="font-size: 35px;"></i>
                    <h3>No messages yet</h3>
                    <p>Start the conversation by sending a message below.</p>
                </div>
            @endforelse
        </div>

        @if(auth()->user()->isAdmin())
            <p class="note" style="padding:14px">Read-only view for moderation. Administrators cannot send messages here.</p>
        @else
        <form class="message-form" method="POST" action="{{ route('messages.store', $application) }}">
            @csrf

            <label for="message"><strong>Your message</strong></label>

            <textarea
                id="message"
                name="message"
                maxlength="3000"
                placeholder="Type your message here..."
                required
            >{{ old('message') }}</textarea>

            @error('message')
                <p style="color: #dc2626; font-size: 13px; margin-bottom: 10px;">
                    {{ $message }}
                </p>
            @enderror

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-paper-plane"></i> Send Message
            </button>
        </form>
        @endif
    </div>
</div>

<script>
    const messagesList = document.getElementById('messagesList');

    if (messagesList) {
        messagesList.scrollTop = messagesList.scrollHeight;
    }
</script>
@endsection
