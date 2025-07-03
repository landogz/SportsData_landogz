class GameView {
  async renderGamesList(notRotatedgames, rotatedgames, parentHtmlId) {
    try {
        if (!notRotatedgames || !rotatedgames) {
            throw new Error("Error during games data array creation!");
        }

        // Ensure navbar stays on top after page load
        window.addEventListener('load', () => {
          const navbar = document.getElementById('navbar');
          if (navbar) {
            navbar.style.position = 'fixed';
            navbar.style.zIndex = '9999';
          }
        });
        let rawbaseHtmlString;
        if (window.innerWidth <= 768) {
           rawbaseHtmlString = '<div style="display:flex"><div class="col-12 col-sm-12 col-lg-12 col-md-12"><div class="card p-3" style="display:none"><div class="d-flex justify-content-between" style="align-items:center"><div class="lines" style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamA%</strong></h6></div><div style="width:50%"><div style="display:flex;justify-content:space-between"><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/nyj.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/SF.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class="date-container"><div class="score-left" style="width:25%"><strong>%SPREAD%</strong></div><div class="text-center date-time-container" style="width:75%"><div class="date"><strong>%SHORTDATE%</strong></div><div class="time"><strong>%TIME% EST</strong></div></div><div class="score-right" style="width:25%"><strong>%TOTAL%</strong></div></div></div></div><div class="lines" style="height:100%;display:flex;justify-content:space-between;flex-direction:column" data-rotated-game-id="%rotatedGameId%"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-block d-md-none mb-2 mt-2 site-data-text text-center"></div><div class="d-flex justify-content-center mb-3 mt-3"><div class="d-flex"><form class="YDTSeriesRadioButtons" data-not-rotated-game-id="%notRotatedGameId%"><div class="filter-container"><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" class="form-check-input" name="opciones" value="YTD"><span class="custom-radio"></span>YTD<span class="info-icon" data-tooltip="Year To Date Statistics">i</span></label><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" name="opciones" value="SERIES" checked="checked"><span class="custom-radio"></span>Series<span class="info-icon" data-tooltip="Head to Head Series Statistics">i</span></label></div><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" name="opciones" value="PLY"><span class="custom-radio"></span>PLY<span class="info-icon" data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange" data-not-rotated-game-id="%notRotatedGameId%" data-tooltip="Update statistics based on selected filters" onclick="controlApplyFilters()" style="min-width:90px;padding:6px 10px;font-size:13px">Update Stats</button><button class="btn btn-blue" data-not-rotated-game-id="%notRotatedGameId%" data-tooltip="Reset all filters to default" onclick="controlClearFilters()" style="min-width:70px;padding:6px 10px;font-size:13px">Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1" data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block"><b class="role">%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-not-rotated-game-role="%homeAwayTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/nyj.png width="50"></div><span class="d-block"><b class="role">%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control homeAwayTeamA"><input id="%htmlId%" type="checkbox" class="custom-control-input home-away" data-not-rotated-game-role="%favoriteDogTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container" data-not-rotated-game-role="%homeAwayTeamA%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div><div class="text-center"><span class="d-block"><strong>ATS</strong></span><span class="d-block"><strong>OU</strong></span></div><div class="text-center stats-container" data-not-rotated-game-role="%favoriteDogTeamA%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1" data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block"><b class="role">%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input home-away" data-rotated-game-role="%homeAwayTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/SF.png width="50"></div><span class="d-block"><b class="role">%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control favoriteDogTeamB"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-rotated-game-role="%favoriteDogTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container" data-rotated-game-role="%homeAwayTeamB%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div><div class="text-center"><span class="d-block"><strong>ATS</strong></span><span class="d-block"><strong>OU</strong></span></div><div class="text-center stats-container" data-rotated-game-role="%favoriteDogTeamB%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1" data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block"><b class="role">%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-not-rotated-game-role="%somethingUpLeftTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/nyj.png width="50"></div><span class="d-block"><b class="role">%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control somethingDownLeftTeamA"><input id="%htmlId%" type="checkbox" class="custom-control-input favorite-dog" data-not-rotated-game-role="%somethingDownLeftTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container" data-not-rotated-game-role="%somethingUpLeftTeamA%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div><div class="text-center"><span class="d-block"><strong>ATS</strong></span><span class="d-block"><strong>OU</strong></span></div><div class="text-center stats-container" data-not-rotated-game-role="%somethingDownLeftTeamA%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1" data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block"><b class="role">%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input favorite-dog" data-rotated-game-role="%somethingUpRightTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/SF.png width="50"></div><span class="d-block"><b class="role">%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingDownRightTeamB"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-rotated-game-role="%somethingDownRightTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container" data-rotated-game-role="%somethingUpRightTeamB%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div><div class="text-center"><span class="d-block"><strong>ATS</strong></span><span class="d-block"><strong>OU</strong></span></div><div class="text-center stats-container" data-rotated-game-role="%somethingDownRightTeamB%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
        } else {
         rawbaseHtmlString = '<div style=display:flex><div class="col-12 col-sm-12 col-lg-12 col-md-12"><div class="card p-3"><div class="d-flex justify-content-between"style=align-items:center><div class=lines style=height:100%;display:flex;justify-content:space-between;flex-direction:column data-not-rotated-game-id=%notRotatedGameId%><h5 class=text-center><strong>SU</strong><span class=info-icon data-tooltip="Straight Up Record">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=SU><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class=info-icon data-tooltip="Against The Spread">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=ATS><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class=info-icon data-tooltip="Over/Under Record">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=OU><strong>%OUYearTallyTeamA%</strong></h6></div><div style=width:50%><div style=display:flex;justify-content:space-between><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class=logo-container><img alt=try class="d-block mx-auto img-fluid nbalogo-custom"height=80 src=img/nfllogo/nyj.png width=80></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class=logo-container><img alt=try class="d-block mx-auto img-fluid nbalogo-custom"height=80 src=img/nfllogo/SF.png width=80></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class=date-container><div class=score-left style=width:25%><strong>%SPREAD%</strong></div><div class="text-center date-time-container"style=width:75%><div class=date><strong>%SHORTDATE%</strong></div><div class=time><strong>%TIME% EST</strong></div></div><div class=score-right style=width:25%><strong>%TOTAL%</strong></div></div></div></div><div class=lines style=height:100%;display:flex;justify-content:space-between;flex-direction:column data-rotated-game-id=%rotatedGameId%><h5 class=text-center><strong>SU</strong><span class=info-icon data-tooltip="Straight Up Record">i</span></h5><h6 class=text-center data-rotated-game-vitals=SU><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class=info-icon data-tooltip="Against The Spread">i</span></h5><h6 class=text-center data-rotated-game-vitals=ATS><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class=info-icon data-tooltip="Over/Under Record">i</span></h5><h6 class=text-center data-rotated-game-vitals=OU><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-block d-md-none site-data-text text-center mt-2 mb-2"></div><div class="d-flex justify-content-center mb-3 mt-3"><div class=d-flex><form class=YDTSeriesRadioButtons data-not-rotated-game-id=%notRotatedGameId%><div class=filter-container><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio class=form-check-input name=opciones value=YTD><span class=custom-radio></span>YTD<span class=info-icon data-tooltip="Year To Date Statistics">i</span></label><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=SERIES checked><span class=custom-radio></span>Series<span class=info-icon data-tooltip="Head to Head Series Statistics">i</span></label></div><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=PLY><span class=custom-radio></span>PLY<span class=info-icon data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange"data-not-rotated-game-id=%notRotatedGameId% data-tooltip="Update statistics based on selected filters"onclick=controlApplyFilters()>Update Stats</button><button class="btn btn-blue"data-not-rotated-game-id=%notRotatedGameId% data-tooltip="Reset all filters to default"onclick=controlClearFilters()>Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingUpLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control homeAwayTeamA"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-not-rotated-game-role=%homeAwayTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role=%somethingUpLeftTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role=%homeAwayTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-rotated-game-role=%homeAwayTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingUpRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingUpRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role=%homeAwayTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role=%somethingUpRightTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingDownLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-not-rotated-game-role=%favoriteDogTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role=%somethingDownLeftTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role=%favoriteDogTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-rotated-game-role=%favoriteDogTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingDownRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingDownRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role=%favoriteDogTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role=%somethingDownRightTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
        }
        // let rawbaseHtmlString = '<div style=display:flex;><div class="col-12 col-lg-12 col-sm-12 col-md-12"><div class="card p-3" style="display:none;"><div class="d-flex justify-content-between" style="align-items: center;"><div class="lines" style="height: 100%; display: flex; justify-content: space-between; flex-direction: column;"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamA%</strong></h6></div><div style="width: 50%;"><div style="display: flex; justify-content: space-between;"><div class="teams text-center"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/nyj.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-none d-md-block">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="teams text-center"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/SF.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-none d-md-block">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class="date-container"><div class="score-left" style="width: 25%;"><strong>%SPREAD%</strong></div><div class="date-time-container text-center" style="width: 75%;"><div class="date"><strong>%SHORTDATE%</strong></div><div class="time"><strong>%TIME% EST</strong></div></div><div class="score-right" style="width: 25%;"><strong>%TOTAL%</strong></div></div></div></div><div class="lines" style="height: 100%; display: flex; justify-content: space-between; flex-direction: column;"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-flex justify-content-center mb-3 mt-3"><div class=d-flex><form class=YDTSeriesRadioButtons data-not-rotated-game-id=%notRotatedGameId%><div class="filter-container"><div class="radio-group"><label for=%htmlId%><input id=%htmlId% type=radio class="form-check-input" name=opciones value=1 checked><span class="custom-radio"></span>YTD<span class="info-icon" data-tooltip="Year To Date Statistics">i</span></label><div class="radio-group"><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=2><span class="custom-radio"></span>Series<span class="info-icon" data-tooltip="Head to Head Series Statistics">i</span></label></div><div class="radio-group"><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=3 disabled><span class="custom-radio"></span>PLY<span class="info-icon" data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange" style="min-width: 90px; padding: 6px 10px; font-size: 13px;" data-tooltip="Update statistics based on selected filters" data-not-rotated-game-id=%notRotatedGameId% onclick=controlApplyFilters()>Update Stats</button><button class="btn btn-blue" style="min-width: 70px; padding: 6px 10px; font-size: 13px;" data-tooltip="Reset all filters to default" data-not-rotated-game-id=%notRotatedGameId% onclick=controlClearFilters()>Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-not-rotated-game-id=%notRotatedGameId%><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input" data-not-rotated-game-role=%somethingUpLeftTeamA%> <label for=%htmlId% class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block ><b class="role">%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control homeAwayTeamA"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-not-rotated-game-role=%homeAwayTeamA%> <label for=%htmlId% class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-not-rotated-game-role=%somethingUpLeftTeamA% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class="text-center"><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div data-not-rotated-game-role=%homeAwayTeamA% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-rotated-game-role=%homeAwayTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingUpRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingUpRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-rotated-game-role=%homeAwayTeamB% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class="text-center"><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div data-rotated-game-role=%somethingUpRightTeamB% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingDownLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-not-rotated-game-role=%favoriteDogTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-not-rotated-game-role=%somethingDownLeftTeamA% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class="text-center"><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div data-not-rotated-game-role=%favoriteDogTeamA% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-rotated-game-role=%favoriteDogTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingDownRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingDownRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-rotated-game-role=%favoriteDogTeamB% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class="text-center"><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div data-rotated-game-role=%somethingDownRightTeamB% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
        const parentElement = document.querySelector("#" + parentHtmlId);
        //<div style="display:flex"><div class="col-12 col-sm-12 col-lg-12 col-md-12"><div class="card p-3"style="display:none"><div class="d-flex justify-content-between"style="align-items:center"><div class="lines"style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon"data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon"data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon"data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamA%</strong></h6></div><div style="width:50%"><div style="display:flex;justify-content:space-between"><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class="logo-container"><img alt="try"class="d-block mx-auto img-fluid nbalogo-custom"height="80"src=img/nfllogo/nyj.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class="logo-container"><img alt="try"class="d-block mx-auto img-fluid nbalogo-custom"height="80"src=img/nfllogo/SF.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class="date-container"><div class="score-left"style="width:25%"><strong>%SPREAD%</strong></div><div class="text-center date-time-container"style="width:75%"><div class="date"><strong>%SHORTDATE%</strong></div><div class="time"><strong>%TIME% EST</strong></div></div><div class="score-right"style="width:25%"><strong>%TOTAL%</strong></div></div></div></div><div class="lines"style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon"data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon"data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon"data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-flex justify-content-center mb-3 mt-3"><div class="d-flex"><form class="YDTSeriesRadioButtons"data-not-rotated-game-id="%notRotatedGameId%"><div class="filter-container"><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%"type="radio"class="form-check-input"checked name="opciones"value="1"><span class="custom-radio"></span>YTD<span class="info-icon"data-tooltip="Year To Date Statistics">i</span></label><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%"type="radio"name="opciones"value="2"><span class="custom-radio"></span>Series<span class="info-icon"data-tooltip="Head to Head Series Statistics">i</span></label></div><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%"type="radio"name="opciones"value="3"disabled><span class="custom-radio"></span>PLY<span class="info-icon"data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange"data-not-rotated-game-id="%notRotatedGameId%"data-tooltip="Update statistics based on selected filters"onclick="controlApplyFilters()"style="min-width:90px;padding:6px 10px;font-size:13px">Update Stats</button><button class="btn btn-blue"data-not-rotated-game-id="%notRotatedGameId%"data-tooltip="Reset all filters to default"onclick="controlClearFilters()"style="min-width:70px;padding:6px 10px;font-size:13px">Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%"type="checkbox"class="custom-control-input"data-not-rotated-game-role="%homeAwayTeamA%"> <label for="%htmlId%"class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height="50"src=img/nfllogo/nyj.png width="50"></div><span class=d-block ><b class="role">%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id="%htmlId%"type="checkbox"class="custom-control-input home-away"data-not-rotated-game-role="%homeAwayTeamA%"> <label for="%htmlId%"class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role="%homeAwayTeamA%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div><div class="text-center"><span class=d-block ><strong>ATS</strong></span> <span class=d-block ><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role="%favoriteDogTeamA%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%"type="checkbox"class="custom-control-input home-away"data-rotated-game-role="%homeAwayTeamB%"> <label for="%htmlId%"class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height="50"src=img/nfllogo/SF.png width="50"></div><span class=d-block ><b class="role">%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control favoriteDogTeamB"><input id="%htmlId%"type="checkbox"class="custom-control-input"data-rotated-game-role="%favoriteDogTeamB%"> <label for="%htmlId%"class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role="%homeAwayTeamB%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div><div class="text-center"><span class=d-block ><strong>ATS</strong></span> <span class=d-block ><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role="%favoriteDogTeamB%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%"type="checkbox"class="custom-control-input"data-not-rotated-game-role="%somethingUpLeftTeamA%"> <label for="%htmlId%"class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height="50"src=img/nfllogo/nyj.png width="50"></div><span class=d-block ><b class="role">%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control somethingDownLeftTeamA"><input id="%htmlId%"type="checkbox"class="custom-control-input favorite-dog"data-not-rotated-game-role="%somethingDownLeftTeamA%"> <label for="%htmlId%"class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role="%somethingUpLeftTeamA%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div><div class="text-center"><span class=d-block ><strong>ATS</strong></span> <span class=d-block ><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role="%somethingDownLeftTeamA%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%"type="checkbox"class="custom-control-input favorite-dog"data-rotated-game-role="%somethingUpRightTeamB%"> <label for="%htmlId%"class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height="50"src=img/nfllogo/SF.png width="50"></div><span class=d-block ><b class="role">%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingDownRightTeamB"><input id="%htmlId%"type="checkbox"class="custom-control-input"data-rotated-game-role="%somethingDownRightTeamB%"> <label for="%htmlId%"class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role="%somethingUpRightTeamB%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div><div class="text-center"><span class=d-block ><strong>ATS</strong></span> <span class=d-block ><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role="%somethingDownRightTeamB%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>
        //  this is where roles are swapped
        // let rawbaseHtmlString = '<div style="display:flex"><div class="col-12 col-sm-12 col-lg-12 col-md-12"><div class="card p-3"style="display:none"><div class="d-flex justify-content-between"style="align-items:center"><div class="lines"style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon"data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon"data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon"data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamA%</strong></h6></div><div style="width:50%"><div style="display:flex;justify-content:space-between"><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class="logo-container"><img alt="try"class="d-block mx-auto img-fluid nbalogo-custom"height="80"src=img/nfllogo/nyj.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class="logo-container"><img alt="try"class="d-block mx-auto img-fluid nbalogo-custom"height="80"src=img/nfllogo/SF.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class="date-container"><div class="score-left"style="width:25%"><strong>%SPREAD%</strong></div><div class="text-center date-time-container"style="width:75%"><div class="date"><strong>%SHORTDATE%</strong></div><div class="time"><strong>%TIME% EST</strong></div></div><div class="score-right"style="width:25%"><strong>%TOTAL%</strong></div></div></div></div><div class="lines"style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon"data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon"data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon"data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-flex justify-content-center mb-3 mt-3"><div class="d-flex"><form class="YDTSeriesRadioButtons"data-not-rotated-game-id="%notRotatedGameId%"><div class="filter-container"><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%"type="radio"class="form-check-input"checked name="opciones"value="1"><span class="custom-radio"></span>YTD<span class="info-icon"data-tooltip="Year To Date Statistics">i</span></label><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%"type="radio"name="opciones"value="2"><span class="custom-radio"></span>Series<span class="info-icon"data-tooltip="Head to Head Series Statistics">i</span></label></div><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%"type="radio"name="opciones"value="3"disabled><span class="custom-radio"></span>PLY<span class="info-icon"data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange"data-not-rotated-game-id="%notRotatedGameId%"data-tooltip="Update statistics based on selected filters"onclick="controlApplyFilters()"style="min-width:90px;padding:6px 10px;font-size:13px">Update Stats</button><button class="btn btn-blue"data-not-rotated-game-id="%notRotatedGameId%"data-tooltip="Reset all filters to default"onclick="controlClearFilters()"style="min-width:70px;padding:6px 10px;font-size:13px">Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%"type="checkbox"class="custom-control-input"data-not-rotated-game-role="%homeAwayTeamA%"> <label for="%htmlId%"class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height="50"src=img/nfllogo/nyj.png width="50"></div><span class=d-block ><b class="role">%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control homeAwayTeamA"><input id="%htmlId%"type="checkbox"class="custom-control-input home-away"data-not-rotated-game-role="%somethingUpLeftTeamA%"> <label for="%htmlId%"class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role="%homeAwayTeamA%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div><div class="text-center"><span class=d-block ><strong>ATS</strong></span> <span class=d-block ><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role="%somethingUpLeftTeamA%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%"type="checkbox"class="custom-control-input home-away"data-rotated-game-role="%homeAwayTeamB%"> <label for="%htmlId%"class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height="50"src=img/nfllogo/SF.png width="50"></div><span class=d-block ><b class="role">%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingUpRightTeamB"><input id="%htmlId%"type="checkbox"class="custom-control-input"data-rotated-game-role="%somethingUpRightTeamB%"> <label for="%htmlId%"class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role="%homeAwayTeamB%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div><div class="text-center"><span class=d-block ><strong>ATS</strong></span> <span class=d-block ><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role="%somethingUpRightTeamB%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%"type="checkbox"class="custom-control-input"data-not-rotated-game-role="%favoriteDogTeamA%"> <label for="%htmlId%"class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height="50"src=img/nfllogo/nyj.png width="50"></div><span class=d-block ><b class="role">%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control somethingDownLeftTeamA"><input id="%htmlId%"type="checkbox"class="custom-control-input favorite-dog"data-not-rotated-game-role="%somethingDownLeftTeamA%"> <label for="%htmlId%"class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role="%favoriteDogTeamA%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div><div class="text-center"><span class=d-block ><strong>ATS</strong></span> <span class=d-block ><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role="%somethingDownLeftTeamA%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block ><b class="role">%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%"type="checkbox"class="custom-control-input favorite-dog"data-rotated-game-role="%favoriteDogTeamB%"> <label for="%htmlId%"class="custom-control-label"></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height="50"src=img/nfllogo/SF.png width="50"></div><span class=d-block ><b class="role">%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingDownRightTeamB"><input id="%htmlId%"type="checkbox"class="custom-control-input"data-rotated-game-role="%somethingDownRightTeamB%"> <label for="%htmlId%"class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role="%favoriteDogTeamB%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div><div class="text-center"><span class=d-block ><strong>ATS</strong></span> <span class=d-block ><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role="%somethingDownRightTeamB%"><span class=d-block >0-0</span> <span class=d-block >0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
      //  this is updated from matchup
      // let rawbaseHtmlString = '<div style=display:flex><div class="col-12 col-sm-12 col-lg-12 col-md-12"><div class="card p-3"><div class="d-flex justify-content-between"style=align-items:center><div class=lines style=height:100%;display:flex;justify-content:space-between;flex-direction:column data-not-rotated-game-id=%notRotatedGameId%><h5 class=text-center><strong>SU</strong><span class=info-icon data-tooltip="Straight Up Record">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=SU><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class=info-icon data-tooltip="Against The Spread">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=ATS><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class=info-icon data-tooltip="Over/Under Record">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=OU><strong>%OUYearTallyTeamA%</strong></h6></div><div style=width:50%><div style=display:flex;justify-content:space-between><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class=logo-container><img alt=try class="d-block mx-auto img-fluid nbalogo-custom"height=80 src=img/nfllogo/nyj.png width=80></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class=logo-container><img alt=try class="d-block mx-auto img-fluid nbalogo-custom"height=80 src=img/nfllogo/SF.png width=80></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class=date-container><div class=score-left style=width:25%><strong>%SPREAD%</strong></div><div class="text-center date-time-container"style=width:75%><div class=date><strong>%SHORTDATE%</strong></div><div class=time><strong>%TIME% EST</strong></div></div><div class=score-right style=width:25%><strong>%TOTAL%</strong></div></div></div></div><div class=lines style=height:100%;display:flex;justify-content:space-between;flex-direction:column data-rotated-game-id=%rotatedGameId%><h5 class=text-center><strong>SU</strong><span class=info-icon data-tooltip="Straight Up Record">i</span></h5><h6 class=text-center data-rotated-game-vitals=SU><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class=info-icon data-tooltip="Against The Spread">i</span></h5><h6 class=text-center data-rotated-game-vitals=ATS><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class=info-icon data-tooltip="Over/Under Record">i</span></h5><h6 class=text-center data-rotated-game-vitals=OU><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-block d-md-none site-data-text text-center mt-2 mb-2"></div><div class="d-flex justify-content-center mb-3 mt-3"><div class=d-flex><form class=YDTSeriesRadioButtons data-not-rotated-game-id=%notRotatedGameId%><div class=filter-container><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio class=form-check-input name=opciones value=YTD><span class=custom-radio></span>YTD<span class=info-icon data-tooltip="Year To Date Statistics">i</span></label><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=SERIES checked><span class=custom-radio></span>Series<span class=info-icon data-tooltip="Head to Head Series Statistics">i</span></label></div><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=PLY><span class=custom-radio></span>PLY<span class=info-icon data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange"data-not-rotated-game-id=%notRotatedGameId% data-tooltip="Update statistics based on selected filters"onclick=controlApplyFilters()>Update Stats</button><button class="btn btn-blue"data-not-rotated-game-id=%notRotatedGameId% data-tooltip="Reset all filters to default"onclick=controlClearFilters()>Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingUpLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control homeAwayTeamA"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-not-rotated-game-role=%homeAwayTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role=%somethingUpLeftTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role=%homeAwayTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-rotated-game-role=%homeAwayTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingUpRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingUpRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role=%homeAwayTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role=%somethingUpRightTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingDownLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-not-rotated-game-role=%favoriteDogTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role=%somethingDownLeftTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role=%favoriteDogTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-rotated-game-role=%favoriteDogTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingDownRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingDownRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role=%favoriteDogTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role=%somethingDownRightTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
        let baseHtmlString = rawbaseHtmlString.replace(/<img alt=""/g, `<img alt="try"`); // modified line
        let markup = "";
        let htmlId = 0;
        let scope = "SERIES"; //new code line

        const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute("content") : "";

        // Check if user is logged in - now awaiting the async call
        const isLoggedIn = await this.checkIfUserIsLoggedIn();

        // Tooltip mapping for role labels (case-insensitive)
        const roleTooltips = {
          'off home': 'Previous Game Site Statistics',
          'off away': 'Previous Game Site Statistics',
          'off fav': 'Previous Line Role Statistics',
          'off dog': 'Previous Line Role Statistics',
          'home': 'Playing at Home Statistics',
          'away': 'Playing on the Road Statistics',
          'fav': 'Favorite Statistics [Minus Points]',
          'dog': 'Underdog Statistics [Plus Points]'
        };
        // Helper to add info-icon to a label (case-insensitive)
        function labelWithTooltip(label) {
          let cleanLabel = label.trim();
          // Normalize whitespace and lowercase for tooltip lookup
          const tooltipKey = cleanLabel.replace(/\s+/g, ' ').toLowerCase();
          const tooltip = roleTooltips[tooltipKey] || '';
          // Debug log
          // console.log('Label:', cleanLabel, 'Tooltip key:', tooltipKey, 'Tooltip:', tooltip);
          if (tooltip) {
            // Remove data-tooltip attribute from the info-icon span
            return `${cleanLabel}`;
          }
          return cleanLabel;
        }

        // Only display the first game
        if (notRotatedgames.length > 0) {
            let element = notRotatedgames[0];
            markup = baseHtmlString;
            markup = markup.replaceAll("%notRotatedGameId%", element[0]);
            markup = markup.replaceAll("%rotatedGameId%", rotatedgames[0][0]);

            let teamID = element[1].iTeamID; // Extract team ID dynamically
            let teamID2 = element[1].iFoeID;
            try {
                const response = await fetch('/getLogo', {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ teamID: teamID, teamID2: teamID2 })
                });

                const data = await response.json();
                
                if (!data.team1_city || !data.team1_name) {
                    console.error('Missing team data:', data);
                    return;
                }

                if (data.team1_logo) {
                  let nbateamname1 = data.team1_name.replace(data.team1_city, "").trim();
                  let nbateamname2 = data.team2_name.replace(data.team2_city, "").trim();
                    
                    // Create a temporary div to verify replacements
                    let tempMarkup = markup;
                    tempMarkup = tempMarkup.replace(/src=img\/nfllogo\/nyj.png/g, `src=${data.team1_logo}`);
                    tempMarkup = tempMarkup.replace(/src=img\/nfllogo\/SF.png/g, `src=${data.team2_logo}`);
                    tempMarkup = tempMarkup.replace(/%teamCityA%/g, data.team1_city);
                    tempMarkup = tempMarkup.replace(/%teamNameA%/g, nbateamname1);
                    tempMarkup = tempMarkup.replace(/%teamCityB%/g, data.team2_city);
                    tempMarkup = tempMarkup.replace(/%teamNameB%/g, nbateamname2);
                    tempMarkup = tempMarkup.replace(/%teamAbbrA%/g, data.team1_abbr);
                    tempMarkup = tempMarkup.replace(/%teamAbbrB%/g, data.team2_abbr);
                    
                    markup = tempMarkup;
                }
            } catch (error) {
                console.error("Error fetching logo:", error);
            }
            let dateString = element[1].dEventDate;
            let date = new Date(dateString);

            // Format date as "Feb 22"
            let shortDate = date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });

            // Format time as "8:05"
            let time = date.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: false });

            markup = markup.replaceAll("%SHORTDATE%", shortDate);
            markup = markup.replaceAll("%TIME%", time);
            markup = markup.replaceAll("%OUYearTallyTeamA%", this.formatStatistic(element[1][scope].tOUYearTally)); // modified line
            markup = markup.replaceAll("%ATSYearTallyTeamA%", this.formatStatistic(element[1][scope].tATSYearTally)); // modified line
            markup = markup.replaceAll("%SUYearTallyTeamA%", this.formatStatistic(element[1][scope].tSUYearTally)); // modified line
            markup = markup.replaceAll("%OUYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1][scope].tOUYearTally)); // modified line
            markup = markup.replaceAll("%ATSYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1][scope].tATSYearTally)); // modified line
            markup = markup.replaceAll("%SUYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1][scope].tSUYearTally)); // modified line
            markup = markup.replaceAll("%teamA%", element[1].iRotationID);
            markup = markup.replaceAll("%teamB%", rotatedgames[0][1].iRotationID);

            let sortedRoles = this.AssignGameRoles(element[1].colGameRoles);
           

          sortedRoles = this.AssignGameRoles(element[1].colGameRoles);

      
          markup = markup.replaceAll("%nameTeamB%", this.formatTeamName(element[1].tFoeName));

          if(sortedRoles[2] == 'OFF_ROAD')
          {
            markup = markup.replaceAll(
              "%somethingUpLeftTeamALabel%",
              "off Away"
            );
          }
          else{
            markup = markup.replaceAll(
              "%somethingUpLeftTeamALabel%",
              "off Home"
            );
          }
       

          markup = markup.replaceAll(
            "%somethingUpLeftTeamALabel%",
            labelWithTooltip(sortedRoles[2] ? sortedRoles[2].replace("OFF_HOME", "off HOME").replace("OFF_ROAD", "off AWAY") : "Not set")
          );

          markup = markup.replaceAll(
            "%somethingUpLeftTeamA%",
            sortedRoles[2] ? sortedRoles[2] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replaceAll(
            "%homeAwayTeamALabel%",
            labelWithTooltip(sortedRoles[0] ? sortedRoles[0].replace("_", " ") : "Not set")
          );
          markup = markup.replaceAll(
            "%homeAwayTeamA%",
            sortedRoles[0] ? sortedRoles[0] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replaceAll(
            "%homeAwayTeamBLabel%",
            labelWithTooltip(sortedRoles[4] ? sortedRoles[4].replace("_", " ") : "Not set")
          );
          markup = markup.replaceAll(
            "%homeAwayTeamB%",
            sortedRoles[4] ? sortedRoles[4] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);

          if( sortedRoles[6] == 'OFF_ROAD')
          {
            markup = markup.replaceAll(
              "%somethingUpRightTeamBLabel%",
              "off Away"
            );
          }
          else{
            markup = markup.replaceAll(
              "%somethingUpRightTeamBLabel%",
              "off Home"
            );
          }
         

          markup = markup.replaceAll(
            "%somethingUpRightTeamBLabel%",
            labelWithTooltip(sortedRoles[6] ? sortedRoles[6].replace("OFF_HOME", "off HOME").replace("OFF_ROAD", "off AWAY") : "Not set")
          );

          markup = markup.replaceAll(
            "%somethingUpRightTeamB%",
            sortedRoles[6] ? sortedRoles[6] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);

          if(sortedRoles[3] == 'OFF_FAVORITE')
          {
            markup = markup.replaceAll(
              "%somethingDownLeftTeamALabel%",
              'off Fav'
            );
          }
          else{
            markup = markup.replaceAll(
              "%somethingDownLeftTeamALabel%",
              'off Dog'
            );
          }
        

          markup = markup.replaceAll(
            "%somethingDownLeftTeamALabel%",
            labelWithTooltip(sortedRoles[3] ? sortedRoles[3].replace("OFF_FAVORITE", "off FAV").replace("OFF_DOG", "off DOG") : "Not set")
          );

          markup = markup.replaceAll(
            "%somethingDownLeftTeamA%",
            sortedRoles[3] ? sortedRoles[3] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);
          
           
          const favDogTeamALabel = sortedRoles[1] ? sortedRoles[1].replace("FAVORITE", "FAV").replace("DOG", "DOG") : "Not set";
          const favDogTeamBLabel = sortedRoles[5] ? sortedRoles[5].replace("FAVORITE", "FAV").replace("DOG", "DOG") : "Not set";

          markup = markup.replaceAll(
            "%favoriteDogTeamALabel%",
            favDogTeamBLabel
          );
          markup = markup.replaceAll(
            "%favoriteDogTeamA%",
            sortedRoles[1] ? sortedRoles[1] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replaceAll(
            "%favoriteDogTeamBLabel%",
            favDogTeamALabel
          );
          markup = markup.replaceAll(
            "%favoriteDogTeamB%",
            sortedRoles[5] ? sortedRoles[5] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);

          if(sortedRoles[7] == 'OFF_DOG')
          {
            markup = markup.replaceAll(
              "%somethingDownRightTeamBLabel%",
              "off Dog" 
            );
          }
          else{
            markup = markup.replaceAll(
              "%somethingDownRightTeamBLabel%",
              "off Fav" 
            );
          }
         

          markup = markup.replaceAll(
            "%somethingDownRightTeamBLabel%",
            labelWithTooltip(sortedRoles[7] ? sortedRoles[7].replace("OFF_FAVORITE", "off FAV").replace("OFF_DOG", "off DOG") : "Not set")
          );

          markup = markup.replaceAll(
            "%somethingDownRightTeamB%",
            sortedRoles[7] ? sortedRoles[7] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);

          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);

          markup = markup.replaceAll("%SPREAD%", "-10.5");
          markup = markup.replaceAll("%TOTAL%", "-225.5");

          rawbaseHtmlString = rawbaseHtmlString.replace(
            /<button class="btn btn-orange"([^>]*)>Update Stats<\/button>/,
            '<button class="btn btn-orange" style="min-width: 90px; padding: 6px 10px; font-size: 13px;"$1>Update Stats</button>'
          );
          rawbaseHtmlString = rawbaseHtmlString.replace(
            /<button class="btn btn-blue"([^>]*)>Reset<\/button>/,
            '<button class="btn btn-blue" style="min-width: 70px; padding: 6px 10px; font-size: 13px;"$1>Reset</button>'
          );

          // Add info-icon tooltips to all role labels
          markup = markup.replace(/<b class=role>([^<]*)<\/b>/g, (match, label) => {
            return `<b class=role>${labelWithTooltip(label)}</b>`;
          });
          parentElement.insertAdjacentHTML("beforeend", markup);
          
          // Create a flex container for the side-by-side layout
          const flexContainer = document.createElement('div');
          flexContainer.className = 'nba-matchup-flex-container';
          flexContainer.style.display = 'flex';
          flexContainer.style.width = '100%';
          flexContainer.style.marginTop = '25px';
          flexContainer.style.height = '100%';
          
          // Create the main game content (75%)
          const mainContent = document.createElement('div');
          mainContent.className = 'main-game-content';
          mainContent.style.flex = '0 0 78%';
          mainContent.style.maxWidth = '78%';
          
          // Move all existing content to the main content div
          while (parentElement.firstChild) {
            mainContent.appendChild(parentElement.firstChild);
          }
          
          // Add the main content to the flex container
          flexContainer.appendChild(mainContent);
          
          // Create the schedule panel (25%)
          const schedulePanel = document.createElement('div');
          schedulePanel.className = 'schedule-panel';
          schedulePanel.style.flex = '0 0 22%';
          schedulePanel.style.maxWidth = '22%';
          schedulePanel.style.background = 'white';
          schedulePanel.style.borderRadius = '10px';
          schedulePanel.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
          schedulePanel.style.padding = '15px';
          
          // Add content to the schedule panel
          schedulePanel.innerHTML = `
            <div class="todays-schedule-header" style="margin-top: 20px;background-color: #C9082A; color: white; padding: 10px 15px; border-radius: 22px; text-align: center; margin-bottom: 31px; width: 100%; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
              <h5 style="font-size: 16px; margin: 0; font-weight: 600;">Schedule</h5>
            </div>
             <div style="display: flex;justify-content: center;align-items: center;gap: 10px;margin-bottom: 27px;margin-top: 0px;">
                <a href="#nba"><img src="/img/logos/nba_.png" alt="NBA" style="width: 50px; height: 50px;"></a> | 
                <a href="#nfl"><img src="/img/logos/nfl_.jpg" alt="NFL" style="width: 50px; height: 50px;"></a>
              </div>
              <br>
            <div class="schedule-games">
              <!-- Games will be loaded here -->
            </div>
          `;
          
          // Add the schedule panel to the flex container
          flexContainer.appendChild(schedulePanel);
          
          // Add responsive behavior for smaller screens
          const mediaQuery = window.matchMedia('(max-width: 991px)');
          const handleMediaChange = (e) => {
            if (e.matches) {
              // On smaller screens
              flexContainer.style.flexDirection = 'column';
              mainContent.style.flex = '0 0 100%';
              mainContent.style.maxWidth = '100%';
              mainContent.style.paddingRight = '0';
              schedulePanel.style.flex = '0 0 100%';
              schedulePanel.style.maxWidth = '100%';
              schedulePanel.style.marginTop = '25px';
            } else {
              // On larger screens
              flexContainer.style.flexDirection = 'row';
              mainContent.style.flex = '0 0 80%';
              mainContent.style.maxWidth = '80%';
              mainContent.style.paddingRight = '10px';
              schedulePanel.style.flex = '0 0 20%';
              schedulePanel.style.maxWidth = '20%';
              schedulePanel.style.marginTop = '0';
            }
          };
          
          // Initial check
          handleMediaChange(mediaQuery);
          // Add listener for window resize
          mediaQuery.addListener(handleMediaChange);
          
          // Add the entire container to the parent element
          parentElement.appendChild(flexContainer);

          // Fetch and display today's games
          await this.fetchAndDisplayTodayGames(schedulePanel.querySelector('.schedule-games'));
          
          // --- START: MOBILE ACCORDION FOR EACH BOX ---
          function setupMobileIndividualAccordions() {
            if (window.innerWidth <= 767) {
              const boxes = document.querySelectorAll('.col-12.col-lg-6.col-sm-12.col-md-6');
              if (boxes.length < 4) return;
              // Prevent duplicate accordion
              if (document.querySelector('.mobile-stats-accordion')) return;
              // Create accordion container
              const accordionContainer = document.createElement('div');
              accordionContainer.className = 'mobile-stats-accordion';
              // For each box, wrap in accordion item
              boxes.forEach((box, idx) => {
                const accordionItem = document.createElement('div');
                accordionItem.className = 'mobile-accordion-item';
                // Create header (use first child label and logo as header)
                const header = document.createElement('div');
                header.className = 'mobile-accordion-header';
                // Try to get the label and logo for header
                // Remove info icon (i) from label if present
                let roles = box.querySelectorAll('b.role');
                let label1 = roles[0] ? roles[0].innerText.trim() : `Box ${idx + 1}`;
                let label2 = roles[1] ? roles[1].innerText.trim() : '';
                
                label1 = label1.replace(/\s*i\s*$/, ''); // Remove trailing 'i' if present
                label2 = label2.replace(/\s*i\s*$/, ''); // Remove trailing 'i' if present
                const logoImg = box.querySelector('img');
                // Professional header markup: label left, logo center, chevron right
                header.innerHTML = `
                  <div class="header-label-logo">
                    <span class="header-label">${label1}</span>
                    ${logoImg ? `<span class="header-logo">${logoImg.outerHTML}</span>` : ''}
                    
                  </div>
                  <span class="header-chevron"><svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 8L10 12L14 8" stroke="#17408B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                `;
                // Hide the logo in the box content if present
                if (logoImg) logoImg.style.display = 'none';
                // Content
                const content = document.createElement('div');
                content.className = 'mobile-accordion-content';
                content.appendChild(box);
                // Only first box open by default
                if (idx === 0) {
                  content.style.display = 'block';
                  header.classList.add('active');
                  header.querySelector('.header-chevron').classList.add('open');
                } else {
                  content.style.display = 'none';
                }
                // Click handler: toggle this box only
                header.addEventListener('click', function() {
                  const isOpen = content.style.display === 'block';
                  if (isOpen) {
                    content.style.display = 'none';
                    header.classList.remove('active');
                    header.querySelector('.header-chevron').classList.remove('open');
                  } else {
                    content.style.display = 'block';
                    header.classList.add('active');
                    header.querySelector('.header-chevron').classList.add('open');
                  }
                });
                accordionItem.appendChild(header);
                accordionItem.appendChild(content);
                accordionContainer.appendChild(accordionItem);
              });
              // Insert accordion before the first box's parent
              const row = document.querySelector('.justify-content-center.mx-0.row');
              if (row) {
                row.parentNode.insertBefore(accordionContainer, row);
                row.style.display = 'none'; // Hide original row on mobile
              }
            }
          }
          setupMobileIndividualAccordions();
          // --- END: MOBILE ACCORDION FOR EACH BOX ---

          /* Add CSS for mobile accordion */
          const style = document.createElement('style');
          style.innerHTML = `
          @media (max-width: 767px) {
            .mobile-stats-accordion {
              width: 100%;
              margin-bottom: 20px;
            }
            .mobile-accordion-item {
              border-bottom: 1px solid #eee;
              margin-bottom: 12px;
              border-radius: 14px;
              box-shadow: 0 2px 10px rgba(23,64,139,0.07);
              background: #fff;
              overflow: hidden;
            }
            .mobile-accordion-header {
              background: #f8f9fa;
              padding: 16px 20px 16px 18px;
              font-weight: 700;
              font-size: 18px;
              display: flex;
              align-items: center;
              justify-content: space-between;
              cursor: pointer;
              border-radius: 14px 14px 0 0;
              border: none;
              color: #17408B;
              transition: background 0.18s, box-shadow 0.18s;
              box-shadow: 0 1px 2px rgba(23,64,139,0.04);
              position: relative;
            }
            .mobile-accordion-header:hover {
              background: #e9ecef;
              box-shadow: 0 2px 8px rgba(23,64,139,0.10);
            }
            .mobile-accordion-header.active {
              background: #e9ecef;
            }
            .header-label-logo {
              display: flex;
              align-items: center;
              gap: 12px;
            }
            .header-label {
              font-size: 17px;
              font-weight: 700;
              color: #17408B;
              letter-spacing: 0.01em;
            .mobile-accordion-header img {
              width: 32px;
              height: 32px;
              margin-left: 10px;
              object-fit: contain;
              display: inline-block;
            }
            .mobile-accordion-content {
              background: #fff;
              padding: 0 0 18px 0;
              border-radius: 0 0 8px 8px;
              border: 1px solid #dee2e6;
              border-top: none;
              display: none;
            }
          }
          `;
          document.head.appendChild(style);
          
        } else {
          // No games available message
          console.log(notRotatedgames);
          parentElement.insertAdjacentHTML("beforeend", '<div class="no-games-message text-center p-4"><h4>No games available' +  '     '+ notRotatedgames.length+ '        ' + '</h4></div>');
        }
      }
    catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }

  // Check if user is logged in
  async checkIfUserIsLoggedIn() {
    try {
      const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
      const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute("content") : "";

      const response = await fetch('/check-auth', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        }
      });

      const data = await response.json();
      return data.isLoggedIn;
    } catch (error) {
      console.error('Error checking auth status:', error);
      return false;
    }
  }

  AssignGameRoles(asortedGameRoles) {
    /*get the asorted roles and return them ordered first the four roles for game "A" to be placed in the interface left to right and up to down, and then the four roles for team "B" to be placed in the interface left to right and up to down.
    
    The order is:
    
    1st Home/away team "A"
    2nd Favorite/Doug team "A"
    3rd off_Road/off_home team "A"
    4th off_favorite/off_doug team "A"
    5th Home/away team "B"
    6th Favorite/Doug team "B"
    7th off_Road/off_home team "B"
    8th off_favorite/off_doug team "B"
    */
    try {
      let sortedRoles = [];

      asortedGameRoles.forEach((element) => {
        switch (element) {
          case "HOME":
            sortedRoles[0] = "HOME";
            break;
          case "AWAY":
            sortedRoles[0] = "AWAY";
            break;
          case "FAVORITE":
            sortedRoles[1] = "FAVORITE";
            break;
          case "DOG":
            sortedRoles[1] = "DOG";
            break;
          case "OFF_HOME":
            sortedRoles[2] = "OFF_HOME";
            break;
          case "OFF_ROAD":
            sortedRoles[2] = "OFF_ROAD";
            break;
          case "OFF_FAVORITE":
            sortedRoles[3] = "OFF_FAVORITE";
            break;
          case "OFF_DOG":
            sortedRoles[3] = "OFF_DOG";
            break;
          case "vs HOME":
            sortedRoles[4] = "HOME";
            break;
          case "vs AWAY":
            sortedRoles[4] = "AWAY";
            break;
          case "vs FAVORITE":
            sortedRoles[5] = "FAVORITE";
            break;
          case "vs DOG":
            sortedRoles[5] = "DOG";
            break;
          case "vs OFF_HOME":
            sortedRoles[6] = "OFF_HOME";
            break;
          case "vs OFF_ROAD":
            sortedRoles[6] = "OFF_ROAD";
            break;
          case "vs OFF_FAVORITE":
            sortedRoles[7] = "OFF_FAVORITE";
            break;
          case "vs OFF_DOG":
            sortedRoles[7] = "OFF_DOG";
            break;
          default:
            break;
        }
      });

      return sortedRoles;
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }

  manageHomeAwayFavoriteDogCheckboxes(homeAwayOrFavoriteDog) {
    try {
      const classes = Array.from(event.target.classList);

      if (
        event.target.type === "checkbox" &&
        classes.includes(homeAwayOrFavoriteDog)
      ) {
        let checkboxes = document.querySelectorAll(
          `input[type="checkbox"].custom-control-input.${homeAwayOrFavoriteDog}`
        );
        let closestCheckbox = null;
        let closestDistance = Infinity;

        checkboxes.forEach(function (checkbox) {
          if (checkbox !== event.target) {
            let distance = Math.abs(
              event.target.getBoundingClientRect().top -
                checkbox.getBoundingClientRect().top
            );
            if (distance < closestDistance) {
              closestDistance = distance;
              closestCheckbox = checkbox;
            }
          }
        });
        if (closestCheckbox) {
          if (event.target.checked) {
            closestCheckbox.checked = true;
          } else {
            closestCheckbox.checked = false;
          }
        }
      }
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }

  clearGameInformationFromDom(notRotatedGameId, rotatedGameId) {
    try {
      /*const notRotatedGameRoles = document.querySelectorAll(
        `[data-not-rotated-game-id="${notRotatedGameId}"] b.role`
      );*/

      const notRotatedGameRoles = document.querySelectorAll(
        `[data-not-rotated-game-id="${notRotatedGameId}"] div.custom-checkbox.custom-control input[type="checkbox"].custom-control-input`
      );

      /*const notRotatedGameRolesArray = Array.from(notRotatedGameRoles).map(
        (elemento) => elemento.textContent
      );*/

      const notRotatedGameRolesArray = Array.from(notRotatedGameRoles).map(
        (elemento) => elemento.getAttribute("data-not-rotated-game-role")
      );

      const notRotatedGameRoleValues = document.querySelectorAll(
        `[data-not-rotated-game-id="${notRotatedGameId}"] div.custom-checkbox.custom-control input[type="checkbox"].custom-control-input`
      );

      const notRotatedGameRoleValuesArray = [];
      notRotatedGameRoleValues.forEach(function (element) {
        element.checked = false;
        notRotatedGameRoleValuesArray.push(false);
      });

      const notRotatedGameDomInfo = {
        notRotatedGameId: notRotatedGameId,
        notRotatedGameRoles: notRotatedGameRolesArray,
        notRotatedGameRoleValues: notRotatedGameRoleValuesArray,
      };

      // --------------------- rotatedGame dom information
      /*const rotatedGameRoles = document.querySelectorAll(
        `[data-rotated-game-id="${rotatedGameId}"] b.role`
      );*/

      const rotatedGameRoles = document.querySelectorAll(
        `[data-rotated-game-id="${rotatedGameId}"] div.custom-checkbox.custom-control input[type="checkbox"].custom-control-input`
      );

      /*const rotatedGameRolesArray = Array.from(rotatedGameRoles).map(
        (elemento) => elemento.textContent
      );*/

      const rotatedGameRolesArray = Array.from(rotatedGameRoles).map(
        (elemento) => elemento.getAttribute("data-rotated-game-role")
      );

      const rotatedGameRoleValues = document.querySelectorAll(
        `[data-rotated-game-id="${rotatedGameId}"] div.custom-checkbox.custom-control input[type="checkbox"].custom-control-input`
      );

      const rotatedGameRoleValuesArray = [];
      rotatedGameRoleValues.forEach(function (element) {
        element.checked = false;
        rotatedGameRoleValuesArray.push(false);
      });

      const rotatedGameDomInfo = {
        rotatedGameId: rotatedGameId,
        rotatedGameRoles: rotatedGameRolesArray,
        rotatedGameRoleValues: rotatedGameRoleValuesArray,
      };
      //--------------------- YTD or Series
      // const ytdSeriesValues = document.querySelector(
      //   `[data-not-rotated-game-id="${notRotatedGameId}"] input[type="radio"]`
      // ); // deleted code
      const scopeDomElement = document.querySelector(
        `[data-not-rotated-game-id="${notRotatedGameId}"] input[type="radio"][value="SERIES"]`
      ); //new code line
      scopeDomElement.checked = true; //new code line
      const scope = scopeDomElement.value; //new code line

       // let ytdSeries = "YTD"; // deleted
      // ytdSeriesValues.checked = true; // deleted

    // return [notRotatedGameDomInfo, rotatedGameDomInfo, ytdSeries]; // deleted
    return [notRotatedGameDomInfo, rotatedGameDomInfo, scope]; //new code line
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }
  renderGameForcastInformation(
    notRotatedGameId,
    notRotatedGameRoles,
    notRotatedGameRolesForcast,
    notRotatedGameVitals, //new code line
    notRotatedGameVitalValues, //new code line
    rotatedGameId,
    rotatedGameRoles,
    rotatedGameRolesForcast,
    rotatedGameVitals, //new code line
    rotatedGameVitalValues //new code line
  ) {
    try {
         /* New code block*/

         let suVitalIndex = notRotatedGameVitals.findIndex(
          (element) => element == "tSUYearTally"
        );
  
        if (suVitalIndex >= 0) {
          const notRotatedGameSU = document.querySelector(
            `[data-not-rotated-game-id="${notRotatedGameId}"] [data-not-rotated-game-vitals="SU"] strong`
          );
  
          notRotatedGameSU.textContent = notRotatedGameVitalValues[suVitalIndex];
        }
  
        let atsVitalIndex = notRotatedGameVitals.findIndex(
          (element) => element == "tATSYearTally"
        );
  
        if (atsVitalIndex >= 0) {
          const notRotatedGameATS = document.querySelector(
            `[data-not-rotated-game-id="${notRotatedGameId}"] [data-not-rotated-game-vitals="ATS"] strong`
          );
  
          notRotatedGameATS.textContent =
            notRotatedGameVitalValues[atsVitalIndex];
        }
  
        let ouVitalIndex = notRotatedGameVitals.findIndex(
          (element) => element == "tOUYearTally"
        );
  
        if (ouVitalIndex >= 0) {
          const notRotatedGameOU = document.querySelector(
            `[data-not-rotated-game-id="${notRotatedGameId}"] [data-not-rotated-game-vitals="OU"] strong`
          );
  
          notRotatedGameOU.textContent = notRotatedGameVitalValues[ouVitalIndex];
        }
  
        suVitalIndex = rotatedGameVitals.findIndex(
          (element) => element == "tSUYearTally"
        );
  
        if (suVitalIndex >= 0) {
          const rotatedGameSU = document.querySelector(
            `[data-rotated-game-id="${rotatedGameId}"] [data-rotated-game-vitals="SU"] strong`
          );
          rotatedGameSU.textContent = rotatedGameVitalValues[suVitalIndex];
        }
  
        atsVitalIndex = rotatedGameVitals.findIndex(
          (element) => element == "tATSYearTally"
        );
  
        if (atsVitalIndex >= 0) {
          const rotatedGameATS = document.querySelector(
            `[data-rotated-game-id="${rotatedGameId}"] [data-rotated-game-vitals="ATS"] strong`
          );
          rotatedGameATS.textContent = rotatedGameVitalValues[atsVitalIndex];
        }
  
        ouVitalIndex = rotatedGameVitals.findIndex(
          (element) => element == "tOUYearTally"
        );
  
        if (ouVitalIndex >= 0) {
          const rotatedGameOU = document.querySelector(
            `[data-rotated-game-id="${rotatedGameId}"] [data-rotated-game-vitals="OU"] strong`
          );
          rotatedGameOU.textContent = rotatedGameVitalValues[ouVitalIndex];
        }
  
        /* End new code block*/ 

      for (let index = 0; index < notRotatedGameRoles.length; index++) {
        let role = notRotatedGameRoles[index];
        const atsOu = document.querySelector(
          `[data-not-rotated-game-id="${notRotatedGameId}"] div[data-not-rotated-game-role="${role}"]`
        );

        if (atsOu) {
          if (
            notRotatedGameRolesForcast[index] &&
            !notRotatedGameRolesForcast[index] == ""
          ) {
            atsOu.children[0].style.color = percentageColor(
              notRotatedGameRolesForcast[index].tATSTally.match(/\((\d+)%\)/)[1]
            );
            if (atsOu.children[0].style.color != mediumRangePercentageColor) {
              atsOu.children[0].style.fontWeight = "bold";
            }
              //New code block
              else {
                atsOu.children[0].style.fontWeight = "normal";
              }
              //End new code block
            atsOu.children[0].textContent =
              notRotatedGameRolesForcast[index].tATSTally;

            atsOu.children[1].style.color = percentageColor(
              notRotatedGameRolesForcast[index].tOUTally.match(/\((\d+)%\)/)[1]
            );
            if (atsOu.children[1].style.color != mediumRangePercentageColor) {
              atsOu.children[1].style.fontWeight = "bold";
            }
             //New code block
             else {
              atsOu.children[1].style.fontWeight = "normal";
            }
            //End new code block
            atsOu.children[1].textContent =
              notRotatedGameRolesForcast[index].tOUTally;
          } else {
            atsOu.children[0].textContent = " ";
            atsOu.children[1].textContent = " ";
          }
        }
      }

      for (let index = 0; index < rotatedGameRoles.length; index++) {
              let role = rotatedGameRoles[index];
              const atsOu = document.querySelector(
                `[data-rotated-game-id="${rotatedGameId}"] div[data-rotated-game-role="${role}"]`
              );
      console.log("sulod");
              if (atsOu) {
                if (
                  rotatedGameRolesForcast[index] &&
                  !rotatedGameRolesForcast[index] == ""
                ) {
                  atsOu.children[0].style.color = percentageColor(
                    rotatedGameRolesForcast[index].tATSTally.match(/\((\d+)%\)/)[1]
                  );
                  if (atsOu.children[0].style.color != mediumRangePercentageColor) {
                    atsOu.children[0].style.fontWeight = "bold";
                  }
                  //New code block
                  else {
                    atsOu.children[0].style.fontWeight = "normal";
                  }
                  //End new code block
                  atsOu.children[0].textContent =
                    rotatedGameRolesForcast[index].tATSTally;
                  atsOu.children[1].style.color = percentageColor(
                    rotatedGameRolesForcast[index].tOUTally.match(/\((\d+)%\)/)[1]
                  );
                  if (atsOu.children[1].style.color != mediumRangePercentageColor) {
                    atsOu.children[1].style.fontWeight = "bold";
                  }
                  //New code block
                  else {
                    atsOu.children[1].style.fontWeight = "normal";
                  }
                  //End new code block
                  atsOu.children[1].textContent =
                    rotatedGameRolesForcast[index].tOUTally;
                } else {
                  atsOu.children[0].textContent = " ";
                  atsOu.children[1].textContent = " ";
                }
              }
            }
          } catch (error) {
            console.error(error);
          }
        }
        getGameInformationFromDom(notRotatedGameId, rotatedGameId) {
          try {
            // --------------------- notRotatedGame dom information
            /*const notRotatedGameRoles = document.querySelectorAll(
              `[data-not-rotated-game-id="${notRotatedGameId}"] b.role`
            );*/
      
            const notRotatedGameRoles = document.querySelectorAll(
              `[data-not-rotated-game-id="${notRotatedGameId}"] div.custom-checkbox.custom-control input[type="checkbox"].custom-control-input`
            );
      
            /*const notRotatedGameRolesArray = Array.from(notRotatedGameRoles).map(
              (elemento) => elemento.textContent
            );*/
      
            const notRotatedGameRolesArray = Array.from(notRotatedGameRoles).map(
              (elemento) => elemento.getAttribute("data-not-rotated-game-role")
            );
      
            const notRotatedGameRoleValues = document.querySelectorAll(
              `[data-not-rotated-game-id="${notRotatedGameId}"] div.custom-checkbox.custom-control input[type="checkbox"].custom-control-input`
            );
      
            const notRotatedGameRoleValuesArray = [];
            notRotatedGameRoleValues.forEach(function (element) {
              notRotatedGameRoleValuesArray.push(element.checked);
            });
      
            const notRotatedGameDomInfo = {
              notRotatedGameId: notRotatedGameId,
              notRotatedGameRoles: notRotatedGameRolesArray,
              notRotatedGameRoleValues: notRotatedGameRoleValuesArray,
            };
            // --------------------- rotatedGame dom information
            /*const rotatedGameRoles = document.querySelectorAll(
              `[data-rotated-game-id="${rotatedGameId}"] b.role`
            );*/
      
            const rotatedGameRoles = document.querySelectorAll(
              `[data-rotated-game-id="${rotatedGameId}"] div.custom-checkbox.custom-control input[type="checkbox"].custom-control-input`
            );
      
            /*const rotatedGameRolesArray = Array.from(rotatedGameRoles).map(
              (elemento) => elemento.textContent
            );*/
      
            const rotatedGameRolesArray = Array.from(rotatedGameRoles).map(
              (elemento) => elemento.getAttribute("data-rotated-game-role")
            );
      
            const rotatedGameRoleValues = document.querySelectorAll(
              `[data-rotated-game-id="${rotatedGameId}"] div.custom-checkbox.custom-control input[type="checkbox"].custom-control-input`
            );
      
            const rotatedGameRoleValuesArray = [];
            rotatedGameRoleValues.forEach(function (element) {
              rotatedGameRoleValuesArray.push(element.checked);
            });
      
            const rotatedGameDomInfo = {
              rotatedGameId: rotatedGameId,
              rotatedGameRoles: rotatedGameRolesArray,
              rotatedGameRoleValues: rotatedGameRoleValuesArray,
            };
            //--------------------- YTD, Series or PLY
            // const ytdSeriesValues = document.querySelector(
            //   `[data-not-rotated-game-id="${notRotatedGameId}"] input[type="radio"]`
            // ); // deleted code
            const scope = document.querySelector(
              `[data-not-rotated-game-id="${notRotatedGameId}"] input[type="radio"]:checked`
            ).value; //new code line
      
            // let ytdSeries = ""; // deleted
      
            // if (ytdSeriesValues.checked) { // deleted
            //   ytdSeries = "YTD"; // deleted
            // } else { // deleted
            //   ytdSeries = "SERIES"; // deleted
            // }
      
            // return [notRotatedGameDomInfo, rotatedGameDomInfo, ytdSeries]; // deleted
            return [notRotatedGameDomInfo, rotatedGameDomInfo, scope]; //new code line
          } catch (error) {
            console.error(error);
            /*gameView.renderError(error);*/
          }
        }

  renderGameForcastInformation(
    notRotatedGameId,
    notRotatedGameRoles,
    notRotatedGameRolesForcast,
    notRotatedGameVitals, //new code line
    notRotatedGameVitalValues, //new code line
    rotatedGameId,
    rotatedGameRoles,
    rotatedGameRolesForcast,
    rotatedGameVitals, //new code line
    rotatedGameVitalValues //new code line
  ) {
    try {
      for (let index = 0; index < notRotatedGameRoles.length; index++) {
        let role = notRotatedGameRoles[index];
        const atsOu = document.querySelector(
          `[data-not-rotated-game-id="${notRotatedGameId}"] div[data-not-rotated-game-role="${role}"]`
        );

        if (atsOu) {
          if (
            notRotatedGameRolesForcast[index] &&
            !notRotatedGameRolesForcast[index] == ""
          ) {
            atsOu.children[0].innerHTML =
              this.formatStatistic(notRotatedGameRolesForcast[index].tATSTally);
            atsOu.children[1].innerHTML =
              this.formatStatistic(notRotatedGameRolesForcast[index].tOUTally);
          } else {
            atsOu.children[0].innerHTML = " ";
            atsOu.children[1].innerHTML = " ";
          }
        }
      }

      for (let index = 0; index < rotatedGameRoles.length; index++) {
        let role = rotatedGameRoles[index];
        const atsOu = document.querySelector(
          `[data-rotated-game-id="${rotatedGameId}"] div[data-rotated-game-role="${role}"]`
        );

        if (atsOu) {
          if (
            rotatedGameRolesForcast[index] &&
            !rotatedGameRolesForcast[index] == ""
          ) {
            atsOu.children[0].innerHTML =
              this.formatStatistic(rotatedGameRolesForcast[index].tATSTally);
            atsOu.children[1].innerHTML =
              this.formatStatistic(rotatedGameRolesForcast[index].tOUTally);
          } else {
            atsOu.children[0].innerHTML = " ";
            atsOu.children[1].innerHTML = " ";
          }
        }
      }
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }

  getCurrentNotRotatedGameIdFromDomTarget(domEventTarget) {
    try {
      const currentNotRotatedGameId = domEventTarget.getAttribute(
        "data-not-rotated-game-id"
      );
      return currentNotRotatedGameId;
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }

  addHandlerSearchGames(handler) {
    try {
      window.addEventListener("load", handler);
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }

  addHandlerHomeAwayFavoriteDogCheckboxes(handler) {
    try {
      window.addEventListener("click", handler);
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }

  formatStatistic(statistic) {
    if (!statistic) return "0-0";
    
    // Extract the percentage if it exists
    const match = statistic.match(/(\d+-\d+)\s*\((\d+)%\)/);
    if (match) {
      const [_, record, percentage] = match;
      // const percentageNum = parseInt(percentage);
      // let colorClass = '';
      
      // // New threshold structure:
      // // ≥ 70% = high-percentage (blue)
      // // ≤ 69% = low-percentage (orange)
      // if (percentageNum >= 70) {
      //   colorClass = 'high-percentage';
      // } else {
      //   colorClass = 'low-percentage';
      // }
      
      // return `${record} <span class="${colorClass}">(${percentage}%)</span>`;
      return record;
    }
    
    return statistic;
  }

  formatTeamName(teamName) {
    if (!teamName) return "";
    
    // Check if the team name contains a space (city and team name)
    if (teamName.includes(" ")) {
      // Replace the space with a line break
      return teamName.replace(" ", "<br>");
    }
    
    return teamName;
  }

  /*renderError(error) {
    const div = document.querySelector(".errorMessage");
    if (div) {
      div.innerHTML = `<span>Name: ${error}</span>`;
      div.style.visibility = "visible";
    } else {
      div.style.visibility = "hidden";
    }
  }*/
 
  // Add new method to fetch and display today's games
  async fetchAndDisplayTodayGames(container, sportId = 2, leagueId = 3) {
    try {
      const response = await fetch(`/fetch-today-games?sport_id=${sportId}&league_id=${leagueId}`);
      const data = await response.json();

      // Display the actual date from the controller below the NBA/NFL logos
      if (data.date) {
        // Find the schedule panel
        const schedulePanel = container.closest('.schedule-panel');
        if (schedulePanel) {
          // Find the logo row
          const logoRow = schedulePanel.querySelector('div[style*="align-items: center;gap: 10px"]');
          // Find or create the date div right after the logo row
          let dateDiv = null;
          if (logoRow) {
            // Check if the next sibling is the date div
            if (
              logoRow.nextElementSibling &&
              logoRow.nextElementSibling.style &&
              logoRow.nextElementSibling.style.fontSize === '15px'
            ) {
              dateDiv = logoRow.nextElementSibling;
            } else {
              // Create the date div
              dateDiv = document.createElement('div');
              dateDiv.style.textAlign = 'center';
              dateDiv.style.fontSize = '15px';
              dateDiv.style.fontWeight = '600';
              dateDiv.style.color = '#C9082A';
              dateDiv.style.marginBottom = '20px';
              // Insert after the logo row
              logoRow.parentNode.insertBefore(dateDiv, logoRow.nextSibling);
            }
            dateDiv.textContent = data.date;
          }
        }
      }
      // Clear previous games
      container.innerHTML = '';

      let gamesToShow = data.games;
      if (data.success && data.games.length > 3) {
        gamesToShow = data.games.slice(0, 2);
      }

      if (data.success && gamesToShow.length > 0) {
        gamesToShow.forEach(game => {
          // Remove leading 'o' or 'u' from total
          let cleanTotal = game.away_team.total ? String(game.away_team.total).replace(/^([ouOU])/, '') : '';
          const gameHtml = `
            <div class="final-game" style="margin-bottom: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
              <table style="width: 100%; border-collapse: collapse;">
                <tr>
                  <td style="width: 15%; text-align: left; padding-right: 8px;">${game.away_team.rot}</td>
                  <td style="width: 10%; text-align: center;">
                    <img src="${game.away_team.logo}" alt="${game.away_team.abbr}" style="width: 28px; height: 28px; object-fit: contain;">
                  </td>
                  <td style="width: 15%; text-align: left; padding-left: 8px;    font-weight: bold;">&nbsp;&nbsp;${game.away_team.abbr}</td>
                  <td style="width: 15%; text-align: right; padding-right: 8px;    font-weight: bold;">${cleanTotal}</td>
                </tr>
                <tr>
                  <td style="width: 15%; text-align: left; padding-right: 8px;">${game.home_team.rot}</td>
                  <td style="width: 10%; text-align: center;">
                    <img src="${game.home_team.logo}" alt="${game.home_team.abbr}" style="width: 28px; height: 28px; object-fit: contain;">
                  </td>
                  <td style="width: 15%; text-align: left; padding-left: 8px;    font-weight: bold;">&nbsp;&nbsp;${game.home_team.abbr}</td>
                  <td style="width: 15%; text-align: right; padding-right: 8px;    font-weight: bold;">${game.home_team.spread ? game.home_team.spread : ''}</td>
                </tr>
              </table>
            </div>
          `;
          container.insertAdjacentHTML('beforeend', gameHtml);
        });

        // Add "See All" button
        const seeAllButton = `
          <div class="text-center" style="margin-top: 5px;">
            <a href="#" class="see-all-link" style="color: #17408B; font-size: 10px; font-weight: 600; text-decoration: none; display: inline-block; padding: 8px 15px; border: 1px solid #17408B; border-radius: 5px; transition: all 0.2s ease;">
              See All Games <i class="fas fa-arrow-right" style="font-size: 12px; margin-left: 5px;"></i>
            </a>
          </div>
        `;
        container.insertAdjacentHTML('beforeend', seeAllButton);
      } else {
        container.innerHTML = '<div class="no-games-message text-center p-4"><h5>No games scheduled for today</h5></div>';
      }
    } catch (error) {
      console.error('Error fetching today\'s games:', error);
      container.innerHTML = '<div class="error-message text-center p-4"><h4>Error loading games</h4></div>';
    }
    // Always re-attach logo handlers after rendering
    this.addScheduleLogoHandlers();
  }

  // Add handler to NBA/NFL logo clicks in the schedule panel
  addScheduleLogoHandlers() {
    const schedulePanel = document.querySelector('.schedule-panel');
    if (!schedulePanel) return;
    const nbaLogo = schedulePanel.querySelector('a[href="#nba"]');
    const nflLogo = schedulePanel.querySelector('a[href="#nfl"]');
    const gamesContainer = schedulePanel.querySelector('.schedule-games');
    if (!gamesContainer) return;
    if (nbaLogo) {
      nbaLogo.addEventListener('click', (e) => {
        e.preventDefault();
        this.fetchAndDisplayTodayGames(gamesContainer, 2, 3);
      });
    }
    if (nflLogo) {
      nflLogo.addEventListener('click', (e) => {
        e.preventDefault();
        this.fetchAndDisplayTodayGames(gamesContainer, 1, 1);
      });
    }
  }
   /* New code block */
   scopeButtonsControlPerGame(notRotatedGameId, gameType) {
    const ytdButton = document.querySelector(
      `[data-not-rotated-game-id="${notRotatedGameId}"] input[type="radio"][value="YTD"]`
    );

    const plyButton = document.querySelector(
      `[data-not-rotated-game-id="${notRotatedGameId}"] input[type="radio"][value="PLY"]`
    );

    if (ytdButton && plyButton) {
      if (gameType == "POSTSEASON") {
        ytdButton.disabled = true;
        plyButton.disabled = false;
      } else {
        ytdButton.disabled = false;
        plyButton.disabled = true;
      }
    }
  }
  /* End new code block */
}

export default new GameView();

// Views routines for games
// Vicente Padulo
// Feb 23,2025
// https://Vicentepadulo.com.ve

window.addEventListener('DOMContentLoaded', () => {
  const schedulePanel = document.querySelector('.schedule-panel');
  if (schedulePanel) {
    const gamesContainer = schedulePanel.querySelector('.schedule-games');
    if (gamesContainer && typeof gameView !== 'undefined') {
      gameView.fetchAndDisplayTodayGames(gamesContainer, 2, 3);
    }
  }
});
