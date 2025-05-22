import { GAMES_PER_PAGE } from "../public/js/config.js";

export const state = {
  currentNotRotatedGame: {
    notRotatedGameId: "",
    notRotatedGameVitals:[], //new code line
    notRotatedGameVitalValues:[], //new code line
    notRotatedGameRoles: [],
    notRotatedGameRoleValues: [],
    notRotatedGameRolesQueryStrings: [],
    notRotatedGameRolesForcast: [],
  },
  currentRotatedGame: {
    rotatedGameId: "",
    rotatedGameVitals:[], //new code line
    rotatedGameVitalValues:[], //new code line
    rotatedGameRoles: [],
    rotatedGameRoleValues: [],
    rotatedGameRolesQueryStrings: [],
    rotatedGameRolesForcast: [],
  },
  //deleted code line currentYTDSeries: "",
  currentGameScope: "", //new code line
  search: {
    query: "",
    results: {
      rotatedGames: [],
      notRotatedGames: [],
    },
    page: 1,
    resultsPerPage: GAMES_PER_PAGE,
  },
};

// state object that holds the current state of the information managed by the functionality
// Vicente Padulo
// Feb 23,2025
// https://Vicentepadulo.com.ve