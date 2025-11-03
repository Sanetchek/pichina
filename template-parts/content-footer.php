<div class="footer-logo-section container">
    <div class="footer-logo">
        <?php echo do_shortcode('[pichina_footer_logo]'); ?>
    </div>
</div>

<div class="site-info container">
    <!-- Footer Logo Section -->
    <div class="footer-info-section">
        <?php echo do_shortcode('[pichina_footer_subtitle]'); ?>
        <?php
        if (!wp_is_mobile()) {
            echo do_shortcode('[pichina_contact_us_button]');
        }
        ?>
    </div>

    <!-- Footer Navigation & Contact -->
    <div class="footer-nav-contact">
        <div class="footer-nav-item footer-nav">
            <h3><?php esc_html_e('Quick Links', 'pichina'); ?></h3>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'quick-links',
                'menu_id' => 'quick-links',
                'container' => false,
                'menu_class' => 'footer-nav-list',
                'link_before' => '',
                'link_after' => '',
                'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                'walker' => new class extends Walker_Nav_Menu {
                function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
                {
                    $classes = 'footer-nav-item';
                    $output .= sprintf(
                        '<li class="%s"><a href="%s">%s</a>',
                        esc_attr($classes),
                        esc_url($item->url),
                        esc_html($item->title)
                    );
                }
                function end_el(&$output, $item, $depth = 0, $args = array())
                {
                    $output .= "</li>\n";
                }
                }
            ));
            ?>
            <?php do_action('wpml_add_language_selector'); ?>
        </div>

        <div class="footer-nav-item footer-contact">
            <h3><?php esc_html_e('Contact Information', 'pichina'); ?></h3>
            <div class="footer-contact-info">
                <div class="contact-item">
                    <?php echo do_shortcode('[pichina_phone]'); ?>
                </div>
                <div class="contact-item">
                    <?php echo do_shortcode('[pichina_email]'); ?>
                </div>
                <div class="contact-item">
                    <?php echo do_shortcode('[pichina_address]'); ?>
                </div>
            </div>
        </div>

        <div class="footer-nav-item footer-social">
            <h3 class="social-title"><?php esc_html_e('Follow Us', 'pichina'); ?></h3>
            <?php echo do_shortcode('[pichina_social_links]'); ?>
        </div>
    </div>
</div>

<!-- Footer Bottom -->
<div class="footer-bottom">
    <div class="container">
        <?php echo do_shortcode('[pichina_copyright]'); ?>
    </div>
</div>