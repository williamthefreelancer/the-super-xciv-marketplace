<?php
/**
 * Scheduled cron jobs for the TSN theme.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * TSN Cron Jobs class.
 */
class TSN_Cron_Jobs {

    public function __construct() {
        add_action( 'init', array( $this, 'register_cron_schedules' ) );
        add_action( 'tsn_daily_membership_expiry_check', array( $this, 'check_membership_expiry' ) );
        add_action( 'tsn_hourly_subscription_renewal', array( $this, 'check_subscription_renewal' ) );
        add_action( 'tsn_daily_cart_cleanup', array( $this, 'cleanup_abandoned_carts' ) );
    }

    /**
     * Register custom cron schedules.
     */
    public function register_cron_schedules() {
        add_filter( 'cron_schedules', array( $this, 'add_custom_schedules' ) );
    }

    /**
     * Add custom cron schedules.
     */
    public function add_custom_schedules( $schedules ) {
        $schedules['tsn_hourly'] = array(
            'interval' => HOUR_IN_SECONDS,
            'display'  => __( 'TSN Hourly', 'the-super-ninety-four-web-app-platform' ),
        );
        $schedules['tsn_daily'] = array(
            'interval' => DAY_IN_SECONDS,
            'display'  => __( 'TSN Daily', 'the-super-ninety-four-web-app-platform' ),
        );

        return $schedules;
    }

    /**
     * Schedule cron events on plugin/theme activation.
     */
    public function schedule_cron_events() {
        if ( ! wp_next_scheduled( 'tsn_daily_membership_expiry_check' ) ) {
            wp_schedule_event( time(), 'tsn_daily', 'tsn_daily_membership_expiry_check' );
        }

        if ( ! wp_next_scheduled( 'tsn_hourly_subscription_renewal' ) ) {
            wp_schedule_event( time(), 'tsn_hourly', 'tsn_hourly_subscription_renewal' );
        }

        if ( ! wp_next_scheduled( 'tsn_daily_cart_cleanup' ) ) {
            wp_schedule_event( time(), 'tsn_daily', 'tsn_daily_cart_cleanup' );
        }
    }

    /**
     * Unschedule cron events on deactivation.
     */
    public function unschedule_cron_events() {
        wp_clear_scheduled_hook( 'tsn_daily_membership_expiry_check' );
        wp_clear_scheduled_hook( 'tsn_hourly_subscription_renewal' );
        wp_clear_scheduled_hook( 'tsn_daily_cart_cleanup' );
    }

    /**
     * Check for expired memberships and notify users.
     */
    public function check_membership_expiry() {
        $memberships = get_posts( array(
            'post_type'      => 'memberships',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        ) );

        foreach ( $memberships as $membership_id ) {
            $expiry_date = get_post_meta( $membership_id, '_tsn_membership_expiry', true );
            if ( ! $expiry_date ) {
                continue;
            }

            $expiry_timestamp = strtotime( $expiry_date );
            $now              = current_time( 'timestamp' );

            if ( $expiry_timestamp < $now ) {
                // Membership expired
                update_post_meta( $membership_id, '_tsn_membership_expired', true );

                $user_id = get_post_meta( $membership_id, '_tsn_membership_user_id', true );
                if ( $user_id ) {
                    $user = get_userdata( $user_id );
                    if ( $user ) {
                        tsn_send_notification_template( 'membership_expired', array(
                            'to'              => $user->user_email,
                            'user_name'       => $user->display_name,
                            'membership_name' => get_the_title( $membership_id ),
                            'membership_id'   => $membership_id,
                        ) );
                    }
                }
            }
        }
    }

    /**
     * Check for subscription renewals.
     */
    public function check_subscription_renewal() {
        $products = get_posts( array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'     => '_tsn_product_type',
                    'value'   => 'tsn_subscription',
                ),
            ),
        ) );

        foreach ( $products as $product ) {
            $product_id = $product->ID;
            $billing_interval = absint( get_post_meta( $product_id, '_tsn_subscription_billing_interval', true ) );
            $billing_period   = sanitize_text_field( get_post_meta( $product_id, '_tsn_subscription_billing_period', true ) );

            if ( ! $billing_interval || ! $billing_period ) {
                continue;
            }

            $subscribers = get_users( array(
                'meta_key'   => '_tsn_user_subscriptions',
                'meta_value' => $product_id,
            ) );

            foreach ( $subscribers as $subscriber ) {
                $last_renewal = get_user_meta( $subscriber->ID, '_tsn_subscription_last_renewal_' . $product_id, true );
                if ( ! $last_renewal ) {
                    continue;
                }

                $next_renewal = $this->calculate_next_renewal( $last_renewal, $billing_interval, $billing_period );
                $now = current_time( 'mysql' );

                if ( $next_renewal <= $now ) {
                    // Process renewal
                    tsn_send_notification_template( 'subscription_renewal', array(
                        'to'                  => $subscriber->user_email,
                        'user_name'           => $subscriber->display_name,
                        'subscription_name'   => get_the_title( $product_id ),
                        'subscription_price'  => get_post_meta( $product_id, '_tsn_subscription_price', true ),
                        'next_billing_date'   => $next_renewal,
                    ) );

                    update_user_meta( $subscriber->ID, '_tsn_subscription_last_renewal_' . $product_id, $next_renewal );
                }
            }
        }
    }

    /**
     * Clean up abandoned carts (older than 24 hours for logged-out users).
     */
    public function cleanup_abandoned_carts() {
        if ( ! class_exists( 'WC_Cart_Session' ) ) {
            return;
        }

        $expired_transients = array();
        $all_transients = array();

        global $wpdb;
        $transients = $wpdb->get_results( $wpdb->prepare(
            "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s",
            '_transient_timeout_wc_cart_%'
        ) );

        $now = time();
        foreach ( $transients as $transient ) {
            if ( $transient->option_value < $now ) {
                $expired_transients[] = str_replace( '_transient_timeout_', '_transient_', $transient->option_name );
                $expired_transients[] = $transient->option_name;
            }
        }

        foreach ( $expired_transients as $transient_name ) {
            delete_transient( str_replace( '_transient_timeout_', '', $transient_name ) );
        }
    }

    /**
     * Calculate next renewal date.
     */
    private function calculate_next_renewal( $last_renewal, $interval, $period ) {
        $timestamp = strtotime( $last_renewal );

        switch ( $period ) {
            case 'day':
                $timestamp = strtotime( "+{$interval} days", $timestamp );
                break;
            case 'week':
                $timestamp = strtotime( "+{$interval} weeks", $timestamp );
                break;
            case 'month':
                $timestamp = strtotime( "+{$interval} months", $timestamp );
                break;
            case 'year':
                $timestamp = strtotime( "+{$interval} years", $timestamp );
                break;
        }

        return date( 'Y-m-d H:i:s', $timestamp );
    }

    /**
     * Activate cron scheduling on theme activation.
     */
    public static function activate() {
        $instance = new self();
        $instance->schedule_cron_events();
    }

    /**
     * Deactivate cron scheduling on theme deactivation.
     */
    public static function deactivate() {
        $instance = new self();
        $instance->unschedule_cron_events();
    }
}

new TSN_Cron_Jobs();

// Schedule on after_switch_theme
add_action( 'after_switch_theme', array( 'TSN_Cron_Jobs', 'activate' ) );
add_action( 'switch_theme', array( 'TSN_Cron_Jobs', 'deactivate' ) );
