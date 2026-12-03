@extends('layouts.app')
@section('title', 'About BoardingFinder')
@section('content')
<div class="page-head"><div class="container"><span class="section-kicker">About the project</span><h1>Helping people find a place to stay</h1><p>Local Boarding House Locator System</p></div></div>
<main class="section"><div class="container"><div class="about-block panel">
  <h2 class="about-first">Purpose</h2>
  <p>BoardingFinder is designed to help students, workers, and other individuals discover boarding houses in their preferred areas. Visitors can compare property information in one place before contacting an owner or arranging a visit.</p>
  <h2>Project objectives</h2>
  <ul><li>Provide a searchable directory of boarding houses.</li><li>Help visitors compare monthly prices, room types, amenities, and house rules.</li><li>Show available slots and property photos.</li><li>Display map pins when accurate coordinates are provided.</li><li>Give administrators a simple way to maintain listing information.</li></ul>
  <h2>Who can use BoardingFinder?</h2>
  <ul><li>Students looking for accommodation near their school.</li><li>Workers and commuters searching near their workplace.</li><li>Boarding house owners who want their property information to be easier to discover.</li></ul>
  <h2>How it works</h2>
  <ol><li>Search by property name, town, or address.</li><li>Filter by location, room type, monthly budget, and available slots.</li><li>Open a listing to view photos, amenities, rules, and location details.</li><li>Contact the owner to confirm current availability and arrange an in-person visit.</li></ol>
  <div class="notice-note"><i class="fa-solid fa-circle-info"></i><p>Sample listings and ratings are provided for demonstration. They are not verified real properties or endorsements. Confirm all prices, availability, address details, and house rules directly with the owner.</p></div>
  <a class="btn" style="margin-top:18px" href="{{ route('listings.index') }}">Explore boarding houses</a>
</div></div></main>
@endsection
