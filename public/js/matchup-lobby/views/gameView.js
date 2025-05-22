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
        let rawbaseHtmlString = '<div style=display:flex;><div class="col-12 col-lg-12 col-sm-12 col-md-12"><div class="card p-3" style="display:none;"><div class="d-flex justify-content-between" style="align-items: center;"><div class="lines" style="height: 100%; display: flex; justify-content: space-between; flex-direction: column;"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamA%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamA%</strong></h6></div><div style="width: 50%;"><div style="display: flex; justify-content: space-between;"><div class="teams text-center"><h5 class="text-center mb-3"><strong>%teamA%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/nyj.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-none d-md-block">%teamCityA%<br>%teamNameA%</span><span class="d-block d-md-none">%teamAbbrA%</span></strong></h5></div><div class="teams text-center"><h5 class="text-center mb-3"><strong>%teamB%</strong></h5><div class="logo-container"><img alt="try" class="d-block mx-auto img-fluid nbalogo-custom" height="80" src=img/nfllogo/SF.png width="80"></div><h5 class="text-center mt-3"><strong><span class="d-none d-md-block">%teamCityB%<br>%teamNameB%</span><span class="d-block d-md-none">%teamAbbrB%</span></strong></h5></div></div><div class="d-flex justify-content-center w-100"><div class="date-container"><div class="score-left" style="width: 25%;"><strong>%SPREAD%</strong></div><div class="date-time-container text-center" style="width: 75%;"><div class="date"><strong>%SHORTDATE%</strong></div><div class="time"><strong>%TIME% EST</strong></div></div><div class="score-right" style="width: 25%;"><strong>%TOTAL%</strong></div></div></div></div><div class="lines" style="height: 100%; display: flex; justify-content: space-between; flex-direction: column;"><h5 class="text-center"><strong>SU</strong><span class="info-icon" data-tooltip="Straight Up Record">i</span></h5><h6 class="text-center"><strong>%SUYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>ATS</strong><span class="info-icon" data-tooltip="Against The Spread">i</span></h5><h6 class="text-center"><strong>%ATSYearTallyTeamB%</strong></h6><h5 class="text-center mt-3"><strong>O/U</strong><span class="info-icon" data-tooltip="Over/Under Record">i</span></h5><h6 class="text-center"><strong>%OUYearTallyTeamB%</strong></h6></div></div></div><div class="d-flex justify-content-center mb-3 mt-3"><div class=d-flex><form class=YDTSeriesRadioButtons data-not-rotated-game-id=%notRotatedGameId%><div class="filter-container"><div class="radio-group"><label for=%htmlId%><input id=%htmlId% type=radio class="form-check-input" name=opciones value=1 checked><span class="custom-radio"></span>YTD<span class="info-icon" data-tooltip="Year To Date Statistics">i</span></label><div class="radio-group"><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=2><span class="custom-radio"></span>Series<span class="info-icon" data-tooltip="Head to Head Series Statistics">i</span></label></div><div class="radio-group"><label for=%htmlId%><input id=%htmlId% type=radio name=opciones value=3 disabled><span class="custom-radio"></span>PLY<span class="info-icon" data-tooltip="Playoff Statistics">i</span></label></div></div></div></form><button class="btn btn-orange" data-tooltip="Update statistics based on selected filters" data-not-rotated-game-id=%notRotatedGameId% onclick=controlApplyFilters()>Update Stats</button><button class="btn btn-blue" data-tooltip="Reset all filters to default" data-not-rotated-game-id=%notRotatedGameId% onclick=controlClearFilters()>Reset</button></div></div><div class="justify-content-center mx-0 row"><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingUpLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingUpLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%homeAwayTeamALabel%</b><div class="custom-checkbox custom-control homeAwayTeamA"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-not-rotated-game-role=%homeAwayTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-not-rotated-game-role=%somethingUpLeftTeamA% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class="text-center"><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div data-not-rotated-game-role=%homeAwayTeamA% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%homeAwayTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input home-away"data-rotated-game-role=%homeAwayTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingUpRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingUpRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingUpRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-rotated-game-role=%homeAwayTeamB% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class="text-center"><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div data-rotated-game-role=%somethingUpRightTeamB% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1"data-not-rotated-game-id=%notRotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%somethingDownLeftTeamALabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class=custom-control-input data-not-rotated-game-role=%somethingDownLeftTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/nyj.png width=50></div><span class=d-block><b class=role>%favoriteDogTeamALabel%</b><div class="custom-checkbox custom-control favoriteDogTeamA"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-not-rotated-game-role=%favoriteDogTeamA%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-not-rotated-game-role=%somethingDownLeftTeamA% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class="text-center"><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div data-not-rotated-game-role=%favoriteDogTeamA% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div><div class="col-12 col-lg-6 col-sm-12 col-md-6 my-2 px-md-1"data-rotated-game-id=%rotatedGameId%><div class=d-flex><div class="card card-rounded pb-3 pt-2 px-2 w-100"><div class="d-flex justify-content-between align-items-start"><span class=d-block><b class=role>%favoriteDogTeamBLabel%</b><div class="custom-checkbox custom-control"><input id=%htmlId% type=checkbox class="custom-control-input favorite-dog"data-rotated-game-role=%favoriteDogTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span><div class="text-center"><img alt=""class="d-block mx-auto"height=50 src=img/nfllogo/SF.png width=50></div><span class=d-block><b class=role>%somethingDownRightTeamBLabel%</b><div class="custom-checkbox custom-control somethingDownRightTeamB"><input id=%htmlId% type=checkbox class=custom-control-input data-rotated-game-role=%somethingDownRightTeamB%> <label for=%htmlId% class=custom-control-label></label></div></span></div><div class="d-flex justify-content-between align-items-end"><div data-rotated-game-role=%favoriteDogTeamB% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div><div class="text-center"><span class=d-block><strong>ATS</strong></span> <span class=d-block><strong>OU</strong></span></div><div data-rotated-game-role=%somethingDownRightTeamB% class="text-center stats-container"><span class=d-block>0-0</span> <span class=d-block>0-0</span></div></div></div></div></div></div><div class="d-flex justify-content-center mb-3 errorMessage"><span></span></div></div></div>';
        // console.log(rawbaseHtmlString);
        let baseHtmlString = rawbaseHtmlString.replace(/<img alt=""/g, `<img alt="try"`);
        let markup = "";
        let htmlId = 0;
        let scope = "SERIES"; //new code line

        const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute("content") : "";

        // Check if user is logged in - now awaiting the async call
        const isLoggedIn = await this.checkIfUserIsLoggedIn();

        // Only display the first game
        if (notRotatedgames.length > 0) {
            let element = notRotatedgames[0];
            // console.log(notRotatedgames);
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
                console.log('Raw server response:', data);
                
                if (!data.team1_city || !data.team1_name) {
                    console.error('Missing team data:', data);
                    return;
                }

                if (data.team1_logo) {
                  let nbateamname1 = data.team1_name.replace(data.team1_city, "").trim();
                  let nbateamname2 = data.team2_name.replace(data.team2_city, "").trim();
                    
                    console.log('Team 1 Data:', {
                        city: data.team1_city,
                        name: nbateamname1,
                        fullName: data.team1_name,
                        abbr: data.team1_abbr
                    });
                    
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
                    
                    // Verify the replacements worked
                    console.log('Verifying replacements:', {
                        hasTeamCityA: !tempMarkup.includes('%teamCityA%'),
                        hasTeamNameA: !tempMarkup.includes('%teamNameA%'),
                        teamCityAValue: data.team1_city,
                        teamNameAValue: nbateamname1
                    });
                    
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
            markup = markup.replaceAll("%OUYearTallyTeamA%", this.formatStatistic(element[1].tOUYearTally));
            markup = markup.replaceAll("%ATSYearTallyTeamA%", this.formatStatistic(element[1].tATSYearTally));
            markup = markup.replaceAll("%SUYearTallyTeamA%", this.formatStatistic(element[1].tSUYearTally));
            markup = markup.replaceAll("%OUYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1].tOUYearTally));
            markup = markup.replaceAll("%ATSYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1].tATSYearTally));
            markup = markup.replaceAll("%SUYearTallyTeamB%", this.formatStatistic(rotatedgames[0][1].tSUYearTally));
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
            sortedRoles[2] ? sortedRoles[2].replace("OFF_HOME", "off HOME").replace("OFF_ROAD", "off AWAY") : "Not set"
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
            sortedRoles[0] ? sortedRoles[0].replace("_", " ") : "Not set"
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
            sortedRoles[4] ? sortedRoles[4].replace("_", " ") : "Not set"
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
            sortedRoles[6] ? sortedRoles[6].replace("OFF_HOME", "off HOME").replace("OFF_ROAD", "off AWAY") : "Not set"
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
            sortedRoles[3] ? sortedRoles[3].replace("OFF_FAVORITE", "off FAV").replace("OFF_DOG", "off DOG") : "Not set"
          );

          markup = markup.replaceAll(
            "%somethingDownLeftTeamA%",
            sortedRoles[3] ? sortedRoles[3] : "Not set"
          );
          htmlId = ++htmlId;
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replace("%htmlId%", htmlId);
          markup = markup.replaceAll(
            "%favoriteDogTeamALabel%",
            sortedRoles[1] ? sortedRoles[1].replace("FAVORITE", "FAV").replace("DOG", "DOG") : "Not set"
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
            sortedRoles[5] ? sortedRoles[5].replace("FAVORITE", "FAV").replace("DOG", "DOG") : "Not set"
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
            sortedRoles[7] ? sortedRoles[7].replace("OFF_FAVORITE", "off FAV").replace("OFF_DOG", "off DOG") : "Not set"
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

          // All matchups are now available to all users without login requirement
          /* Previously:
          if (!isLoggedIn && index > 0) {
            // Create placeholder data for non-logged in users
            const placeholderMarkup = markup
              .replace(this.formatStatistic(element[1].tOUYearTally), "72-72")
              .replace(this.formatStatistic(element[1].tATSYearTally), "33-37")
              .replace(this.formatStatistic(element[1].tSUYearTally), "45-27")
              .replace(this.formatStatistic(rotatedgames[index][1].tOUYearTally), "72-72")
              .replace(this.formatStatistic(rotatedgames[index][1].tATSYearTally), "33-37")
              .replace(this.formatStatistic(rotatedgames[index][1].tSUYearTally), "45-27");

            const loginOverlay = `<div class="login-overlay">
              <div class="lock-icon">🔒</div>
              <p>Login to Access All Matchups</p>
              <div class="value-prop">Get exclusive access to detailed matchup statistics, predictions, and historical performance data for all games.</div>
              <div class="auth-buttons">
                <button class="btn-auth btn-signin" onclick="window.location.href='/login?redirect=matchup'">Sign In</button>
                <button class="btn-auth btn-register" onclick="window.location.href='/register?redirect=matchup'">Register</button>
              </div>
            </div>`;
            
            // Wrap the content in a container for blur with placeholder data
            markup = `<div style="position: relative;">
              <div class="blurred-content">
                ${placeholderMarkup}
              </div>
              ${loginOverlay}
            </div>`;
          }
          */
          
          parentElement.insertAdjacentHTML("beforeend", markup);
          
          // Create a flex container for the side-by-side layout
          const flexContainer = document.createElement('div');
          flexContainer.className = 'nba-matchup-flex-container';
          flexContainer.style.display = 'flex';
          flexContainer.style.width = '100%';
          flexContainer.style.marginTop = '25px';
          
          // Create the main game content (80%)
          const mainContent = document.createElement('div');
          mainContent.className = 'main-game-content';
          mainContent.style.flex = '0 0 80%';
          mainContent.style.maxWidth = '80%';
          mainContent.style.paddingRight = '20px';
          
          // Move all existing content to the main content div
          while (parentElement.firstChild) {
            mainContent.appendChild(parentElement.firstChild);
          }
          
          // Add the main content to the flex container
          flexContainer.appendChild(mainContent);
          
          // Create the schedule panel (20%)
          const schedulePanel = document.createElement('div');
          schedulePanel.className = 'schedule-panel';
          schedulePanel.style.flex = '0 0 20%';
          schedulePanel.style.maxWidth = '20%';
          schedulePanel.style.background = 'white';
          schedulePanel.style.borderRadius = '10px';
          schedulePanel.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
          schedulePanel.style.padding = '15px';
          
          // Add content to the schedule panel
          schedulePanel.innerHTML = `
            <div class="todays-schedule-header" style="margin-top: 20px;background-color: #C9082A; color: white; padding: 10px 15px; border-radius: 22px; text-align: center; margin-bottom: 5px; width: 100%; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
              <h5 style="font-size: 16px; margin: 0; font-weight: 600;">Schedule</h5>
            </div>
             <div style="display: flex;justify-content: center;align-items: center;gap: 10px;margin-bottom: 8px;margin-top: 0px;">
                <a href="#nba"><img src="/img/logos/nba_.png" alt="NBA" style="height: 30px;"></a> | 
                <a href="#nfl"><img src="/img/logos/nfl_.jpg" alt="NFL" style="height: 30px;"></a>
              </div>
            <div class="schedule-games">
              <!-- Game 1 -->
              <div class="final-game" style="margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <div class="game-matchup" style="display: flex; align-items: center; margin-bottom: 6px;">
                  <img src="https://cdn.nba.com/logos/nba/1610612752/primary/L/logo.svg" alt="Knicks" style="width: 24px; height: 24px; margin-right: 8px;">
                  <div class="team-info">
                    <div style="font-size: 13px; font-weight: 600;">Knicks</div>
                    <div style="font-size: 10px; color: #666;">(27-17, 17-8 Away)</div>
                  </div>
                </div>
                <div class="game-matchup" style="display: flex; align-items: center;">
                  <img src="https://cdn.nba.com/logos/nba/1610612739/primary/L/logo.svg" alt="Cavaliers" style="width: 24px; height: 24px; margin-right: 8px;">
                  <div class="team-info">
                    <div style="font-size: 13px; font-weight: 600;">Cavaliers</div>
                    <div style="font-size: 10px; color: #666;">(31-16, 20-6 Home)</div>
                  </div>
                </div>
              </div>
              
              <!-- Game 2 -->
              <div class="final-game" style="margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <div class="game-matchup" style="display: flex; align-items: center; margin-bottom: 6px;">
                  <img src="https://cdn.nba.com/logos/nba/1610612763/primary/L/logo.svg" alt="Grizzlies" style="width: 24px; height: 24px; margin-right: 8px;">
                  <div class="team-info">
                    <div style="font-size: 13px; font-weight: 600;">Grizzlies</div>
                    <div style="font-size: 10px; color: #666;">(18-29, 11-13 Away)</div>
                  </div>
                </div>
                <div class="game-matchup" style="display: flex; align-items: center;">
                  <img src="https://cdn.nba.com/logos/nba/1610612753/primary/L/logo.svg" alt="Magic" style="width: 24px; height: 24px; margin-right: 8px;">
                  <div class="team-info">
                    <div style="font-size: 13px; font-weight: 600;">Magic</div>
                    <div style="font-size: 10px; color: #666;">(26-20, 17-7 Home)</div>
                  </div>
                </div>
              </div>
              
              <!-- Game 3 -->
              <div class="final-game" style="margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <div class="game-matchup" style="display: flex; align-items: center; margin-bottom: 6px;">
                  <img src="https://cdn.nba.com/logos/nba/1610612748/primary/L/logo.svg" alt="Heat" style="width: 24px; height: 24px; margin-right: 8px;">
                  <div class="team-info">
                    <div style="font-size: 13px; font-weight: 600;">Heat</div>
                    <div style="font-size: 10px; color: #666;">(26-20, 14-17 Away)</div>
                  </div>
                </div>
                <div class="game-matchup" style="display: flex; align-items: center;">
                  <img src="https://cdn.nba.com/logos/nba/1610612761/primary/L/logo.svg" alt="Raptors" style="width: 24px; height: 24px; margin-right: 8px;">
                  <div class="team-info">
                    <div style="font-size: 13px; font-weight: 600;">Raptors</div>
                    <div style="font-size: 10px; color: #666;">(17-30, 10-13 Home)</div>
                  </div>
                </div>
              </div>
              
              <!-- Game 4 -->
              <div class="final-game" style="margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <div class="game-matchup" style="display: flex; align-items: center; margin-bottom: 6px;">
                  <img src="https://cdn.nba.com/logos/nba/1610612765/primary/L/logo.svg" alt="Pistons" style="width: 24px; height: 24px; margin-right: 8px;">
                  <div class="team-info">
                    <div style="font-size: 13px; font-weight: 600;">Pistons</div>
                    <div style="font-size: 10px; color: #666;">(6-40, 4-19 Away)</div>
                  </div>
                </div>
                <div class="game-matchup" style="display: flex; align-items: center;">
                  <img src="https://cdn.nba.com/logos/nba/1610612759/primary/L/logo.svg" alt="Spurs" style="width: 24px; height: 24px; margin-right: 8px;">
                  <div class="team-info">
                    <div style="font-size: 13px; font-weight: 600;">Spurs</div>
                    <div style="font-size: 10px; color: #666;">(10-36, 6-14 Home)</div>
                  </div>
                </div>
              </div>
              
              <!-- See All Button -->
              <div class="text-center" style="margin-top: 5px;">
                <a href="/matchup" class="see-all-link" style="color: #17408B; font-size: 10px; font-weight: 600; text-decoration: none; display: inline-block; padding: 8px 15px; border: 1px solid #17408B; border-radius: 5px; transition: all 0.2s ease;">
                  See All Games <i class="fas fa-arrow-right" style="font-size: 12px; margin-left: 5px;"></i>
                </a>
              </div>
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
              mainContent.style.paddingRight = '20px';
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
        } else {
          // No games available message
          parentElement.insertAdjacentHTML("beforeend", '<div class="no-games-message text-center p-4"><h4>No games available</h4></div>');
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
      const ytdSeriesValues = document.querySelector(
        `[data-not-rotated-game-id="${notRotatedGameId}"] input[type="radio"]`
      );

      let ytdSeries = "YTD";
      ytdSeriesValues.checked = true;

      return [notRotatedGameDomInfo, rotatedGameDomInfo, ytdSeries];
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }
  renderGameForcastInformation(
    notRotatedGameId,
    notRotatedGameRoles,
    notRotatedGameRolesForcast,
    rotatedGameId,
    rotatedGameRoles,
    rotatedGameRolesForcast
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
            atsOu.children[0].style.color = percentageColor(
              notRotatedGameRolesForcast[index].tATSTally.match(/\((\d+)%\)/)[1]
            );
            if (atsOu.children[0].style.color != mediumRangePercentageColor) {
              atsOu.children[0].style.fontWeight = "bold";
            }
            atsOu.children[0].textContent =
              notRotatedGameRolesForcast[index].tATSTally;

            atsOu.children[1].style.color = percentageColor(
              notRotatedGameRolesForcast[index].tOUTally.match(/\((\d+)%\)/)[1]
            );
            if (atsOu.children[1].style.color != mediumRangePercentageColor) {
              atsOu.children[1].style.fontWeight = "bold";
            }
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
            atsOu.children[0].textContent =
              rotatedGameRolesForcast[index].tATSTally;
            atsOu.children[1].style.color = percentageColor(
              rotatedGameRolesForcast[index].tOUTally.match(/\((\d+)%\)/)[1]
            );
            if (atsOu.children[1].style.color != mediumRangePercentageColor) {
              atsOu.children[1].style.fontWeight = "bold";
            }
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
      //--------------------- YTD or Series
      const ytdSeriesValues = document.querySelector(
        `[data-not-rotated-game-id="${notRotatedGameId}"] input[type="radio"]`
      );

      let ytdSeries = "";

      if (ytdSeriesValues.checked) {
        ytdSeries = "YTD";
      } else {
        ytdSeries = "SERIES";
      }

      return [notRotatedGameDomInfo, rotatedGameDomInfo, ytdSeries];
    } catch (error) {
      console.error(error);
      /*gameView.renderError(error);*/
    }
  }

  renderGameForcastInformation(
    notRotatedGameId,
    notRotatedGameRoles,
    notRotatedGameRolesForcast,
    rotatedGameId,
    rotatedGameRoles,
    rotatedGameRolesForcast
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
