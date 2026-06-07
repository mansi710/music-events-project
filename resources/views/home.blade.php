
@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Music Events</h2>

    <form method="GET" action="{{ route('home') }}">
        <div class="row mb-4">

            <div class="col-md-3">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search Event"
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
                <select name="genre_id" class="form-select">
                    <option value="">All Genres</option>

                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}"
                            {{ request('genre_id') == $genre->id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="venue_id" class="form-select">
                    <option value="">All Venues</option>
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}"
                            {{ request('venue_id') == $venue->id ? 'selected' : '' }}>
                            {{ $venue->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="artist_id" class="form-select">
                    <option value="">All Artist</option>
                    @foreach($artists as $artist)
                        <option value="{{ $artist->id }}"
                            {{ request('artist_id') == $artist->id ? 'selected' : '' }}>
                            {{ $artist->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <input type="date"
                       name="date"
                       class="form-control"
                       value="{{ request('date') }}">
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary">
                    Filter
                </button>

                <a href="{{ route('home') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>

    <div class="row">

        @forelse($events as $event)

            <div class="col-md-3 mb-4">

                <div class="card h-100">

                    <img src="{{ asset('storage/'.$event->image) }}"
                         class="card-img-top"
                         style="height:220px;object-fit:cover;">

                    <div class="card-body">

                        <h5>{{ $event->title }}</h5>

                        <p>
                            <strong>Genre:</strong>
                            {{ $event->genre->name ?? '-' }}
                        </p>

                        <p>
                            <strong>Artist:</strong>
                            {{ $event->artist->name ?? '-' }}
                        </p>


                        <p>
                            <strong>Venue:</strong>
                            {{ $event->venue->name ?? '-' }}
                        </p>

                        <p>
                            <strong>Date:</strong>
                            {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                        </p>

                        <p>
                            <strong>Amount:</strong>
                            ₹{{ number_format($event->amount,2) }}
                        </p>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-warning">
                    No Events Found.
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-3">
        {{ $events->links() }}
    </div>

</div>

@endsection
