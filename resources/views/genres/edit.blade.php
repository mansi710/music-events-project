@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Genre</h2>

        <a href="{{ route('genres.index') }}" class="btn btn-secondary">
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

            <form action="{{ route('genres.update', $genre->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        Genre Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $genre->name) }}"
                        placeholder="Enter Genre Name">

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Genre
                </button>

                <a href="{{ route('genres.index') }}" class="btn btn-light">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

<script>
setTimeout(() => {
    const alert = document.getElementById('flash-message');
    if(alert){
        alert.remove();
    }
}, 2000);
</script>
@endsection