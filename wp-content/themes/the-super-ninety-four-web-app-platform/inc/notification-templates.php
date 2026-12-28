<?php
/**
 * Email notification templates for the TSN theme.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * TSN Notification Templates class.
 */
class TSN_Notification_Templates {

    private $templates = array();

    public function __construct() {
        $this->register_templates();

        add_action( 'tsn_send_notification_template', array( $this, 'send' ), 10, 2 );
    }

    /**
     * Register all notification templates.
     */
    private function register_templates() {
        $this->templates['order_completed'] = array(
            'subject' => __( 'Your order #%d has been completed', 'the-super-ninety-four-web-app-platform' ),
            'template' => $this->get_template_html( 'order_completed' ),
            'plain'    => $this->get_template_plain( 'order_completed' ),
        );

        $this->templates['order_processing'] = array(
            'subject' => __( 'Your order #%d is now processing', 'the-super-ninety-four-web-app-platform' ),
            'template' => $this->get_template_html( 'order_processing' ),
            'plain'    => $this->get_template_plain( 'order_processing' ),
        );

        $this->templates['order_cancelled'] = array(
            'subject' => __( 'Your order #%d has been cancelled', 'the-super-ninety-four-web-app-platform' ),
            'template' => $this->get_template_html( 'order_cancelled' ),
            'plain'    => $this->get_template_plain( 'order_cancelled' ),
        );

        $this->templates['membership_activated'] = array(
            'subject' => __( 'Your membership "%s" has been activated', 'the-super-ninety-four-web-app-platform' ),
            'template' => $this->get_template_html( 'membership_activated' ),
            'plain'    => $this->get_template_plain( 'membership_activated' ),
        );

        $this->templates['membership_expired'] = array(
            'subject' => __( 'Your membership "%s" has expired', 'the-super-ninety-four-web-app-platform' ),
            'template' => $this->get_template_html( 'membership_expired' ),
            'plain'    => $this->get_template_plain( 'membership_expired' ),
        );

        $this->templates['subscription_renewal'] = array(
            'subject' => __( 'Your subscription "%s" is up for renewal', 'the-super-ninety-four-web-app-platform' ),
            'template' => $this->get_template_html( 'subscription_renewal' ),
            'plain'    => $this->get_template_plain( 'subscription_renewal' ),
        );

        $this->templates['booking_confirmed'] = array(
            'subject' => __( 'Booking Confirmation - %s', 'the-super-ninety-four-web-app-platform' ),
            'template' => $this->get_template_html( 'booking_confirmed' ),
            'plain'    => $this->get_template_plain( 'booking_confirmed' ),
        );
    }

    /**
     * Send a notification using a registered template.
     */
    public function send( $template_key, $data ) {
        if ( ! isset( $this->templates[ $template_key ] ) ) {
            return new WP_Error( 'invalid_template', __( 'Notification template not found.', 'the-super-ninety-four-web-app-platform' ) );
        }

        $template = $this->templates[ $template_key ];

        $subject = vsprintf( $template['subject'], $data );
        $message_html = $this->render_template( $template['template'], $data );
        $message_plain = $this->render_template( $template['plain'], $data );

        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo( 'name' ) . ' <' . get_option( 'admin_email' ) . '>',
        );

        return wp_mail( $data['to'] ?? '', $subject, $message_html, $headers );
    }

    /**
     * Render a template string with data placeholders.
     */
    private function render_template( $template, $data ) {
        $output = $template;

        foreach ( $data as $key => $value ) {
            $output = str_replace( '{{ ' . $key . ' }}', esc_html( $value ), $output );
        }

        return $output;
    }

    /**
     * Get HTML template content by name.
     */
    private function get_template_html( $name ) {
        $templates = array(
            'order_completed' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Order Completed</title>
                    <style>
                        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #0F172A; color: #fff; padding: 20px; text-align: center; }
                        .content { background: #fff; padding: 20px; border: 1px solid #e2e8f0; }
                        .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #666; }
                        .btn { background: #D4AF37; color: #0F172A; padding: 12px 24px; text-decoration: none; border-radius: 6px; display: inline-block; font-weight: 600; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>Order Completed {{ order_id }}</h1>
                        </div>
                        <div class="content">
                            <p>Hello {{ customer_name }},</p>
                            <p>Your order #{{ order_id }} has been completed and is being processed.</p>
                            <p><strong>Order Total:</strong> {{ order_total }}</p>
                            <a href="{{ order_url }}" class="btn">View Order</a>
                        </div>
                        <div class="footer">
                            <p>Thank you for shopping with {{ site_name }}.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            'order_processing' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Order Processing</title>
                    <style>
                        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #0F172A; color: #fff; padding: 20px; text-align: center; }
                        .content { background: #fff; padding: 20px; border: 1px solid #e2e8f0; }
                        .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>Order Processing {{ order_id }}</h1>
                        </div>
                        <div class="content">
                            <p>Hello {{ customer_name }},</p>
                            <p>Your order #{{ order_id }} is now being processed.</p>
                            <p>You will receive another notification when your order is completed.</p>
                        </div>
                        <div class="footer">
                            <p>Thank you for shopping with {{ site_name }}.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            'order_cancelled' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Order Cancelled</title>
                    <style>
                        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #dc2626; color: #fff; padding: 20px; text-align: center; }
                        .content { background: #fff; padding: 20px; border: 1px solid #e2e8f0; }
                        .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>Order Cancelled {{ order_id }}</h1>
                        </div>
                        <div class="content">
                            <p>Hello {{ customer_name }},</p>
                            <p>Your order #{{ order_id }} has been cancelled.</p>
                            <p>If you did not request this cancellation, please contact support immediately.</p>
                        </div>
                        <div class="footer">
                            <p>Thank you for shopping with {{ site_name }}.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            'membership_activated' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Membership Activated</title>
                    <style>
                        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #0F172A; color: #fff; padding: 20px; text-align: center; }
                        .content { background: #fff; padding: 20px; border: 1px solid #e2e8f0; }
                        .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>Membership Activated</h1>
                        </div>
                        <div class="content">
                            <p>Hello {{ user_name }},</p>
                            <p>Your membership "{{ membership_name }}" has been activated successfully.</p>
                            <p><strong>Membership Level:</strong> {{ membership_level }}</p>
                            <p>Welcome to {{ site_name }}!</p>
                        </div>
                        <div class="footer">
                            <p>Thank you for joining {{ site_name }}.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            'membership_expired' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Membership Expired</title>
                    <style>
                        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #d97706; color: #fff; padding: 20px; text-align: center; }
                        .content { background: #fff; padding: 20px; border: 1px solid #e2e8f0; }
                        .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>Membership Expired</h1>
                        </div>
                        <div class="content">
                            <p>Hello {{ user_name }},</p>
                            <p>Your membership "{{ membership_name }}" has expired.</p>
                            <p>Renew your membership to continue accessing member-only content.</p>
                            <a href="{{ renewal_url }}" class="btn">Renew Membership</a>
                        </div>
                        <div class="footer">
                            <p>Thank you for being a member of {{ site_name }}.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            'subscription_renewal' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Subscription Renewal</title>
                    <style>
                        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #0F172A; color: #fff; padding: 20px; text-align: center; }
                        .content { background: #fff; padding: 20px; border: 1px solid #e2e8f0; }
                        .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>Subscription Renewal</h1>
                        </div>
                        <div class="content">
                            <p>Hello {{ user_name }},</p>
                            <p>Your subscription "{{ subscription_name }}" is up for renewal on {{ next_billing_date }}.</p>
                            <p><strong>Renewal Amount:</strong> {{ subscription_price }}</p>
                            <a href="{{ renewal_url }}" class="btn">Manage Subscription</a>
                        </div>
                        <div class="footer">
                            <p>Thank you for subscribing to {{ site_name }}.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
            'booking_confirmed' => '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Booking Confirmation</title>
                    <style>
                        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #0F172A; color: #fff; padding: 20px; text-align: center; }
                        .content { background: #fff; padding: 20px; border: 1px solid #e2e8f0; }
                        .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>Booking Confirmed</h1>
                        </div>
                        <div class="content">
                            <p>Hello {{ customer_name }},</p>
                            <p>Your booking for "{{ booking_name }}" (Booking ID: #{{ booking_id }}) has been confirmed.</p>
                            <p>Thank you for booking with {{ site_name }}!</p>
                        </div>
                        <div class="footer">
                            <p>We look forward to seeing you.</p>
                        </div>
                    </div>
                </body>
                </html>
            ',
        );

        return $templates[ $name ] ?? '';
    }

    /**
     * Get plain text template content by name.
     */
    private function get_template_plain( $name ) {
        $plain_templates = array(
            'order_completed' => "Order Completed #{{ order_id }}\n\nHello {{ customer_name }},\n\nYour order #{{ order_id }} has been completed and is being processed.\n\nOrder Total: {{ order_total }}\n\nView Order: {{ order_url }}\n\nThank you for shopping with {{ site_name }}.",
            'order_processing' => "Order Processing #{{ order_id }}\n\nHello {{ customer_name }},\n\nYour order #{{ order_id }} is now being processed.\n\nYou will receive another notification when your order is completed.\n\nThank you for shopping with {{ site_name }}.",
            'order_cancelled' => "Order Cancelled #{{ order_id }}\n\nHello {{ customer_name }},\n\nYour order #{{ order_id }} has been cancelled.\n\nIf you did not request this cancellation, please contact support immediately.\n\nThank you for shopping with {{ site_name }}.",
            'membership_activated' => "Membership Activated\n\nHello {{ user_name }},\n\nYour membership \"{{ membership_name }}\" has been activated successfully.\n\nMembership Level: {{ membership_level }}\n\nWelcome to {{ site_name }}!",
            'membership_expired' => "Membership Expired\n\nHello {{ user_name }},\n\nYour membership \"{{ membership_name }}\" has expired.\n\nRenew your membership to continue accessing member-only content.\n\nRenew: {{ renewal_url }}\n\nThank you for being a member of {{ site_name }}.",
            'subscription_renewal' => "Subscription Renewal\n\nHello {{ user_name }},\n\nYour subscription \"{{ subscription_name }}\" is up for renewal on {{ next_billing_date }}.\n\nRenewal Amount: {{ subscription_price }}\n\nManage Subscription: {{ renewal_url }}\n\nThank you for subscribing to {{ site_name }}.",
            'booking_confirmed' => "Booking Confirmed\n\nHello {{ customer_name }},\n\nYour booking for \"{{ booking_name }}\" (Booking ID: #{{ booking_id }}) has been confirmed.\n\nThank you for booking with {{ site_name }}!",
        );

        return $plain_templates[ $name ] ?? '';
    }
}

/**
 * Helper function to send a notification template.
 */
function tsn_send_notification_template( $template_key, $data ) {
    static $notifications = null;

    if ( null === $notifications ) {
        $notifications = new TSN_Notification_Templates();
    }

    return $notifications->send( $template_key, $data );
}

new TSN_Notification_Templates();
