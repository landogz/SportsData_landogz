import searchView from "../views/searchView.js";
import searchModel from "../models/searchModel.js";
import gameModel from "../models/gameModel.js";
import gameView from "../views/gameView.js";
import { state } from "../models/stateModel.js";
import { GAMES_PER_PAGE } from "../public/js/config.js";

const controlSearchGames = async function () {
   console.log(state.search.results.notRotatedGames);
  try {
    state.search.query = await searchModel.getSearchParams();
    const allGames = await gameModel.searchGames(state.search.query);
    state.search.results.notRotatedGames = allGames[0];
    state.search.results.rotatedGames = allGames[1];
    await gameView.renderGamesList(
      state.search.results.notRotatedGames,
      // console.log(state.search.results.notRotatedGames);
      state.search.results.rotatedGames,
      "gamesListView"
    );

    // Sidebar team block renderer
    function renderSidebarFullBlock(rot, su, ats, ou, logo, name, city, spread, pillText, otherTeam) {
      function stripPercent(val) {
        return typeof val === 'string' ? val.replace(/\s*\(\d+%\)/, '') : val;
      }
      let leftSideOperator = '@';
      let rightSideOperator = 'vs';
      // Left sidebar (YTD VITALS): Miami (top), Chicago (bottom)
      if (pillText === 'YTD VITALS') {
        return `
          <div class="sidebar-team-main">
            <img class="sidebar-logo-main" src="${logo}" alt="${name}">
            <div class="sidebar-team-main-name">${city}<br>${name}</div>
            <div style="width: 100%; margin: 0px 0; padding: 20px 0; border-radius: 0; text-align: center; font-weight: 700; font-size: 24px;">
              ${rightSideOperator}<br><br>
              <div class="sidebar-team-main-name">${otherTeam.city}<br>${otherTeam.name}<br><br></div>
              ${spread}
            </div>
          </div>
          <div class="sidebar-pill">${pillText}</div>
          <div class="sidebar-team-stats-flex">
            <div class="sidebar-stat-left-col">
              <div class="sidebar-rot">${rot}</div>
              <img class="sidebar-logo" src="${logo}" alt="${name}">
              <div class="sidebar-team-city">${city}</div>
              <div class="sidebar-team-name">${name}</div>
            </div>
            <div class="sidebar-stat-right-col">
              <div class="sidebar-stat-row-block">
               <div class="sidebar-stat-label">SU <span class="info-icon" data-tooltip="Straight Up Stats">i</span></div>
                <div class="sidebar-stat-value">39-42</div>
              </div>
              <div class="sidebar-stat-row-block">
                <div class="sidebar-stat-label">ATS <span class="info-icon" data-tooltip="Against the Spread">i</span></div>
                <div class="sidebar-stat-value">46-35</div>
              </div>
              <div class="sidebar-stat-row-block">
                 <div class="sidebar-stat-label">O/U <span class="info-icon" data-tooltip="Over | Under Stats">i</span></div>
                <div class="sidebar-stat-value">42-39</div>
              </div>
            </div>
          </div>
          <hr>
          <div class="sidebar-team-stats-flex">
            <div class="sidebar-stat-left-col">
              <div class="sidebar-rot">${otherTeam.rot}</div>
              <img class="sidebar-logo" src="${otherTeam.logo}" alt="${otherTeam.name}">
              <div class="sidebar-team-city">${otherTeam.city}</div>
              <div class="sidebar-team-name">${otherTeam.name}</div>
            </div>
            <div class="sidebar-stat-right-col">
              <div class="sidebar-stat-row-block">
               <div class="sidebar-stat-label">SU <span class="info-icon" data-tooltip="Straight Up Stats">i</span></div>
                <div class="sidebar-stat-value">37-45</div>
              </div>
              <div class="sidebar-stat-row-block">
                 <div class="sidebar-stat-label">ATS <span class="info-icon" data-tooltip="Against the Spread">i</span></div>
                <div class="sidebar-stat-value">39-42</div>
              </div>
              <div class="sidebar-stat-row-block">
                <div class="sidebar-stat-label">O/U <span class="info-icon" data-tooltip="Over | Under Stats">i</span></div>
                <div class="sidebar-stat-value">44-38</div>
              </div>
            </div>
          </div>
        `;
      } 
      // Right sidebar (SERIES VITALS): Chicago (top), Miami (bottom)
      else {
        return `
          <div class="sidebar-team-main">
            <img class="sidebar-logo-main" src="${logo}" alt="${name}">
            <div class="sidebar-team-main-name">${city}<br>${name}</div>
            <div style="width: 100%; margin: 0px 0; padding: 20px 0; border-radius: 0; text-align: center; font-weight: 700; font-size: 24px;">
              ${leftSideOperator}<br><br>
              <div class="sidebar-team-main-name">${otherTeam.city}<br>${otherTeam.name}<br><br></div>
              ${spread}
            </div>
          </div>
          <div class="sidebar-pill">${pillText}</div>
          <div class="sidebar-team-stats-flex">
            <div class="sidebar-stat-left-col">
              <div class="sidebar-rot">${rot}</div>
              <img class="sidebar-logo" src="${logo}" alt="${name}">
              <div class="sidebar-team-city">${city}</div>
              <div class="sidebar-team-name">${name}</div>
            </div>
            <div class="sidebar-stat-right-col">
              <div class="sidebar-stat-row-block">
               <div class="sidebar-stat-label">SU <span class="info-icon" data-tooltip="Straight Up Stats">i</span></div>
                <div class="sidebar-stat-value">${stripPercent(su)}</div>
              </div>
              <div class="sidebar-stat-row-block">
               <div class="sidebar-stat-label">ATS <span class="info-icon" data-tooltip="Against the Spread">i</span></div>
                <div class="sidebar-stat-value">${stripPercent(ats)}</div>
              </div>
              <div class="sidebar-stat-row-block">
                <div class="sidebar-stat-label">O/U <span class="info-icon" data-tooltip="Over | Under Stats">i</span></div>
                <div class="sidebar-stat-value">${stripPercent(ou)}</div>
              </div>
            </div>
          </div>
          <hr>
          <div class="sidebar-team-stats-flex">
            <div class="sidebar-stat-left-col">
              <div class="sidebar-rot">${otherTeam.rot}</div>
              <img class="sidebar-logo" src="${otherTeam.logo}" alt="${otherTeam.name}">
              <div class="sidebar-team-city">${otherTeam.city}</div>
              <div class="sidebar-team-name">${otherTeam.name}</div>
            </div>
            <div class="sidebar-stat-right-col">
              <div class="sidebar-stat-row-block">
                <div class="sidebar-stat-label">SU <span class="info-icon" data-tooltip="Straight Up Stats">i</span></div>
                <div class="sidebar-stat-value">${stripPercent(otherTeam.suPly)}</div>
              </div>
              <div class="sidebar-stat-row-block">
                <div class="sidebar-stat-label">ATS <span class="info-icon" data-tooltip="Against the Spread">i</span></div>
                <div class="sidebar-stat-value">${stripPercent(otherTeam.atsPly)}</div>
              </div>
              <div class="sidebar-stat-row-block">
                <div class="sidebar-stat-label">O/U <span class="info-icon" data-tooltip="Over | Under Stats">i</span></div>
                <div class="sidebar-stat-value">${stripPercent(otherTeam.ouPly)}</div>
              </div>
            </div>
          </div>
        `;
      }
    }

    // Render sidebars for the first game
    if (state.search.results.notRotatedGames.length > 0) {
      const firstGame = state.search.results.notRotatedGames[0];
      const firstRotatedGame = state.search.results.rotatedGames[0];
      console.log(firstGame);
      // console.log(firstGame[1]['PLY']);
      // Fetch logo and team info as in gameView.js
      const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
      const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute("content") : "";
      fetch('/getLogo', {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrfToken,
        },
        body: JSON.stringify({ teamID: firstGame[1].iTeamID, teamID2: firstGame[1].iFoeID })
      })
      .then(response => response.json())
      .then(data => {
        let nbateamname1 = data.team1_name.replace(data.team1_city, "").trim();
        let nbateamname2 = data.team2_name.replace(data.team2_city, "").trim();
        // Miami (team1), Chicago (team2)
        const team1 = {
          rot: firstGame[1].iRotationID,
          su: firstGame[1].tSUYearTally,
          ats: firstGame[1].tATSYearTally,
          ou: firstGame[1].tOUYearTally,
          suPly: firstGame[1]['PLY'].tSUYearTally,
          atsPly: firstGame[1]['PLY'].tATSYearTally,
          ouPly: firstGame[1]['PLY'].tOUYearTally,
          logo: data.team1_logo,
          name: nbateamname1,
          city: data.team1_city
        };
        const team2 = {
          rot: firstRotatedGame[1].iRotationID,
          su: firstRotatedGame[1].tSUYearTally,
          ats: firstRotatedGame[1].tATSYearTally,
          ou: firstRotatedGame[1].tOUYearTally,
          suPly: firstRotatedGame[1]['PLY'].tSUYearTally,
          atsPly: firstRotatedGame[1]['PLY'].tATSYearTally,
          ouPly: firstRotatedGame[1]['PLY'].tOUYearTally,
          logo: data.team2_logo,
          name: nbateamname2,
          city: data.team2_city
        };
        // Left: Chicago (top), Miami (bottom)
        document.getElementById('leftSidebar').innerHTML = renderSidebarFullBlock(
          team1.rot, team1.suPly, team1.atsPly, team1.ouPly, team1.logo, team1.name, team1.city, firstRotatedGame[1].total || '-3.5', 'PLY VITALS', team2
        );
        // Right: Miami (top), Chicago (bottom)
        document.getElementById('rightSidebar').innerHTML = renderSidebarFullBlock(
          team2.rot, team2.suPly, team2.atsPly, team2.ouPly, team2.logo, team2.name, team2.city, firstGame[1].spread || '241.5', 'YTD VITALS', team1
        );
      });
    }
    const loopIterations = state.search.results.notRotatedGames.length;
    for (let index = 0; index < loopIterations; index++) {
      state.currentNotRotatedGame.notRotatedGameId =
        state.search.results.notRotatedGames[index][0];
      state.currentRotatedGame.rotatedGameId =
        state.search.results.rotatedGames[index][0];

      let GamesDomInfo = gameView.getGameInformationFromDom(
        state.currentNotRotatedGame.notRotatedGameId,
        state.currentRotatedGame.rotatedGameId
      );

      state.currentNotRotatedGame = GamesDomInfo[0];
      state.currentRotatedGame = GamesDomInfo[1];
       // state.currentYTDSeries = GamesDomInfo[2]; //deleted
       state.currentGameScope = GamesDomInfo[2]; //new code line

      const forcastInfoArray = gameModel.searchGameForcastInformation(
        state.currentNotRotatedGame,
        state.currentRotatedGame,
        // state.currentYTDSeries, //Deleted
        state.currentGameScope, //new code line
        state.search.results.notRotatedGames,
        state.search.results.rotatedGames
      );

      state.currentNotRotatedGame.notRotatedGameRoles =
        forcastInfoArray[0].notRotatedGameRoles;

      state.currentNotRotatedGame.notRotatedGameRoleValues =
        forcastInfoArray[0].notRotatedGameRoleValues;

      state.currentNotRotatedGame.notRotatedGameRolesQueryStrings =
        forcastInfoArray[0].notRotatedGameRolesQueryStrings;

      state.currentNotRotatedGame.notRotatedGameRolesForcast =
        forcastInfoArray[0].notRotatedGameRolesForcast;

      state.currentRotatedGame.rotatedGameRoles =
        forcastInfoArray[1].rotatedGameRoles;

      state.currentRotatedGame.rotatedGameRoleValues =
        forcastInfoArray[1].rotatedGameRoleValues;

      state.currentRotatedGame.rotatedGameRolesQueryStrings =
        forcastInfoArray[1].rotatedGameRolesQueryStrings;

      state.currentRotatedGame.rotatedGameRolesForcast =
        forcastInfoArray[1].rotatedGameRolesForcast;

           //    /* New code block */
        
              const currentNotRotatedGameVitals = {
                gameVitalHeaders: [],
                gameVitalValues: [],
              };
        
              state.currentNotRotatedGame.notRotatedGameVitals =
                currentNotRotatedGameVitals.gameVitalHeaders;
        
              state.currentNotRotatedGame.notRotatedGameVitalValues =
                currentNotRotatedGameVitals.gameVitalValues;
        
              const currentRotatedGameVitals = {
                gameVitalHeaders: [],
                gameVitalValues: [],
              };
        
              state.currentRotatedGame.rotatedGameVitals =
                currentRotatedGameVitals.gameVitalHeaders;
        
              state.currentRotatedGame.rotatedGameVitalValues =
                currentRotatedGameVitals.gameVitalValues;
        
              // /* End new code block */

      gameView.renderGameForcastInformation(
        state.currentNotRotatedGame.notRotatedGameId,
        state.currentNotRotatedGame.notRotatedGameRoles,
        state.currentNotRotatedGame.notRotatedGameRolesForcast,
        state.currentNotRotatedGame.notRotatedGameVitals, //new code line
        state.currentNotRotatedGame.notRotatedGameVitalValues, //new code line
        state.currentRotatedGame.rotatedGameId,
        state.currentRotatedGame.rotatedGameRoles,
        state.currentRotatedGame.rotatedGameRolesForcast,
        state.currentRotatedGame.rotatedGameVitals, //new code line
        state.currentRotatedGame.rotatedGameVitalValues //new code line
      );
        /* New code block */
            gameView.scopeButtonsControlPerGame(
              state.currentNotRotatedGame.notRotatedGameId,
              state.search.results.notRotatedGames[index][1].tGameType
            ); 
            /* End new code block */
    }
    state.search.page = 1;
    state.search.resultsPerPage = GAMES_PER_PAGE;
  } catch (error) {
    console.error(error);
    /*gameView.renderError(error);*/
  }
};

const controlHomeAwayFavoriteDogCheckboxesManagement = function () {
  // functionality for turning on/off home/away check boxes at the same time
  gameView.manageHomeAwayFavoriteDogCheckboxes("home-away");
  // end functionality for turning on/off home/away check boxes at the same time
  // functionality for turning on/off favorite/dog check boxes at the same time
  gameView.manageHomeAwayFavoriteDogCheckboxes("favorite-dog");
  // end functionality for turning on/off favorite/dog check boxes at the same time
};

const controlApplyFilters = function () {
  try {
    const notRotatedGameIdFromDomTarget =
      gameView.getCurrentNotRotatedGameIdFromDomTarget(event.target);

    const rotatedGameId = gameModel.getRotatedGameId(
      notRotatedGameIdFromDomTarget,
      state.search.results.notRotatedGames,
      state.search.results.rotatedGames
    );

    state.currentNotRotatedGame.notRotatedGameId =
      notRotatedGameIdFromDomTarget;
    state.currentRotatedGame.rotatedGameId = rotatedGameId;

    let GamesDomInfo = gameView.getGameInformationFromDom(
      state.currentNotRotatedGame.notRotatedGameId,
      state.currentRotatedGame.rotatedGameId
    );

    state.currentNotRotatedGame = GamesDomInfo[0];
    state.currentRotatedGame = GamesDomInfo[1];
    //deleted code line state.currentYTDSeries = GamesDomInfo[2];
    state.currentGameScope = GamesDomInfo[2]; //new code line

    const forcastInfoArray = gameModel.searchGameForcastInformation(
      state.currentNotRotatedGame,
      state.currentRotatedGame,
      //deleted code line state.currentYTDSeries,
      state.currentGameScope, //new code line
      state.search.results.notRotatedGames,
      state.search.results.rotatedGames
    );

    state.currentNotRotatedGame.notRotatedGameRoles =
      forcastInfoArray[0].notRotatedGameRoles;

    state.currentNotRotatedGame.notRotatedGameRoleValues =
      forcastInfoArray[0].notRotatedGameRoleValues;

    state.currentNotRotatedGame.notRotatedGameRolesQueryStrings =
      forcastInfoArray[0].notRotatedGameRolesQueryStrings;

    state.currentNotRotatedGame.notRotatedGameRolesForcast =
      forcastInfoArray[0].notRotatedGameRolesForcast;

    state.currentRotatedGame.rotatedGameRoles =
      forcastInfoArray[1].rotatedGameRoles;

    state.currentRotatedGame.rotatedGameRoleValues =
      forcastInfoArray[1].rotatedGameRoleValues;

    state.currentRotatedGame.rotatedGameRolesQueryStrings =
      forcastInfoArray[1].rotatedGameRolesQueryStrings;

    state.currentRotatedGame.rotatedGameRolesForcast =
      forcastInfoArray[1].rotatedGameRolesForcast;

      /* New code block */
      
          const currentNotRotatedGameVitals = gameModel.getGameVitals(
            state.search.results.notRotatedGames,
            state.currentNotRotatedGame.notRotatedGameId,
            state.currentGameScope
          );
      
          state.currentNotRotatedGame.notRotatedGameVitals =
            currentNotRotatedGameVitals.gameVitalHeaders;
      
          state.currentNotRotatedGame.notRotatedGameVitalValues =
            currentNotRotatedGameVitals.gameVitalValues;
      
          const currentRotatedGameVitals = gameModel.getGameVitals(
            state.search.results.rotatedGames,
            state.currentRotatedGame.rotatedGameId,
            state.currentGameScope
          );
      
          state.currentRotatedGame.rotatedGameVitals =
            currentRotatedGameVitals.gameVitalHeaders;
      
          state.currentRotatedGame.rotatedGameVitalValues =
            currentRotatedGameVitals.gameVitalValues;
      
          /* End new code block */

    gameView.renderGameForcastInformation(
          state.currentNotRotatedGame.notRotatedGameId,
            state.currentNotRotatedGame.notRotatedGameRoles,
            state.currentNotRotatedGame.notRotatedGameRolesForcast,
            state.currentNotRotatedGame.notRotatedGameVitals, //new code line
            state.currentNotRotatedGame.notRotatedGameVitalValues, //new code line
            state.currentRotatedGame.rotatedGameId,
            state.currentRotatedGame.rotatedGameRoles,
            state.currentRotatedGame.rotatedGameRolesForcast,
            state.currentRotatedGame.rotatedGameVitals, //new code line
            state.currentRotatedGame.rotatedGameVitalValues //new code line
    );
     /* New code block */
        gameView.scopeButtonsControlPerGame(
          state.currentNotRotatedGame.notRotatedGameId,
          state.search.results.notRotatedGames[0][1].tGameType
        );
        /* End new code block */
  } catch (error) {
    console.error(error);
    /*gameView.renderError(error);*/
  }
};

const controlClearFilters = function () {
  try {
    const notRotatedGameIdFromDomTarget =
      gameView.getCurrentNotRotatedGameIdFromDomTarget(event.target);

    const rotatedGameId = gameModel.getRotatedGameId(
      notRotatedGameIdFromDomTarget,
      state.search.results.notRotatedGames,
      state.search.results.rotatedGames
    );

    state.currentNotRotatedGame.notRotatedGameId =
      notRotatedGameIdFromDomTarget;
    state.currentRotatedGame.rotatedGameId = rotatedGameId;

    let GamesDomInfo = gameView.clearGameInformationFromDom(
      state.currentNotRotatedGame.notRotatedGameId,
      state.currentRotatedGame.rotatedGameId
    );

    state.currentNotRotatedGame = GamesDomInfo[0];
    state.currentRotatedGame = GamesDomInfo[1];
    //deleted code line state.currentYTDSeries = GamesDomInfo[2];
    state.currentGameScope = GamesDomInfo[2]; //new code line

    const forcastInfoArray = gameModel.searchGameForcastInformation(
      state.currentNotRotatedGame,
      state.currentRotatedGame,
      //deleted code line state.currentYTDSeries,
      state.currentGameScope, //new code line
      state.search.results.notRotatedGames,
      state.search.results.rotatedGames
    );

    state.currentNotRotatedGame.notRotatedGameRoles =
      forcastInfoArray[0].notRotatedGameRoles;

    state.currentNotRotatedGame.notRotatedGameRoleValues =
      forcastInfoArray[0].notRotatedGameRoleValues;

    state.currentNotRotatedGame.notRotatedGameRolesQueryStrings =
      forcastInfoArray[0].notRotatedGameRolesQueryStrings;

    state.currentNotRotatedGame.notRotatedGameRolesForcast =
      forcastInfoArray[0].notRotatedGameRolesForcast;

    state.currentRotatedGame.rotatedGameRoles =
      forcastInfoArray[1].rotatedGameRoles;

    state.currentRotatedGame.rotatedGameRoleValues =
      forcastInfoArray[1].rotatedGameRoleValues;

    state.currentRotatedGame.rotatedGameRolesQueryStrings =
      forcastInfoArray[1].rotatedGameRolesQueryStrings;

    state.currentRotatedGame.rotatedGameRolesForcast =
      forcastInfoArray[1].rotatedGameRolesForcast;

      /* New code block */
      
          /*const currentNotRotatedGameVitals = {
            gameVitalHeaders: [],
            gameVitalValues: [],
          };*/
      
          const currentNotRotatedGameVitals = gameModel.getGameVitals(
            state.search.results.notRotatedGames,
            state.currentNotRotatedGame.notRotatedGameId,
            state.currentGameScope
          );
      
          state.currentNotRotatedGame.notRotatedGameVitals =
            currentNotRotatedGameVitals.gameVitalHeaders;
      
          state.currentNotRotatedGame.notRotatedGameVitalValues =
            currentNotRotatedGameVitals.gameVitalValues;
      
          /*const currentRotatedGameVitals = {
            gameVitalHeaders: [],
            gameVitalValues: [],
          };*/

          
              const currentRotatedGameVitals = gameModel.getGameVitals(
                state.search.results.rotatedGames,
                state.currentRotatedGame.rotatedGameId,
                state.currentGameScope
              );
          
              state.currentRotatedGame.rotatedGameVitals =
                currentRotatedGameVitals.gameVitalHeaders;
          
              state.currentRotatedGame.rotatedGameVitalValues =
                currentRotatedGameVitals.gameVitalValues;
          
              /* End new code block */

    gameView.renderGameForcastInformation(
           state.currentNotRotatedGame.notRotatedGameId,
           state.currentNotRotatedGame.notRotatedGameRoles,
           state.currentNotRotatedGame.notRotatedGameRolesForcast,
           state.currentNotRotatedGame.notRotatedGameVitals, //new code line
           state.currentNotRotatedGame.notRotatedGameVitalValues, //new code line
           state.currentRotatedGame.rotatedGameId,
           state.currentRotatedGame.rotatedGameRoles,
           state.currentRotatedGame.rotatedGameRolesForcast,
           state.currentRotatedGame.rotatedGameVitals, //new code line
           state.currentRotatedGame.rotatedGameVitalValues //new code line
    );
      /* New code block */
        gameView.scopeButtonsControlPerGame(
          state.currentNotRotatedGame.notRotatedGameId,
          state.search.results.notRotatedGames[0][1].tGameType
        );
        /* End new code block */
  } catch (error) {
    console.error(error);
    /*gameView.renderError(error);*/
  }
};

const init = async function () {
  try {
    gameView.addHandlerSearchGames(controlSearchGames);
    gameView.addHandlerHomeAwayFavoriteDogCheckboxes(
      controlHomeAwayFavoriteDogCheckboxesManagement
    );
    document.addEventListener("DOMContentLoaded", function () {
      // Since the DOM is built dinamically, is not possible to assign eventhandlers to unexisting dom objects, so inside this function which is executed after the DOM is generated we expose these functions to global scope, and functions are assign in the onclick html where it's needed.

      // this is used in the Apply filter buttons onclick event
      window.controlApplyFilters = controlApplyFilters;

      // this is used in the Clear buttons onclick event
      window.controlClearFilters = controlClearFilters;
    });
  } catch (error) {
    console.error(error);
    /*gameView.renderError(error);*/
  }
};

init();

// Controller for the whole functionality
// Vicente Padulo
// Feb 23,2025
// https://Vicentepadulo.com.ve
