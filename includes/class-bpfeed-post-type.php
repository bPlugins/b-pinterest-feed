<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'BPFEED_Post_Type' ) ) {
	/**
	 * The "Pinterest" post type: one post per feed.
	 */
	class BPFEED_Post_Type {

		/**
		 * Hooks.
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'register' ) );
		}

		/**
		 * Registers the post type.
		 */
		public function register() {
			if ( post_type_exists( BPFEED_Options::POST_TYPE ) ) {
				return;
			}

			$labels = apply_filters(
				'bpfeed_post_type_labels',
				array(
					'name'          => esc_html__( 'Pinterest Feeds', 'b-pinterest-feed' ),
					'singular_name' => esc_html__( 'Pinterest Feed', 'b-pinterest-feed' ),
					'menu_name'     => esc_html__( 'Pinterest', 'b-pinterest-feed' ),
					'all_items'     => esc_html__( 'All Feeds', 'b-pinterest-feed' ),
					'add_new'       => esc_html__( 'Add Feed', 'b-pinterest-feed' ),
					'add_new_item'  => esc_html__( 'Add Pinterest Feed', 'b-pinterest-feed' ),
					'edit_item'     => esc_html__( 'Edit Pinterest Feed', 'b-pinterest-feed' ),
					'new_item'      => esc_html__( 'New Pinterest Feed', 'b-pinterest-feed' ),
					'search_items'  => esc_html__( 'Search Pinterest Feeds', 'b-pinterest-feed' ),
					'not_found'     => esc_html__( 'No Pinterest feeds found.', 'b-pinterest-feed' ),
				)
			);

			$args = apply_filters(
				'bpfeed_post_type_args',
				array(
					'labels'              => $labels,
					'description'         => esc_html__( 'Pinterest board feeds, shown with a shortcode.', 'b-pinterest-feed' ),
					'public'              => false,
					'publicly_queryable'  => false,
					'exclude_from_search' => true,
					'has_archive'         => false,
					'query_var'           => false,
					'rewrite'             => false,
					'show_ui'             => current_user_can( 'manage_options' ),
					'show_in_menu'        => true,
					'show_in_nav_menus'   => false,
					'show_in_admin_bar'   => false,
					'show_in_rest'        => false,
					'menu_icon'           => 'dashicons-share',
					'menu_position'       => 26,
					'hierarchical'        => false,
					'supports'            => array( 'title' ),
					'capability_type'     => 'post',
					'map_meta_cap'        => true,
				)
			);

			register_post_type( BPFEED_Options::POST_TYPE, $args );
		}
	}
}
