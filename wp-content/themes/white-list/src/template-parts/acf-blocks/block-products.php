<?php



$fields = get_fields();

$title = get_field_value($fields, 'title');
$safetica = get_field_value($fields, 'safetica');
$proget = get_field_value($fields, 'proget');

?>
<section class="block-products" id="block-products">
	<?php echo get_template_part('src/template-parts/glow-sphere', null, ['glow_number' => 'glow-4']); ?>
	<div class="container">
		<div class="block-products__inner">
			<?php
			if (!empty($title)) {
				echo '<h2 class="block-products__title">' . $title . '</h2>';
			}
			?>

			<div class="block-products__products-wrapper">
				<div class="block-products__block safetica">
					<?php
					if (!empty($safetica['product_text'])) {
						echo '<img class="block-products__product-text" src="' . $safetica['product_text'] . '" alt="product text">';
					}

					if (!empty($safetica['menu'])) {
						echo '<div class="block-products__product-menu">';

						foreach ($safetica['menu'] as $item) {
							echo '<a class="block-products__product-menu-item"
							href="' . $item['link']['url'] . '">
							' . $item['link']['title'] . '
							</a>';
						}

						echo '</div>';
					}

					?>
				</div>
				<div class="block-products__block proget">
					<?php
					if (!empty($proget['product_text'])) {
						echo '<img class="block-products__product-text '.get_popup_class($item['link']['url']).'" src="' . $proget['product_text'] . '" alt="product text">';
					}


					if (!empty($proget['menu'])) {
						echo '<div class="block-products__product-menu">';

						foreach ($proget['menu'] as $item) {
							echo '<a class="block-products__product-menu-item '.get_popup_class($item['link']['url']).'"
							href="' . $item['link']['url'] . '">
							' . $item['link']['title'] . '
							</a>';
						}

						echo '</div>';
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>

<style>
	.safetica {
		background-image: url(<?php echo  $safetica['product_bg']; ?>);
	}
	@media screen and (max-width: 991px) {
		.safetica {
			background-image: url(<?php echo  $safetica['product_mobile_bg']; ?>);
		}
	}
	.proget {
		background-image: url(<?php echo  $proget['product_bg']; ?>);
	}
	@media screen and (max-width: 991px) {
		.proget {
			background-image: url(<?php echo  $proget['product_mobile_bg']; ?>);
		}
	}
</style>
