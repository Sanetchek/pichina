<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pichina
 */
?>
	</main>

	<footer id="colophon" class="site-footer">
		<?php get_template_part('template-parts/content-footer'); ?>
	</footer><!-- #colophon -->

	<!-- Contact Popup -->
	<div id="contact-popup" class="contact-popup" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="contact-popup-title">
		<div class="contact-popup__overlay" tabindex="-1"></div>
		<div class="contact-popup__panel" role="document">
			<button type="button" class="contact-popup__close" aria-label="<?php esc_attr_e('Close', 'pichina'); ?>">
				<svg class="icon-close" width="24" height="24" role="img" aria-label=""><use href="<?php echo esc_url(sprite('close')); ?>"></use></svg>
			</button>
			<div class="contact-popup__inner">
				<div class="contact-popup__left">
					<?php
						$popup_title = pichina_get_option_translated('popup_title', __('Contact Information', 'pichina'));
						$popup_subtitle = pichina_get_option_translated('popup_subtitle', __('Say something to start a live chat!', 'pichina'));
					 ?>
					<h3 id="contact-popup-title" class="contact-popup__title"><?php echo esc_html($popup_title); ?></h3>
					<p class="contact-popup__subtitle"><?php echo esc_html($popup_subtitle); ?></p>
					<div class="contact-popup__list">
						<div class="contact-popup__item">
							<svg class="icon-phone" width="24" height="24" role="img" aria-label=""><use href="<?php echo esc_url(sprite('phone')); ?>"></use></svg>
							<?php echo do_shortcode('[pichina_phone]'); ?>
						</div>
						<div class="contact-popup__item">
							<svg class="icon-email" width="24" height="24" role="img" aria-label=""><use href="<?php echo esc_url(sprite('email')); ?>"></use></svg>
							<?php echo do_shortcode('[pichina_email]'); ?>
						</div>
						<div class="contact-popup__item">
							<svg class="icon-location" width="24" height="24" role="img" aria-label=""><use href="<?php echo esc_url(sprite('location')); ?>"></use></svg>
							<?php echo do_shortcode('[pichina_address]'); ?>
						</div>
					</div>
					<div class="contact-popup__socials"><?php echo do_shortcode('[pichina_social_links]'); ?></div>
				</div>
				<div class="contact-popup__right">
					<?php
						$cf7_shortcode = pichina_get_option_translated('contact_form_shortcode', '');

						echo do_shortcode(!empty($cf7_shortcode) ? $cf7_shortcode : '[contact-form-7 id="0" title="Contact"]');
					?>
				</div>
			</div>
		</div>
	</div>

	<!-- Floating WhatsApp Button -->
	<?php
	$whatsapp_number = pichina_get_option_translated('whatsapp_number', '+8613312882421');
	// Remove any non-numeric characters except + for the URL
	$whatsapp_number_clean = preg_replace('/[^0-9+]/', '', $whatsapp_number);
	$whatsapp_message = urlencode(__('Hello! I would like to get information about your services', 'pichina'));
	?>
	<div class="floating-whatsapp">
		<a href="https://wa.me/<?php echo esc_attr($whatsapp_number_clean); ?>?text=<?php echo esc_attr($whatsapp_message); ?>"
			   target="_blank"
			   rel="noopener noreferrer"
			   aria-label="<?php esc_attr_e('Contact via WhatsApp', 'pichina'); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
					<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
				</svg>
			</a>
	</div>

<?php wp_footer(); ?>

</body>
</html>
