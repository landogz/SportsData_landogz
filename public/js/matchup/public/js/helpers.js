import { highRangePercentageColor } from "../js/config.js";
import { mediumRangePercentageColor } from "../js/config.js";
import { lowRangePercentageColor } from "../js/config.js";
export function buildJsonFileNameToProcessDinamically(date, Prefix) {
  try {
    const fs = require('fs');
const path = require('path');

let date = new Date();
let formattedDate = date.toISOString().split('T')[0]; // e.g., "2025-05-27"
let fileName = Prefix + formattedDate.replaceAll("-", "") + ".json";
let filePath = path.join(__dirname, fileName);

// Check if today's file exists
if (!fs.existsSync(filePath)) {
    // If not, look 1 day back
    date.setDate(date.getDate() - 1);
    formattedDate = date.toISOString().split('T')[0];
    fileName = Prefix + formattedDate.replaceAll("-", "") + ".json";
    filePath = path.join(__dirname, fileName);
}
    // let fileName = Prefix + date.replaceAll("-", "") + ".json";
    //  let fileName = Prefix + "updateds" + ".json";
    return fileName;
  } catch (error) {
    console.error(error);
    /*gameView.renderError(error);*/
  }
}
export function percentageColor(percentage) {
  try {
    let percentageColor = "black";
    if (percentage >= 0 && percentage <= 30 && lowRangePercentageColor != "") {
      percentageColor = lowRangePercentageColor;
    } else if (
      percentage >= 31 &&
      percentage <= 69 &&
      mediumRangePercentageColor != ""
    ) {
      percentageColor = mediumRangePercentageColor;
    } else if (
      percentage >= 70 &&
      percentage <= 100 &&
      highRangePercentageColor != ""
    ) {
      percentageColor = highRangePercentageColor;
    }
    return percentageColor;
  } catch (error) {
    console.error(error);
  }
}
