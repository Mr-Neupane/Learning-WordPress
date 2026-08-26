<?php 

function prompt_marketplace_add_admin_menu() {
    add_menu_page(
        'Theme Settings', // Page title
        'Theme Settings', // Menu title
        'manage_options', // Capability
        'prompt-marketplace-theme-settings', // Menu slug
        'prompt_marketplace_settings_page' // Function to display the page
    );
}
add_action( 'admin_menu', 'prompt_marketplace_add_admin_menu' );

function prompt_marketplace_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Theme Settings', 'prompt-marketplace' ); ?></h1>
        <form action="options.php" method="post">
            <?php
            settings_fields( 'prompt_marketplace_settings_group' );
            do_settings_sections( 'prompt-marketplace-theme-settings' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

function prompt_marketplace_register_settings() {
    register_setting( 'prompt_marketplace_settings_group', 'prompt_marketplace_enable_animations' );

    add_settings_section(
        'prompt_marketplace_settings_section',
        __( 'Animation Settings', 'prompt-marketplace' ),
        null,
        'prompt-marketplace-theme-settings'
    );

    add_settings_field(
        'prompt_marketplace_enable_animations',
        __( 'Enable Animations', 'prompt-marketplace' ),
        'prompt_marketplace_enable_animations_callback',
        'prompt-marketplace-theme-settings',
        'prompt_marketplace_settings_section'
    );
}
add_action( 'admin_init', 'prompt_marketplace_register_settings' );

function prompt_marketplace_enable_animations_callback() {
    $checked = get_option( 'prompt_marketplace_enable_animations', true );
    ?>
    <input type="checkbox" name="prompt_marketplace_enable_animations" value="1" <?php checked( 1, $checked ); ?> />
    <?php
}

