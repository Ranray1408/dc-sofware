import { clientSlider } from "./components/sliders";
import { primaryMenu } from "./utils/helpers";
import Popup from "./utils/popup-window";

// Styles entry
export { }

// Minimal boilerplate JS
const onLoad = () => {
	const popup = new Popup();

	popup.init();

	primaryMenu();

	clientSlider();

};

window.document.addEventListener('DOMContentLoaded', onLoad);
