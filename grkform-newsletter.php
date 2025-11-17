<?php
/*
Plugin Name: GRK Newsletter Pro
Plugin URI: https://grksoft.com/plugins/grk-newsletter-pro
Description: A powerful, customizable newsletter signup plugin for WordPress. Includes live preview, inline layout, button & input styling, color picker, and icon options.
Version: 2.1
Author: Grksoft Technologies
Author URI: https://grksoft.com
License: GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: grkform-newsletter-pro
Domain Path: /languages
*/

if (!defined('ABSPATH')) exit;

function grkform_enqueue_styles() {
    wp_enqueue_style('grkform-styles', plugin_dir_url(__FILE__) . 'assets/css/style.css', array(), '2.1');
}
add_action('wp_enqueue_scripts', 'grkform_enqueue_styles');

function grkform_admin_assets($hook) {
    if ($hook !== 'toplevel_page_grkform-newsletter') return;
    wp_enqueue_style('grkform-styles', plugin_dir_url(__FILE__) . 'assets/css/style.css', array(), '2.1');
    wp_enqueue_script('grkform-admin-js', plugin_dir_url(__FILE__) . 'admin/admin-preview.js', array('jquery'), '2.1', true);
}
add_action('admin_enqueue_scripts', 'grkform_admin_assets');

require_once plugin_dir_path(__FILE__) . 'admin/admin-dashboard.php';

function grkform_newsletter_shortcode() {
    $button_classes = array(
        get_option('grk_button_style', 'grk-btn-primary'),
        get_option('grk_button_shape', 'grk-btn-rounded')
    );
    $text_style = get_option('grk_text_style', 'normal');
    if ($text_style === 'bold') $button_classes[] = 'grk-text-bold';
    if ($text_style === 'uppercase') $button_classes[] = 'grk-text-uppercase';

    $button_class = implode(' ', array_filter($button_classes));
    $input_class  = get_option('grk_input_style', 'grk-input-rounded');
    $font_color   = get_option('grk_font_color', '#ffffff');
    $icon         = get_option('grk_button_icon', '');

    ob_start(); ?>
    <form class="grk-newsletter-form" method="post">
        <input type="email" name="grk_email" placeholder="Enter your email" required class="grk-input <?php echo esc_attr($input_class); ?>">
        <button type="submit" class="grk-btn <?php echo esc_attr($button_class); ?>" style="color: <?php echo esc_attr($font_color); ?>;">
            <?php echo esc_html($icon ? $icon . ' Subscribe' : 'Subscribe'); ?>
        </button>
    </form>
    <?php return ob_get_clean();
}
add_shortcode('grkform_newsletter', 'grkform_newsletter_shortcode');
?>