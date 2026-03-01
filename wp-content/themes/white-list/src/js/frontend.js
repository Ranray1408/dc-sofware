import { FormValidator } from "./components/FormValidator";
import { blocksSlider, clientSlider, demosSlider, fadeSlider, newsSlider, newsSliderv2, rewardsSlider } from "./components/sliders";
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
	demosSlider();
	blocksSlider();
	fadeSlider();
	rewardsSlider();
};

window.document.addEventListener('DOMContentLoaded', onLoad);
