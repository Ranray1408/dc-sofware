<?php
global $global_options;

$colored_logo = get_field_value($global_options, 'colored_logo');
$company_info = get_field_value($global_options, 'company_info');

$footer_notice = get_field_value($global_options, 'footer_notice');
$footer_socials = get_field_value($global_options, 'footer_socials');

$menu_title = get_field_value($global_options, 'menu_title');

$contacts_title = get_field_value($global_options, 'contacts_title');
$work_schedule = get_field_value($global_options, 'work_schedule');
$email = get_field_value($global_options, 'email');
$phone = get_field_value($global_options, 'phone');
$location = get_field_value($global_options, 'location');

$svg_email = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_100781_2182)">
<path d="M3 7C3 6.46957 3.21071 5.96086 3.58579 5.58579C3.96086 5.21071 4.46957 5 5 5H19C19.5304 5 20.0391 5.21071 20.4142 5.58579C20.7893 5.96086 21 6.46957 21 7V17C21 17.5304 20.7893 18.0391 20.4142 18.4142C20.0391 18.7893 19.5304 19 19 19H5C4.46957 19 3.96086 18.7893 3.58579 18.4142C3.21071 18.0391 3 17.5304 3 17V7Z" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M3 7L12 13L21 7" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_100781_2182">
<rect width="24" height="24" fill="white"/>
</clipPath>
</defs>
</svg>';

$svg_phone = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_100781_2192)">
<path d="M5 4H9L11 9L8.5 10.5C9.57096 12.6715 11.3285 14.429 13.5 15.5L15 13L20 15V19C20 19.5304 19.7893 20.0391 19.4142 20.4142C19.0391 20.7893 18.5304 21 18 21C14.0993 20.763 10.4202 19.1065 7.65683 16.3432C4.8935 13.5798 3.23705 9.90074 3 6C3 5.46957 3.21071 4.96086 3.58579 4.58579C3.96086 4.21071 4.46957 4 5 4Z" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_100781_2192">
<rect width="24" height="24" fill="white"/>
</clipPath>
</defs>
</svg>';

$svg_location = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_100781_2201)">
<path d="M9 11C9 11.7956 9.31607 12.5587 9.87868 13.1213C10.4413 13.6839 11.2044 14 12 14C12.7956 14 13.5587 13.6839 14.1213 13.1213C14.6839 12.5587 15 11.7956 15 11C15 10.2044 14.6839 9.44129 14.1213 8.87868C13.5587 8.31607 12.7956 8 12 8C11.2044 8 10.4413 8.31607 9.87868 8.87868C9.31607 9.44129 9 10.2044 9 11Z" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.657 16.6567L13.414 20.8997C13.039 21.2743 12.5306 21.4848 12.0005 21.4848C11.4704 21.4848 10.962 21.2743 10.587 20.8997L6.343 16.6567C5.22422 15.5379 4.46234 14.1124 4.15369 12.5606C3.84504 11.0087 4.00349 9.40022 4.60901 7.93844C5.21452 6.47665 6.2399 5.22725 7.55548 4.34821C8.87107 3.46918 10.4178 3 12 3C13.5822 3 15.1289 3.46918 16.4445 4.34821C17.7601 5.22725 18.7855 6.47665 19.391 7.93844C19.9965 9.40022 20.155 11.0087 19.8463 12.5606C19.5377 14.1124 18.7758 15.5379 17.657 16.6567Z" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_100781_2201">
<rect width="24" height="24" fill="white"/>
</clipPath>
</defs>
</svg>';

$svg_schedule = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_100781_3764)">
<path d="M3 12C3 13.1819 3.23279 14.3522 3.68508 15.4442C4.13738 16.5361 4.80031 17.5282 5.63604 18.364C6.47177 19.1997 7.46392 19.8626 8.55585 20.3149C9.64778 20.7672 10.8181 21 12 21C13.1819 21 14.3522 20.7672 15.4442 20.3149C16.5361 19.8626 17.5282 19.1997 18.364 18.364C19.1997 17.5282 19.8626 16.5361 20.3149 15.4442C20.7672 14.3522 21 13.1819 21 12C21 9.61305 20.0518 7.32387 18.364 5.63604C16.6761 3.94821 14.3869 3 12 3C9.61305 3 7.32387 3.94821 5.63604 5.63604C3.94821 7.32387 3 9.61305 3 12Z" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12 7V12L15 15" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_100781_3764">
<rect width="24" height="24" fill="white"/>
</clipPath>
</defs>
</svg>';
?>

<footer class="footer">
	<div class="container">
		<div class="footer__inner-top">
			<div class="footer__logo-block">
				<?php
				if (!empty($colored_logo)) {
					echo '<figure class="footer__logo">
								<img src="' . $colored_logo . '" alt="footer logo">
						</figure>';
				}
				if (!empty($company_info)) {
					echo '<p class="footer__company-info">' . $company_info . '</p>';
				}
				?>
			</div>

			<div class="footer__notice-block">
				<?php
				if (!empty($footer_notice)) {
					echo '<p class="footer__notice-text">' . $footer_notice . '</p>';
				}
				if (!empty($footer_socials)) {
					echo '<div class="footer__socials-wrapper">';

					foreach ($footer_socials as $item) {
						echo '<a href="' . $item['url'] . '" target="_blank" class="footer__socials-item">
								<img src="' . $item['icon'] . '" alt="icon">
							</a>';
					}

					echo '</div>';
				}
				?>
			</div>

			<div class="footer__menu-wrapper">
				<?php
				if (!empty($menu_title)) {
					echo '<p class="footer__menu-title">' . $menu_title . '</p>';
				}

				wp_nav_menu([
					'menu' => 'Footer Menu ' . pll_current_language(),
					'echo' => true,
					'container' => false,
					'menu_class' => 'footer__menu',
				]);
				?>
			</div>

			<div class="footer__contacts">
				<?php
				if (!empty($contacts_title)) {
					echo '<p class="footer__contacts-title">' . $contacts_title . '</p>';
				}
				if (!empty($work_schedule)) {
					echo '<p class="footer__work-schedule">
							' . $svg_schedule . '
							' . $work_schedule . '
							</p>';
				}
				if (!empty($email)) {
					echo '<a href="emailto:' . $email . '" class="footer__contacts-email">
								' . $svg_email . '
								' . $email . '
							</a>';
				}

				$phone_title = get_field_value($phone, 'url');
				$phone_url = get_field_value($phone, 'title');
				if (!empty($phone_title) && !empty($phone_url)) {

					echo '<a href="' . $phone_title . '" class="footer__contacts-phone">
								' . $svg_phone . '
								' . $phone_url . '
							</a>';
				}

				if (!empty($location)) {
					echo '<p class="footer__contacts-location">
								' . $svg_location . '
								' . $location . '
							</p>';
				}
				?>
			</div>
		</div>
		<div class="footer__inner-bottom">
			<div class="footer__developers">
				<p>Разработка сайтов в Казахстане</p>
				<img src="<?php echo get_template_directory_uri() . '/assets/public/img/developers.svg' ?>" alt="developers">
			</div>

			<?php
			wp_nav_menu([
				'menu' => 'Footer bottom menu ' . pll_current_language(),
				'echo' => true,
				'container' => false,
				'menu_class' => 'footer__bottom-menu',
			]);
			?>
		</div>
	</div>
</footer>
