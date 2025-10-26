@extends('layouts.default')
@section('content')
<div class="container">
    <h4>Edit Game ({{ $game[0]->team_name }} VS {{ $game[1]->team_name }})</h4>
<a href="{{ route('cbfgames.index') }}" class="btn btn-secondary mb-3">
    ← Back to Games
</a>
    <form action="{{ url('/cbfupcoming-event/' . $game[0]->event_id . '/update-pair') }}" method="POST">
        @csrf
       {{-- Editable shared Game Date --}}
        <div class="card mb-3 p-3">
            <div class="row">
                <div class="col-md-4">
                    <label>Game Date</label>
                    <input 
                        type="datetime-local"
                        name="game_date"
                        class="form-control"
                        value="{{ \Carbon\Carbon::parse($game[0]->game_date)->format('Y-m-d\TH:i') }}"
                        required>
                </div>
            </div>
        </div>
        @foreach ($game as $index => $team)
            <div class="card mb-3 p-3">
                <!-- <h5>Team {{ $index + 1 }}: {{ $team->team_name }}</h5> -->
                <input type="hidden" name="event[{{ $index }}][id]" value="{{ $team->id }}">

                <div class="row">
                    <div class="col-md-4">
                        <label>Team Name</label>
                  <select name="event[{{ $index }}][team_id]" class="form-control">
                        <option value="">-- Select Team --</option>
                @foreach ($teams as $t)
                        <option value="{{ $t->team_id }}" {{ $team->team_id == $t->team_id ? 'selected' : '' }}>
                        {{ $t->team_name }}
                        </option>
                @endforeach
                    </select>


                    </div>
                    <div class="col-md-2">
                        <label>SU</label>
                        <input type="text" name="event[{{ $index }}][su]" class="form-control" value="{{ $team->su }}">
                    </div>
                    <div class="col-md-2">
                        <label>PF/PA</label>
                        <input type="text" name="event[{{ $index }}][pf_pa]" class="form-control" value="{{ $team->pf_pa }}">
                    </div>
                    <div class="col-md-2">
                        <label>Role</label>
                        <input type="text" name="event[{{ $index }}][role]" class="form-control" value="{{ $team->role }}">
                    </div>
                    <div class="col-md-2">
                        <label>Line</label>
                        <input type="text" name="event[{{ $index }}][line]" class="form-control" value="{{ $team->line }}">
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-2">
                        <label>OU</label>
                        <input type="text" name="event[{{ $index }}][ou]" class="form-control" value="{{ $team->ou }}">
                    </div>
                    <div class="col-md-2">
                        <label>RVNG</label>
                        <input type="text" name="event[{{ $index }}][rvng]" class="form-control" value="{{ $team->rvng }}">
                    </div>
                         <div class="col-md-3">
                        <label>ATS SERIES</label>
                        <input type="text" name="event[{{ $index }}][ats_series]" class="form-control" value="{{ $team->ats_series }}">
                    </div>
                        <div class="col-md-3">
                        <label>ATS SERIES</label>
                        <input type="text" name="event[{{ $index }}][mrt]" class="form-control" value="{{ $team->game_no_mrt }}">
                    </div>
                </div>
            </div>
           
        @endforeach

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

@endsection