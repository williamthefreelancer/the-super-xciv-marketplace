<?php
/**
 * REST API endpoints for Super Ninety Four plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Super Ninety Four REST API class.
 */
class Super_Ninety_Four_REST_API {

    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }

    /**
     * Register all custom REST routes.
     */
    public function register_routes() {
        $post_types = array( 'events', 'bookings', 'memberships', 'ticket-addons', 'upsells', 'vendors', 'directories' );

        foreach ( $post_types as $post_type ) {
            $post_type_obj = get_post_type_object( $post_type );
            if ( ! $post_type_obj || ! $post_type_obj->show_in_rest ) {
                continue;
            }

            $namespace = 'snf/v1';
            $base      = $post_type;

            $list_callback    = function ( $request ) use ( $post_type ) {
                return $this->get_items( $request, $post_type );
            };
            $create_callback  = function ( $request ) use ( $post_type ) {
                return $this->create_item( $request, $post_type );
            };
            $item_callback    = function ( $request ) use ( $post_type ) {
                return $this->get_item( $request, $post_type );
            };

            $can_create_callback = function () {
                return current_user_can( 'edit_posts' );
            };

            register_rest_route( $namespace, '/' . $base, array(
                array(
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => $list_callback,
                    'permission_callback' => '__return_true',
                    'args'                => $this->get_common_args(),
                ),
                array(
                    'methods'             => WP_REST_Server::CREATABLE,
                    'callback'            => $create_callback,
                    'permission_callback' => $can_create_callback,
                    'args'                => $this->get_creation_args(),
                ),
            ) );

            register_rest_route( $namespace, '/' . $base . '/(?P<id>\d+)', array(
                array(
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => $item_callback,
                    'permission_callback' => '__return_true',
                    'args'                => array(
                        'id' => array(
                            'description' => __( 'Unique identifier for the item.', 'super-ninety-four' ),
                            'type'        => 'integer',
                            'required'    => true,
                        ),
                    ),
                ),
            ) );
        }

        register_rest_route( 'snf/v1', '/dashboard/stats', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( $this, 'get_dashboard_stats' ),
            'permission_callback' => '__return_true',
        ) );
    }

    /**
     * Common query arguments for list endpoints.
     */
    private function get_common_args() {
        return array(
            'page'     => array(
                'description' => __( 'Current page of the collection.', 'super-ninety-four' ),
                'type'        => 'integer',
                'default'     => 1,
                'minimum'     => 1,
            ),
            'per_page' => array(
                'description' => __( 'Maximum number of items to return.', 'super-ninety-four' ),
                'type'        => 'integer',
                'default'     => 10,
                'minimum'     => 1,
                'maximum'     => 100,
            ),
            'search'   => array(
                'description' => __( 'Search term.', 'super-ninety-four' ),
                'type'        => 'string',
            ),
            'status'   => array(
                'description' => __( 'Limit results to posts with a specific status.', 'super-ninety-four' ),
                'type'        => 'string',
                'default'     => 'publish',
            ),
        );
    }

    /**
     * Arguments for item creation endpoints.
     */
    private function get_creation_args() {
        return array(
            'title'   => array(
                'description' => __( 'Item title.', 'super-ninety-four' ),
                'type'        => 'string',
                'required'    => true,
            ),
            'content' => array(
                'description' => __( 'Item content.', 'super-ninety-four' ),
                'type'        => 'string',
            ),
            'status'  => array(
                'description' => __( 'Item status.', 'super-ninety-four' ),
                'type'        => 'string',
                'default'     => 'pending',
                'enum'        => array( 'publish', 'pending', 'draft', 'private' ),
            ),
        );
    }

    /**
     * Get a list of items for a post type.
     */
    public function get_items( $request, $post_type ) {
        if ( ! post_type_exists( $post_type ) ) {
            return new WP_Error( 'invalid_post_type', __( 'Invalid post type.', 'super-ninety-four' ), array( 'status' => 400 ) );
        }

        $args = array(
            'post_type'      => $post_type,
            'post_status'    => $request->get_param( 'status' ),
            'posts_per_page' => absint( $request->get_param( 'per_page') ),
            'paged'          => absint( $request->get_param( 'page') ),
            'fields'         => 'ids',
        );

        if ( $request->get_param( 'search') ) {
            $args['s'] = sanitize_text_field( $request->get_param( 'search') );
        }

        $query = new WP_Query( $args );
        $items = array();

        foreach ( $query->posts as $post_id ) {
            $items[] = $this->format_item( $post_id );
        }

        return rest_ensure_response( array(
            'items'       => $items,
            'total'       => $query->found_posts,
            'total_pages' => $query->max_num_pages,
        ) );
    }

    /**
     * Get a single item by ID.
     */
    public function get_item( $request, $post_type ) {
        $id = absint( $request->get_param( 'id' ) );

        if ( ! post_type_exists( $post_type ) ) {
            return new WP_Error( 'invalid_post_type', __( 'Invalid post type.', 'super-ninety-four' ), array( 'status' => 400 ) );
        }

        $post = get_post( $id );
        if ( ! $post || $post->post_type !== $post_type ) {
            return new WP_Error( 'not_found', __( 'Item not found.', 'super-ninety-four' ), array( 'status' => 404 ) );
        }

        return rest_ensure_response( $this->format_item( $id ) );
    }

    /**
     * Create a new item.
     */
    public function create_item( $request, $post_type ) {
        if ( ! post_type_exists( $post_type ) ) {
            return new WP_Error( 'invalid_post_type', __( 'Invalid post type.', 'super-ninety-four' ), array( 'status' => 400 ) );
        }

        $post_id = wp_insert_post( array(
            'post_type'   => $post_type,
            'post_title'  => sanitize_text_field( $request->get_param( 'title' ) ),
            'post_content'=> sanitize_textarea_field( $request->get_param( 'content' ) ),
            'post_status' => $request->get_param( 'status' ),
        ) );

        if ( is_wp_error( $post_id ) ) {
            return $post_id;
        }

        return rest_ensure_response( $this->format_item( $post_id ), 201 );
    }

    /**
     * Format a post into a REST response array.
     */
    private function format_item( $post_id ) {
        $post = get_post( $post_id );
        if ( ! $post ) {
            return array();
        }

        return array(
            'id'     => $post->ID,
            'title'  => $post->post_title,
            'content'=> $post->post_content,
            'status' => $post->post_status,
            'date'   => $post->post_date,
            'link'   => get_permalink( $post_id ),
            'meta'   => get_post_meta( $post_id ),
        );
    }

    /**
     * Return dashboard statistics for the REST API.
     */
    public function get_dashboard_stats() {
        $post_types = array( 'events', 'bookings', 'ticket-addons', 'upsells', 'vendors', 'directories', 'memberships' );
        $stats      = array();

        foreach ( $post_types as $pt ) {
            $counts = wp_count_posts( $pt );
            $stats[ $pt ] = array(
                'publish' => isset( $counts->publish ) ? (int) $counts->publish : 0,
                'draft'   => isset( $counts->draft ) ? (int) $counts->draft : 0,
                'total'   => (int) $counts->pending + (int) $counts->publish + (int) $counts->draft + (int) $counts->trash,
            );
        }

        return rest_ensure_response( $stats );
    }
}

new Super_Ninety_Four_REST_API();
