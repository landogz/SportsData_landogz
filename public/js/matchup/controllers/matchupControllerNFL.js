import searchView from "../views/searchView.js";
import searchModel from "../models/searchNFLModel.js";
import gameModel from "../models/gameNFLModel.js";
import gameView from "../views/gameViewNfl.js";
import { state } from "../models/stateModel.js";
import { GAMES_PER_PAGE } from "../public/js/config2.js";

const controlSearchGames = async function () {
  try {
    state.search.query = await searchModel.getSearchParams();
    console.dir(state.search.query);
    const allGames = await gameModel.searchGames(state.search.query);
    state.search.results.notRotatedGames = allGames[0];
    state.search.results.rotatedGames = allGames[1];
    const notRotated = state.search.results.notRotatedGames;
    const rotated = state.search.results.rotatedGames;
      if ((notRotated && notRotated.length > 0) || (rotated && rotated.length > 0)) {
          await gameView.renderGamesList(notRotated, rotated, "gamesListViewNFL");
        } else {
          document.getElementById("gamesListViewNFL").innerHTML = '<h5 style="text-align: center;">NO MATCHUPS YET!</h5>';
        }
    console.dir(state.search.results.notRotatedGames);
    console.dir(state.search.results.rotatedGames);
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
      //deleted code
      //  /* New code block */
      // gameView.scopeButtonsControlPerGame(
      //   state.currentNotRotatedGame.notRotatedGameId,
      //   state.search.results.notRotatedGames[index][1].tGameType
      // ); 
      // /* End new code block */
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
    //deleted code
    // /* New code block */
    // gameView.scopeButtonsControlPerGame(
    //   state.currentNotRotatedGame.notRotatedGameId,
    //   state.search.results.notRotatedGames[0][1].tGameType
    // );
    // /* End new code block */
  } catch (error) {
    console.error(error);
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

    //deleted code
    // /* New code block */
    // gameView.scopeButtonsControlPerGame(
    //   state.currentNotRotatedGame.notRotatedGameId,
    //   state.search.results.notRotatedGames[0][1].tGameType
    // );
    // /* End new code block */
  } catch (error) {
    console.error(error);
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
