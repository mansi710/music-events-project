@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Event List</h2>

        <a href="{{ route('events.create') }}" class="btn btn-primary">
            + Create New event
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
                        <th width="80">Image</th>
                        <th>Title</th>
                        <th>Genre</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Artist</th>
                        <th>Venue</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($events as $event)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($event->image)
                            <img src="{{ asset('storage/'.$event->image) }}"
                                width="60"
                                height="60"
                                style="object-fit:cover;">
                            @endif
                        </td>
                        <td>{{ $event->title }}</td>

                        <td>{{ $event->genre->name ?? '-' }}</td>

                        <td>₹{{ number_format($event->amount, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</td>
                        <td>{{ $event->artist->name ?? '-' }}</td>

                        <td>{{ $event->venue->name ?? '-' }}</td>
                        <td>
                            {{ $event->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <a href="{{ route('events.edit', $event->id) }}"
                                class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('events.destroy', $event->id) }}"
                                method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this event?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            No events found.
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