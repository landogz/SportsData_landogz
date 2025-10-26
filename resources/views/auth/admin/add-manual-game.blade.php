@extends('layouts.default')
@section('content')
<div class="container mx-auto p-6">
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Add New Game</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('games.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-1">TOP TEAMS</label>
                <select name="main_team" id="main_team" class="w-full border rounded p-2" required>
                    <option value="">-- Select Team --</option>
                    @foreach($teamIds as $name => $id)
                        <option value="{{ $id }}" data-name="{{ $name }}">
                            {{ $name }} (ID: {{ $id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">VS TEAM</label>
                <select name="team_id" id="team_id" class="w-full border rounded p-2" required>
                    <option value="">-- Select Team --</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->team_id }}" data-name="{{ $team->team_name }}">
                            {{ $team->team_name }} (ID: {{ $team->team_id }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-1">Game Date</label>
                <input type="datetime-local" name="game_date" class="w-full border rounded p-2" required>
            </div>

            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Save Game
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    let teamSelect = document.getElementById("team_id");
    let teamNameInput = document.getElementById("team_name");

    teamSelect.addEventListener("change", function () {
        let selectedOption = teamSelect.options[teamSelect.selectedIndex];
        let teamName = selectedOption.getAttribute("data-name"); // ✅ reads data-name
        teamNameInput.value = teamName ?? "";
    });
});

</script>
@endsection
