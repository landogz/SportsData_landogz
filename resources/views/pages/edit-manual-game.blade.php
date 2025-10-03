@extends('layouts.default')
@section('content')
<div class="container mx-auto p-6">
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Edit Game</h2>

        <form method="POST" action="{{ route('games.update', $game->id) }}">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-1">Team</label>
                <select name="team_id" class="w-full border rounded p-2" required>
                    @foreach($teams as $team)
                        <option value="{{ $team->team_id }}" {{ $game->team_id == $team->team_id ? 'selected' : '' }}>
                            {{ $team->team_name }} (ID: {{ $team->team_id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Game Date</label>
                <input type="datetime-local" name="game_date" class="w-full border rounded p-2"
                       value="{{ \Carbon\Carbon::parse($game->game_date)->format('Y-m-d\TH:i') }}" required>
            </div>

            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Update Game
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
