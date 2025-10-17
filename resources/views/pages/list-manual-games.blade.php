@extends('layouts.default')
@section('content')
<div class="container d-flex flex-column align-items-center">
    <h2 class="mb-4 text-center">Upcoming Games</h2>

    @if($games->isEmpty())
        <div class="alert alert-info text-center w-75">No games available.</div>
    @else
        <!-- ✅ Centered Table Wrapper -->
        <div class="table-responsive w-75">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Event</th>
                        <th>Game Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($games as $index => $game)
                        <tr>
                            <td>{{ ($games->currentPage() - 1) * $games->perPage() + $loop->iteration }}</td>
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
        </div>

        <!-- ✅ Centered Pagination -->
        <div class="d-flex justify-content-center mt-3 w-75">
            {{ $games->links() }}
        </div>
    @endif
</div>
@endsection
