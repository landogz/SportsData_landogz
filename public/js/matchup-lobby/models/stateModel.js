import { GAMES_PER_PAGE } from "../public/js/config.js";

export const state = {
  currentNotRotatedGame: {
    notRotatedGameId: "",
    notRotatedGameRoles: [],
    notRotatedGameRoleValues: [],
    notRotatedGameRolesQueryStrings: [],
    notRotatedGameRolesForcast: [],
  },
  currentRotatedGame: {
    rotatedGameId: "",
    rotatedGameRoles: [],
    rotatedGameRoleValues: [],
    rotatedGameRolesQueryStrings: [],
    rotatedGameRolesForcast: [],
  },
  currentYTDSeries: "",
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
