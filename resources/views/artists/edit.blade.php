@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Artist</h2>

        <a href="{{ route('artists.index') }}" class="btn btn-secondary">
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

            <form action="{{ route('artists.update', $artist->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        Artist Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $artist->name) }}"
                        placeholder="Enter Artist Name">

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Artist
                </button>

                <a href="{{ route('artists.index') }}" class="btn btn-light">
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