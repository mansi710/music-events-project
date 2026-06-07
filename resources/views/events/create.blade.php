@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add Event</h2>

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

            <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Title <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="title"
                        value="{{ old('title') }}"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Enter Title">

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
                            {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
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

                <div class="mb-3">
                    <label class="form-label">
                        Image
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
                        class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description') }}</textarea>

                    @error('short_description')
                    <small class="text-danger d-block mt-1">
                        {{ $message }}
                    </small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label>Amount</label>

                    <input type="number"
                        name="amount"
                        step="0.01"
                        class="form-control @error('amount') is-invalid @enderror"
                        value="{{ old('amount') }}">
                    @error('amount')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Date</label>

                    <input type="date"
                        name="date"
                        class="form-control @error('date') is-invalid @enderror"
                        value="{{ old('date') }}"
                        min="{{ date('Y-m-d') }}">
                    @error('date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label>Artist</label>

                    <select name="artist_id"
                        class="form-control @error('artist_id') is-invalid @enderror">

                        <option value="">Select Artist</option>

                        @foreach($artists as $artist)
                        <option value="{{ $artist->id }}">
                            {{ $artist->name }}
                        </option>
                        @endforeach

                    </select>
                    @error('artist_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label>Venue</label>

                    <select name="venue_id"
                        class="form-control @error('venue_id') is-invalid @enderror">

                        <option value="">Select Venue</option>

                        @foreach($venues as $venue)
                        <option value="{{ $venue->id }}">
                            {{ $venue->name }}
                        </option>
                        @endforeach

                    </select>
                    @error('venue_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">
                    Save Event
                </button>

                <a href="{{ route('events.index') }}" class="btn btn-light">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>
@endsection