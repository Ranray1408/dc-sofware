import { FormValidator } from "./components/FormValidator";
import { arrowUpBtn, dynamicHight, primaryMenu } from "./utils/helpers";
import Popup from "./utils/popup-window";

// Styles entry
export { }

// Minimal boilerplate JS
const onLoad = () => {
	const popup = new Popup();

	popup.init();

	primaryMenu();


};

window.document.addEventListener('DOMContentLoaded', onLoad);
