@extends('layouts.default')
@section('content')
<div class="container mx-auto p-6">
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Games List</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

       <table class="min-w-full border border-gray-300">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-4 py-2">Event ID</th>
            <th class="border px-4 py-2">Team ID</th>
            <th class="border px-4 py-2">Team Name</th>
            <th class="border px-4 py-2">Game Date</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($games as $game)
            <tr>
                <td class="border px-4 py-2">{{ $game->event_id }}</td>
                <td class="border px-4 py-2">{{ $game->team_id }}</td>
                <td class="border px-4 py-2">{{ $game->team_name }}</td>
                <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($game->game_date)->format('Y-m-d H:i') }}</td>
                <td class="border px-4 py-2 text-center">
                    <a href="{{ route('games.edit', $game->id) }}" class="text-blue-600 hover:underline">Edit</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="border px-4 py-2 text-center text-gray-500">
                    No games found.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
    </div>
</div>
@endsection
