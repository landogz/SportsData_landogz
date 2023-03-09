@extends('layouts.default')
@section('content')

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix standing-page">
  <div class="container">
    <div class="row">
      <div class="col-xl-7 col-lg-7">
        <div class="breadcrumb-content">
          <h2>Team Standing</h2>
          <ul>
            <li>
              <a href="#">Home</a>
            </li>
            <li> Team Standing </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- breadcrumb end -->
<!-- standing begin -->
<div class="standing">
  <div class="container">
    <div class="filter-menu">

       <div class="row top-box">
        <div class="col-xl-6 col-lg-6">
          <div class="psrt-text">
                <h1> <strong>College Basketball Standings</strong></h1>
                <p>2022-2023</p>
          </div>
        </div>
        <div class="col-xl-3 col-lg-3">
          <div class="form-group">
            <select class="form-control select-rolan">
              <option>Regular Season</option>
            </select>
          </div>
        </div>
        <div class="col-xl-3 col-lg-3">
          <div class="form-group">
            <select class="form-control select-rolan">
              <option>2022-2023</option>
              <option>2021-2022</option>
              <option>2020-2021</option>
              <option>2019-2020</option>
              <option>2018-2019</option>
              <option>2017-2018</option>
              <option>2016-2017</option>
              <option>2015-2016</option>
              <option>2014-2015</option>
              <option>2013-2014</option>
              <option>2012-2013</option>
              <option>2011-2012</option>
              <option>2010-2011</option>
              <option>2009-2010</option>
              <option>2008-2009</option>
              <option>2007-2008</option>
              <option>2006-2007</option>
            </select>
          </div>
        </div>
      </div>


    </div>
    <div class="standing-list-cover">
      <div class="standing-team-list" style="overflow-x: scroll;">
        <h5 class="result-title"><a href="#">NBA</a> | <a href="#">NFL</a> | <a href="#">MLB</a> | <a href="#">NHL</a> | <a href="#">NCAAB</a> | <a href="#">NCAAF</a> | <a href="#">Soccer</a> | <a href="#">UFC</a> | <a href="#">WNBA</a> | <a href="#">CFL</a> | <a href="#">GOLF</a></h5>
        <br>
        <table class="table table-striped table-hover covers-CoversStandings-table" id="landogz_stand" >
          <thead>
            <tr style="background-color : #FF5400;">
              <th scope="col" style="border: 1px solid black !important;"><h5>Conferences</h5></th>
              <th title="Conference" scope="col" colspan="5" style="border: 1px solid black !important;">
                <h5>Straight Up</h5>
              </th>
              <th title="Conference" scope="col" colspan="6" style="border: 1px solid black !important;">
                <h5>Against The Spread</h5>
              </th>
              <th title="Over / Under" scope="col" colspan="3" style="border: 1px solid black !important;">
                <h5>L10 Streaks</h5>
              </th>
            </tr>
            <tr id="header_">
              <th scope="col" style="border-left: 1px solid black !important;"><strong>American Athletic</strong></th>
              <th title="Conference" scope="col">W L</th>
              <th title="Losses" scope="col">Home</th>
              <th title="Points For" scope="col">Away</th>
              <th title="Points Against" scope="col">Conf</th>
              <th title="Points Against" scope="col"></th>
              <th title="Conference" scope="col">ATS</th>
              <th title="Wins" scope="col">
                <select id="sel1">
                  <option id="2">ATS</option>
                  <option id="1">O/U</option>
                </select>
              </th>
              <th title="Losses" scope="col" id="cha_1">H-ATS</th>
              <th title="Points For" scope="col" id="cha_2">A-ATS</th>
              <th title="Points Against" scope="col">Conf</th>
              <th title="Points Against" scope="col"></th>
              <th title="Over / Under" scope="col">L10 SU</th>
              <th title="Over / Under" scope="col">L10 ATS</th>
              <th title="Over / Under" scope="col" style="border-right: 1px solid black !important;">L10 O/U</th>
            </tr>
          </thead>
          <tbody>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/ucf.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/central-florida-knights">Central Florida</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/cin.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/cincinnati-bearcats">Cincinnati</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/ecu.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/east-carolina-pirates">East Carolina</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/hou.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/houston-cougars">Houston</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/mem.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/memphis-tigers">Memphis</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/navy.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/navy-midshipmen">Navy</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/usf.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/south-florida-bulls">South Florida</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/smu.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/southern-methodist-mustangs">Southern Methodist</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/tem.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/temple-owls">Temple</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/tuln.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/tulane-green-wave">Tulane</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
            <tr class="landogzcenter">
              <td>
                <img src="https://img.covers.com/covers/data/new_logos/ncaaf/tlsa.png" onerror="CMG_Matchups.playerImageError(this)">
                <a asp-league="ncaaf" href="/sport/football/ncaaf/teams/main/tulsa-golden-hurricane">Tulsa</a>
              </td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2-1</td>
              <td>6-2-1</td>
              <td>4</td>
              <td>447</td>
              <td class="covers-landogz">6-2</td>
              <td></td>
              <td>6-2</td>
              <td>6-2</td>
              <td>6-2</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <span class="text-special">
      <b>Glossary Terms:</b>
      <b class="color-sec">W</b> = Wins, <b class="color-sec">T</b> = Ties, <b class="color-sec">Diff</b> = Point differental, <b class="color-sec">L</b> = Loses, <b class="color-sec">PTS</b> = Winning Percentage </span>
  </div>
</div>
<!-- standing end -->
<script type="text/javascript">
  document.getElementById('sel1').addEventListener('change', function() {
    if (this.value === 'ATS') {
      document.getElementById("cha_1").innerHTML = "H-ATS";
      document.getElementById("cha_2").innerHTML = "A-ATS";
    } else {
      document.getElementById("cha_1").innerHTML = "H-Ou";
      document.getElementById("cha_2").innerHTML = "A-Ou";
    }
  });
</script>
@endsection