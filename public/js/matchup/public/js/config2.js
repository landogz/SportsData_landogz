export const GAMES_PER_PAGE = 10;
export const searchParams = {
  jsonFolder: "/jsonFiles/NFL/",  // Ensure Laravel serves from public/jsonFilesm
  jsonFileName: "",
  games: "all",
  date: "",
};

// Use Laravel's environment URL dynamically (Change this manually if needed)
//test
// export const pageUrl = 'http://test.sportsdataodds.com' + "/";
// export const pageUrl = 'http://127.0.0.1:8000/' + "/";
export const pageUrl = 'https://sportsdata.com' + "/"; 
//use sportdata url
// https://sportsdata.com/
// https://sportsdata.com/sss
export const buildJsonFileNameToProcessDinamicallyPrefix = "NFL_GAMES_MRTs_";

export const equivalentVsRoleTable = [
  { Role: "HOME", vsRole: "vs HOME" },
  { Role: "AWAY", vsRole: "vs AWAY" },
  { Role: "FAVORITE", vsRole: "vs FAVORITE" },
  { Role: "DOG", vsRole: "vs DOG" },
  { Role: "OFF_ROAD", vsRole: "vs OFF_ROAD" },
  { Role: "OFF_HOME", vsRole: "vs OFF_HOME" },
  { Role: "OFF_FAVORITE", vsRole: "vs OFF_FAVORITE" },
  { Role: "OFF_DOG", vsRole: "vs OFF_DOG" },
];
export const highRangePercentageColor = "rgb(0, 29, 95)"; //Logo dark blue
export const mediumRangePercentageColor = "rgb(0, 0, 0)"; //Black
export const lowRangePercentageColor = "rgb(253, 103, 0)"; //Logo orange
