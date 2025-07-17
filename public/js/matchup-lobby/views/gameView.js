// Add this function near the top-level of the file (outside any class):
function updateMobileFilterText() {
  if (window.innerWidth <= 767) {
    // Change 'Update Stats' button to 'Update' on mobile
    document.querySelectorAll('button.btn.btn-orange').forEach(function(btn) {
      if (btn.textContent.trim() === 'Update Stats') {
        btn.textContent = 'Update';
      }
    });
    // Change 'Series' radio label to 'SER' on mobile
    document.querySelectorAll('.radio-group label').forEach(function(label) {
      if (label.textContent.includes('Series')) {
        label.innerHTML = label.innerHTML.replace('Series', 'SER');
      }
    });
  }
}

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

        const parentElement = document.querySelector("#" + parentHtmlId);
       
        // let rawbaseHtmlString = '<div style="display:flex"><div class="col-12 col-lg-12 col-sm-12 col-md-12"><div class="card p-3" style="display:none"><div class="d-flex justify-content-between" style="align-items:center"><div class="lines" style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamA%</strong></h6></div><div style="width:50%"><div style="display:flex;justify-content:space-between"><div class="teams text-center"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/nyj.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-none d-md-block">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="teams text-center"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/SF.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-none d-md-block">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class="date-container"><div class="score-left" style="width:25%"><strong>%SPREAD%</strong></div><div class="date-time-container text-center" style="width:75%"><div class="date"><strong>%SHORTDATE%</strong></div><div class="time"><strong>%TIME% EST</strong></div></div><div class="score-right" style="width:25%"><strong>%TOTAL%</strong></div></div></div></div><div class="lines" style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-flex justify-content-center mb-3 mt-3"><div class="d-flex"><form class="YDTSeriesRadioButtons" data-not-rotated-game-id="%notRotatedGameId%"><div class="filter-container"><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" class="form-check-input" name="opciones" value="1" checked="checked"><span class="custom-radio"></span>YTD<span class="info-icon" data-tooltip="Year To Date Statistics">i</span></label><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" name="opciones" value="2"><span class="custom-radio"></span>Series<span class="info-icon" data-tooltip="Head to Head Series Statistics">i</span></label></div><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" name="opciones" value="3" disabled="disabled"><span class="custom-radio"></span>PLY<span class="info-icon" data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange" style="min-width:90px;padding:6px 10px;font-size:13px" data-tooltip="Update statistics based on selected filters" data-not-rotated-game-id="%notRotatedGameId%" onclick="controlApplyFilters()">Update Stats</button><button class="btn btn-blue" style="min-width:70px;padding:6px 10px;font-size:13px" data-tooltip="Reset all filters to default" data-not-rotated-game-id="%notRotatedGameId%" onclick="controlClearFilters()">Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block><b class="role">%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control home-away"><input id="%htmlId%" type="checkbox" class="custom-control-input home-away" data-not-rotated-game-role="%homeAwayTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/nyj.png width="50"></div><span class="d-block><b class="role">%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id="%htmlId%" type="checkbox" class="custom-control-input favorite-dog" data-not-rotated-game-role="%favoriteDogTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-not-rotated-game-role="%homeAwayTeamA%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div><div class="text-center"><span class="d-block><strong>ATS</strong></span><span class="d-block><strong>OU</strong></span></div><div data-not-rotated-game-role="%favoriteDogTeamA%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block><b class="role">%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input home-away" data-rotated-game-role="%homeAwayTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/SF.png width="50"></div><span class="d-block><b class="role">%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control favoriteDogTeamB"><input id="%htmlId%" type="checkbox" class="custom-control-input favorite-dog" data-rotated-game-role="%favoriteDogTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-rotated-game-role="%homeAwayTeamB%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div><div class="text-center"><span class="d-block><strong>ATS</strong></span><span class="d-block><strong>OU</strong></span></div><div data-rotated-game-role="%favoriteDogTeamB%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block><b class="role">%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-not-rotated-game-role="%somethingUpLeftTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/nyj.png width="50"></div><span class="d-block><b class="role">%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control somethingDownLeftTeamA"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-not-rotated-game-role="%somethingDownLeftTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-not-rotated-game-role="%somethingUpLeftTeamA%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div><div class="text-center"><span class="d-block><strong>ATS</strong></span><span class="d-block><strong>OU</strong></span></div><div data-not-rotated-game-role="%somethingDownLeftTeamA%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block><b class="role">%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-rotated-game-role="%somethingUpRightTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/SF.png width="50"></div><span class="d-block><b class="role">%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-rotated-game-role="%somethingDownRightTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-rotated-game-role="%somethingUpRightTeamB%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div><div class="text-center"><span class="d-block><strong>ATS</strong></span><span class="d-block><strong>OU</strong></span></div><div data-rotated-game-role="%somethingDownRightTeamB%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
        let rawbaseHtmlString;
        if (window.innerWidth <= 768) {
          // rawbaseHtmlString = '<div style="display:flex"><div class="col-12 col-lg-12 col-sm-12 col-md-12"><div class="card p-3" style="display:none"><div class="d-flex justify-content-between" style="align-items:center"><div class="lines" style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamA%</strong></h6></div><div style="width:50%"><div style="display:flex;justify-content:space-between"><div class="teams text-center"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/nyj.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-none d-md-block">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="teams text-center"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/SF.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-none d-md-block">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class="date-container"><div class="score-left" style="width:25%"><strong>%SPREAD%</strong></div><div class="date-time-container text-center" style="width:75%"><div class="date"><strong>%SHORTDATE%</strong></div><div class="time"><strong>%TIME% EST</strong></div></div><div class="score-right" style="width:25%"><strong>%TOTAL%</strong></div></div></div></div><div class="lines" style="height:100%;display:flex;justify-content:space-between;flex-direction:column"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-flex justify-content-center mb-3 mt-3"><div class="d-flex"><form class="YDTSeriesRadioButtons" data-not-rotated-game-id="%notRotatedGameId%"><div class="filter-container"><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" class="form-check-input" name="opciones" value="1" checked="checked"><span class="custom-radio"></span>YTD<span class="info-icon" data-tooltip="Year To Date Statistics">i</span></label><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" name="opciones" value="2"><span class="custom-radio"></span>Series<span class="info-icon" data-tooltip="Head to Head Series Statistics">i</span></label></div><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" name="opciones" value="3" disabled="disabled"><span class="custom-radio"></span>PLY<span class="info-icon" data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange" style="min-width:90px;padding:6px 10px;font-size:13px" data-tooltip="Update statistics based on selected filters" data-not-rotated-game-id="%notRotatedGameId%" onclick="controlApplyFilters()">Update Stats</button><button class="btn btn-blue" style="min-width:70px;padding:6px 10px;font-size:13px" data-tooltip="Reset all filters to default" data-not-rotated-game-id="%notRotatedGameId%" onclick="controlClearFilters()">Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block><b class="role">%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control home-away"><input id="%htmlId%" type="checkbox" class="custom-control-input home-away" data-not-rotated-game-role="%homeAwayTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/nyj.png width="50"></div><span class="d-block><b class="role">%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id="%htmlId%" type="checkbox" class="custom-control-input favorite-dog" data-not-rotated-game-role="%favoriteDogTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-not-rotated-game-role="%homeAwayTeamA%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div><div class="text-center"><span class="d-block><strong>ATS</strong></span><span class="d-block><strong>OU</strong></span></div><div data-not-rotated-game-role="%favoriteDogTeamA%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block><b class="role">%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input home-away" data-rotated-game-role="%homeAwayTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/SF.png width="50"></div><span class="d-block><b class="role">%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control favoriteDogTeamB"><input id="%htmlId%" type="checkbox" class="custom-control-input favorite-dog" data-rotated-game-role="%favoriteDogTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-rotated-game-role="%homeAwayTeamB%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div><div class="text-center"><span class="d-block><strong>ATS</strong></span><span class="d-block><strong>OU</strong></span></div><div data-rotated-game-role="%favoriteDogTeamB%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block><b class="role">%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-not-rotated-game-role="%somethingUpLeftTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/nyj.png width="50"></div><span class="d-block><b class="role">%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control somethingDownLeftTeamA"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-not-rotated-game-role="%somethingDownLeftTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-not-rotated-game-role="%somethingUpLeftTeamA%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div><div class="text-center"><span class="d-block><strong>ATS</strong></span><span class="d-block><strong>OU</strong></span></div><div data-not-rotated-game-role="%somethingDownLeftTeamA%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1" data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block><b class="role">%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-rotated-game-role="%somethingUpRightTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/SF.png width="50"></div><span class="d-block><b class="role">%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-rotated-game-role="%somethingDownRightTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-rotated-game-role="%somethingUpRightTeamB%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div><div class="text-center"><span class="d-block><strong>ATS</strong></span><span class="d-block><strong>OU</strong></span></div><div data-rotated-game-role="%somethingDownRightTeamB%" class="text-center stats-container"><span class="d-block>0-0</span><span class="d-block>0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
       rawbaseHtmlString = '<div style="display:flex"><div class="col-12 col-sm-12 col-lg-12 col-md-12"><div class="card p-3"><div class="d-flex justify-content-between" style="align-items:center"><div class="lines" style="height:100%;display:flex;justify-content:space-between;flex-direction:column" data-not-rotated-game-id="%notRotatedGameId%"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center" data-not-rotated-game-vitals="SU"><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center" data-not-rotated-game-vitals="ATS"><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center" data-not-rotated-game-vitals="OU"><strong>%OUYearTallyTeamA%</strong></h6></div><div style="width:50%"><div style="display:flex;justify-content:space-between"><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/nyj.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/SF.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class="date-container"><div class="score-left" style="width:25%"><strong>%SPREAD%</strong></div><div class="text-center date-time-container" style="width:75%"><div class="date"><strong>%SHORTDATE%</strong></div><div class="time"><strong>%TIME% EST</strong></div></div><div class="score-right" style="width:25%"><strong>%TOTAL%</strong></div></div></div></div><div class="lines" style="height:100%;display:flex;justify-content:space-between;flex-direction:column" data-rotated-game-id="%rotatedGameId%"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center" data-rotated-game-vitals="SU"><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center" data-rotated-game-vitals="ATS"><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center" data-rotated-game-vitals="OU"><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-block d-md-none site-data-text text-center mt-2 mb-2"></div><div class="d-flex justify-content-center mb-3 mt-3"><div class="d-flex"><form class="YDTSeriesRadioButtons" data-not-rotated-game-id="%notRotatedGameId%"><div class="filter-container"><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" class="form-check-input" name="opciones" value=YTD><span class="custom-radio"></span>YTD<span class="info-icon" data-tooltip="Year To Date Statistics">i</span></label><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" name="opciones" value=SERIES checked><span class="custom-radio"></span>Series<span class="info-icon" data-tooltip="Head to Head Series Statistics">i</span></label></div><div class="radio-group"><label for="%htmlId%"><input id="%htmlId%" type="radio" name="opciones" value=PLY><span class="custom-radio" disabled></span>PLY<span class="info-icon" data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange"data-not-rotated-game-id="%notRotatedGameId%" data-tooltip="Update statistics based on selected filters" onclick=controlApplyFilters()>Update Stats</button><button class="btn btn-blue"data-not-rotated-game-id="%notRotatedGameId%" data-tooltip="Reset all filters to default" onclick=controlClearFilters()>Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1" data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block"><b class="role">%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control home-away"><input id="%htmlId%" type="checkbox" class="custom-control-input home-away" data-not-rotated-game-role="%homeAwayTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/nyj.png width="50"></div><span class="d-block"><b class="role">%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id="%htmlId%" type="checkbox" class="custom-control-input favorite-dog" data-not-rotated-game-role="%favoriteDogTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container" data-not-rotated-game-role="%homeAwayTeamA%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div><div class="text-center"><span class="d-block"><strong>ATS</strong></span><span class="d-block"><strong>OU</strong></span></div><div class="text-center stats-container" data-not-rotated-game-role="%favoriteDogTeamA%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1" data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block"><b class="role">%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control home-away"><input id="%htmlId%" type="checkbox" class="custom-control-input home-away" data-rotated-game-role="%homeAwayTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/SF.png width="50"></div><span class="d-block"><b class="role">%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control favoriteDogTeamB"><input id="%htmlId%" type="checkbox" class="custom-control-input favorite-dog" data-rotated-game-role="%favoriteDogTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container" data-rotated-game-role="%homeAwayTeamB%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div><div class="text-center"><span class="d-block"><strong>ATS</strong></span><span class="d-block"><strong>OU</strong></span></div><div class="text-center stats-container" data-rotated-game-role="%favoriteDogTeamB%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1" data-not-rotated-game-id="%notRotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block"><b class="role">%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-not-rotated-game-role="%somethingUpLeftTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/nyj.png width="50"></div><span class="d-block"><b class="role">%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control somethingDownLeftTeamA"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-not-rotated-game-role="%somethingDownLeftTeamA%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container" data-not-rotated-game-role="%somethingUpLeftTeamA%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div><div class="text-center"><span class="d-block"><strong>ATS</strong></span><span class="d-block"><strong>OU</strong></span></div><div class="text-center stats-container" data-not-rotated-game-role="%somethingDownLeftTeamA%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1" data-rotated-game-id="%rotatedGameId%"><div class="d-flex"><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class="d-block"><b class="role">%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-rotated-game-role="%somethingUpRightTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span><div class="text-center"><img alt="" class="d-block mx-auto" height="50" src=img/nfllogo/SF.png width="50"></div><span class="d-block"><b class="role">%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control"><input id="%htmlId%" type="checkbox" class="custom-control-input" data-rotated-game-role="%somethingDownRightTeamB%"><label for="%htmlId%" class="custom-control-label"></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container" data-rotated-game-role="%somethingUpRightTeamB%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div><div class="text-center"><span class="d-block"><strong>ATS</strong></span><span class="d-block"><strong>OU</strong></span></div><div class="text-center stats-container" data-rotated-game-role="%somethingDownRightTeamB%"><span class="d-block">0-0</span><span class="d-block">0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
        } else {
         rawbaseHtmlString = '<div style=display:flex><div class="col-12 col-sm-12 col-lg-12 col-md-12"><div class="card p-3"><div class="d-flex justify-content-between"style=align-items:center><div class=lines style=height:100%;display:flex;justify-content:space-between;flex-direction:column data-not-rotated-game-id=%notRotatedGameId%><h5 class=text-center><strong>SU</strong><span class=info-icon data-tooltip="Straight Up Record">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=SU><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class=info-icon data-tooltip="Against The Spread">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=ATS><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class=info-icon data-tooltip="Over/Under Record">i</span></h5><h6 class=text-center data-not-rotated-game-vitals=OU><strong>%OUYearTallyTeamA%</strong></h6></div><div style=width:50%><div style=display:flex;justify-content:space-between><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class=logo-container><img alt=try class="d-block mx-auto img-fluid nbalogo-custom"height=80 src=img/nfllogo/nyj.png width=80></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="text-center teams"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class=logo-container><img alt=try class="d-block mx-auto img-fluid nbalogo-custom"height=80 src=img/nfllogo/SF.png width=80></div><h5 class="text-center mt-3"><strong><span class="d-md-block d-none">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class=date-container><div class=score-left style=width:25%><strong>%SPREAD%</strong></div><div class="text-center date-time-container"style=width:75%><div class=date><strong>%SHORTDATE%</strong></div><div class=time><strong>%TIME% EST</strong></div></div><div class=score-right style=width:25%><strong>%TOTAL%</strong></div></div></div></div><div class=lines style=height:100%;display:flex;justify-content:space-between;flex-direction:column data-rotated-game-id=%rotatedGameId%><h5 class=text-center><strong>SU</strong><span class=info-icon data-tooltip="Straight Up Record">i</span></h5><h6 class=text-center data-rotated-game-vitals=SU><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class=info-icon data-tooltip="Against The Spread">i</span></h5><h6 class=text-center data-rotated-game-vitals=ATS><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class=info-icon data-tooltip="Over/Under Record">i</span></h5><h6 class=text-center data-rotated-game-vitals=OU><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-block d-md-none site-data-text text-center mt-2 mb-2"></div><div class="d-flex justify-content-center mb-3 mt-3"><div class="d-flex"><form class="YDTSeriesRadioButtons" data-not-rotated-game-id=%notRotatedGameId%><div class=filter-container><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio class=form-check-input name=opciones value=YTD><span class=custom-radio></span>YTD<span class=info-icon data-tooltip="Year To Date Statistics">i</span></label><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=SERIES checked><span class=custom-radio></span>Series<span class=info-icon data-tooltip="Head to Head Series Statistics">i</span></label></div><div class=radio-group><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=PLY disabled><span class=custom-radio></span>PLY<span class=info-icon data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange"data-not-rotated-game-id=%notRotatedGameId% data-tooltip="Update statistics based on selected filters"onclick=controlApplyFilters()>Update Stats</button><button class="btn btn-blue"data-not-rotated-game-id=%notRotatedGameId% data-tooltip="Reset all filters to default"onclick=controlClearFilters()>Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingUpLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control homeAwayTeamA"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-not-rotated-game-role=%homeAwayTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role=%somethingUpLeftTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role=%homeAwayTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-rotated-game-role=%homeAwayTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingUpRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingUpRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role=%homeAwayTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role=%somethingUpRightTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingDownLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-not-rotated-game-role=%favoriteDogTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-not-rotated-game-role=%somethingDownLeftTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-not-rotated-game-role=%favoriteDogTeamA%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-sm-12 col-lg-6 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-rotated-game-role=%favoriteDogTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class=text-center><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingDownRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingDownRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div class="text-center stats-container"data-rotated-game-role=%favoriteDogTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class=text-center><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div class="text-center stats-container"data-rotated-game-role=%somethingDownRightTeamB%><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
        }
        let baseHtmlString = rawbaseHtmlString.replace(/<img alt=""/g, `<img alt="try"`);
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
            markup = markup.replaceAll("%OUYearTallyTeamA%", this.formatStatistic(element[1][scope].tOUYearTally));
            markup = markup.replaceAll("%ATSYearTallyTeamA%", this.formatStatistic(element[1][scope].tATSYearTally));
            markup = markup.replaceAll("%SUYearTallyTeamA%", this.formatStatistic(element[1][scope].tSUYearTally));
            markup = markup.replaceAll("%OUYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1][scope].tOUYearTally));
            markup = markup.replaceAll("%ATSYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1][scope].tATSYearTally));
            markup = markup.replaceAll("%SUYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1][scope].tSUYearTally));
            markup = markup.replaceAll("%teamA%", element[1].iRotationID);
            markup = markup.replaceAll("%teamB%", rotatedgames[0][1].iRotationID);

            let sortedRoles = this.AssignGameRoles(element[1].colGameRoles);
           

          sortedRoles = this.AssignGameRoles(element[1].colGameRoles);

      
          markup = markup.replaceAll("%nameTeamB%", this.formatTeamName(element[1].tFoeName));

          // if(sortedRoles[2] == 'OFF_ROAD')
          // {
          //   markup = markup.replaceAll(
          //     "%somethingUpLeftTeamALabel%",
          //     "off Away"
          //   );
          // }
          // else{
          //   markup = markup.replaceAll(
          //     "%somethingUpLeftTeamALabel%",
          //     "off Home"
          //   );
          // }
       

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

          // if( sortedRoles[6] == 'OFF_ROAD')
          // {
          //   markup = markup.replaceAll(
          //     "%somethingUpRightTeamBLabel%",
          //     "off Away"
          //   );
          // }
          // else{
          //   markup = markup.replaceAll(
          //     "%somethingUpRightTeamBLabel%",
          //     "off Home"
          //   );
          // }
         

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
          // Hide the main matchup card
          const mainCard = parentElement.querySelector('.card.p-3');
          if (mainCard) mainCard.style.display = 'none';
          
          // Remove info icons from radio-group on mobile for more space (run after render)
          if (window.innerWidth <= 767) {
            parentElement.querySelectorAll('.radio-group .info-icon').forEach(function(icon) {
              icon.remove();
            });
          }
          
          // Create a flex container for the side-by-side layout
          const flexContainer = document.createElement('div');
          flexContainer.className = 'nba-matchup-flex-container';
          flexContainer.style.display = 'flex';
          flexContainer.style.width = '100%';
          flexContainer.style.marginTop = '-45px';
          flexContainer.style.height = '100%';
          
          // Create the main game content (75%)
          const mainContent = document.createElement('div');
          mainContent.className = 'main-game-content';
          if (window.innerWidth > 767) {
          mainContent.style.flex = '0 0 78%';
          mainContent.style.maxWidth = '78%';
          } else {
            mainContent.style.flex = '0 0 100%';
            mainContent.style.maxWidth = '100%';
          }
          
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
          
          // For desktop, append schedule panel beside main content
          if (window.innerWidth > 767) {
            flexContainer.appendChild(mainContent);
          flexContainer.appendChild(schedulePanel);
          } else {
            flexContainer.appendChild(mainContent);
          }
          
          // Add mobile accordion for schedule panel (mobile only)
          if (window.innerWidth <= 767) {
              // Find the MATCHUPS accordion header
              const matchupsHeader = document.getElementById('mobile-header-gamesListView');
              if (matchupsHeader) {
                // Create a new container for the schedule accordion if not exists
                let scheduleAccordionContainer = document.getElementById('mobileScheduleAccordionContainer');
                if (!scheduleAccordionContainer) {
                  scheduleAccordionContainer = document.createElement('div');
                  scheduleAccordionContainer.id = 'mobileScheduleAccordionContainer';
                  // Insert after the MATCHUPS header
                  matchupsHeader.parentNode.insertBefore(scheduleAccordionContainer, matchupsHeader.nextSibling);
                }
                // Append the schedule panel to this container
                scheduleAccordionContainer.appendChild(schedulePanel);
              }
            }
          //diri taman
          // Add the entire container to the parent element
          if (window.innerWidth <= 767) {
            // Move gamesListView after the MATCHUPS header
            const matchupsHeader = document.getElementById('mobile-header-gamesListView');
            if (matchupsHeader && parentElement) {
              // Insert gamesListView (parentElement) after the MATCHUPS header
              if (matchupsHeader.nextSibling !== parentElement) {
                matchupsHeader.parentNode.insertBefore(parentElement, matchupsHeader.nextSibling);
              }
            }
          }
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
              
              // Get the sorted roles from the current game
              const notRotatedGameId = document.querySelector('[data-not-rotated-game-id]')?.getAttribute('data-not-rotated-game-id');
              const rotatedGameId = document.querySelector('[data-rotated-game-id]')?.getAttribute('data-rotated-game-id');
              
              // Create accordion container
              const accordionContainer = document.createElement('div');
              accordionContainer.className = 'mobile-stats-accordion';
              
              // For each box, wrap in accordion item
              boxes.forEach((box, idx) => {
                const accordionItem = document.createElement('div');
                accordionItem.className = 'mobile-accordion-item';
                
                // Create header with specific role mappings
                const header = document.createElement('div');
                header.className = 'mobile-accordion-header';
                header.id = `mobile-accordion-header-${idx}`;
                
                // Get the logo from the box
                const logoImg = box.querySelector('img');
                
                // Define header titles based on index and roles
                let leftLabel = '';
                let rightLabel = '';
                
                // Get all role elements to extract the actual role values
                const allRoleElements = box.querySelectorAll('b.role');
                const roleValues = Array.from(allRoleElements).map(el => el.textContent.trim().replace(/\s*i\s*$/, ''));
                
                // Map specific roles for each header based on user requirements
                switch(idx) {
                  case 0: // AWAY - logo - FAV
                    // Box 0: somethingUpLeftTeamALabel (off Home/off Away) - logo - homeAwayTeamALabel (Home/Away)
                    // For header 0, we want: AWAY - logo - FAV
                    leftLabel = 'AWAY';
                    rightLabel = 'FAV';
                    break;
                  case 1: // Home - logo - DOG  
                    // Box 1: homeAwayTeamBLabel (Home/Away) - logo - somethingUpRightTeamBLabel (off Home/off Away)
                    // For header 1, we want: Home - logo - DOG
                    leftLabel = 'HOME';
                    rightLabel = 'DOG';
                    break;
                  case 2: // Off Home - logo - off Fav
                    // Box 2: somethingDownLeftTeamALabel (off Fav/off Dog) - logo - favoriteDogTeamALabel (Fav/Dog)
                    // For header 2, we want: Off Home - logo - off Fav
                    leftLabel = 'off Home';
                    rightLabel = 'off Fav';
                    break;
                  case 3: // Off Away - logo - off Fav
                    // Box 3: favoriteDogTeamBLabel (Fav/Dog) - logo - somethingDownRightTeamBLabel (off Fav/off Dog)
                    // For header 3, we want: Off Away - logo - off Fav
                    leftLabel = 'off Away';
                    rightLabel = 'off Fav';
                    break;
                  default:
                    leftLabel = roleValues[0] || `Box ${idx+1}`;
                    rightLabel = roleValues[1] || '';
                }
                
                // Build the header
                header.innerHTML = `
                  <div class="header-flex-align">
                    <span class="header-chevron"><svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 8L10 12L14 8" stroke="#17408B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <div class="header-label-col">
                      <span class="header-label">${leftLabel}</span>
                    </div>
                    <div class="header-logo-col">
                      ${logoImg ? `<span class="header-logo">${logoImg.outerHTML}</span>` : ''}
                    </div>
                    <div class="header-pill-col">
                      <span class="header-label">${rightLabel}</span>
                    </div>
                    <span class="header-chevron"><svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 8L10 12L14 8" stroke="#17408B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                  </div>
                `;
                
                // Hide the logo in the box content if present
                if (logoImg) logoImg.style.display = 'none';
                
                // Content
                const content = document.createElement('div');
                content.className = 'mobile-accordion-content';
                content.id = `mobile-accordion-content-${idx}`;
                content.appendChild(box);
                
                // Only first box open by default
                if (idx === 0) {
                  content.style.display = 'block';
                  header.classList.add('active');
                } else {
                  content.style.display = 'none';
                }
                
                // Click handler: each accordion works independently
                header.addEventListener('click', function() {
                  const isOpen = content.style.display === 'block';
                  if (!isOpen) {
                    // Hide header, show content
                    header.style.display = 'none';
                    content.style.display = 'block';
                    header.classList.add('active');
                    // Remove any existing collapse arrow before adding a new one
                    const oldArrow = content.querySelector('.collapse-arrow');
                    if (oldArrow) oldArrow.remove();
                    // Add collapse arrow
                    const collapseArrow = document.createElement('div');
                    collapseArrow.className = 'collapse-arrow';
                    collapseArrow.style.display = 'flex';
                    collapseArrow.style.justifyContent = 'center';
                    collapseArrow.style.alignItems = 'center';
                    collapseArrow.style.width = '100%';
                    collapseArrow.style.margin = '0 auto 8px auto';
                    collapseArrow.innerHTML = '<button style="background: none; border: none; display: flex; align-items: center; justify-content: center; margin: 0 auto; padding: 0;" aria-label="Collapse"><span class="header-chevron" style="transform: rotate(180deg); display: flex; align-items: center; justify-content: center;"><svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 8L10 12L14 8" stroke="#17408B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></button>';
                    // Insert above the logo, centered in the logo container if possible
                    const logoImg = content.querySelector('img');
                    const logoContainer = content.querySelector('.text-center');
                    if (logoContainer && logoImg && logoContainer.contains(logoImg)) {
                      logoContainer.insertBefore(collapseArrow, logoContainer.firstChild);
                      // Set flex-direction: column and reduce arrow size
                      logoContainer.style.display = 'flex';
                      logoContainer.style.flexDirection = 'column';
                      collapseArrow.querySelector('span').style.width = '20px';
                      collapseArrow.querySelector('span').style.height = '20px';
                    } else if (logoImg) {
                      logoImg.parentNode.insertBefore(collapseArrow, logoImg);
                      collapseArrow.querySelector('span').style.width = '20px';
                      collapseArrow.querySelector('span').style.height = '20px';
                      } else {
                      content.insertBefore(collapseArrow, content.firstChild);
                      collapseArrow.querySelector('span').style.width = '20px';
                      collapseArrow.querySelector('span').style.height = '20px';
                    }
                    // Collapse handler
                    collapseArrow.querySelector('button').addEventListener('click', function(e) {
                      e.stopPropagation();
                      content.style.display = 'none';
                      header.style.display = '';
                      header.classList.remove('active');
                      // Remove the collapse arrow when closing
                      if (collapseArrow.parentNode) collapseArrow.parentNode.removeChild(collapseArrow);
                      // Restore original flex-direction if changed
                      if (logoContainer && logoImg && logoContainer.contains(logoImg)) {
                        logoContainer.style.flexDirection = '';
                      }
                    });
                  } else {
                    // Show header, hide content
                    content.style.display = 'none';
                    header.style.display = '';
                    header.classList.remove('active');
                    // Remove the collapse arrow if present
                    const oldArrow = content.querySelector('.collapse-arrow');
                    if (oldArrow) oldArrow.remove();
                    // Restore original flex-direction if changed
                    const logoImg = content.querySelector('img');
                    const logoContainer = content.querySelector('.text-center');
                    if (logoContainer && logoImg && logoContainer.contains(logoImg)) {
                      logoContainer.style.flexDirection = '';
                    }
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

              // --- Grouped open/close logic for header 0 and 1 ---
              const header0 = accordionContainer.querySelector('#mobile-accordion-header-0');
              const header1 = accordionContainer.querySelector('#mobile-accordion-header-1');
              const content0 = accordionContainer.querySelector('#mobile-accordion-content-0');
              const content1 = accordionContainer.querySelector('#mobile-accordion-content-1');
              function openBothBoxAccordions() {
                if (header0) header0.style.display = 'none';
                if (header1) header1.style.display = 'none';
                if (content0) content0.style.display = 'block';
                if (content1) content1.style.display = 'block';
                // Remove any existing collapse arrows from both contents
                [content0, content1].forEach(function(c) {
                  if (c) {
                    var oldArrow = c.querySelector('.collapse-arrow');
                    if (oldArrow) oldArrow.remove();
                  }
                });
                // --- Wrap both contents in a group div for outline ---
                let groupWrapper = document.querySelector('.mobile-accordion-group-0-1');
                if (!groupWrapper) {
                  groupWrapper = document.createElement('div');
                  groupWrapper.className = 'mobile-accordion-group-0-1';
                  // Insert before content0
                  if (content0.parentNode) {
                    content0.parentNode.insertBefore(groupWrapper, content0);
                  }
                  groupWrapper.appendChild(content0);
                  // Insert divider
                  var divider = document.createElement('div');
                  divider.className = 'mobile-accordion-group-divider';
                  groupWrapper.appendChild(divider);
                  groupWrapper.appendChild(content1);
                }
                // Add collapse arrow to content0 only if not present
                if (content0 && !content0.querySelector('.collapse-arrow')) {
                  var collapseArrow = document.createElement('div');
                  collapseArrow.className = 'collapse-arrow';
                  collapseArrow.style.display = 'flex';
                  collapseArrow.style.justifyContent = 'center';
                  collapseArrow.style.alignItems = 'center';
                  collapseArrow.style.width = '100%';
                  collapseArrow.style.margin = '12px auto 0px';
                  collapseArrow.innerHTML = '<button style="background: none; border: none; display: flex; align-items: center; justify-content: center; margin: 0 auto; padding: 0;" aria-label="Collapse"><span class="header-chevron" style="transform: rotate(180deg); display: flex; align-items: center; justify-content: center; width: 20px; height: 20px;"><svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 8L10 12L14 8" stroke="#17408B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></button>';
                  // Insert above the logo, centered in the logo container if possible
                  var logoContainer = content0.querySelector('.text-center');
                  if (logoContainer) {
                    logoContainer.style.display = 'flex';
                    logoContainer.style.flexDirection = 'column';
                    logoContainer.insertBefore(collapseArrow, logoContainer.firstChild);
                  } else {
                    content0.insertBefore(collapseArrow, content0.firstChild);
                  }
                  // Collapse handler
                  collapseArrow.querySelector('button').addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (content0) content0.style.display = 'none';
                    if (content1) content1.style.display = 'none';
                    if (header0) header0.style.display = '';
                    if (header1) header1.style.display = '';
                    if (collapseArrow.parentNode) collapseArrow.parentNode.removeChild(collapseArrow);
                    // --- Unwrap group ---
                    let groupWrapper = document.querySelector('.mobile-accordion-group-0-1');
                    if (groupWrapper && content0 && content1) {
                      groupWrapper.parentNode.insertBefore(content0, groupWrapper);
                      groupWrapper.parentNode.insertBefore(content1, groupWrapper);
                      groupWrapper.remove();
                    }
                  });
                }
              }
              if (header0) header0.onclick = openBothBoxAccordions;
              if (header1) header1.onclick = openBothBoxAccordions;
              // --- End grouped logic ---

              // --- Grouped open/close logic for header 2 and 3 ---
              const header2 = accordionContainer.querySelector('#mobile-accordion-header-2');
              const header3 = accordionContainer.querySelector('#mobile-accordion-header-3');
              const content2 = accordionContainer.querySelector('#mobile-accordion-content-2');
              const content3 = accordionContainer.querySelector('#mobile-accordion-content-3');
              function openBothBoxAccordions2() {
                if (header2) header2.style.display = 'none';
                if (header3) header3.style.display = 'none';
                if (content2) content2.style.display = 'block';
                if (content3) content3.style.display = 'block';
                // Remove any existing collapse arrows from both contents
                [content2, content3].forEach(function(c) {
                  if (c) {
                    var oldArrow = c.querySelector('.collapse-arrow');
                    if (oldArrow) oldArrow.remove();
                  }
                });
                // --- Wrap both contents in a group div for outline ---
                let groupWrapper = document.querySelector('.mobile-accordion-group-2-3');
                if (!groupWrapper) {
                  groupWrapper = document.createElement('div');
                  groupWrapper.className = 'mobile-accordion-group-2-3';
                  // Insert before content2
                  if (content2.parentNode) {
                    content2.parentNode.insertBefore(groupWrapper, content2);
                  }
                  groupWrapper.appendChild(content2);
                  // Insert divider
                  var divider = document.createElement('div');
                  divider.className = 'mobile-accordion-group-divider';
                  groupWrapper.appendChild(divider);
                  groupWrapper.appendChild(content3);
                }
                // Add collapse arrow to content2 only if not present
                if (content2 && !content2.querySelector('.collapse-arrow')) {
                  var collapseArrow = document.createElement('div');
                  collapseArrow.className = 'collapse-arrow';
                  collapseArrow.style.display = 'flex';
                  collapseArrow.style.justifyContent = 'center';
                  collapseArrow.style.alignItems = 'center';
                  collapseArrow.style.width = '100%';
                  collapseArrow.style.margin = '12px auto 0px';
                  collapseArrow.innerHTML = '<button style="background: none; border: none; display: flex; align-items: center; justify-content: center; margin: 0 auto; padding: 0;" aria-label="Collapse"><span class="header-chevron" style="transform: rotate(180deg); display: flex; align-items: center; justify-content: center; width: 20px; height: 20px;"><svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 8L10 12L14 8" stroke="#17408B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></button>';
                  // Insert above the logo, centered in the logo container if possible
                  var logoContainer = content2.querySelector('.text-center');
                  if (logoContainer) {
                    logoContainer.style.display = 'flex';
                    logoContainer.style.flexDirection = 'column';
                    logoContainer.insertBefore(collapseArrow, logoContainer.firstChild);
                  } else {
                    content2.insertBefore(collapseArrow, content2.firstChild);
                  }
                  // Collapse handler
                  collapseArrow.querySelector('button').addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (content2) content2.style.display = 'none';
                    if (content3) content3.style.display = 'none';
                    if (header2) header2.style.display = '';
                    if (header3) header3.style.display = '';
                    if (collapseArrow.parentNode) collapseArrow.parentNode.removeChild(collapseArrow);
                    // --- Unwrap group ---
                    let groupWrapper = document.querySelector('.mobile-accordion-group-2-3');
                    if (groupWrapper && content2 && content3) {
                      groupWrapper.parentNode.insertBefore(content2, groupWrapper);
                      groupWrapper.parentNode.insertBefore(content3, groupWrapper);
                      groupWrapper.remove();
                    }
                  });
                }
              }
              if (header2) header2.onclick = openBothBoxAccordions2;
              if (header3) header3.onclick = openBothBoxAccordions2;
              // --- End grouped logic for headers 2 and 3 ---

              // After building the accordion, trigger click on header 0 to expand 1/2 by default
              if (window.innerWidth <= 767) {
                setTimeout(() => {
                  const allItems = accordionContainer.querySelectorAll('.mobile-accordion-item');
                  if (allItems.length > 0) {
                    const firstHeader = allItems[0].querySelector('.mobile-accordion-header');
                    if (firstHeader) firstHeader.click();
                  }
                }, 0);
              }
            }
          }
          setupMobileIndividualAccordions();
          // --- END: MOBILE ACCORDION FOR EACH BOX ---

          // Move filter controls outside the accordion, between two groups of boxes
          function moveFilterControlsBetweenAccordionGroups() {
            if (window.innerWidth <= 767) {
              const filterRow = document.querySelector('.d-flex.justify-content-center.mb-3.mt-3');
              const accordion = document.querySelector('.mobile-stats-accordion');
              if (filterRow && accordion) {
                const accordionItems = accordion.querySelectorAll('.mobile-accordion-item');
                if (accordionItems.length >= 4) {
                  // Create a new container for the last two boxes
                  const secondAccordion = document.createElement('div');
                  secondAccordion.className = 'mobile-stats-accordion';
                  // Move the last two items to the new container
                  secondAccordion.appendChild(accordionItems[2]);
                  secondAccordion.appendChild(accordionItems[3]);
                  // Insert the filter row and the new container after the first accordion
                  const parent = accordion.parentNode;
                  const afterAccordion = accordion.nextSibling;
                  if (afterAccordion) {
                    parent.insertBefore(filterRow, afterAccordion);
                    parent.insertBefore(secondAccordion, afterAccordion);
                  } else {
                    parent.appendChild(filterRow);
                    parent.appendChild(secondAccordion);
                  }
                }
              }
            }
          }
          moveFilterControlsBetweenAccordionGroups();

          /* Add CSS for mobile accordion */
          const style = document.createElement('style');
          style.innerHTML = `
          @media (max-width: 767px) {
            .mobile-stats-accordion {
              width: 100%;
              margin-bottom: 0px;
            }
            .mobile-accordion-item {
              border-bottom: 1px solid #eee;
              margin-bottom: 0px;
              border-radius: 14px;
              box-shadow: 0 0px 0px rgba(23,64,139,0.07);
              background: #fff;
              overflow: hidden;
            }
            /* Hide the red Schedule header inside the schedule panel on mobile */
            .todays-schedule-header {
              display: none !important;
            }
            /* Make the mobile schedule panel header red with white text */
            #mobile-header-schedule-panel {
              background: #C9082A !important;
              color: #fff !important;
            }
            /* Remove box-shadow from mobile accordion content to prevent double shadow */
            .mobile-accordion-content {
              box-shadow: none !important;
            }
            /* Remove border and shadow from content 0 and 1 to make them look unified */
            #mobile-accordion-content-0,
            #mobile-accordion-content-1,
            #mobile-accordion-content-2,
            #mobile-accordion-content-3 {
              border: none !important;
              box-shadow: none !important;
              border-radius: 0 !important;
            }
            /* Remove box-shadow and border from the accordion item wrappers for 0, 1, 2, and 3 */
            #mobile-accordion-content-0 .card,
            #mobile-accordion-content-1 .card,
            #mobile-accordion-content-2 .card,
            #mobile-accordion-content-3 .card,
            #mobile-accordion-content-0 .card-rounded,
            #mobile-accordion-content-1 .card-rounded,
            #mobile-accordion-content-2 .card-rounded,
            #mobile-accordion-content-3 .card-rounded {
              box-shadow: none !important;
              border: none !important;
              border-radius: 0 !important;
            }
            .mobile-accordion-item:nth-child(1),
            .mobile-accordion-item:nth-child(2),
            .mobile-accordion-item:nth-child(3),
            .mobile-accordion-item:nth-child(4) {
              box-shadow: none !important;
              border: none !important;
              border-radius: 0 !important;
            }
            .mobile-accordion-header,#mobile-accordion-header-0,#mobile-accordion-header-1,#mobile-accordion-header-2,#mobile-accordion-header-3 {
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
            .header-flex-align {
              display: flex;
              align-items: center;
              justify-content: space-between;
            }
            .header-label-col {
              flex: 0 0 70%;
            }
            .header-logo-col {
              flex: 0 0 20%;
            }
            .header-pill-col {
              flex: 0 0 10%;
            }
            .header-label {
              font-size: 17px;
              font-weight: 700;
              color: #17408B;
              letter-spacing: 0.01em;
            }
            .header-logo {
              margin: 0 10px;
            }
            .header-pill {
              background: #222;
              color: #fff;
              border-radius: 16px;
              padding: 2px 16px;
              font-weight: 600;
              font-size: 1rem;
              min-width: 48px;
              text-align: center;
            }
            .header-chevron {
              width: 22px;
              height: 22px;
              fill: none;
              stroke: #17408B;
              stroke-width: 2.2;
              stroke-linecap: round;
              stroke-linejoin: round;
            }
            .mobile-accordion-header img {
              width: 32px;
              height: 32px;
              margin-left: 10px;
              object-fit: contain;
              display: inline-block;
            }
            .mobile-accordion-content {
              background: #fff;
              padding: 0 0 0px 0;
              border-radius: 0 0 8px 8px;
              border: 1px solid #dee2e6;
              border-top: none;
              display: none;
            }
              #gamesListView{
                  margin-top:30px !important;
              }
          }
            @media (min-width: 769px) {
  .schedule-panel {
        margin-top: 37px;
            }
          }
          /* Unified panel effect for content 0 and 1 */
          #mobile-accordion-content-0.opened-together,
          #mobile-accordion-content-1.opened-together {
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
          }
          /* Add a soft border and shadow around the unified group */
          .mobile-accordion-group-0-1 {
            border: 1.5px solid #e0e0e0 !important;
            box-shadow: 0 2px 12px 0 rgba(23,64,139,0.08) !important;
            border-radius: 12px !important;
            background: #fff;
            padding: 0 0 0 0;
            margin-bottom: 18px;
            margin-left: 10px;
            margin-right: 10px;
          }
          .mobile-accordion-group-divider {
            width: 70%;
            margin: 12px auto 12px auto;
            border: none;
            border-top: 1px solid #d3d3d3;
            height: 0;
            background: none;
          }
          .mobile-accordion-group-2-3 {
            border: 1.5px solid #e0e0e0 !important;
            box-shadow: 0 2px 12px 0 rgba(23,64,139,0.08) !important;
            border-radius: 12px !important;
            background: #fff;
            padding: 0 0 0 0;
            margin-bottom: 18px;
            margin-left: 10px;
            margin-right: 10px;
          }
          `;
          document.head.appendChild(style);
          
        } else {
          // No games available message
          parentElement.insertAdjacentHTML("beforeend", '<div class="no-games-message text-center p-4"><h4>No games available</h4></div>');
        }
      }
    catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
    // Add this function near the top-level of the file (outside any class):
    updateMobileFilterText();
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
      /*gameView.renderError(error);*/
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

// After DOMContentLoaded or after the code that creates the mobile headers and content:
document.addEventListener('DOMContentLoaded', function() {
  if (window.innerWidth <= 767) {
    // Remove any previous event listeners by replacing the headers
    var leftHeader = document.getElementById('mobile-header-leftSidebar');
    var rightHeader = document.getElementById('mobile-header-rightSidebar');
    var leftSidebar = document.getElementById('leftSidebar');
    var rightSidebar = document.getElementById('rightSidebar');
    
    function openBothVitalsPanels() {
      if (leftHeader) leftHeader.style.display = 'none';
      if (rightHeader) rightHeader.style.display = 'none';
      if (leftSidebar) leftSidebar.style.display = 'block';
      if (rightSidebar) rightSidebar.style.display = 'block';
      // Remove any existing collapse arrows
      var oldArrows = document.querySelectorAll('.collapse-arrow');
      oldArrows.forEach(function(arrow) {
        if (arrow.parentNode) arrow.parentNode.removeChild(arrow);
      });
      // Add collapse arrow to the left sidebar
      if (leftSidebar && !leftSidebar.querySelector('.collapse-arrow')) {
        var collapseArrow = document.createElement('div');
        collapseArrow.className = 'collapse-arrow';
        collapseArrow.style.display = 'flex';
        collapseArrow.style.justifyContent = 'center';
        collapseArrow.style.alignItems = 'center';
        collapseArrow.style.width = '100%';
        collapseArrow.style.margin = '0 auto 8px auto';
        collapseArrow.innerHTML = '<button style="background: none; border: none; display: flex; align-items: center; justify-content: center; margin: 0 auto; padding: 0;" aria-label="Collapse"><span class="header-chevron" style="transform: rotate(180deg); display: flex; align-items: center; justify-content: center; width: 20px; height: 20px;"><svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 8L10 12L14 8" stroke="#17408B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></button>';
        leftSidebar.insertBefore(collapseArrow, leftSidebar.firstChild);
        // Collapse handler (arrow) - closes both panels
        collapseArrow.querySelector('button').addEventListener('click', function(e) {
          e.stopPropagation();
          if (leftSidebar) leftSidebar.style.display = 'none';
          if (rightSidebar) rightSidebar.style.display = 'none';
          if (leftHeader) leftHeader.style.display = '';
          if (rightHeader) rightHeader.style.display = '';
          if (collapseArrow.parentNode) collapseArrow.parentNode.removeChild(collapseArrow);
        });
      }
      // Add collapse handlers to both sidebar pills
      var pills = document.querySelectorAll('.sidebar-pill');
      pills.forEach(function(pill) {
        pill.addEventListener('click', function pillHandler(e) {
          e.stopPropagation();
          if (leftSidebar) leftSidebar.style.display = 'none';
          if (rightSidebar) rightSidebar.style.display = 'none';
          if (leftHeader) leftHeader.style.display = '';
          if (rightHeader) rightHeader.style.display = '';
          var arrows = document.querySelectorAll('.collapse-arrow');
          arrows.forEach(function(arrow) {
            if (arrow.parentNode) arrow.parentNode.removeChild(arrow);
          });
          pill.removeEventListener('click', pillHandler);
        });
      });
    }
    if (leftHeader) {
      leftHeader.onclick = openBothVitalsPanels;
    }
    if (rightHeader) {
      rightHeader.onclick = openBothVitalsPanels;
    }
    // Hide both panels by default
    if (leftSidebar) leftSidebar.style.display = 'none';
    if (rightSidebar) rightSidebar.style.display = 'none';
  }
  // Remove info icons from radio-group on mobile for more space
  if (window.innerWidth <= 767) {
    document.querySelectorAll('.radio-group .info-icon').forEach(function(icon) {
      icon.remove();
    });
  }
});

// ... existing code ...
document.addEventListener('DOMContentLoaded', function() {
  if (window.innerWidth <= 767) {
    // Grouped open/close for mobile-accordion-header-0 and 1
    var header0 = document.getElementById('mobile-accordion-header-0');
    var header1 = document.getElementById('mobile-accordion-header-1');
    var content0 = document.getElementById('mobile-accordion-content-0');
    var content1 = document.getElementById('mobile-accordion-content-1');

    function openBothBoxAccordions() {
      if (header0) header0.style.display = 'none';
      if (header1) header1.style.display = 'none';
      if (content0) content0.style.display = 'block';
      if (content1) content1.style.display = 'block';
      // Remove any existing collapse arrows from both contents
      [content0, content1].forEach(function(c) {
        if (c) {
          var oldArrow = c.querySelector('.collapse-arrow');
          if (oldArrow) oldArrow.remove();
        }
      });
      // Add collapse arrow to content0 only if not present
      if (content0 && !content0.querySelector('.collapse-arrow')) {
        var collapseArrow = document.createElement('div');
        collapseArrow.className = 'collapse-arrow';
        collapseArrow.style.display = 'flex';
        collapseArrow.style.justifyContent = 'center';
        collapseArrow.style.alignItems = 'center';
        collapseArrow.style.width = '100%';
        collapseArrow.style.margin = '12px auto 0px';
        collapseArrow.innerHTML = '<button style="background: none; border: none; display: flex; align-items: center; justify-content: center; margin: 0 auto; padding: 0;" aria-label="Collapse"><span class="header-chevron" style="transform: rotate(180deg); display: flex; align-items: center; justify-content: center; width: 20px; height: 20px;"><svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 8L10 12L14 8" stroke="#17408B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></button>';
        // Insert above the logo, centered in the logo container if possible
        var logoContainer = content0.querySelector('.text-center');
        if (logoContainer) {
          logoContainer.style.display = 'flex';
          logoContainer.style.flexDirection = 'column';
          logoContainer.insertBefore(collapseArrow, logoContainer.firstChild);
        } else {
          content0.insertBefore(collapseArrow, content0.firstChild);
        }
        // Collapse handler
        collapseArrow.querySelector('button').addEventListener('click', function(e) {
          e.stopPropagation();
          if (content0) content0.style.display = 'none';
          if (content1) content1.style.display = 'none';
          if (header0) header0.style.display = '';
          if (header1) header1.style.display = '';
          if (collapseArrow.parentNode) collapseArrow.parentNode.removeChild(collapseArrow);
          // --- Unwrap group ---
          let groupWrapper = document.querySelector('.mobile-accordion-group-0-1');
          if (groupWrapper && content0 && content1) {
            groupWrapper.parentNode.insertBefore(content0, groupWrapper);
            groupWrapper.parentNode.insertBefore(content1, groupWrapper);
            groupWrapper.remove();
          }
        });
      }
    }
    if (header0) header0.onclick = openBothBoxAccordions;
    if (header1) header1.onclick = openBothBoxAccordions;
  }
});
// ... existing code ...

