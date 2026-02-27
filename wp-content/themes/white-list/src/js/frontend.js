import { FormValidator } from "./components/FormValidator";
import { clientSlider, newsSlider, newsSliderv2 } from "./components/sliders";
import { primaryMenu } from "./utils/helpers";
import Popup from "./utils/popup-window";

// Styles entry
export { }

// Minimal boilerplate JS
const onLoad = () => {
	const popup = new Popup();

	popup.init();

	primaryMenu();

	new FormValidator('.wpcf7');

	clientSlider();
	newsSlider();
	newsSliderv2();
};

window.document.addEventListener('DOMContentLoaded', onLoad);
