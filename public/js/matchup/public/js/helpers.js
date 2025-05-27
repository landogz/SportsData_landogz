import { highRangePercentageColor } from "../js/config.js";
import { mediumRangePercentageColor } from "../js/config.js";
import { lowRangePercentageColor } from "../js/config.js";
export async function buildJsonFileNameToProcessDinamically(dateStr, Prefix) {
  try {
    const tryDate = async (date) => {
      const formatted = date.toISOString().split('T')[0].replaceAll("-", "");
      const fileName = Prefix + formatted + ".json";
      try {
        const response = await fetch(fileName, { method: "HEAD" }); // check if file exists
        if (response.ok) {
          return fileName;
        }
      } catch (e) {
        // File not found or network error
      }
      return null;
    };

    let date = new Date(dateStr);
    let fileName = await tryDate(date);

    if (!fileName) {
      // Try 1 day back
      date.setDate(date.getDate() - 1);
      fileName = await tryDate(date);
    }

    return fileName;
  } catch (error) {
    console.error("Error in buildJsonFileNameToProcessDinamically:", error);
    return null;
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
