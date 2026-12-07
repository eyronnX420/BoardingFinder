
@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">LANDLORD CENTER</span>
                <h1>Messages Inbox</h1>
                <p>View rental applications and conversations from interested renters.</p>
            </div>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="dashboard-card">
            @if($applications->count())
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Renter</th>
                                <th>Property</th>
                                <th>Application Status</th>
                                <th>Messages</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $application)
                                <tr>
                                    <td>
                                        <strong>{{ $application->applicant->name ?? 'Unknown Renter' }}</strong>
                                        <br>
                                        <small>{{ $application->applicant->email ?? '' }}</small>
                                    </td>
                                    <td>{{ $application->listing->name ?? 'Property' }}</td>
                                    <td>
                                        <span class="status-badge">
                                            {{ ucfirst($application->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $application->messages_count }}
                                    </td>
                                    <td>
                                        <a href="{{ route('messages.show', $application) }}" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-comments"></i> Open Conversation
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrapper">
                    {{ $applications->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-regular fa-comments"></i>
                    <h3>No conversations yet</h3>
                    <p>Messages from renters will appear here when they start a conversation about their application.</p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
