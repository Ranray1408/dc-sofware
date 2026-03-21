<?php

global $global_options;

$popup_form = get_field_value($global_options, 'popup_form');

ob_start();
?>
<div class="popup-form">
	<?php
	if (!empty($popup_form)) {
		echo do_shortcode($popup_form);
	}
	?>
</div>

<?php
$html = ob_get_clean();

echo do_shortcode('[popup_box box_id="popup-form"]' . $html . '[/popup_box]');
