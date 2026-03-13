<?php
global $global_options;

$logo = get_field_value($global_options, 'logo');
$phone = get_field_value($global_options, 'phone');
$whatsapp = get_field_value($global_options, 'whatsapp');
$contact_us = get_field_value($global_options, 'contact_us');
$login_btn = get_field_value($global_options, 'login_btn');

$phone_svg = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_100682_1110)">
<path d="M5 4H9L11 9L8.5 10.5C9.57096 12.6715 11.3285 14.429 13.5 15.5L15 13L20 15V19C20 19.5304 19.7893 20.0391 19.4142 20.4142C19.0391 20.7893 18.5304 21 18 21C14.0993 20.763 10.4202 19.1065 7.65683 16.3432C4.8935 13.5798 3.23705 9.90074 3 6C3 5.46957 3.21071 4.96086 3.58579 4.58579C3.96086 4.21071 4.46957 4 5 4Z" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_100682_1110">
<rect width="24" height="24" fill="white"/>
</clipPath>
</defs>
</svg>';
$whatsapp_svg = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M12 24C18.6274 24 24 18.6274 24 12C24 5.37258 18.6274 0 12 0C5.37258 0 0 5.37258 0 12C0 18.6274 5.37258 24 12 24Z" fill="#25D366"/>
<path d="M12.3945 4.39999C14.3034 4.40082 16.0952 5.14399 17.4424 6.49277C18.7895 7.84143 19.531 9.63411 19.5303 11.5406C19.5287 15.474 16.3287 18.6748 12.3945 18.6764H12.3916C11.1974 18.6759 10.0236 18.3767 8.98145 17.8082L5.19922 18.8004L6.21191 15.1021C5.58749 14.02 5.25825 12.7924 5.25879 11.5348C5.26055 7.6007 8.46166 4.40008 12.3945 4.39999ZM12.3975 5.60507C9.12605 5.60507 6.46516 8.26575 6.46387 11.5357C6.46345 12.6563 6.77651 13.7478 7.37012 14.692L7.51172 14.9166L6.91211 17.1051L9.15723 16.5162L9.37402 16.6441C10.2846 17.1845 11.3284 17.4709 12.3926 17.4713H12.3945C15.6633 17.4713 18.3237 14.8107 18.3252 11.5406C18.3258 9.95588 17.7096 8.46538 16.5898 7.34433C15.4702 6.22349 13.9814 5.60572 12.3975 5.60507ZM10.21 8.24667C10.3194 8.25217 10.4666 8.20467 10.6113 8.55234C10.7599 8.90939 11.1166 9.78731 11.1611 9.87656C11.2056 9.96565 11.2349 10.0693 11.1758 10.1881C11.1164 10.3069 11.0871 10.382 10.998 10.4859C10.9089 10.59 10.8107 10.7185 10.7305 10.7984C10.6412 10.8873 10.5485 10.9833 10.6523 11.1617C10.7563 11.3402 11.1137 11.9243 11.6436 12.3971C12.3246 13.0045 12.8998 13.1926 13.0781 13.2818C13.2561 13.3709 13.36 13.3566 13.4639 13.2379C13.5678 13.1189 13.9094 12.7172 14.0283 12.5387C14.1472 12.3602 14.2663 12.3894 14.4297 12.4488C14.593 12.5083 15.468 12.9391 15.6475 13.0289C15.8258 13.1182 15.9447 13.1635 15.9893 13.2379C16.0338 13.3124 16.0342 13.6692 15.8857 14.0855C15.7371 14.5018 15.0253 14.8818 14.6826 14.9332C14.3756 14.9791 13.9865 14.9985 13.5596 14.8629C13.3006 14.7807 12.9683 14.6706 12.543 14.4869C10.7544 13.7146 9.58621 11.9136 9.49707 11.7945C9.4076 11.6751 8.76875 10.8279 8.76855 9.95078C8.76855 9.074 9.22878 8.64225 9.39258 8.46347C9.55588 8.28511 9.74929 8.23991 9.86816 8.23984C9.98695 8.23984 10.1061 8.24146 10.21 8.24667Z" fill="#FDFDFD"/>
</svg>';

$login_svg = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_100682_1128)">
<path d="M8 7C8 8.06087 8.42143 9.07828 9.17157 9.82843C9.92172 10.5786 10.9391 11 12 11C13.0609 11 14.0783 10.5786 14.8284 9.82843C15.5786 9.07828 16 8.06087 16 7C16 5.93913 15.5786 4.92172 14.8284 4.17157C14.0783 3.42143 13.0609 3 12 3C10.9391 3 9.92172 3.42143 9.17157 4.17157C8.42143 4.92172 8 5.93913 8 7Z" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6 21V19C6 17.9391 6.42143 16.9217 7.17157 16.1716C7.92172 15.4214 8.93913 15 10 15H14C15.0609 15 16.0783 15.4214 16.8284 16.1716C17.5786 16.9217 18 17.9391 18 19V21" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_100682_1128">
<rect width="24" height="24" fill="white"/>
</clipPath>
</defs>
</svg>';

$close_svg = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_100682_3017)">
<path d="M18 6L6 18" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6 6L18 18" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_100682_3017">
<rect width="24" height="24" fill="white"/>
</clipPath>
</defs>
</svg>';
?>
<div class="glow-container">
	<?php echo get_template_part('src/template-parts/glow-sphere', null, ['glow_number' => 'glow-1']); ?>
</div>
<header class="header js-header js-toggle-menu-elem">
	<div class="container">
		<div class="header__inner js-container">
			<?php
			if (!empty($logo)) {
				echo '<a href="' . get_site_url() . '" class="header__logo">
						<img src="' . $logo . '" alt="logo">
					</a>';
			}
			?>

			<?php
			echo '<nav class="header__menu-container">';

			echo '<button class="header__close-btn dark-btn-hover js-toggle-menu-btn">'.$close_svg.'</button>';

			echo '<div class="header__contacts-block">';

			if (!empty($logo)) {
				echo '<a href="' . get_site_url() . '" class="header__logo">
						<img src="' . $logo . '" alt="logo">
					</a>';
			}

			echo '<div class="header__buttons-wrapper">';

			echo get_template_part('src/template-parts/lang-select');

			if (!empty($phone)) {
				$phone_title = get_field_value($phone, 'title');
				$phone_url = get_field_value($phone, 'url');
				echo '<a href="' . $phone_url . '" class="header__phone dark-btn-hover ' . get_popup_class($phone_url) . '">
							' . $phone_svg . '
						</a>';
			}

			if (!empty($whatsapp)) {
				$whatsapp_title = get_field_value($whatsapp, 'title');
				$whatsapp_url = get_field_value($whatsapp, 'url');
				echo '<a href="' . $whatsapp_url . '" class="header__whatsapp dark-btn-hover ' . get_popup_class($whatsapp_url) . '">
								' . $whatsapp_svg . '
							</a>';
			}

			echo '</div>';

			echo '</div>';

			wp_nav_menu([
				'menu' => 'Primary Menu ' . pll_current_language(),
				'echo' => true,
				'container' => false,
				'menu_class' => 'header__menu js-mobile-container',
			]);

			echo '</nav>';
			?>

			<div class="header__buttons-wrapper">
				<?php
				echo get_template_part('src/template-parts/lang-select');

				if (!empty($phone)) {
					$phone_title = get_field_value($phone, 'title');
					$phone_url = get_field_value($phone, 'url');
					echo '<a href="' . $phone_url . '" class="header__phone dark-btn-hover ' . get_popup_class($phone_url) . '">
							' . $phone_svg . '
						</a>';
				}

				if (!empty($whatsapp)) {
					$whatsapp_title = get_field_value($whatsapp, 'title');
					$whatsapp_url = get_field_value($whatsapp, 'url');
					echo '<a href="' . $whatsapp_url . '" class="header__whatsapp dark-btn-hover ' . get_popup_class($whatsapp_url) . '">
								' . $whatsapp_svg . '
							</a>';
				}
				if (!empty($contact_us)) {
					$contact_us_title = get_field_value($contact_us, 'title');
					$contact_us_url = get_field_value($contact_us, 'url');
					echo '<a href="' . $contact_us_url . '" class="header__contact-us primary-btn ' . get_popup_class($contact_us_url) . '">' . $contact_us_title . '</a>';
				}
				if (!empty($login_btn)) {
					$login_btn_title = get_field_value($login_btn, 'title');
					$login_btn_url = get_field_value($login_btn, 'url');
					echo '<a href="" class="header__login-btn dark-btn-hover ' . get_popup_class($login_btn_url) . '">
							' . $login_svg . '
							<span>' . $login_btn_title . '</span>
						</a>';
				}
				?>

				<button class="header__burger dark-btn-hover js-toggle-menu-btn">
					<svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M1 1H17M1 7H17M1 13H17" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M1 1H17M1 7H17M1 13H17" stroke="black" stroke-opacity="0.2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</button>
			</div>
		</div>
	</div>
</header>
