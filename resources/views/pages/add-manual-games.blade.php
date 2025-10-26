@extends('layouts.default')
@section('content')
<div class="container">
<h4>ADD NEW EVENT</h4>
<a href="{{ route('cbfgames.index') }}" class="btn btn-secondary mb-3">
    ← Back to Games
</a>
    <form action="{{ route('cbfgames.store') }}" method="POST">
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
                        required>
                </div>
            </div>
        </div>
     
            <div class="card mb-3 p-3">
           

                <div class="row">
                    <div class="col-md-4">
                        <label>Top Team</label>
                  <select name="team1_id" class="form-control">
                        <option value="">-- Select Team --</option>
                    @foreach($teamIds as $name => $id)
                        <option value="{{ $id }}" data-name="{{ $name }}">
                            {{ $name }} (ID: {{ $id }})
                        </option>
                    @endforeach
      
                    </select>


                    </div>
                      <div class="col-md-2">
                    <label>SIDE</label>
                    <select name="team1_side" id="team1_side" class="form-control">
                        <option value="HOME">HOME</option>
                        <option value="AWAY">AWAY</option>
                    </select>
                    </div>
                    <div class="col-md-2">
                        <label>SU</label>
                        <input type="text" name="team1_su" class="form-control" >
                    </div>
                    <div class="col-md-2">
                        <label>PF/PA</label>
                        <input type="text" name="team1_pfpa" class="form-control" >
                    </div>
                    <div class="col-md-2">
                        <label>Role</label>
                        <input type="text" name="team1_role" class="form-control">
                    </div>
                
                </div>

                <div class="row mt-2">
                        <div class="col-md-2">
                        <label>Line</label>
                        <input type="text" name="team1_line" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>OU</label>
                        <input type="text" name="team1_ou" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>RVNG</label>
                        <input type="text" name="team1_rvng" class="form-control">
                    </div>
                     <div class="col-md-3">
                        <label>ATS SERIES</label>
                        <input type="text" name="team1_ats_series" class="form-control">
                    </div>
                      <div class="col-md-3">
                        <label>GAME NO MRT</label>
                        <input type="text" name="team1_mrt" class="form-control">
                    </div>
                </div>
            </div>
         
     
            <div class="card mb-3 p-3">
           

                <div class="row">
                    <div class="col-md-4">
                        <label>VS TEAM NAME</label>
                  <select name="team2_id" class="form-control">
                        <option value="">-- Select Team --</option>
                     @foreach($teams as $team)
                        <option value="{{ $team->team_id }}" data-name="{{ $team->team_name }}">
                            {{ $team->team_name }} (ID: {{ $team->team_id }})
                        </option>
                    @endforeach
      
                    </select>


                    </div>
                        <div class="col-md-2">
                    <label>SIDE</label>
                    <select name="team1_side" id="team1_side" class="form-control">
                        <option value="HOME">HOME</option>
                        <option value="AWAY">AWAY</option>
                    </select>
                    </div>
                    <div class="col-md-2">
                        <label>SU</label>
                        <input type="text" name="team2_su" class="form-control" >
                    </div>
                    <div class="col-md-2">
                        <label>PF/PA</label>
                        <input type="text" name="team2_pfpa" class="form-control" >
                    </div>
                    <div class="col-md-2">
                        <label>Role</label>
                        <input type="text" name="team2_role" class="form-control">
                    </div>
                   
                </div>

                <div class="row mt-2">
                     <div class="col-md-2">
                        <label>Line</label>
                        <input type="text" name="team2_line" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>OU</label>
                        <input type="text" name="team2_ou" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>RVNG</label>
                        <input type="text" name="team2_rvng" class="form-control">
                    </div>
                          <div class="col-md-3">
                        <label>ATS SERIES</label>
                        <input type="text" name="team2_ats_series" class="form-control">
                    </div>
                      <div class="col-md-3">
                        <label>GAME NO MRT</label>
                        <input type="text" name="team2_mrt" class="form-control">
                    </div>
                </div>
            </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function() {
    const team1Side = document.getElementById('team1_side');
    const team2Side = document.getElementById('team2_side');

    // Prevent running if elements are missing
    if (!team1Side || !team2Side) return;

    team1Side.addEventListener('change', function() {
        team2Side.value = (team1Side.value === 'HOME') ? 'AWAY' : 'HOME';
    });

    team2Side.addEventListener('change', function() {
        team1Side.value = (team2Side.value === 'HOME') ? 'AWAY' : 'HOME';
    });
});
</script>