<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'BPFEED_Options' ) ) {
	/**
	 * Feed settings: field definitions, defaults and sanitizing.
	 *
	 * Feed settings are stored per feed in the post meta `kp_pinterest_options`,
	 * the global settings in the option `_kp_pinterest_options` (the keys 1.1.x used).
	 */
	class BPFEED_Options {

		const POST_TYPE   = 'kpp_pinterest';
		const META_KEY    = 'kp_pinterest_options';
		const SETTINGS    = '_kp_pinterest_options';
		const SHORTCODE   = 'pinterest';
		const BORDER_KEYS = array( 'top', 'right', 'bottom', 'left' );

		/**
		 * Choice lists. Labels are added by the meta box.
		 *
		 * @return array
		 */
		public static function choices() {
			return array(
				'layout'  => array( 'default', 'masonry', 'slider', 'justified' ),
				'effect'  => array( 'none', 'fade', 'flip', 'cards' ),
				'lastrow' => array( 'nojustify', 'justify', 'center', 'right' ),
				'ratio'   => array( 'landscape', 'horizontal', 'square', 'vertical', 'potrait' ),
				'columns' => array( '1', '2', '3', '4', '5' ),
				'border'  => array( 'none', 'solid', 'dashed', 'dotted', 'double', 'inset', 'outset', 'groove', 'ridge' ),
			);
		}

		/**
		 * Field types and limits, keyed by the stored option name.
		 *
		 * @return array
		 */
		public static function fields() {
			return array(
				'kp-pinterest-username'       => array( 'type' => 'slug', 'default' => '' ),
				'kp-pinterest-boardName'      => array( 'type' => 'slug', 'default' => '' ),
				'layout'                      => array( 'type' => 'choice', 'choices' => 'layout', 'default' => 'default' ),
				'column'                      => array( 'type' => 'choice', 'choices' => 'columns', 'default' => '4' ),
				'col_tablet'                  => array( 'type' => 'choice', 'choices' => 'columns', 'default' => '2' ),
				'col_mobile'                  => array( 'type' => 'choice', 'choices' => 'columns', 'default' => '1' ),
				'masonry_col'                 => array( 'type' => 'choice', 'choices' => 'columns', 'default' => '4' ),
				'slider_column'               => array( 'type' => 'choice', 'choices' => 'columns', 'default' => '4' ),
				'slider_col_tablet'           => array( 'type' => 'choice', 'choices' => 'columns', 'default' => '2' ),
				'slider_col_mobile'           => array( 'type' => 'choice', 'choices' => 'columns', 'default' => '1' ),
				'loop'                        => array( 'type' => 'switch', 'default' => '1' ),
				'mouseWheel'                  => array( 'type' => 'switch', 'default' => '1' ),
				'autoPlay'                    => array( 'type' => 'switch', 'default' => '1' ),
				'delay'                       => array( 'type' => 'int', 'min' => 500, 'max' => 60000, 'default' => 2500 ),
				'effect'                      => array( 'type' => 'choice', 'choices' => 'effect', 'default' => 'none' ),
				'bpinterest_row_gap'          => array( 'type' => 'int', 'min' => 0, 'max' => 200, 'default' => 5 ),
				'bpinterest_col_gap'          => array( 'type' => 'int', 'min' => 0, 'max' => 200, 'default' => 5 ),
				'slider_item_gap'             => array( 'type' => 'int', 'min' => 0, 'max' => 200, 'default' => 5 ),
				'bpinterest_justified_margin' => array( 'type' => 'int', 'min' => 0, 'max' => 200, 'default' => 5 ),
				'isCssAnimation'              => array( 'type' => 'switch', 'default' => '1' ),
				'lastrow'                     => array( 'type' => 'choice', 'choices' => 'lastrow', 'default' => 'nojustify' ),
				'ratio'                       => array( 'type' => 'choice', 'choices' => 'ratio', 'default' => 'square' ),
				'isOverly'                    => array( 'type' => 'switch', 'default' => '' ),
				'overlyColor'                 => array( 'type' => 'color', 'default' => '#00000038' ),
				'isTransform'                 => array( 'type' => 'switch', 'default' => '' ),
				'border'                      => array(
					'type'    => 'border',
					'default' => array(
						'top'    => 0,
						'right'  => 0,
						'bottom' => 0,
						'left'   => 0,
						'style'  => 'dashed',
						'color'  => '#1e73be',
					),
				),
				'borderRadius'                => array( 'type' => 'int', 'min' => 0, 'max' => 500, 'default' => 5 ),
			);
		}

		/**
		 * Default feed settings.
		 *
		 * @return array
		 */
		public static function defaults() {
			return wp_list_pluck( self::fields(), 'default' );
		}

		/**
		 * Sanitizes a full set of feed settings. Unknown keys are dropped,
		 * missing or invalid values fall back to their defaults.
		 *
		 * @param mixed $raw Raw settings.
		 * @return array
		 */
		public static function sanitize_feed( $raw ) {
			$raw     = is_array( $raw ) ? $raw : array();
			$choices = self::choices();
			$clean   = array();

			foreach ( self::fields() as $key => $field ) {
				$value   = isset( $raw[ $key ] ) ? $raw[ $key ] : null;
				$default = $field['default'];

				switch ( $field['type'] ) {
					case 'slug':
						$clean[ $key ] = null === $value ? $default : self::sanitize_slug( $value );
						break;

					case 'choice':
						$value         = is_scalar( $value ) ? (string) $value : '';
						$clean[ $key ] = in_array( $value, $choices[ $field['choices'] ], true ) ? $value : $default;
						break;

					case 'switch':
						$clean[ $key ] = null === $value ? $default : ( self::is_on( $value ) ? '1' : '' );
						break;

					case 'int':
						$clean[ $key ] = self::sanitize_int( $value, $field['min'], $field['max'], $default );
						break;

					case 'color':
						$clean[ $key ] = self::sanitize_color( $value, $default );
						break;

					case 'border':
						$value  = is_array( $value ) ? $value : array();
						$border = array();
						foreach ( self::BORDER_KEYS as $side ) {
							$border[ $side ] = self::sanitize_int( isset( $value[ $side ] ) ? $value[ $side ] : null, 0, 50, $default[ $side ] );
						}
						$style           = isset( $value['style'] ) && is_scalar( $value['style'] ) ? (string) $value['style'] : '';
						$border['style'] = in_array( $style, $choices['border'], true ) ? $style : $default['style'];
						$border['color'] = self::sanitize_color( isset( $value['color'] ) ? $value['color'] : null, $default['color'] );
						$clean[ $key ]   = $border;
						break;
				}
			}

			return $clean;
		}

		/**
		 * Sanitizes one feed setting (used by the Codestar fields on save).
		 *
		 * @param string $key   Field key.
		 * @param mixed  $value Raw value.
		 * @return mixed
		 */
		public static function sanitize_value( $key, $value ) {
			$clean = self::sanitize_feed( array( $key => $value ) );
			return isset( $clean[ $key ] ) ? $clean[ $key ] : '';
		}

		/**
		 * Settings of one feed, sanitized.
		 *
		 * @param int $post_id Feed ID.
		 * @return array
		 */
		public static function get_feed( $post_id ) {
			return self::sanitize_feed( get_post_meta( $post_id, self::META_KEY, true ) );
		}

		/**
		 * Whether the lightbox opens when a pin is clicked.
		 *
		 * @return bool
		 */
		public static function popup_enabled() {
			$settings = get_option( self::SETTINGS, null );
			if ( ! is_array( $settings ) || ! array_key_exists( 'kp-pinterest-allow-popup', $settings ) ) {
				return true;
			}
			return self::is_on( $settings['kp-pinterest-allow-popup'] );
		}

		/**
		 * Pinterest user names and board slugs only use letters, digits, "-", "_" and ".".
		 * A pasted board address (pinterest.com/user/board/) is reduced to the part asked for.
		 *
		 * @param mixed $value Raw value.
		 * @return string
		 */
		public static function sanitize_slug( $value ) {
			if ( ! is_scalar( $value ) ) {
				return '';
			}
			$value = trim( sanitize_text_field( (string) $value ) );
			$value = preg_replace( '/[^A-Za-z0-9_.\-]/', '', $value );
			return substr( (string) $value, 0, 100 );
		}

		/**
		 * Whole number within limits.
		 *
		 * @param mixed $value   Raw value.
		 * @param int   $min     Minimum.
		 * @param int   $max     Maximum.
		 * @param int   $default Value used when $value is not numeric.
		 * @return int
		 */
		public static function sanitize_int( $value, $min, $max, $default ) {
			if ( ! is_numeric( $value ) ) {
				return (int) $default;
			}
			return max( $min, min( $max, (int) $value ) );
		}

		/**
		 * Hex color (#rgb, #rgba, #rrggbb or #rrggbbaa) or rgb()/rgba(), as 1.1.x could store.
		 *
		 * @param mixed  $value   Raw value.
		 * @param string $default Value used when $value is not a color.
		 * @return string
		 */
		public static function sanitize_color( $value, $default ) {
			if ( ! is_string( $value ) ) {
				return $default;
			}
			$value = strtolower( trim( $value ) );
			if ( preg_match( '/^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/', $value ) ) {
				return $value;
			}
			if ( preg_match( '/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*(?:,\s*(0|1|0?\.\d+)\s*)?\)$/', $value, $m ) ) {
				if ( $m[1] <= 255 && $m[2] <= 255 && $m[3] <= 255 ) {
					$alpha = isset( $m[4] ) ? (float) $m[4] : 1;
					return sprintf( '#%02x%02x%02x%02x', $m[1], $m[2], $m[3], (int) round( $alpha * 255 ) );
				}
			}
			return $default;
		}

		/**
		 * Reads the stored on/off values ("1", "", true, false).
		 *
		 * @param mixed $value Raw value.
		 * @return bool
		 */
		public static function is_on( $value ) {
			return true === $value || 1 === $value || '1' === $value || 'on' === $value || 'true' === $value;
		}
	}
}
