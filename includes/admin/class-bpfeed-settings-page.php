<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'BPFEED_Settings_Page' ) ) {
	/**
	 * Pinterest → Settings (Codestar Framework). Saved in the option `_kp_pinterest_options`,
	 * as earlier versions did; Codestar saves it only for users with manage_options.
	 */
	class BPFEED_Settings_Page {

		const PAGE = 'bpfeed-settings';

		/**
		 * Hooks.
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'register' ), 1 );
		}

		/**
		 * Registers the page.
		 */
		public function register() {
			if ( ! class_exists( 'CSF' ) ) {
				return;
			}

			$id = BPFEED_Options::SETTINGS;

			CSF::createOptions(
				$id,
				array(
					'framework_title'    => __( 'Pinterest Feed Settings', 'b-pinterest-feed' ),
					'menu_title'         => __( 'Settings', 'b-pinterest-feed' ),
					'menu_slug'          => self::PAGE,
					'menu_type'          => 'submenu',
					'menu_parent'        => 'edit.php?post_type=' . BPFEED_Options::POST_TYPE,
					'menu_capability'    => 'manage_options',
					'show_bar_menu'      => false,
					'show_in_network'    => false,
					'show_search'        => false,
					'show_reset_all'     => false,
					'show_reset_section' => false,
					'show_all_options'   => false,
					'show_footer'        => false,
					'theme'              => 'light',
				)
			);

			CSF::createSection(
				$id,
				array(
					'title'  => __( 'Lightbox', 'b-pinterest-feed' ),
					'fields' => array(
						array(
							'id'       => 'kp-pinterest-allow-popup',
							'type'     => 'switcher',
							'title'    => __( 'Lightbox', 'b-pinterest-feed' ),
							'subtitle' => __( 'Open a larger image when a pin is clicked. When this is off, a click opens the image itself.', 'b-pinterest-feed' ),
							'default'  => true,
							'sanitize' => static function ( $value ) {
								return BPFEED_Options::is_on( $value ) ? '1' : '';
							},
						),
					),
				)
			);
		}
	}
}
