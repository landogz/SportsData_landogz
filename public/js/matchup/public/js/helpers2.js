import { highRangePercentageColor } from "../js/config2.js";
import { mediumRangePercentageColor } from "../js/config2.js";
import { lowRangePercentageColor } from "../js/config2.js";
export function buildJsonFileNameToProcessDinamically(date, Prefix) {
  try {
    // live
    let fileName = Prefix + date.replaceAll("-", "") + ".json";
    //for testing
    //  let fileName = Prefix + "updated" + ".json";
    return fileName;
  } catch (error) {
    console.error(error);
    /*gameView.renderError(error);*/ //dfds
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
