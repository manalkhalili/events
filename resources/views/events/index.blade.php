<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventify - Explore Events</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
@include('partials.navbar')
@include('partials.modal')

<header class="hero">
    <div class="hero-content">
        <span class="badge">Don't miss out!</span>
        <h1>Explore the <span class="highlight">vibrant events</span> happening locally and globally.</h1>
        <form action="{{ route('events.index') }}" method="GET" class="search-box">
            <input type="text" name="search" placeholder="Search events, categories, locations..." value="{{ request('search') }}">
            <button type="submit">Search</button>
        </form>
    </div>
</header>

<section class="section-container">
    <h2 class="section-title">Explore Categories</h2>
    <div class="category-slider">
        @foreach($categories as $category)
            <a href="?search={{ $category }}" class="category-pill">{{ $category }}</a>
        @endforeach
    </div>
</section>

<section class="section-container">
    <h2 class="section-title">Popular Events</h2>
    <div class="event-grid">
        @forelse($events as $event)
            <div class="event-card">

                <div class="card-body">
                    <h2 class="categorie">{{  $event->category}}</h2>
                    <span class="card-date">{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</span>
                    <h3>{{ $event->name }}</h3>
                    <p>{{$event->description}}</p>
                    <p>📍 {{ $event->location }}</p>


                </div>
            </div>
        @empty
            <p>No events found for "{{ request('search') }}".</p>
        @endforelse
    </div>
</section>
</body>
</html>
