<?php
/**
 * Admin Dashboard for Super Ninety Four plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Super Ninety Four Admin Dashboard class.
 */
class Super_Ninety_Four_Admin_Dashboard {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_admin_settings' ) );
        add_action( 'wp_dashboard_setup', array( $this, 'register_dashboard_widget' ) );
    }

    /**
     * Register the top-level admin menu and submenu pages.
     */
    public function register_admin_menu() {
        $hook = add_menu_page(
            __( 'Super Ninety Four', 'super-ninety-four' ),
            __( 'Super Ninety Four', 'super-ninety-four' ),
            'manage_options',
            'super-ninety-four-dashboard',
            array( $this, 'render_dashboard' ),
            'dashicons-admin-home',
            55
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Dashboard', 'super-ninety-four' ),
            __( 'Dashboard', 'super-ninety-four' ),
            'manage_options',
            'super-ninety-four-dashboard',
            array( $this, 'render_dashboard' )
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Events', 'super-ninety-four' ),
            __( 'Events', 'super-ninety-four' ),
            'manage_options',
            'edit.php?post_type=events',
            array( $this, 'render_placeholder' ),
            1
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Bookings', 'super-ninety-four' ),
            __( 'Bookings', 'super-ninety-four' ),
            'manage_options',
            'edit.php?post_type=bookings',
            array( $this, 'render_placeholder' ),
            2
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Ticket Addons', 'super-ninety-four' ),
            __( 'Ticket Addons', 'super-ninety-four' ),
            'manage_options',
            'edit.php?post_type=ticket-addons',
            array( $this, 'render_placeholder' ),
            3
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Upsells', 'super-ninety-four' ),
            __( 'Upsells', 'super-ninety-four' ),
            'manage_options',
            'edit.php?post_type=upsells',
            array( $this, 'render_placeholder' ),
            4
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Vendors', 'super-ninety-four' ),
            __( 'Vendors', 'super-ninety-four' ),
            'manage_options',
            'edit.php?post_type=vendors',
            array( $this, 'render_placeholder' ),
            5
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Directories', 'super-ninety-four' ),
            __( 'Directories', 'super-ninety-four' ),
            'manage_options',
            'edit.php?post_type=directories',
            array( $this, 'render_placeholder' ),
            6
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Memberships', 'super-ninety-four' ),
            __( 'Memberships', 'super-ninety-four' ),
            'manage_options',
            'edit.php?post_type=memberships',
            array( $this, 'render_placeholder' ),
            7
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Addons', 'super-ninety-four' ),
            __( 'Addons', 'super-ninety-four' ),
            'manage_options',
            'edit-tags.php?taxonomy=addons&post_type=ticket-addons',
            array( $this, 'render_placeholder' ),
            8
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Setup Wizard', 'super-ninety-four' ),
            __( 'Setup Wizard', 'super-ninety-four' ),
            'manage_options',
            'super-ninety-four-setup-wizard',
            array( $this, 'render_setup_wizard' )
        );

        add_submenu_page(
            'super-ninety-four-dashboard',
            __( 'Settings', 'super-ninety-four' ),
            __( 'Settings', 'super-ninety-four' ),
            'manage_options',
            'super-ninety-four-settings',
            array( $this, 'render_settings' )
        );
    }

    /**
     * Register settings fields.
     */
    public function register_admin_settings() {
        register_setting( 'super_ninety_four_settings', 'super_ninety_four_enable_woocommerce' );
        register_setting( 'super_ninety_four_settings', 'super_ninety_four_currency' );
        register_setting( 'super_ninety_four_settings', 'super_ninety_four_email_notifications' );

        add_settings_section(
            'super_ninety_four_section_general',
            __( 'General Settings', 'super-ninety-four' ),
            array( $this, 'render_settings_section_general' ),
            'super-ninety-four-settings'
        );

        add_settings_field(
            'super_ninety_four_enable_woocommerce',
            __( 'Enable WooCommerce Integration', 'super-ninety-four' ),
            array( $this, 'render_field_enable_woocommerce' ),
            'super-ninety-four-settings',
            'super_ninety_four_section_general'
        );

        add_settings_field(
            'super_ninety_four_currency',
            __( 'Default Currency', 'super-ninety-four' ),
            array( $this, 'render_field_currency' ),
            'super-ninety-four-settings',
            'super_ninety_four_section_general'
        );

        add_settings_field(
            'super_ninety_four_email_notifications',
            __( 'Email Notifications', 'super-ninety-four' ),
            array( $this, 'render_field_email_notifications' ),
            'super-ninety-four-settings',
            'super_ninety_four_section_general'
        );
    }

    /**
     * Render a dashboard widget on the main WP dashboard.
     */
    public function register_dashboard_widget() {
        wp_add_dashboard_widget(
            'super_ninety_four_dashboard_widget',
            __( 'Super Ninety Four', 'super-ninety-four' ),
            array( $this, 'render_dashboard_widget' )
        );
    }

    /**
     * Render the dashboard widget content.
     */
    public function render_dashboard_widget() {
        require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'admin/dashboard.php';
    }

    /**
     * Render the main dashboard page.
     */
    public function render_dashboard() {
        require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'admin/dashboard.php';
    }

    public function render_setup_wizard() {
        require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'admin/setup-wizard.php';
    }

    /**
     * Render the settings page.
     */
    public function render_settings() {
        require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'admin/settings.php';
    }

    /**
     * Render a placeholder for post-type management pages.
     */
    public function render_placeholder() {
        echo '<div class="wrap"><h1>' . esc_html__( 'Coming Soon', 'super-ninety-four' ) . '</h1>';
        echo '<p>' . esc_html__( 'Manage items via the standard post type listing above.', 'super-ninety-four' ) . '</p>';
        echo '</div>';
    }

    /**
     * Render general settings section description.
     */
    public function render_settings_section_general() {
        echo esc_html__( 'Configure global options for the Super Ninety Four platform.', 'super-ninety-four' );
    }

    /**
     * Render WooCommerce integration toggle field.
     */
    public function render_field_enable_woocommerce() {
        $value = get_option( 'super_ninety_four_enable_woocommerce', '0' );
        ?>
        <input type="checkbox" name="super_ninety_four_enable_woocommerce" value="1" <?php checked( $value, '1' ); ?> />
        <label class="description"><?php esc_html_e( 'Integrate CPTs with WooCommerce products and orders.', 'super-ninety-four' ); ?></label>
        <?php
    }

    /**
     * Render default currency field.
     */
    public function render_field_currency() {
        $value = get_option( 'super_ninety_four_currency', 'USD' );
        ?>
        <input type="text" name="super_ninety_four_currency" value="<?php echo esc_attr( $value ); ?>" class="regular-text" />
        <label class="description"><?php esc_html_e( 'Default currency code (e.g. USD, EUR, GBP).', 'super-ninety-four' ); ?></label>
        <?php
    }

    /**
     * Render email notifications field.
     */
    public function render_field_email_notifications() {
        $value = get_option( 'super_ninety_four_email_notifications', '0' );
        ?>
        <input type="checkbox" name="super_ninety_four_email_notifications" value="1" <?php checked( $value, '1' ); ?> />
        <label class="description"><?php esc_html_e( 'Enable email notifications for bookings and memberships.', 'super-ninety-four' ); ?></label>
        <?php
    }
}

new Super_Ninety_Four_Admin_Dashboard();

