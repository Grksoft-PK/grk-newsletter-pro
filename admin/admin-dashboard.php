<?php
if (!defined('ABSPATH')) exit;

function grkform_newsletter_admin_page() { ?>
    <div class="wrap">
        <h1>GRK Newsletter Pro Settings</h1>
        <form method="post" action="options.php" id="grkform-admin-form">
            <?php
            settings_fields('grkform_newsletter_settings');
            do_settings_sections('grkform_newsletter_settings');
            ?>

            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Button Style</th>
                    <td>
                        <select name="grk_button_style" id="grk_button_style">
                            <option value="grk-btn-primary" <?php selected(get_option('grk_button_style'), 'grk-btn-primary'); ?>>Blue (Primary)</option>
                            <option value="grk-btn-success" <?php selected(get_option('grk_button_style'), 'grk-btn-success'); ?>>Green (Success)</option>
                            <option value="grk-btn-danger" <?php selected(get_option('grk_button_style'), 'grk-btn-danger'); ?>>Red (Danger)</option>
                            <option value="grk-btn-warning" <?php selected(get_option('grk_button_style'), 'grk-btn-warning'); ?>>Yellow (Warning)</option>
                            <option value="grk-btn-gradient" <?php selected(get_option('grk_button_style'), 'grk-btn-gradient'); ?>>Gradient</option>
                        </select>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Button Shape</th>
                    <td>
                        <select name="grk_button_shape" id="grk_button_shape">
                            <option value="grk-btn-square" <?php selected(get_option('grk_button_shape'), 'grk-btn-square'); ?>>Square</option>
                            <option value="grk-btn-rounded" <?php selected(get_option('grk_button_shape'), 'grk-btn-rounded'); ?>>Rounded</option>
                            <option value="grk-btn-pill" <?php selected(get_option('grk_button_shape'), 'grk-btn-pill'); ?>>Pill</option>
                        </select>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Button Icon</th>
                    <td>
                        <select name="grk_button_icon" id="grk_button_icon">
                            <option value="">None</option>
                            <option value="✉️" <?php selected(get_option('grk_button_icon'), '✉️'); ?>>Envelope</option>
                            <option value="➜" <?php selected(get_option('grk_button_icon'), '➜'); ?>>Arrow</option>
                            <option value="✔️" <?php selected(get_option('grk_button_icon'), '✔️'); ?>>Checkmark</option>
                        </select>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Font Color</th>
                    <td>
                        <input type="color" name="grk_font_color" id="grk_font_color" value="<?php echo esc_attr(get_option('grk_font_color', '#ffffff')); ?>">
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Button Text Style</th>
                    <td>
                        <select name="grk_text_style" id="grk_text_style">
                            <option value="normal" <?php selected(get_option('grk_text_style'), 'normal'); ?>>Normal</option>
                            <option value="bold" <?php selected(get_option('grk_text_style'), 'bold'); ?>>Bold</option>
                            <option value="uppercase" <?php selected(get_option('grk_text_style'), 'uppercase'); ?>>Uppercase</option>
                        </select>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Input Style</th>
                    <td>
                        <select name="grk_input_style" id="grk_input_style">
                            <option value="grk-input-rounded" <?php selected(get_option('grk_input_style'), 'grk-input-rounded'); ?>>Rounded</option>
                            <option value="grk-input-square" <?php selected(get_option('grk_input_style'), 'grk-input-square'); ?>>Square</option>
                            <option value="grk-input-pill" <?php selected(get_option('grk_input_style'), 'grk-input-pill'); ?>>Pill</option>
                            <option value="grk-input-outline" <?php selected(get_option('grk_input_style'), 'grk-input-outline'); ?>>Outline</option>
                        </select>
                    </td>
                </tr>
            </table>

            <h2>Live Preview</h2>
            <div id="grk-preview-area" style="margin-top:20px; padding:20px; border:1px solid #ccc; max-width:520px;">
                <input type="text" class="grk-input <?php echo esc_attr(get_option('grk_input_style', 'grk-input-rounded')); ?>" placeholder="Enter your email" style="width:100%; margin-bottom:10px;">
                <button type="button" class="grk-btn <?php echo esc_attr(get_option('grk_button_style', 'grk-btn-primary') . ' ' . get_option('grk_button_shape', 'grk-btn-rounded')); ?>" style="color: <?php echo esc_attr(get_option('grk_font_color', '#ffffff')); ?>;">
                    <?php echo esc_html(get_option('grk_button_icon', '') . ' Subscribe'); ?>
                </button>
            </div>

            <?php submit_button(); ?>
        </form>
    </div>
<?php }

function grkform_newsletter_register_settings() {
    register_setting('grkform_newsletter_settings', 'grk_button_style');
    register_setting('grkform_newsletter_settings', 'grk_button_shape');
    register_setting('grkform_newsletter_settings', 'grk_button_icon');
    register_setting('grkform_newsletter_settings', 'grk_font_color');
    register_setting('grkform_newsletter_settings', 'grk_text_style');
    register_setting('grkform_newsletter_settings', 'grk_input_style');
}
add_action('admin_init', 'grkform_newsletter_register_settings');

function grkform_newsletter_add_menu() {
    //add_menu_page('GRK Newsletter Pro', 'GRK Newsletter Pro', 'manage_options', 'grkform-newsletter', 'grkform_newsletter_admin_page', 'dashicons-email-alt', 30);
    add_menu_page(
    'GRK Newsletter',
    'GRK Newsletter',
    'manage_options',
    'grkform-newsletter',
    'grkform_newsletter_admin_page',
    'dashicons-megaphone',
    30
);
}
add_action('admin_menu', 'grkform_newsletter_add_menu');
?>