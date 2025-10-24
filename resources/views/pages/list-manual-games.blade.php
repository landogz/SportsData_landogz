@extends('layouts.default')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0 text-primary">
            <i class="bi bi-calendar2-event"></i> CBF Upcoming Games
        </h2>
        <a href="{{ route('cbf.create') }}" class="btn btn-dark shadow-sm px-4">
            <i class="bi bi-plus-circle"></i> Add New Game
        </a>
        
    </div>

    @if($games->isEmpty())
        <div class="alert alert-info">No games available.</div>
    @else
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Event ID</th>
                    <th>Event</th>
                    <th>Game Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($games as $index => $game)
                    <tr>
                        <td>{{ ($games->currentPage() - 1) * $games->perPage() + $loop->iteration }}</td>
                        <td>{{ $game['event_id'] }}</td>
                        <td>{{ $game['event_name'] }}</td>
                        <td>{{ \Carbon\Carbon::parse($game['game_date'])->format('M d, Y h:i A') }}</td>
                        <td>
                                  <a href="{{ route('cbfgames.edit', $game['event_id']) }}" class="btn btn-sm btn-primary">
                                Edit
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- ✅ Pagination Links -->
        <div class="d-flex justify-content-center mt-3">
            {{ $games->links() }}
        </div>

     
    @endif
</div>
@endsection
