@extends('layouts.app')
@section('title', 'Owner Dashboard | BoardingFinder')
@section('content')
<main class="container admin-page">
  <div class="owner-workspace">
    <aside class="owner-sidebar">
      <div class="owner-profile"><span class="owner-avatar"><i class="fa-solid fa-user-tie"></i></span><strong>{{ auth()->user()->name }}</strong><small>Boarding House Owner</small></div>
      <a class="active" href="{{ route('owner.dashboard') }}"><i class="fa-solid fa-gauge"></i> My dashboard</a>
      <a href="{{ route('owner.listings.create') }}"><i class="fa-solid fa-plus"></i> Add a property</a>
      <a href="{{ route('listings.index') }}"><i class="fa-solid fa-magnifying-glass"></i> View public listings</a>
      <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Log out</button></form>
    </aside>
    <section class="owner-main">
      <div class="admin-heading"><div><span class="section-kicker">Owner workspace</span><h1>My boarding houses</h1><p>Add properties and keep your listing information updated.</p></div><a class="btn" href="{{ route('owner.listings.create') }}"><i class="fa-solid fa-plus"></i> Add property</a></div>
      <div class="stats"><div class="stat"><i class="fa-solid fa-house"></i><div><strong>{{ $totalListings }}</strong><span>My listings</span></div></div><div class="stat"><i class="fa-solid fa-bed"></i><div><strong>{{ $availableSlots }}</strong><span>Available slots</span></div></div></div>
      <section class="panel"><h2>My property listings</h2><p class="note">You can only edit or archive properties created under your owner account.</p>
        <div class="table-scroll"><table class="admin-table"><thead><tr><th>Photo</th><th>Property</th><th>Location</th><th>Monthly rent</th><th>Slots</th><th>Actions</th></tr></thead><tbody>
          @forelse($listings as $listing)<tr><td class="tcell-img"><img src="{{ $listing->cover_url }}" alt="{{ $listing->name }}"></td><td><strong>{{ $listing->name }}</strong><small class="table-subtext">{{ $listing->room_type }}</small></td><td>{{ $listing->barangay ? $listing->barangay.', ' : '' }}{{ $listing->municipality }}</td><td>₱{{ number_format($listing->price) }}</td><td>{{ $listing->slots }}</td><td class="actions"><a class="icon-btn" href="{{ route('listings.show',$listing) }}" target="_blank" title="View"><i class="fa-solid fa-eye"></i></a><a class="icon-btn" href="{{ route('owner.listings.edit',$listing) }}" title="Edit"><i class="fa-solid fa-pen"></i></a><form class="inline" method="POST" action="{{ route('owner.listings.destroy',$listing) }}" onsubmit="return confirm('Archive this property? It will be hidden from the public and pending applications will be rejected.')">@csrf @method('DELETE')<button class="icon-btn danger" type="submit" title="Archive"><i class="fa-solid fa-box-archive"></i></button></form></td></tr>
          @empty<tr><td colspan="6" class="table-empty">You have no properties yet. Select “Add property” to create your first listing.</td></tr>@endforelse
        </tbody></table></div><div class="pagination-wrap">{{ $listings->onEachSide(1)->links() }}</div>
      </section>
      <section class="panel" style="margin-top:20px"><h2>Rental applications</h2><p class="note">Review renter requests for your own properties. Available slots decrease when you approve an application and come back when a renter cancels or you mark the tenant as vacated.</p>
        <div class="table-scroll"><table class="admin-table"><thead><tr><th>Applicant</th><th>Property</th><th>Move-in date</th><th>Contact</th><th>Status / action</th></tr></thead><tbody>
          @forelse($applications as $application)<tr><td><strong>{{ $application->full_name }}</strong><small class="table-subtext">{{ $application->applicant->email }}</small>@if($application->message)<small class="table-subtext">{{ $application->message }}</small>@endif</td><td>{{ $application->listing->name }}</td><td>{{ $application->preferred_move_in->format('M d, Y') }}</td><td>{{ $application->contact_number }}</td><td><span class="application-status {{ $application->status }}">{{ ucfirst($application->status) }}</span>@if($application->status === 'pending')<div class="application-actions"><form method="POST" action="{{ route('owner.applications.update',$application) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn btn-small" type="submit">Approve</button></form><form method="POST" action="{{ route('owner.applications.update',$application) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn btn-small btn-outline" type="submit">Reject</button></form></div>@endif @if($application->status === 'approved')<div class="application-actions"><form method="POST" action="{{ route('owner.applications.update',$application) }}" onsubmit="return confirm('Mark this tenant as moved out? One slot will be available again.')">@csrf @method('PATCH')<input type="hidden" name="status" value="vacated"><button class="btn btn-small btn-outline" type="submit">Mark as vacated</button></form></div>@endif</td></tr>
          @empty<tr><td colspan="5" class="table-empty">No rental applications received yet.</td></tr>@endforelse
        </tbody></table></div>
      </section>
    </section>
  </div>
</main>
@endsection
