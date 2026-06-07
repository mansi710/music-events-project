@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add Genre</h2>

        <a href="{{ route('genres.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>
  
    <div class="card">
        <div class="card-body">

            <form action="{{ route('genres.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Genre Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="Enter Genre Name">

                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Genre
                </button>

                <a href="{{ route('genres.index') }}" class="btn btn-light">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>
@endsection