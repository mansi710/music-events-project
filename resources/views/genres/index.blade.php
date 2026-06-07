@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Genre List</h2>

        <a href="{{ route('genres.create') }}" class="btn btn-primary">
            + Create New Genre
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success" id="flash-message">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger" id="flash-message">
        {{ session('error') }}
    </div>
    @endif
    <div class="card">
        <div class="card-body">

            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th width="80">#</th>
                        <th>Genre Name</th>
                        <th width="180">Created At</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($genres as $genre)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $genre->name }}</td>

                        <td>
                            {{ $genre->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <a href="{{ route('genres.edit', $genre->id) }}"
                                class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('genres.destroy', $genre->id) }}"
                                method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this genre?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No genres found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            let flashMessage = document.getElementById('flash-message');

            if (flashMessage) {
                flashMessage.style.transition = "opacity 0.5s ease";
                flashMessage.style.opacity = "0";

                setTimeout(function() {
                    flashMessage.remove();
                }, 1000);
            }
        }, 2000);
    });
</script>