
@extends('layouts.app')

@section('title', 'My Applications | BoardingFinder')

@section('content')
<main class="container admin-page">
    <div class="admin-heading">
        <div>
            <span class="section-kicker">Renter workspace</span>
            <h1>My rental applications</h1>
            <p>Track the status of your applications to boarding houses.</p>
        </div>

        <a class="btn" href="{{ route('listings.index') }}">Find a place</a>
    </div>

    <section class="panel">
        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Location</th>
                        <th>Monthly rent</th>
                        <th>Move-in date</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Messages</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($applications as $application)
                        <tr>
                            <td>
                                <a class="link-more" href="{{ route('listings.show', $application->listing) }}">
                                    {{ $application->listing->name }}
                                </a>
                            </td>

                            <td>{{ $application->listing->municipality }}</td>

                            <td>₱{{ number_format($application->listing->price) }}</td>

                            <td>{{ $application->preferred_move_in->format('M d, Y') }}</td>

                            <td>
                                <span class="application-status {{ $application->status }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>

                            <td>{{ $application->created_at->format('M d, Y') }}</td>

                            <td>
                                <a class="btn btn-sm" href="{{ route('messages.show', $application) }}">
                                    <i class="fa-solid fa-comments"></i>
                                    Message Landlord
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-empty">
                                You have not submitted any rental applications yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $applications->links() }}
        </div>
    </section>
</main>
@endsection
