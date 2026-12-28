<?php
/**
 * Shortcodes for Super Ninety Four plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Super Ninety Four Shortcodes class.
 */
class Super_Ninety_Four_Shortcodes {

    public function __construct() {
        add_shortcode( 'snf_events', array( $this, 'render_events' ) );
        add_shortcode( 'snf_bookings', array( $this, 'render_bookings' ) );
        add_shortcode( 'snf_memberships', array( $this, 'render_memberships' ) );
        add_shortcode( 'snf_booking_form', array( $this, 'render_booking_form' ) );
        add_shortcode( 'snf_dashboard_stats', array( $this, 'render_dashboard_stats' ) );
    }

    /**
     * Render a list of upcoming events.
     *
     * [snf_events limit="5"]
     */
    public function render_events( $atts ) {
        $atts = shortcode_atts( array(
            'limit' => 5,
        ), $atts, 'snf_events' );

        $limit = absint( $atts['limit'] );
        if ( $limit < 1 ) {
            $limit = 5;
        }

        $events = get_posts( array(
            'post_type'      => 'events',
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
            'orderby'        => 'date',
            'order'          => 'ASC',
        ) );

        if ( empty( $events ) ) {
            return '<p>' . esc_html__( 'No upcoming events.', 'super-ninety-four' ) . '</p>';
        }

        ob_start();
        ?>
        <div class="snf-events-list">
            <h2><?php esc_html_e( 'Upcoming Events', 'super-ninety-four' ); ?></h2>
            <ul class="snf-events-items">
                <?php foreach ( $events as $event ): ?>
                    <li class="snf-event-item">
                        <h3><?php echo esc_html( $event->post_title ); ?></h3>
                        <div class="snf-event-date"><?php echo esc_html( get_post_time( 'F j, Y', false, $event->ID ) ); ?></div>
                        <div class="snf-event-excerpt"><?php echo esc_html( wp_trim_words( $event->post_content, 30 ) ); ?></div>
                        <a href="<?php echo esc_url( get_permalink( $event->ID ) ); ?>" class="snf-event-link"><?php esc_html_e( 'View Event', 'super-ninety-four' ); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <style>
            .snf-events-list { max-width: 800px; margin: 2rem auto; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
            .snf-events-items { list-style: none; padding: 0; margin: 0; }
            .snf-event-item { border: 1px solid #dcdde1; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1rem; background: #fff; }
            .snf-event-item h3 { margin: 0 0 0.5rem; font-size: 1.25rem; color: #23282d; }
            .snf-event-date { font-size: 0.9rem; color: #0073aa; margin-bottom: 0.5rem; display: block; }
            .snf-event-excerpt { font-size: 0.95rem; color: #555; margin-bottom: 1rem; }
            .snf-event-link { display: inline-block; padding: 0.5rem 1rem; background: #0073aa; color: #fff; text-decoration: none; border-radius: 0.25rem; font-size: 0.9rem; }
            .snf-event-link:hover { background: #005a8a; }
        </style>
        <?php
        return ob_get_clean();
    }

    /**
     * Render a list of bookings (admin/editor only).
     *
     * [snf_bookings limit="10"]
     */
    public function render_bookings( $atts ) {
        if ( ! current_user_can( 'edit_posts' ) ) {
            return '<p>' . esc_html__( 'You do not have permission to view bookings.', 'super-ninety-four' ) . '</p>';
        }

        $atts = shortcode_atts( array(
            'limit' => 10,
        ), $atts, 'snf_bookings' );

        $limit = absint( $atts['limit'] );

        $bookings = get_posts( array(
            'post_type'      => 'bookings',
            'post_status'    => 'any',
            'posts_per_page' => $limit,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ) );

        if ( empty( $bookings ) ) {
            return '<p>' . esc_html__( 'No bookings found.', 'super-ninety-four' ) . '</p>';
        }

        ob_start();
        ?>
        <div class="snf-bookings-list">
            <h2><?php esc_html_e( 'Recent Bookings', 'super-ninety-four' ); ?></h2>
            <table class="snf-bookings-table wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'ID', 'super-ninety-four' ); ?></th>
                        <th><?php esc_html_e( 'Title', 'super-ninety-four' ); ?></th>
                        <th><?php esc_html_e( 'Date', 'super-ninety-four' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'super-ninety-four' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $bookings as $booking ): ?>
                        <tr>
                            <td><?php echo esc_html( $booking->ID ); ?></td>
                            <td><?php echo esc_html( $booking->post_title ); ?></td>
                            <td><?php echo esc_html( get_post_time( 'F j, Y', false, $booking->ID ) ); ?></td>
                            <td><?php echo esc_html( $booking->post_status ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render a list of memberships.
     *
     * [snf_memberships limit="5"]
     */
    public function render_memberships( $atts ) {
        $atts = shortcode_atts( array(
            'limit' => 5,
        ), $atts, 'snf_memberships' );

        $limit = absint( $atts['limit'] );

        $memberships = get_posts( array(
            'post_type'      => 'memberships',
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
            'orderby'        => 'date',
            'order'          => 'ASC',
        ) );

        if ( empty( $memberships ) ) {
            return '<p>' . esc_html__( 'No memberships found.', 'super-ninety-four' ) . '</p>';
        }

        ob_start();
        ?>
        <div class="snf-memberships-list">
            <h2><?php esc_html_e( 'Memberships', 'super-ninety-four' ); ?></h2>
            <ul class="snf-memberships-items">
                <?php foreach ( $memberships as $membership ): ?>
                    <li class="snf-membership-item">
                        <h3><?php echo esc_html( $membership->post_title ); ?></h3>
                        <div class="snf-membership-excerpt"><?php echo esc_html( wp_trim_words( $membership->post_content, 25 ) ); ?></div>
                        <a href="<?php echo esc_url( get_permalink( $membership->ID ) ); ?>" class="snf-membership-link"><?php esc_html_e( 'View Membership', 'super-ninety-four' ); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render a frontend booking form.
     *
     * [snf_booking_form]
     */
    public function render_booking_form() {
        ob_start();
        ?>
        <div class="snf-booking-form-wrap">
            <h2><?php esc_html_e( 'New Booking', 'super-ninety-four' ); ?></h2>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="snf_create_booking" />
                <?php wp_nonce_field( 'snf_create_booking', 'snf_booking_nonce' ); ?>

                <p class="snf-form-field">
                    <label for="snf_booking_title"><?php esc_html_e( 'Event / Service', 'super-ninety-four' ); ?></label><br />
                    <input type="text" name="snf_booking_title" id="snf_booking_title" class="regular-text" required />
                </p>

                <p class="snf-form-field">
                    <label for="snf_booking_email"><?php esc_html_e( 'Email Address', 'super-ninety-four' ); ?></label><br />
                    <input type="email" name="snf_booking_email" id="snf_booking_email" class="regular-text" required />
                </p>

                <p class="snf-form-field">
                    <label for="snf_booking_date"><?php esc_html_e( 'Booking Date', 'super-ninety-four' ); ?></label><br />
                    <input type="date" name="snf_booking_date" id="snf_booking_date" class="regular-text" required />
                </p>

                <p class="snf-form-field">
                    <label for="snf_booking_notes"><?php esc_html_e( 'Notes', 'super-ninety-four' ); ?></label><br />
                    <textarea name="snf_booking_notes" id="snf_booking_notes" class="regular-text"></textarea>
                </p>

                <p class="snf-form-submit">
                    <button type="submit" class="button button-primary"><?php esc_html_e( 'Submit Booking', 'super-ninety-four' ); ?></button>
                </p>
            </form>
        </div>
        <style>
            .snf-booking-form-wrap { max-width: 600px; margin: 2rem auto; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
            .snf-form-field { margin-bottom: 1rem; }
            .snf-form-field label { display: block; margin-bottom: 0.25rem; font-weight: 600; color: #23282d; }
            .snf-form-field input, .snf-form-field textarea { width: 100%; padding: 0.5rem; border: 1px solid #dcdde1; border-radius: 0.25rem; box-sizing: border-box; }
            .snf-form-submit { margin-top: 1rem; }
        </style>
        <?php
        return ob_get_clean();
    }

    /**
     * Render dashboard statistics as a shortcode.
     *
     * [snf_dashboard_stats]
     */
    public function render_dashboard_stats() {
        $post_types = array( 'events', 'bookings', 'ticket-addons', 'upsells', 'vendors', 'directories', 'memberships' );
        $stats      = array();

        foreach ( $post_types as $pt ) {
            $counts = wp_count_posts( $pt );
            $stats[ $pt ] = isset( $counts->publish ) ? (int) $counts->publish : 0;
        }

        ob_start();
        ?>
        <div class="snf-stats-grid">
            <?php foreach ( $stats as $pt => $count ): ?>
                <div class="snf-stat-card">
                    <h3><?php echo esc_html( ucfirst( str_replace( '-', ' ', $pt ) ) ); ?></h3>
                    <p class="snf-stat-count"><?php echo esc_html( $count ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <style>
            .snf-stats-grid { display: flex; flex-wrap: wrap; gap: 1rem; margin: 1rem 0; }
            .snf-stat-card { flex: 1 1 120px; background: #f7f8f9; border: 1px solid #dcdde1; border-radius: 0.5rem; padding: 1rem; text-align: center; }
            .snf-stat-card h3 { margin: 0 0 0.5rem; font-size: 0.9rem; color: #23282d; text-transform: uppercase; }
            .snf-stat-count { font-size: 1.75rem; font-weight: 700; color: #0073aa; margin: 0; }
        </style>
        <?php
        return ob_get_clean();
    }
}

new Super_Ninety_Four_Shortcodes();

/**
 * Handle frontend booking form submission via admin-post.
 */
function snf_create_booking_handler() {
    if ( ! isset( $_POST['snf_booking_nonce'] ) || ! wp_verify_nonce( $_POST['snf_booking_nonce'], 'snf_create_booking' ) ) {
        wp_die( esc_html__( 'Security check failed.', 'super-ninety-four' ) );
    }

    $title   = sanitize_text_field( $_POST['snf_booking_title'] ?? '' );
    $email   = sanitize_email( $_POST['snf_booking_email'] ?? '' );
    $date    = sanitize_text_field( $_POST['snf_booking_date'] ?? '' );
    $notes   = sanitize_textarea_field( $_POST['snf_booking_notes'] ?? '' );

    if ( ! $title || ! $email || ! $date ) {
        wp_die( esc_html__( 'Please fill in all required fields.', 'super-ninety-four' ) );
    }

    $booking_id = wp_insert_post( array(
        'post_type'   => 'bookings',
        'post_status' => 'pending',
    ) );

    update_post_meta( $booking_id, '_snf_booking_email', $email );
    update_post_meta( $booking_id, '_snf_booking_date', $date );
    update_post_meta( $booking_id, '_snf_booking_notes', $notes );

    wp_redirect( add_query_arg( 'snf_booking', 'success', wp_get_referer() ?? home_url() ) );
    exit;
}
add_action( 'admin_post_snf_create_booking', 'snf_create_booking_handler' );
add_action( 'admin_post_nopriv_snf_create_booking', 'snf_create_booking_handler' );
