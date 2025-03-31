export function buildJsonFileNameToProcessDinamically(date, Prefix) {
  try {
    // let fileName = Prefix + date.replaceAll("-", "") + ".json";
     let fileName = Prefix + "updated" + ".json";
    return fileName;
  } catch (error) {
    console.error(error);
    /*gameView.renderError(error);*/
  }
}
