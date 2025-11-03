<?php

// Register settings
add_action('admin_init', 'pichina_general_settings_init');
function pichina_general_settings_init() {
    // General Settings
    register_setting('pichina_general_settings_group', 'pichina_general_options');

    // Social Links Section
    add_settings_section(
        'pichina_social_links_section',
        'Our Social Links',
        'pichina_social_links_section_callback',
        'pichina-general-settings'
    );

    // Social Links Fields
    add_settings_field(
        'facebook_url',
        'Facebook URL',
        'pichina_facebook_url_callback',
        'pichina-general-settings',
        'pichina_social_links_section'
    );

    add_settings_field(
        'instagram_url',
        'Instagram URL',
        'pichina_instagram_url_callback',
        'pichina-general-settings',
        'pichina_social_links_section'
    );

    add_settings_field(
        'youtube_url',
        'YouTube URL',
        'pichina_youtube_url_callback',
        'pichina-general-settings',
        'pichina_social_links_section'
    );

    add_settings_field(
        'tiktok_url',
        'TikTok URL',
        'pichina_tiktok_url_callback',
        'pichina-general-settings',
        'pichina_social_links_section'
    );

    // Header Section
    add_settings_section(
        'pichina_header_section',
        'Header Settings',
        'pichina_header_section_callback',
        'pichina-general-settings'
    );

    // Header Fields
    add_settings_field(
        'header_logo',
        'Header Logo',
        'pichina_header_logo_callback',
        'pichina-general-settings',
        'pichina_header_section'
    );

    add_settings_field(
        'for_partners_text',
        'For Partners Button Text',
        'pichina_for_partners_text_callback',
        'pichina-general-settings',
        'pichina_header_section'
    );

    add_settings_field(
        'for_partners_link',
        'For Partners Button Link',
        'pichina_for_partners_link_callback',
        'pichina-general-settings',
        'pichina_header_section'
    );

    // Footer Section
    add_settings_section(
        'pichina_footer_section',
        'Footer Settings',
        'pichina_footer_section_callback',
        'pichina-general-settings'
    );

    // Footer Fields
    add_settings_field(
        'footer_logo',
        'Footer Logo',
        'pichina_footer_logo_callback',
        'pichina-general-settings',
        'pichina_footer_section'
    );

    add_settings_field(
        'footer_subtitle',
        'Footer Subtitle',
        'pichina_footer_subtitle_callback',
        'pichina-general-settings',
        'pichina_footer_section'
    );

    add_settings_field(
        'contact_us_text',
        'Contact Us Button Text',
        'pichina_contact_us_text_callback',
        'pichina-general-settings',
        'pichina_footer_section'
    );

    add_settings_field(
        'contact_us_link',
        'Contact Us Button Link',
        'pichina_contact_us_link_callback',
        'pichina-general-settings',
        'pichina_footer_section'
    );

    add_settings_field(
        'copyright_text',
        'Copyright Text',
        'pichina_copyright_text_callback',
        'pichina-general-settings',
        'pichina_footer_section'
    );

    // Our Address Section
    add_settings_section(
        'pichina_address_section',
        'Our Address',
        'pichina_address_section_callback',
        'pichina-general-settings'
    );

    // Our Address Fields
    add_settings_field(
        'phone_number',
        'Phone Number',
        'pichina_phone_number_callback',
        'pichina-general-settings',
        'pichina_address_section'
    );

    add_settings_field(
        'email_address',
        'Email Address',
        'pichina_email_address_callback',
        'pichina-general-settings',
        'pichina_address_section'
    );

    add_settings_field(
        'physical_address',
        'Physical Address',
        'pichina_physical_address_callback',
        'pichina-general-settings',
        'pichina_address_section'
    );

    add_settings_field(
        'whatsapp_number',
        'WhatsApp Number',
        'pichina_whatsapp_number_callback',
        'pichina-general-settings',
        'pichina_address_section'
    );

    // Popup Section
    add_settings_section(
        'pichina_popup_section',
        'Popup',
        'pichina_popup_section_callback',
        'pichina-general-settings'
    );

    // Popup Fields
    add_settings_field(
        'popup_title',
        'Popup Title',
        'pichina_popup_title_callback',
        'pichina-general-settings',
        'pichina_popup_section'
    );

    add_settings_field(
        'popup_subtitle',
        'Popup Subtitle',
        'pichina_popup_subtitle_callback',
        'pichina-general-settings',
        'pichina_popup_section'
    );

    add_settings_field(
        'contact_form_shortcode',
        'Contact Form Shortcode',
        'pichina_contact_form_shortcode_callback',
        'pichina-general-settings',
        'pichina_popup_section'
    );
}

// Section callbacks
function pichina_social_links_section_callback() {
    echo '<p>' . __('Configure your social media links below. These will be used in the footer and can be displayed using shortcodes.', 'pichina') . '</p>';
}

function pichina_header_section_callback() {
    echo '<p>' . __('Configure header settings including logo and partner button.', 'pichina') . '</p>';
}

function pichina_footer_section_callback() {
    echo '<p>' . __('Configure footer settings including logo, subtitle, contact button, and copyright.', 'pichina') . '</p>';
}

function pichina_address_section_callback() {
    echo '<p>' . __('Configure your company contact information and address details below.', 'pichina') . '</p>';
}

function pichina_popup_section_callback() {
    echo '<p>' . __('Configure popup title, subtitle, and contact form for the slide-in modal.', 'pichina') . '</p>';
}

// Field callbacks
function pichina_facebook_url_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('facebook_url', '') : '';
    echo '<input type="url" id="facebook_url" name="pichina_general_options[facebook_url]" value="' . esc_attr($value) . '" class="regular-text" placeholder="https://facebook.com/yourpage" />';
}

function pichina_instagram_url_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('instagram_url', '') : '';
    echo '<input type="url" id="instagram_url" name="pichina_general_options[instagram_url]" value="' . esc_attr($value) . '" class="regular-text" placeholder="https://instagram.com/yourpage" />';
}

function pichina_youtube_url_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('youtube_url', '') : '';
    echo '<input type="url" id="youtube_url" name="pichina_general_options[youtube_url]" value="' . esc_attr($value) . '" class="regular-text" placeholder="https://youtube.com/yourchannel" />';
}

function pichina_tiktok_url_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('tiktok_url', '') : '';
    echo '<input type="url" id="tiktok_url" name="pichina_general_options[tiktok_url]" value="' . esc_attr($value) . '" class="regular-text" placeholder="https://tiktok.com/@yourpage" />';
}

function pichina_header_logo_callback() {
    $options = get_option('pichina_general_options');
    $logo_id = isset($options['header_logo']) ? $options['header_logo'] : '';
    if (function_exists('pichina_get_attachment_id_translated')) {
        $logo_id = pichina_get_attachment_id_translated($logo_id);
    }
    $logo_url = wp_get_attachment_image_url($logo_id, 'thumbnail');

    echo '<div class="logo-upload-container">';
    echo '<input type="hidden" id="header_logo" name="pichina_general_options[header_logo]" value="' . esc_attr($logo_id) . '" />';

    if ($logo_url) {
        echo '<div class="logo-preview">';
        echo '<div class="logo-image-container">';
        echo '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr__('Header Logo Preview', 'pichina') . '" />';
        echo '<button type="button" class="remove-logo-x" data-target="header_logo" title="' . esc_attr__('Remove Logo', 'pichina') . '">&times;</button>';
        echo '</div>';
        echo '</div>';
    }

    echo '<button type="button" class="button upload-logo" data-target="header_logo">' . ($logo_url ? esc_html__('Change Logo', 'pichina') : esc_html__('Upload Logo', 'pichina')) . '</button>';
    echo '</div>';
}

function pichina_for_partners_text_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('for_partners_text', __('For Partners', 'pichina')) : __('For Partners', 'pichina');
    echo '<input type="text" id="for_partners_text" name="pichina_general_options[for_partners_text]" value="' . esc_attr($value) . '" class="regular-text" />';
}

function pichina_for_partners_link_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('for_partners_link', '') : '';
    echo '<input type="text" id="for_partners_link" name="pichina_general_options[for_partners_link]" value="' . esc_attr($value) . '" class="regular-text" placeholder="/partners or https://example.com/partners" />';
    echo '<p class="description">' . __('You can use short links like "/partners" or full URLs. Short links will automatically use your current site domain.', 'pichina') . '</p>';
}

function pichina_footer_logo_callback() {
    $options = get_option('pichina_general_options');
    $logo_id = isset($options['footer_logo']) ? $options['footer_logo'] : '';
    if (function_exists('pichina_get_attachment_id_translated')) {
        $logo_id = pichina_get_attachment_id_translated($logo_id);
    }
    $logo_url = wp_get_attachment_image_url($logo_id, 'thumbnail');

    echo '<div class="logo-upload-container">';
    echo '<input type="hidden" id="footer_logo" name="pichina_general_options[footer_logo]" value="' . esc_attr($logo_id) . '" />';

    if ($logo_url) {
        echo '<div class="logo-preview">';
        echo '<div class="logo-image-container">';
        echo '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr__('Footer Logo Preview', 'pichina') . '" />';
        echo '<button type="button" class="remove-logo-x" data-target="footer_logo" title="' . esc_attr__('Remove Logo', 'pichina') . '">&times;</button>';
        echo '</div>';
        echo '</div>';
    }

    echo '<button type="button" class="button upload-logo" data-target="footer_logo">' . ($logo_url ? esc_html__('Change Logo', 'pichina') : esc_html__('Upload Logo', 'pichina')) . '</button>';
    echo '</div>';
}

function pichina_footer_subtitle_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('footer_subtitle', '') : '';
    echo '<textarea id="footer_subtitle" name="pichina_general_options[footer_subtitle]" rows="3" class="large-text" placeholder="Enter footer subtitle text">' . esc_textarea($value) . '</textarea>';
}

function pichina_contact_us_text_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('contact_us_text', __('Contact Us', 'pichina')) : __('Contact Us', 'pichina');
    echo '<input type="text" id="contact_us_text" name="pichina_general_options[contact_us_text]" value="' . esc_attr($value) . '" class="regular-text" />';
}

function pichina_contact_us_link_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('contact_us_link', '') : '';
    echo '<input type="text" id="contact_us_link" name="pichina_general_options[contact_us_link]" value="' . esc_attr($value) . '" class="regular-text" placeholder="/contact or https://example.com/contact" />';
    echo '<p class="description">' . __('You can use short links like "/contact" or full URLs. Short links will automatically use your current site domain.', 'pichina') . '</p>';
}

function pichina_copyright_text_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('copyright_text', sprintf(__('© %s Pichina Limited. All rights reserved.', 'pichina'), date('Y'))) : sprintf(__('© %s Pichina Limited. All rights reserved.', 'pichina'), date('Y'));
    echo '<input type="text" id="copyright_text" name="pichina_general_options[copyright_text]" value="' . esc_attr($value) . '" class="regular-text" />';
}

// Our Address Field Callbacks
function pichina_phone_number_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('phone_number', '') : '';
    echo '<input type="tel" id="phone_number" name="pichina_general_options[phone_number]" value="' . esc_attr($value) . '" class="regular-text" placeholder="+1 (555) 123-4567" />';
}

function pichina_email_address_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('email_address', '') : '';
    echo '<input type="email" id="email_address" name="pichina_general_options[email_address]" value="' . esc_attr($value) . '" class="regular-text" placeholder="info@example.com" />';
}

function pichina_physical_address_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('physical_address', '') : '';
    echo '<textarea id="physical_address" name="pichina_general_options[physical_address]" rows="3" class="large-text" placeholder="Enter your complete physical address">' . esc_textarea($value) . '</textarea>';
}

function pichina_whatsapp_number_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('whatsapp_number', '+8613312882421') : '+8613312882421';
    echo '<input type="tel" id="whatsapp_number" name="pichina_general_options[whatsapp_number]" value="' . esc_attr($value) . '" class="regular-text" placeholder="+8613312882421" />';
    echo '<p class="description">' . __('Enter your WhatsApp number with country code (e.g., +8613312882421). This will be used in the floating WhatsApp button (mobile only).', 'pichina') . '</p>';
}

function pichina_contact_form_shortcode_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('contact_form_shortcode', '') : '';
    echo '<input type="text" id="contact_form_shortcode" name="pichina_general_options[contact_form_shortcode]" value="' . esc_attr($value) . '" class="regular-text" placeholder="[contact-form-7 id=&quot;123&quot; title=&quot;Contact&quot;]" />';
    echo '<p class="description">' . __('Paste your Contact Form 7 shortcode. It will appear in the contact popup.', 'pichina') . '</p>';
}

function pichina_popup_title_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('popup_title', __('Contact us', 'pichina')) : __('Contact us', 'pichina');
    echo '<input type="text" id="popup_title" name="pichina_general_options[popup_title]" value="' . esc_attr($value) . '" class="regular-text" />';
}

function pichina_popup_subtitle_callback() {
    $value = function_exists('pichina_get_option_translated') ? pichina_get_option_translated('popup_subtitle', '') : '';
    echo '<input type="text" id="popup_subtitle" name="pichina_general_options[popup_subtitle]" value="' . esc_attr($value) . '" class="regular-text" placeholder="' . esc_attr__('Say something to start a live chat!', 'pichina') . '" />';
}

// General Settings page callback
function pichina_general_settings_page() {
    // Enqueue WordPress media scripts for logo upload functionality
    wp_enqueue_media();

    ?>
    <div class="wrap theme-settings">
                <h1><?php _e('Theme Settings', 'pichina'); ?></h1>
        <p><?php _e('Configure your theme settings below. Use the shortcodes provided to display these settings in your content.', 'pichina'); ?></p>

        <div class="shortcodes-info" style="background: #f0f6fc; border-left: 4px solid #0073aa; padding: 15px; margin-bottom: 20px;">
            <h3><?php _e('Available Shortcodes:', 'pichina'); ?></h3>
            <ul style="margin: 0; padding-left: 20px;">
                <li><code>[pichina_social_links]</code> - <?php _e('Display social media links', 'pichina'); ?></li>
                <li><code>[pichina_header_logo]</code> - <?php _e('Display header logo', 'pichina'); ?></li>
                <li><code>[pichina_footer_logo]</code> - <?php _e('Display footer logo', 'pichina'); ?></li>
                <li><code>[pichina_for_partners_button]</code> - <?php _e('Display "For Partners" button', 'pichina'); ?></li>
                <li><code>[pichina_contact_us_button]</code> - <?php _e('Display "Contact Us" button', 'pichina'); ?></li>
                <li><code>[pichina_copyright]</code> - <?php _e('Display copyright text', 'pichina'); ?></li>
                <li><code>[pichina_footer_subtitle]</code> - <?php _e('Display footer subtitle', 'pichina'); ?></li>
                <li><code>[pichina_phone]</code> - <?php _e('Display phone number', 'pichina'); ?></li>
                <li><code>[pichina_email]</code> - <?php _e('Display email address', 'pichina'); ?></li>
                <li><code>[pichina_address]</code> - <?php _e('Display physical address', 'pichina'); ?></li>
            </ul>
            <p style="margin: 10px 0 0 0; font-size: 13px; color: #666;">
                <strong><?php _e('Note:', 'pichina'); ?></strong> <?php _e('For button links, you can use short links like "/partners" or "/contact" - these will automatically use your current site domain.', 'pichina'); ?>
            </p>
        </div>

        <?php
        $current_lang = apply_filters('wpml_current_language', null);
        $default_lang = apply_filters('wpml_default_language', null);
        $is_non_default_lang = ($current_lang && $default_lang && $current_lang !== $default_lang);
        if ($is_non_default_lang) {
            echo '<div class="notice notice-info"><p>' . esc_html__('You are editing translations for this language. Saving will update WPML String Translation entries for this language only.', 'pichina') . '</p></div>';
        }
        ?>

        <form method="post" action="options.php">
            <?php
            settings_fields('pichina_general_settings_group');
            // Preserve current language on POST so WPML can pick it up during options.php
            if (!empty($current_lang)) {
                echo '<input type="hidden" name="lang" value="' . esc_attr($current_lang) . '" />';
            }
            do_settings_sections('pichina-general-settings');
            submit_button();
            ?>
        </form>
    </div>

        <script>
    jQuery(document).ready(function($) {
        // Check if wp.media is available
        if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
            return;
        }

        // Logo upload functionality
        $('.upload-logo').on('click', function(e) {
            e.preventDefault();
            var target = $(this).data('target');



            var frame = wp.media({
                title: '<?php _e('Select Logo', 'pichina'); ?>',
                button: {
                    text: '<?php _e('Use this logo', 'pichina'); ?>'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });

            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();

                $('#' + target).val(attachment.id);

                var container = $('#' + target).closest('.logo-upload-container');
                container.find('.logo-preview').remove();

                var previewHtml = '<div class="logo-preview">';
                previewHtml += '<div class="logo-image-container">';
                previewHtml += '<img src="' + (attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url) + '" alt="Logo Preview" />';
                previewHtml += '<button type="button" class="remove-logo-x" data-target="' + target + '" title="<?php _e('Remove Logo', 'pichina'); ?>">&times;</button>';
                previewHtml += '</div>';
                previewHtml += '</div>';

                container.prepend(previewHtml);
                container.find('.upload-logo').text('<?php _e('Change Logo', 'pichina'); ?>');


            });

            frame.open();
        });

                // Remove logo functionality
        $(document).on('click', '.remove-logo-x', function(e) {
            e.preventDefault();
            var target = $(this).data('target');

            $('#' + target).val('');
            $(this).closest('.logo-upload-container').find('.logo-preview').remove();
            $(this).closest('.logo-upload-container').find('.upload-logo').text('<?php _e('Upload Logo', 'pichina'); ?>');
        });


    });
    </script>
    <?php
}

