export function buildJsonFileNameToProcessDinamically(date, Prefix) {
  try {
    let fileName = Prefix + date.replaceAll("-", "") + ".json";
    return fileName;
  } catch (error) {
    console.error(error);
    /*gameView.renderError(error);*/
  }
}
