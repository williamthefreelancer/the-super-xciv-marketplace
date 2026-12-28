<?php
/**
 * Email Notifications for Super Ninety Four plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Super Ninety Four Notifications class.
 */
class Super_Ninety_Four_Notifications {

    public function __construct() {
        add_action( 'woocommerce_order_status_completed', array( $this, 'notify_order_completed' ), 10, 1 );
        add_action( 'woocommerce_order_status_processing', array( $this, 'notify_order_processing' ), 10, 1 );
        add_action( 'wp', array( $this, 'maybe_notify_booking' ) );
        add_action( 'wp', array( $this, 'maybe_notify_membership' ) );
    }

    /**
     * Check if notifications are enabled globally.
     */
    private function notifications_enabled() {
        return '1' === get_option( 'super_ninety_four_email_notifications', '0' );
    }

    /**
     * Send booking confirmation email after a booking post is published/updated.
     */
    public function maybe_notify_booking() {
        if ( ! $this->notifications_enabled() ) {
            return;
        }

        $booking_id = isset( $_POST['post_ID'] ) ? absint( $_POST['post_ID'] ) : 0;
        if ( ! $booking_id || 'bookings' !== get_post_type( $booking_id ) ) {
            return;
        }

        if ( '1' === get_post_meta( $booking_id, '_snf_booking_notified', true ) ) {
            return;
        }

        $booking = get_post( $booking_id );
        $to      = get_post_meta( $booking_id, '_snf_booking_email', true );
        if ( ! $to || ! is_email( $to ) ) {
            return;
        }

        $subject = sprintf( __( 'Booking Confirmation - %s', 'super-ninety-four' ), $booking->post_title );
        $message = sprintf(
            __( 'Hello,\n\nYour booking for "%s" has been received. Booking ID: #%d\n\nThank you!', 'super-ninety-four' ),
            $booking->post_title,
            $booking_id
        );

        wp_mail( $to, $subject, $message );
        update_post_meta( $booking_id, '_snf_booking_notified', '1' );
    }

    /**
     * Send membership confirmation email after a membership post is published/updated.
     */
    public function maybe_notify_membership() {
        if ( ! $this->notifications_enabled() ) {
            return;
        }

        $membership_id = isset( $_POST['post_ID'] ) ? absint( $_POST['post_ID'] ) : 0;
        if ( ! $membership_id || 'memberships' !== get_post_type( $membership_id ) ) {
            return;
        }

        if ( '1' === get_post_meta( $membership_id, '_snf_membership_notified', true ) ) {
            return;
        }

        $membership = get_post( $membership_id );
        $to         = get_post_meta( $membership_id, '_snf_membership_email', true );
        if ( ! $to || ! is_email( $to ) ) {
            return;
        }

        $subject = sprintf( __( 'Membership Confirmation - %s', 'super-ninety-four' ), $membership->post_title );
        $message = sprintf(
            __( 'Hello,\n\nYour membership "%s" has been activated. Membership ID: #%d\n\nThank you!', 'super-ninety-four' ),
            $membership->post_title,
            $membership_id
        );

        wp_mail( $to, $subject, $message );
        update_post_meta( $membership_id, '_snf_membership_notified', '1' );
    }

    /**
     * Notify customer when a WooCommerce order is completed.
     */
    public function notify_order_completed( $order_id ) {
        if ( ! $this->notifications_enabled() ) {
            return;
        }

        $this->send_order_email( $order_id, __( 'Order Completed', 'super-ninety-four' ), __( 'Your order #%d has been completed. Thank you for your purchase!', 'super-ninety-four' ) );
    }

    /**
     * Notify customer when a WooCommerce order is processing.
     */
    public function notify_order_processing( $order_id ) {
        if ( ! $this->notifications_enabled() ) {
            return;
        }

        $this->send_order_email( $order_id, __( 'Order Processing', 'super-ninety-four' ), __( 'Your order #%d is now being processed.', 'super-ninety-four' ) );
    }

    /**
     * Send an order-related email.
     */
    private function send_order_email( $order_id, $subject_prefix, $message_format ) {
        if ( ! class_exists( 'WC_Order' ) ) {
            return;
        }

        $order = wc_get_order( $order_id );
        if ( ! $order ) {
            return;
        }

        $to    = $order->get_billing_email();
        if ( ! $to || ! is_email( $to ) ) {
            return;
        }

        $subject = sprintf( '%s - #%d', $subject_prefix, $order_id );
        $message = sprintf( $message_format, $order_id );

        wp_mail( $to, $subject, $message );
    }
}

new Super_Ninety_Four_Notifications();
