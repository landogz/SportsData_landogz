import searchView from "../views/searchView.js";
import searchModel from "../models/searchModel.js";
import gameModel from "../models/gameModel.js";
import gameView from "../views/gameView.js";
import { state } from "../models/stateModel.js";
import { GAMES_PER_PAGE } from "../public/js/config.js";

const controlSearchGames = async function () {
  try {
    state.search.query = await searchModel.getSearchParams();
    const allGames = await gameModel.searchGames(state.search.query);
    state.search.results.notRotatedGames = allGames[0];
    state.search.results.rotatedGames = allGames[1];
    await gameView.renderGamesList(
      state.search.results.notRotatedGames,
      state.search.results.rotatedGames,
      "gamesListView"
    );

    // Sidebar team block renderer
    function renderSidebarFullBlock(rot, su, ats, ou, logo, name, city, spread, pillText) {
      function stripPercent(val) {
        return typeof val === 'string' ? val.replace(/\s*\(\d+%\)/, '') : val;
      }
      return `
        <div class="sidebar-team-main">
          <img class="sidebar-logo-main" src="${logo}" alt="${name}">
          <div class="sidebar-team-main-name">${city}<br>${name}</div>
          <div class="sidebar-main-spread">${spread}</div>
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
              <div class="sidebar-stat-label">SU <span class="sidebar-info">i</span></div>
              <div class="sidebar-stat-value">${stripPercent(su)}</div>
            </div>
            <div class="sidebar-stat-row-block">
              <div class="sidebar-stat-label">ATS <span class="sidebar-info">i</span></div>
              <div class="sidebar-stat-value">${stripPercent(ats)}</div>
            </div>
            <div class="sidebar-stat-row-block">
              <div class="sidebar-stat-label">O/U <span class="sidebar-info">i</span></div>
              <div class="sidebar-stat-value">${stripPercent(ou)}</div>
            </div>
          </div>
        </div>
      `;
    }

    // Render sidebars for the first game
    if (state.search.results.notRotatedGames.length > 0) {
      const firstGame = state.search.results.notRotatedGames[0];
      const firstRotatedGame = state.search.results.rotatedGames[0];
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
        document.getElementById('leftSidebar').innerHTML = renderSidebarFullBlock(
          firstGame[1].iRotationID,
          firstGame[1].tSUYearTally,
          firstGame[1].tATSYearTally,
          firstGame[1].tOUYearTally,
          data.team1_logo,
          nbateamname1,
          data.team1_city,
          firstGame[1].spread || '-3.5',
          'Current Game Roles'
        );
        document.getElementById('rightSidebar').innerHTML = renderSidebarFullBlock(
          firstRotatedGame[1].iRotationID,
          firstRotatedGame[1].tSUYearTally,
          firstRotatedGame[1].tATSYearTally,
          firstRotatedGame[1].tOUYearTally,
          data.team2_logo,
          nbateamname2,
          data.team2_city,
          firstRotatedGame[1].total || '241.5',
          'Todays Schedule'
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
      state.currentYTDSeries = GamesDomInfo[2];

      const forcastInfoArray = gameModel.searchGameForcastInformation(
        state.currentNotRotatedGame,
        state.currentRotatedGame,
        state.currentYTDSeries,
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

      gameView.renderGameForcastInformation(
        state.currentNotRotatedGame.notRotatedGameId,
        state.currentNotRotatedGame.notRotatedGameRoles,
        state.currentNotRotatedGame.notRotatedGameRolesForcast,
        state.currentRotatedGame.rotatedGameId,
        state.currentRotatedGame.rotatedGameRoles,
        state.currentRotatedGame.rotatedGameRolesForcast
      );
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
    state.currentYTDSeries = GamesDomInfo[2];

    const forcastInfoArray = gameModel.searchGameForcastInformation(
      state.currentNotRotatedGame,
      state.currentRotatedGame,
      state.currentYTDSeries,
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

    gameView.renderGameForcastInformation(
      state.currentNotRotatedGame.notRotatedGameId,
      state.currentNotRotatedGame.notRotatedGameRoles,
      state.currentNotRotatedGame.notRotatedGameRolesForcast,
      state.currentRotatedGame.rotatedGameId,
      state.currentRotatedGame.rotatedGameRoles,
      state.currentRotatedGame.rotatedGameRolesForcast
    );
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
    state.currentYTDSeries = GamesDomInfo[2];

    const forcastInfoArray = gameModel.searchGameForcastInformation(
      state.currentNotRotatedGame,
      state.currentRotatedGame,
      state.currentYTDSeries,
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

    gameView.renderGameForcastInformation(
      state.currentNotRotatedGame.notRotatedGameId,
      state.currentNotRotatedGame.notRotatedGameRoles,
      state.currentNotRotatedGame.notRotatedGameRolesForcast,
      state.currentRotatedGame.rotatedGameId,
      state.currentRotatedGame.rotatedGameRoles,
      state.currentRotatedGame.rotatedGameRolesForcast
    );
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
