<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class SNF_Widget_Hero_Banner extends WP_Widget {
    public function __construct() {
        parent::__construct( 'snf_hero_banner', __( 'SNF Hero Banner', 'super-ninety-four' ) );
    }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        echo '<section class="snf-hero" style="background:#FFFFFF;color:#0F172A;padding:3rem 1.5rem;text-align:center;">';
        echo '<h1 style="color:#0F172A;">' . esc_html( get_bloginfo( 'name' ) ) . '</h1>';
        echo '<p style="color:#0F172A;">' . esc_html( get_bloginfo( 'description' ) ) . '</p>';
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Featured_Events extends WP_Widget {
    public function __construct() {
        parent::__construct( 'snf_featured_events', __( 'SNF Featured Events', 'super-ninety-four' ) );
    }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        $q = new WP_Query( array( 'post_type' => 'events', 'posts_per_page' => 3 ) );
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Featured Events', 'super-ninety-four' ) . '</h2>';
        if ( $q->have_posts() ) {
            echo '<ul>';
            while ( $q->have_posts() ) { $q->the_post();
                echo '<li><a href="' . esc_url( get_permalink() ) . '" style="color:#D4AF37;">' . esc_html( get_the_title() ) . '</a></li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        } else {
            echo '<p>' . esc_html__( 'No events found.', 'super-ninety-four' ) . '</p>';
        }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Upcoming_Bookings extends WP_Widget {
    public function __construct() {
        parent::__construct( 'snf_upcoming_bookings', __( 'SNF Upcoming Bookings', 'super-ninety-four' ) );
    }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        $q = new WP_Query( array( 'post_type' => 'bookings', 'posts_per_page' => 5, 'orderby' => 'date', 'order' => 'DESC' ) );
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Upcoming Bookings', 'super-ninety-four' ) . '</h2>';
        if ( $q->have_posts() ) {
            echo '<ul>';
            while ( $q->have_posts() ) { $q->the_post();
                echo '<li>' . esc_html( get_the_title() ) . ' <span style="color:#10B981;">' . esc_html( get_the_date() ) . '</span></li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        } else {
            echo '<p>' . esc_html__( 'No bookings found.', 'super-ninety-four' ) . '</p>';
        }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Membership_CTA extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_membership_cta', __( 'SNF Membership CTA', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        echo '<section style="background:#D4AF37;color:#0F172A;padding:1.5rem;text-align:center;border-radius:0.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Become a Member', 'super-ninety-four' ) . '</h2>';
        echo '<p style="color:#0F172A;">' . esc_html__( 'Unlock exclusive events and discounts.', 'super-ninety-four' ) . '</p>';
        echo '<a href="' . esc_url( home_url( '/memberships' ) ) . '" style="display:inline-block;background:#0F172A;color:#FFFFFF;padding:0.5rem 1rem;border-radius:0.25rem;">' . esc_html__( 'Join Now', 'super-ninety-four' ) . '</a>';
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Vendor_Spotlight extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_vendor_spotlight', __( 'SNF Vendor Spotlight', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        $q = new WP_Query( array( 'post_type' => 'vendors', 'posts_per_page' => 3 ) );
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Vendor Spotlight', 'super-ninety-four' ) . '</h2>';
        if ( $q->have_posts() ) {
            echo '<ul>';
            while ( $q->have_posts() ) { $q->the_post();
                echo '<li><a href="' . esc_url( get_permalink() ) . '" style="color:#D4AF37;">' . esc_html( get_the_title() ) . '</a></li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        } else { echo '<p>' . esc_html__( 'No vendors found.', 'super-ninety-four' ) . '</p>'; }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Directory_Search extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_directory_search', __( 'SNF Directory Search', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Search Directory', 'super-ninety-four' ) . '</h2>';
        echo '<form role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '">';
        echo '<input type="search" name="s" placeholder="' . esc_attr__( 'Search...', 'super-ninety-four' ) . '" style="padding:0.5rem;border:1px solid #E2E8F0;border-radius:0.25rem;" />';
        echo '<input type="hidden" name="post_type" value="directories" />';
        echo '<button type="submit" style="background:#0F172A;color:#FFFFFF;padding:0.5rem 1rem;border:none;border-radius:0.25rem;margin-left:0.5rem;">' . esc_html__( 'Search', 'super-ninety-four' ) . '</button>';
        echo '</form>';
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Upsell_Cards extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_upsell_cards', __( 'SNF Upsell Cards', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        $q = new WP_Query( array( 'post_type' => 'upsells', 'posts_per_page' => 3 ) );
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Recommended Add-ons', 'super-ninety-four' ) . '</h2>';
        if ( $q->have_posts() ) {
            echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;">';
            while ( $q->have_posts() ) { $q->the_post();
                echo '<div style="border:1px solid #E2E8F0;border-radius:0.5rem;padding:1rem;"><strong style="color:#0F172A;">' . esc_html( get_the_title() ) . '</strong></div>';
            }
            echo '</div>';
            wp_reset_postdata();
        } else { echo '<p>' . esc_html__( 'No upsells found.', 'super-ninety-four' ) . '</p>'; }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Ticket_Addons_Grid extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_ticket_addons_grid', __( 'SNF Ticket Addons Grid', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        $q = new WP_Query( array( 'post_type' => 'ticket-addons', 'posts_per_page' => 6 ) );
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Ticket Add-ons', 'super-ninety-four' ) . '</h2>';
        if ( $q->have_posts() ) {
            echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;">';
            while ( $q->have_posts() ) { $q->the_post();
                echo '<div style="border:1px solid #E2E8F0;border-radius:0.5rem;padding:1rem;"><strong style="color:#0F172A;">' . esc_html( get_the_title() ) . '</strong></div>';
            }
            echo '</div>';
            wp_reset_postdata();
        } else { echo '<p>' . esc_html__( 'No ticket addons found.', 'super-ninety-four' ) . '</p>'; }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_WooCommerce_Products extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_woo_products', __( 'SNF WooCommerce Products', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        if ( ! class_exists( 'WooCommerce' ) ) { echo $args['after_widget']; return; }
        $q = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 4 ) );
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Products', 'super-ninety-four' ) . '</h2>';
        if ( $q->have_posts() ) {
            echo '<ul>';
            while ( $q->have_posts() ) { $q->the_post();
                echo '<li><a href="' . esc_url( get_permalink() ) . '" style="color:#D4AF37;">' . esc_html( get_the_title() ) . '</a></li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        } else { echo '<p>' . esc_html__( 'No products found.', 'super-ninety-four' ) . '</p>'; }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Cart_Summary extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_cart_summary', __( 'SNF Cart Summary', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Cart', 'super-ninety-four' ) . '</h2>';
        if ( function_exists( 'WC' ) && WC()->cart ) {
            echo '<p style="color:#0F172A;">' . sprintf( esc_html__( 'Items: %d', 'super-ninety-four' ), WC()->cart->get_cart_contents_count() ) . '</p>';
            echo '<p style="color:#10B981;font-weight:700;">' . WC()->cart->get_cart_total() . '</p>';
        } else {
            echo '<p>' . esc_html__( 'Cart unavailable.', 'super-ninety-four' ) . '</p>';
        }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Recent_Posts extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_recent_posts', __( 'SNF Recent Posts', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        $q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 5 ) );
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">';
        echo '<h2 style="color:#0F172A;">' . esc_html__( 'Recent Posts', 'super-ninety-four' ) . '</h2>';
        if ( $q->have_posts() ) {
            echo '<ul>';
            while ( $q->have_posts() ) { $q->the_post();
                echo '<li><a href="' . esc_url( get_permalink() ) . '" style="color:#D4AF37;">' . esc_html( get_the_title() ) . '</a></li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        } else { echo '<p>' . esc_html__( 'No posts found.', 'super-ninety-four' ) . '</p>'; }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_Invite_Form_CTA extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_invite_form_cta', __( 'SNF Invite Form CTA', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        echo '<section style="background:#0F172A;color:#FFFFFF;padding:1.5rem;text-align:center;border-radius:0.5rem;">';
        echo '<h2 style="color:#FFFFFF;">' . esc_html__( 'Invite a Friend', 'super-ninety-four' ) . '</h2>';
        echo '<p style="color:#FFFFFF;">' . esc_html__( 'Share Super Ninety Four with your network.', 'super-ninety-four' ) . '</p>';
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

class SNF_Widget_User_Profile_Card extends WP_Widget {
    public function __construct() { parent::__construct( 'snf_user_profile_card', __( 'SNF User Profile Card', 'super-ninety-four' ) ); }
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        echo '<section style="background:#FFFFFF;color:#0F172A;padding:1.5rem;border:1px solid #E2E8F0;border-radius:0.5rem;">';
        if ( is_user_logged_in() ) {
            $u = wp_get_current_user();
            echo '<p style="color:#0F172A;font-weight:700;">' . esc_html( $u->display_name ) . '</p>';
            echo '<p style="color:#0F172A;">' . esc_html( $u->user_email ) . '</p>';
        } else {
            echo '<p style="color:#0F172A;">' . esc_html__( 'Please log in.', 'super-ninety-four' ) . '</p>';
        }
        echo '</section>';
        echo $args['after_widget'];
    }
    public function form( $instance ) {}
    public function update( $new, $old ) { return $new; }
}

add_action( 'widgets_init', function () {
    register_widget( 'SNF_Widget_Hero_Banner' );
    register_widget( 'SNF_Widget_Featured_Events' );
    register_widget( 'SNF_Widget_Upcoming_Bookings' );
    register_widget( 'SNF_Widget_Membership_CTA' );
    register_widget( 'SNF_Widget_Vendor_Spotlight' );
    register_widget( 'SNF_Widget_Directory_Search' );
    register_widget( 'SNF_Widget_Upsell_Cards' );
    register_widget( 'SNF_Widget_Ticket_Addons_Grid' );
    register_widget( 'SNF_Widget_WooCommerce_Products' );
    register_widget( 'SNF_Widget_Cart_Summary' );
    register_widget( 'SNF_Widget_Recent_Posts' );
    register_widget( 'SNF_Widget_Invite_Form_CTA' );
    register_widget( 'SNF_Widget_User_Profile_Card' );
} );