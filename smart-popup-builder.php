<?php
/*
Plugin Name: Smart Popup Builder
Description: A customizable popup builder with scroll and exit intent triggers.
Version: 1.0.0
Author: Cjae
*/

if (!defined('ABSPATH')) {
    exit;
}

function smart_popup_admin_assets($hook) {
    if ($hook !== 'toplevel_page_smart-popup-builder') {
        return;
    }

    wp_enqueue_style(
        'smart-popup-admin-style',
        plugin_dir_url(__FILE__) . 'assets/css/admin.css'
    );
}

add_action('admin_enqueue_scripts', 'smart_popup_admin_assets');

function smart_popup_default_options() {
    return array(
        'enabled' => '1',
        'title' => 'Get Your Free Website Checklist',
        'message' => 'Enter your email and receive a quick checklist to improve your landing page conversions.',
        'button_text' => 'Send Me The Checklist',
        'placeholder' => 'Enter your email',
        'trigger_type' => 'scroll',
        'scroll_percent' => '50',
        'bg_color' => '#ffffff',
        'button_color' => '#2563eb',
        'text_color' => '#111827'
    );
}

function smart_popup_get_options() {
    return wp_parse_args(
        get_option('smart_popup_options', array()),
        smart_popup_default_options()
    );
}

function smart_popup_assets() {
    $options = smart_popup_get_options();

    if ($options['enabled'] !== '1') {
        return;
    }

    wp_enqueue_style(
        'smart-popup-style',
        plugin_dir_url(__FILE__) . 'assets/css/style.css'
    );

    wp_enqueue_script(
        'smart-popup-script',
        plugin_dir_url(__FILE__) . 'assets/js/script.js',
        array(),
        null,
        true
    );

    wp_localize_script(
        'smart-popup-script',
        'smartPopupSettings',
        array(
            'triggerType' => $options['trigger_type'],
            'scrollPercent' => $options['scroll_percent']
        )
    );
}

add_action('wp_enqueue_scripts', 'smart_popup_assets');

function smart_popup_display() {
    $options = smart_popup_get_options();

    if ($options['enabled'] !== '1') {
        return;
    }
    ?>
    <div class="smart-popup-overlay" id="smartPopupOverlay">
        <div class="smart-popup-box" style="background: <?php echo esc_attr($options['bg_color']); ?>; color: <?php echo esc_attr($options['text_color']); ?>;">
            <button class="smart-popup-close" id="smartPopupClose">×</button>

            <div class="smart-popup-badge">Limited Offer</div>

            <h2><?php echo esc_html($options['title']); ?></h2>

            <p><?php echo esc_html($options['message']); ?></p>

            <form class="smart-popup-form">
                <input type="email" placeholder="<?php echo esc_attr($options['placeholder']); ?>" required>

                <button type="submit" style="background: <?php echo esc_attr($options['button_color']); ?>;">
                    <?php echo esc_html($options['button_text']); ?>
                </button>
            </form>

            <small>No spam. Unsubscribe anytime.</small>
        </div>
    </div>
    <?php
}

add_action('wp_footer', 'smart_popup_display');

function smart_popup_admin_menu() {
    add_menu_page(
        'Smart Popup Builder',
        'Smart Popup',
        'manage_options',
        'smart-popup-builder',
        'smart_popup_settings_page',
        'dashicons-feedback',
        81
    );
}

add_action('admin_menu', 'smart_popup_admin_menu');

function smart_popup_register_settings() {
    register_setting('smart_popup_settings_group', 'smart_popup_options');
}

add_action('admin_init', 'smart_popup_register_settings');

function smart_popup_settings_page() {
    $options = smart_popup_get_options();
    ?>
    <div class="smart-popup-admin-wrap">
        <div class="smart-popup-admin-header">
            <div>
                <span class="smart-popup-eyebrow">Lead Capture Plugin</span>
                <h1>Smart Popup Builder</h1>
                <p>Customize popup content, lead form, trigger behavior, and visual styling.</p>
            </div>
        </div>

        <form method="post" action="options.php">
            <?php settings_fields('smart_popup_settings_group'); ?>

            <div class="smart-popup-admin-grid">
                <div class="smart-popup-panel">
                    <h2>Popup Content</h2>

                    <div class="smart-popup-field">
                        <label>Enable Popup</label>
                        <select name="smart_popup_options[enabled]">
                            <option value="1" <?php selected($options['enabled'], '1'); ?>>Enabled</option>
                            <option value="0" <?php selected($options['enabled'], '0'); ?>>Disabled</option>
                        </select>
                    </div>

                    <div class="smart-popup-field">
                        <label>Title</label>
                        <input type="text" name="smart_popup_options[title]" value="<?php echo esc_attr($options['title']); ?>">
                    </div>

                    <div class="smart-popup-field">
                        <label>Message</label>
                        <textarea name="smart_popup_options[message]" rows="4"><?php echo esc_textarea($options['message']); ?></textarea>
                    </div>

                    <div class="smart-popup-field">
                        <label>Email Placeholder</label>
                        <input type="text" name="smart_popup_options[placeholder]" value="<?php echo esc_attr($options['placeholder']); ?>">
                    </div>

                    <div class="smart-popup-field">
                        <label>Button Text</label>
                        <input type="text" name="smart_popup_options[button_text]" value="<?php echo esc_attr($options['button_text']); ?>">
                    </div>
                </div>

                <div class="smart-popup-panel">
                    <h2>Trigger Settings</h2>

                    <div class="smart-popup-field">
                        <label>Trigger Type</label>
                        <select name="smart_popup_options[trigger_type]">
                            <option value="scroll" <?php selected($options['trigger_type'], 'scroll'); ?>>Scroll Trigger</option>
                            <option value="exit" <?php selected($options['trigger_type'], 'exit'); ?>>Exit Intent</option>
                        </select>
                    </div>

                    <div class="smart-popup-field">
                        <label>Scroll Percent</label>
                        <input type="number" name="smart_popup_options[scroll_percent]" value="<?php echo esc_attr($options['scroll_percent']); ?>" min="10" max="100">
                        <p>Only applies when trigger type is Scroll Trigger.</p>
                    </div>

                    <h2 class="smart-popup-section-title">Design Settings</h2>

                    <div class="smart-popup-color-row">
                        <div class="smart-popup-field">
                            <label>Background</label>
                            <input type="color" name="smart_popup_options[bg_color]" value="<?php echo esc_attr($options['bg_color']); ?>">
                        </div>

                        <div class="smart-popup-field">
                            <label>Text</label>
                            <input type="color" name="smart_popup_options[text_color]" value="<?php echo esc_attr($options['text_color']); ?>">
                        </div>

                        <div class="smart-popup-field">
                            <label>Button</label>
                            <input type="color" name="smart_popup_options[button_color]" value="<?php echo esc_attr($options['button_color']); ?>">
                        </div>
                    </div>

                    <div class="smart-popup-preview-card">
                        <span>Live Style Preview</span>

                        <div class="smart-popup-preview" style="background: <?php echo esc_attr($options['bg_color']); ?>; color: <?php echo esc_attr($options['text_color']); ?>;">
                            <div class="smart-popup-preview-badge">Limited Offer</div>
                            <h3><?php echo esc_html($options['title']); ?></h3>
                            <p><?php echo esc_html($options['message']); ?></p>
                            <div class="smart-popup-preview-input"><?php echo esc_html($options['placeholder']); ?></div>
                            <button type="button" style="background: <?php echo esc_attr($options['button_color']); ?>;">
                                <?php echo esc_html($options['button_text']); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="smart-popup-save-bar">
                <?php submit_button('Save Popup Settings', 'primary', 'submit', false); ?>
            </div>
        </form>
    </div>
    <?php
}