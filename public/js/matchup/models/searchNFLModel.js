import { searchParams } from "../public/js/config2.js";
import { buildJsonFileNameToProcessDinamicallyPrefix } from "../public/js/config2.js";
import { pageUrl } from "../public/js/config2.js";
import { buildJsonFileNameToProcessDinamically } from "../public/js/helpers2.js";

class SearchModel {
  async getSearchParams() {
    if (!searchParams.date) {
      searchParams.date = new Date().toJSON().slice(0, 10);
    }

    searchParams.jsonFileName = buildJsonFileNameToProcessDinamically(
      searchParams.date,
      buildJsonFileNameToProcessDinamicallyPrefix,
      pageUrl,
      searchParams.jsonFolder
    );

    return searchParams;
  }
}

export default new SearchModel();

// Model routines for the search
// Vicente Padulo
// Feb 23,2025
// https://Vicentepadulo.com.ve
