@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Event</h2>

        <a href="{{ route('events.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    @if(session('error'))
    <div class="alert alert-danger" id="flash-message">
        {{ session('error') }}
    </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('events.update', $event->id) }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        Title <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="title"
                        value="{{ old('title', $event->title) }}"
                        class="form-control @error('title') is-invalid @enderror">

                    @error('title')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Genre <span class="text-danger">*</span>
                    </label>

                    <select name="genre_id"
                        class="form-select @error('genre_id') is-invalid @enderror">

                        <option value="">Select Genre</option>

                        @foreach($genres as $genre)
                        <option value="{{ $genre->id }}"
                            {{ old('genre_id', $event->genre_id) == $genre->id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                        @endforeach

                    </select>

                    @error('genre_id')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                @if($event->image)
                <div class="mb-3">
                    <label class="form-label">
                        Current Image
                    </label>
                    <br>

                    <img src="{{ asset('storage/'.$event->image) }}"
                        width="120"
                        class="img-thumbnail">
                </div>
                @endif
                <div class="mb-3">
                    <label class="form-label">
                        Change Image
                    </label>

                    <input type="file"
                        name="image"
                        class="form-control @error('image') is-invalid @enderror">

                    @error('image')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Short Description
                    </label>

                    <textarea name="short_description"
                        rows="4"
                        class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $event->short_description) }}</textarea>

                    @error('short_description')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Amount <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                        step="0.01"
                        name="amount"
                        value="{{ old('amount', $event->amount) }}"
                        class="form-control @error('amount') is-invalid @enderror">

                    @error('amount')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Date <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                        name="date"
                        value="{{ old('date', \Carbon\Carbon::parse($event->date)->format('Y-m-d')) }}"
                        class="form-control @error('date') is-invalid @enderror"
                        min="{{ date('Y-m-d') }}">

                    @error('date')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Artist <span class="text-danger">*</span>
                    </label>

                    <select name="artist_id"
                        class="form-select @error('artist_id') is-invalid @enderror">

                        <option value="">Select Artist</option>

                        @foreach($artists as $artist)
                        <option value="{{ $artist->id }}"
                            {{ old('artist_id') == $artist->id ? 'selected' : '' }}>
                            {{ $artist->name }}
                        </option>
                        @endforeach

                    </select>

                    @error('artist_id')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Venue <span class="text-danger">*</span>
                    </label>

                    <select name="venue_id"
                        class="form-select @error('venue_id') is-invalid @enderror">

                        <option value="">Select Venue</option>

                        @foreach($venues as $venue)
                        <option value="{{ $venue->id }}"
                            {{ old('venue_id', $event->venue_id) == $venue->id ? 'selected' : '' }}>
                            {{ $venue->name }}
                        </option>
                        @endforeach

                    </select>

                    @error('venue_id')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">
                    Update Event
                </button>

                <a href="{{ route('events.index') }}" class="btn btn-light">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

<script>
    setTimeout(function() {
        let msg = document.getElementById('flash-message');
        if (msg) {
            msg.style.display = 'none';
        }
    }, 2000);
</script>

@endsection