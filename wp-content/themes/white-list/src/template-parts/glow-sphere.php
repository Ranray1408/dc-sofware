<?php
$glow_map = [
	'glow-2' => '<svg class="glow-2" width="1146" height="1372" viewBox="0 0 1146 1372" fill="none" xmlns="http://www.w3.org/2000/svg">
		<g opacity="0.5" filter="url(#filter0_f_100335_30803)">
		<ellipse cx="710.735" cy="685.933" rx="376.765" ry="351.89" transform="rotate(2.18494 710.735 685.933)" fill="#A354A1"/>
		</g>
		<defs>
		<filter id="filter0_f_100335_30803" x="0" y="0" width="1421.47" height="1371.87" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
		<feFlood flood-opacity="0" result="BackgroundImageFix"/>
		<feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
		<feGaussianBlur stdDeviation="167" result="effect1_foregroundBlur_100335_30803"/>
		</filter>
		</defs>
	</svg>',
	'glow-3' => '<svg class="glow-3" width="1920" height="1416" viewBox="0 0 1920 1416" fill="none" xmlns="http://www.w3.org/2000/svg">
					<g opacity="0.35" filter="url(#filter0_f_100335_4410)">
					<ellipse cx="967.339" cy="707.99" rx="833.728" ry="372.886" transform="rotate(2.18494 967.339 707.99)" fill="#6B74C7"/>
					</g>
					<defs>
					<filter id="filter0_f_100335_4410" x="-199.906" y="0" width="2334.49" height="1415.98" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
					<feFlood flood-opacity="0" result="BackgroundImageFix"/>
					<feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
					<feGaussianBlur stdDeviation="167" result="effect1_foregroundBlur_100335_4410"/>
					</filter>
					</defs>
				</svg>'
];

$glow_number = isset($args['glow_number']) ? $args['glow_number'] : '';

switch ($glow_number) {

    case 'glow-2':
        echo $glow_map[$glow_number];
		break;
    case 'glow-3':
        echo $glow_map[$glow_number];
		break;
    default:
        echo '';
}

?>
