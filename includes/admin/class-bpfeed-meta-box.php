<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'BPFEED_Meta_Box' ) ) {
	/**
	 * Boxes on the "Pinterest Feed" edit screen: the feed settings (Codestar Framework)
	 * and the shortcode to copy.
	 */
	class BPFEED_Meta_Box {

		/**
		 * Hooks.
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'register_settings_box' ), 1 );
			add_action( 'add_meta_boxes_' . BPFEED_Options::POST_TYPE, array( $this, 'add_shortcode_box' ) );
		}

		/**
		 * Registers the settings box. Codestar saves it as one array in the post meta
		 * `kp_pinterest_options`, as earlier versions did; every field is sanitized
		 * by BPFEED_Options on save and again when the feed is shown.
		 */
		public function register_settings_box() {
			if ( ! class_exists( 'CSF' ) ) {
				return;
			}

			$id = BPFEED_Options::META_KEY;

			CSF::createMetabox(
				$id,
				array(
					'title'     => __( 'Feed Settings', 'b-pinterest-feed' ),
					'post_type' => BPFEED_Options::POST_TYPE,
					'context'   => 'normal',
					'priority'  => 'high',
					'data_type' => 'serialize',
					'theme'     => 'light',
				)
			);

			CSF::createSection( $id, array( 'fields' => $this->fields() ) );
		}

		/**
		 * Codestar fields. IDs and stored values are the ones 1.1.x used.
		 *
		 * @return array
		 */
		private function fields() {
			$defaults = BPFEED_Options::defaults();
			$columns  = array(
				'1' => '1',
				'2' => '2',
				'3' => '3',
				'4' => '4',
				'5' => '5',
			);

			$fields = array(
				array(
					'id'       => 'kp-pinterest-username',
					'type'     => 'text',
					'title'    => __( 'Pinterest user name', 'b-pinterest-feed' ),
					'desc'     => __( 'The name at the end of your profile address, as in pinterest.com/username/.', 'b-pinterest-feed' ),
					'validate' => 'csf_validate_required',
				),
				array(
					'id'       => 'kp-pinterest-boardName',
					'type'     => 'text',
					'title'    => __( 'Board', 'b-pinterest-feed' ),
					'desc'     => __( 'The board part of the board address, as in pinterest.com/username/board-name/. The board must be public.', 'b-pinterest-feed' ),
					'validate' => 'csf_validate_required',
				),
				array(
					'id'      => 'layout',
					'type'    => 'select',
					'title'   => __( 'Layout', 'b-pinterest-feed' ),
					'options' => array(
						'default'   => __( 'Grid', 'b-pinterest-feed' ),
						'masonry'   => __( 'Masonry', 'b-pinterest-feed' ),
						'slider'    => __( 'Carousel', 'b-pinterest-feed' ),
						'justified' => __( 'Justified', 'b-pinterest-feed' ),
					),
				),

				// Grid.
				array(
					'id'         => 'column',
					'type'       => 'button_set',
					'title'      => __( 'Columns on desktop', 'b-pinterest-feed' ),
					'options'    => $columns,
					'dependency' => array( 'layout', '==', 'default' ),
				),
				array(
					'id'         => 'col_tablet',
					'type'       => 'button_set',
					'title'      => __( 'Columns on tablet', 'b-pinterest-feed' ),
					'options'    => $columns,
					'dependency' => array( 'layout', '==', 'default' ),
				),
				array(
					'id'         => 'col_mobile',
					'type'       => 'button_set',
					'title'      => __( 'Columns on mobile', 'b-pinterest-feed' ),
					'options'    => $columns,
					'dependency' => array( 'layout', '==', 'default' ),
				),

				// Masonry.
				array(
					'id'         => 'masonry_col',
					'type'       => 'button_set',
					'title'      => __( 'Columns', 'b-pinterest-feed' ),
					'desc'       => __( 'Fewer columns are used on narrow screens.', 'b-pinterest-feed' ),
					'options'    => $columns,
					'dependency' => array( 'layout', '==', 'masonry' ),
				),

				// Grid and masonry.
				array(
					'id'         => 'bpinterest_row_gap',
					'type'       => 'spinner',
					'title'      => __( 'Row gap', 'b-pinterest-feed' ),
					'min'        => 0,
					'max'        => 200,
					'unit'       => 'px',
					'dependency' => array( 'layout', 'any', 'default,masonry' ),
				),
				array(
					'id'         => 'bpinterest_col_gap',
					'type'       => 'spinner',
					'title'      => __( 'Column gap', 'b-pinterest-feed' ),
					'min'        => 0,
					'max'        => 200,
					'unit'       => 'px',
					'dependency' => array( 'layout', 'any', 'default,masonry' ),
				),

				// Carousel.
				array(
					'id'         => 'slider_column',
					'type'       => 'button_set',
					'title'      => __( 'Slides on desktop', 'b-pinterest-feed' ),
					'options'    => $columns,
					'dependency' => array( 'layout', '==', 'slider' ),
				),
				array(
					'id'         => 'slider_col_tablet',
					'type'       => 'button_set',
					'title'      => __( 'Slides on tablet', 'b-pinterest-feed' ),
					'options'    => $columns,
					'dependency' => array( 'layout', '==', 'slider' ),
				),
				array(
					'id'         => 'slider_col_mobile',
					'type'       => 'button_set',
					'title'      => __( 'Slides on mobile', 'b-pinterest-feed' ),
					'options'    => $columns,
					'dependency' => array( 'layout', '==', 'slider' ),
				),
				array(
					'id'         => 'slider_item_gap',
					'type'       => 'spinner',
					'title'      => __( 'Space between slides', 'b-pinterest-feed' ),
					'min'        => 0,
					'max'        => 200,
					'unit'       => 'px',
					'dependency' => array( 'layout', '==', 'slider' ),
				),
				array(
					'id'         => 'loop',
					'type'       => 'switcher',
					'title'      => __( 'Loop', 'b-pinterest-feed' ),
					'dependency' => array( 'layout', '==', 'slider' ),
				),
				array(
					'id'         => 'mouseWheel',
					'type'       => 'switcher',
					'title'      => __( 'Mouse wheel', 'b-pinterest-feed' ),
					'dependency' => array( 'layout', '==', 'slider' ),
				),
				array(
					'id'         => 'autoPlay',
					'type'       => 'switcher',
					'title'      => __( 'Autoplay', 'b-pinterest-feed' ),
					'dependency' => array( 'layout', '==', 'slider' ),
				),
				array(
					'id'         => 'delay',
					'type'       => 'number',
					'title'      => __( 'Autoplay delay', 'b-pinterest-feed' ),
					'min'        => 500,
					'max'        => 60000,
					'step'       => 100,
					'unit'       => 'ms',
					'dependency' => array(
						array( 'layout', '==', 'slider' ),
						array( 'autoPlay', '==', true ),
					),
				),
				array(
					'id'         => 'effect',
					'type'       => 'select',
					'title'      => __( 'Effect', 'b-pinterest-feed' ),
					'desc'       => __( 'Fade, Flip and Cards show one slide at a time.', 'b-pinterest-feed' ),
					'options'    => array(
						'none'  => __( 'Slide', 'b-pinterest-feed' ),
						'fade'  => __( 'Fade', 'b-pinterest-feed' ),
						'flip'  => __( 'Flip', 'b-pinterest-feed' ),
						'cards' => __( 'Cards', 'b-pinterest-feed' ),
					),
					'dependency' => array( 'layout', '==', 'slider' ),
				),

				// Justified.
				array(
					'id'         => 'bpinterest_justified_margin',
					'type'       => 'spinner',
					'title'      => __( 'Space between images', 'b-pinterest-feed' ),
					'min'        => 0,
					'max'        => 200,
					'unit'       => 'px',
					'dependency' => array( 'layout', '==', 'justified' ),
				),
				array(
					'id'         => 'isCssAnimation',
					'type'       => 'switcher',
					'title'      => __( 'Fade images in', 'b-pinterest-feed' ),
					'dependency' => array( 'layout', '==', 'justified' ),
				),
				array(
					'id'         => 'lastrow',
					'type'       => 'select',
					'title'      => __( 'Last row', 'b-pinterest-feed' ),
					'options'    => array(
						'nojustify' => __( 'Left aligned', 'b-pinterest-feed' ),
						'justify'   => __( 'Justified', 'b-pinterest-feed' ),
						'center'    => __( 'Centered', 'b-pinterest-feed' ),
						'right'     => __( 'Right aligned', 'b-pinterest-feed' ),
					),
					'dependency' => array( 'layout', '==', 'justified' ),
				),

				// Every layout.
				array(
					'id'         => 'ratio',
					'type'       => 'select',
					'title'      => __( 'Image ratio', 'b-pinterest-feed' ),
					'options'    => array(
						'landscape'  => __( '16:9 Landscape', 'b-pinterest-feed' ),
						'horizontal' => __( '4:3 Horizontal', 'b-pinterest-feed' ),
						'square'     => __( '1:1 Square', 'b-pinterest-feed' ),
						'vertical'   => __( '3:4 Vertical', 'b-pinterest-feed' ),
						'potrait'    => __( '9:16 Portrait', 'b-pinterest-feed' ),
					),
					'dependency' => array( 'layout', 'any', 'default,slider' ),
				),
				array(
					'id'    => 'isOverly',
					'type'  => 'switcher',
					'title' => __( 'Overlay on hover', 'b-pinterest-feed' ),
				),
				array(
					'id'         => 'overlyColor',
					'type'       => 'color',
					'title'      => __( 'Overlay color', 'b-pinterest-feed' ),
					'dependency' => array( 'isOverly', '==', true ),
				),
				array(
					'id'    => 'isTransform',
					'type'  => 'switcher',
					'title' => __( 'Zoom on hover', 'b-pinterest-feed' ),
				),
				array(
					'id'    => 'border',
					'type'  => 'border',
					'title' => __( 'Border', 'b-pinterest-feed' ),
					'unit'  => 'px',
				),
				array(
					'id'    => 'borderRadius',
					'type'  => 'spinner',
					'title' => __( 'Border radius', 'b-pinterest-feed' ),
					'min'   => 0,
					'max'   => 500,
					'unit'  => 'px',
				),
			);

			foreach ( $fields as $index => $field ) {
				$key                          = $field['id'];
				$fields[ $index ]['default']  = $defaults[ $key ];
				$fields[ $index ]['sanitize'] = static function ( $value ) use ( $key ) {
					return BPFEED_Options::sanitize_value( $key, $value );
				};
			}

			return $fields;
		}

		/**
		 * Adds the shortcode box.
		 */
		public function add_shortcode_box() {
			add_meta_box( 'bpfeed-shortcode', __( 'Shortcode', 'b-pinterest-feed' ), array( $this, 'render_shortcode' ), BPFEED_Options::POST_TYPE, 'side', 'high' );
		}

		/**
		 * Prints the shortcode box.
		 *
		 * @param WP_Post $post Feed.
		 */
		public function render_shortcode( $post ) {
			$shortcode = sprintf( '[%s id="%d"]', BPFEED_Options::SHORTCODE, (int) $post->ID );
			printf(
				'<input type="text" class="widefat bpfeed-shortcode" readonly value="%1$s" aria-label="%2$s" /><p class="description">%3$s</p>',
				esc_attr( $shortcode ),
				esc_attr__( 'Shortcode', 'b-pinterest-feed' ),
				esc_html__( 'Copy this shortcode and paste it into a post, a page or a Shortcode block.', 'b-pinterest-feed' )
			);
		}
	}
}
