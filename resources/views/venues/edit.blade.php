@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Venue</h2>

        <a href="{{ route('venues.index') }}" class="btn btn-secondary">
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

            <form action="{{ route('venues.update', $venue->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        Venue Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $venue->name) }}"
                        placeholder="Enter Venue Name">

                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Address <span class="text-danger">*</span>
                    </label>

                    <textarea name="address"
                        rows="4"
                        class="form-control @error('address') is-invalid @enderror"
                        placeholder="Enter Venue Address">{{ old('address', $venue->address) }}</textarea>

                    @error('address')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Contact Number <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="contact_number"
                        class="form-control @error('contact_number') is-invalid @enderror"
                        value="{{ old('contact_number', $venue->contact_number) }}"
                        placeholder="Enter Contact Number">

                    @error('contact_number')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Venue
                </button>

                <a href="{{ route('venues.index') }}" class="btn btn-light">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

<script>
    setTimeout(function() {
        let flashMessage = document.getElementById('flash-message');
        if (flashMessage) {
            flashMessage.remove();
        }
    }, 2000);
</script>
@endsection