<?php

// Social Links Shortcode
add_shortcode('pichina_social_links', 'pichina_social_links_shortcode');
function pichina_social_links_shortcode($atts) {
    $options = pichina_get_social_links();
    $output = '<ul class="pichina-social-links social-icons">';

    foreach ($options as $option) {
        if (empty($option['url'])) {
            continue;
        }

        $output .= '<a href="' . esc_url($option['url']) . '" target="_blank" rel="noopener noreferrer" class="social-icon ' . esc_attr($option['icon']) . '">';
        $output .= '<svg width="24" height="24" class="social-icon-' . esc_attr($option['icon']) . '" viewBox="0 0 24 24"><use href="' . sprite(esc_attr($option['icon'])) . '"></use></svg>';
        $output .= '<span class="sr-only">' . esc_html($option['label']) . '</span>';
        $output .= '</a>';
    }

    $output .= '</ul>';

    return $output;
}

// Header Logo Shortcode
add_shortcode('pichina_header_logo', 'pichina_header_logo_shortcode');
function pichina_header_logo_shortcode($atts) {
    $options = get_option('pichina_general_options');
    $logo_id = isset($options['header_logo']) ? $options['header_logo'] : '';
    $logo_id = pichina_get_attachment_id_translated($logo_id);

    if (empty($logo_id)) {
        return '';
    }

    $logo_alt = get_post_meta($logo_id, '_wp_attachment_image_alt', true);

        if (empty($logo_alt)) {
        $logo_alt = get_bloginfo('name') . ' ' . __('Logo', 'pichina');
    }

    return liteimage($logo_id, [
        'thumb' => [0, 94],
        'args' => ['class' => 'header-logo', 'alt' => $logo_alt]
    ]);
}

// Footer Logo Shortcode
add_shortcode('pichina_footer_logo', 'pichina_footer_logo_shortcode');
function pichina_footer_logo_shortcode($atts) {
    $options = get_option('pichina_general_options');
    $logo_id = isset($options['footer_logo']) ? $options['footer_logo'] : '';
    $logo_id = pichina_get_attachment_id_translated($logo_id);

    if (empty($logo_id)) {
        return '';
    }

    $logo_alt = get_post_meta($logo_id, '_wp_attachment_image_alt', true);

        if (empty($logo_alt)) {
        $logo_alt = get_bloginfo('name') . ' ' . __('Logo', 'pichina');
    }

    return liteimage($logo_id, [
        'thumb' => [0, 74],
        'args' => ['class' => 'footer-logo', 'alt' => $logo_alt]
    ]);
}

// For Partners Button Shortcode
add_shortcode('pichina_for_partners_button', 'pichina_for_partners_button_shortcode');
function pichina_for_partners_button_shortcode($atts) {
    // get attributes class to make it dynamic with default value
    $class = isset($atts['class']) ? $atts['class'] : 'button-main';

    $text = pichina_get_option_translated('for_partners_text', __('For Partners', 'pichina'));
    $link = pichina_get_option_translated('for_partners_link', '#');

    if (empty($link) || $link === '#') {
        return '<span class="for-partners-button disabled">' . esc_html($text) . '</span>';
    }

    // Handle short links (starting with /)
    if (strpos($link, '/') === 0) {
        $link = home_url($link);
    }

    return '<a href="' . esc_url($link) . '" class="button ' . esc_attr($class) . ' for-partners-btn">' . esc_html($text) . '<svg class="arrow-icon" width="24" height="14" role="img" aria-label=""><use href="'. esc_url(sprite(get_arrow_icon())) .'"></use></svg></a>';
}

// Contact Us Button Shortcode
add_shortcode('pichina_contact_us_button', 'pichina_contact_us_button_shortcode');
function pichina_contact_us_button_shortcode($atts) {
    $text = pichina_get_option_translated('contact_us_text', __('Contact Us', 'pichina'));
    $link = pichina_get_option_translated('contact_us_link', '#');

    if (empty($link) || $link === '#') {
        return '<span class="button button-secondary contact-us-button disabled">' . esc_html($text) . '<svg class="arrow-icon" width="24" height="14" role="img" aria-label=""><use href="' . esc_url(sprite(get_arrow_icon())) . '"></use></svg></span>';
    }

    // Handle short links (starting with /)
    if (strpos($link, '/') === 0) {
        $link = home_url($link);
    }

    return '<a href="' . esc_url($link) . '" class="button button-secondary footer-contact-btn show-contact-information">' . esc_html($text) . '<svg class="arrow-icon" width="24" height="14" role="img" aria-label=""><use href="' . esc_url(sprite(get_arrow_icon())) . '"></use></svg></a>';
}

// Copyright Text Shortcode
add_shortcode('pichina_copyright', 'pichina_copyright_shortcode');
function pichina_copyright_shortcode($atts) {
    $copyright = pichina_get_option_translated('copyright_text', sprintf(__('© %s Pichina Limited. All rights reserved.', 'pichina'), date('Y')));

    return '<p class="copyright-text">' . esc_html($copyright) . '</p>';
}

// Footer Subtitle Shortcode
add_shortcode('pichina_footer_subtitle', 'pichina_footer_subtitle_shortcode');
function pichina_footer_subtitle_shortcode($atts) {
    $subtitle = pichina_get_option_translated('footer_subtitle', '');

    if (empty($subtitle)) {
        return '';
    }

    if (wp_is_mobile()) {
        return '<p class="footer-tagline mobile-footer-tagline">' . esc_html($subtitle) . do_shortcode('[pichina_contact_us_button]') . '</p>';
    }

    return '<p class="footer-tagline">' . esc_html($subtitle) . '</p>';
}

// Phone Number Shortcode
add_shortcode('pichina_phone', 'pichina_phone_shortcode');
function pichina_phone_shortcode($atts) {
    $phone = pichina_get_option_translated('phone_number', '');

    if (empty($phone)) {
        return '';
    }

    return '<span class="phone-number">' . esc_html($phone) . '</span>';
}

// Email Address Shortcode
add_shortcode('pichina_email', 'pichina_email_shortcode');
function pichina_email_shortcode($atts) {
    $email = pichina_get_option_translated('email_address', '');

    if (empty($email)) {
        return '';
    }

    return '<a href="mailto:' . esc_attr($email) . '" class="email-address">' . esc_html($email) . '</a>';
}

// Physical Address Shortcode
add_shortcode('pichina_address', 'pichina_address_shortcode');
function pichina_address_shortcode($atts) {
    $address = pichina_get_option_translated('physical_address', '');

    if (empty($address)) {
        return '';
    }

    return '<address class="physical-address">' . nl2br(esc_html($address)) . '</address>';
}

// Helper function to get social links as array (for use in templates)
function pichina_get_social_links() {
    $options = get_option('pichina_general_options');
    $social_links = array();

    $facebook_url = pichina_get_option_translated('facebook_url', isset($options['facebook_url']) ? $options['facebook_url'] : '');
    if (!empty($facebook_url)) {
        $social_links['facebook'] = array(
            'url' => $facebook_url,
            'icon' => 'facebook',
            'label' => __('Facebook', 'pichina')
        );
    }

    $instagram_url = pichina_get_option_translated('instagram_url', isset($options['instagram_url']) ? $options['instagram_url'] : '');
    if (!empty($instagram_url)) {
        $social_links['instagram'] = array(
            'url' => $instagram_url,
            'icon' => 'instagram',
            'label' => __('Instagram', 'pichina')
        );
    }

    $youtube_url = pichina_get_option_translated('youtube_url', isset($options['youtube_url']) ? $options['youtube_url'] : '');
    if (!empty($youtube_url)) {
        $social_links['youtube'] = array(
            'url' => $youtube_url,
            'icon' => 'youtube',
            'label' => __('YouTube', 'pichina')
        );
    }

    $tiktok_url = pichina_get_option_translated('tiktok_url', isset($options['tiktok_url']) ? $options['tiktok_url'] : '');
    if (!empty($tiktok_url)) {
        $social_links['tiktok'] = array(
            'url' => $tiktok_url,
            'icon' => 'tiktok',
            'label' => __('TikTok', 'pichina')
        );
    }

    return $social_links;
}

// Helper function to get header logo data
function pichina_get_header_logo() {
    $options = get_option('pichina_general_options');
    $logo_id = isset($options['header_logo']) ? $options['header_logo'] : '';

    if (empty($logo_id)) {
        return false;
    }

    return array(
        'id' => $logo_id,
        'url' => wp_get_attachment_image_url($logo_id, 'full'),
        'alt' => get_post_meta($logo_id, '_wp_attachment_image_alt', true) ?: get_bloginfo('name') . ' ' . __('Logo', 'pichina')
    );
}

// Helper function to get footer logo data
function pichina_get_footer_logo() {
    $options = get_option('pichina_general_options');
    $logo_id = isset($options['footer_logo']) ? $options['footer_logo'] : '';

    if (empty($logo_id)) {
        return false;
    }

    return array(
        'id' => $logo_id,
        'url' => wp_get_attachment_image_url($logo_id, 'full'),
        'alt' => get_post_meta($logo_id, '_wp_attachment_image_alt', true) ?: get_bloginfo('name') . ' ' . __('Logo', 'pichina')
    );
}

// Helper function to get processed URL (handles short links)
function pichina_get_processed_url($url) {
    if (empty($url) || $url === '#') {
        return '#';
    }

    // Handle short links (starting with /)
    if (strpos($url, '/') === 0) {
        return home_url($url);
    }

    return $url;
}

// Helper function to get For Partners button data
function pichina_get_for_partners_button() {
    $options = get_option('pichina_general_options');
    $text = isset($options['for_partners_text']) ? $options['for_partners_text'] : __('For Partners', 'pichina');
    $link = isset($options['for_partners_link']) ? $options['for_partners_link'] : '';

    if (empty($link)) {
        return false;
    }

    return array(
        'text' => $text,
        'url' => pichina_get_processed_url($link)
    );
}

// Helper function to get Contact Us button data
function pichina_get_contact_us_button() {
    $options = get_option('pichina_general_options');
    $text = isset($options['contact_us_text']) ? $options['contact_us_text'] : __('Contact Us', 'pichina');
    $link = isset($options['contact_us_link']) ? $options['contact_us_link'] : '';

    if (empty($link)) {
        return false;
    }

    return array(
        'text' => $text,
        'url' => pichina_get_processed_url($link)
    );
}

// Helper function to get phone number
function pichina_get_phone_number() {
    $options = get_option('pichina_general_options');
    return isset($options['phone_number']) ? $options['phone_number'] : '';
}

// Helper function to get email address
function pichina_get_email_address() {
    $options = get_option('pichina_general_options');
    return isset($options['email_address']) ? $options['email_address'] : '';
}

// Helper function to get physical address
function pichina_get_physical_address() {
    $options = get_option('pichina_general_options');
    return isset($options['physical_address']) ? $options['physical_address'] : '';
}