<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'BPFEED_Shortcode' ) ) {
	/**
	 * The [pinterest id="123"] shortcode and its front-end assets.
	 */
	class BPFEED_Shortcode {

		/**
		 * Number of feeds printed on this page, so every feed gets its own element ID.
		 *
		 * @var int
		 */
		private $instance = 0;

		/**
		 * Hooks.
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'register_shortcode' ) );
			add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		}

		/**
		 * Registers the shortcode.
		 */
		public function register_shortcode() {
			add_shortcode( BPFEED_Options::SHORTCODE, array( $this, 'render' ) );
		}

		/**
		 * Registers the front-end assets; they are enqueued only where a feed is shown.
		 */
		public function register_assets() {
			$url = BPFEED_URL . 'public/assets/';

			wp_register_style( 'bpfeed-style', $url . 'css/style.css', array(), BPFEED_VERSION );
			wp_register_script( 'bpfeed-feed', $url . 'js/feed.js', array(), BPFEED_VERSION, true );
			wp_localize_script(
				'bpfeed-feed',
				'bpfeedL10n',
				array(
					'loadError' => __( 'This Pinterest board could not be loaded. Check the user name and the board name.', 'b-pinterest-feed' ),
					'empty'     => __( 'This Pinterest board has no pins yet.', 'b-pinterest-feed' ),
					'close'     => __( 'Close', 'b-pinterest-feed' ),
					'previous'  => __( 'Previous image', 'b-pinterest-feed' ),
					'next'      => __( 'Next image', 'b-pinterest-feed' ),
					'dialog'    => __( 'Image viewer', 'b-pinterest-feed' ),
				)
			);

			wp_register_style( 'bpfeed-swiper', $url . 'vendor/swiper/swiper-bundle.min.css', array(), '14.5.0' );
			wp_register_script( 'bpfeed-swiper', $url . 'vendor/swiper/swiper-bundle.min.js', array(), '14.5.0', true );

			wp_register_script( 'bpfeed-minimasonry', $url . 'vendor/minimasonry/minimasonry.min.js', array(), '1.3.2', true );

			// Justified Gallery 4 is an ES module; justified.js imports it and hands it to feed.js.
			wp_register_style( 'bpfeed-justified-gallery', $url . 'vendor/justified-gallery/justified-gallery.css', array(), '4.0.2' );
			wp_register_script_module( '@bpfeed/justified-gallery', $url . 'vendor/justified-gallery/justified-gallery.js', array(), '4.0.2' );
			wp_register_script_module( '@bpfeed/justified', $url . 'js/justified.js', array( '@bpfeed/justified-gallery' ), BPFEED_VERSION );
		}

		/**
		 * Prints a feed.
		 *
		 * @param array|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render( $atts ) {
			$atts    = shortcode_atts( array( 'id' => 0 ), $atts, BPFEED_Options::SHORTCODE );
			$post_id = absint( $atts['id'] );
			$post    = $post_id ? get_post( $post_id ) : null;

			if ( ! $post || BPFEED_Options::POST_TYPE !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password ) {
				return '';
			}

			$feed = BPFEED_Options::get_feed( $post_id );
			if ( '' === $feed['kp-pinterest-username'] || '' === $feed['kp-pinterest-boardName'] ) {
				return '';
			}

			if ( ! wp_style_is( 'bpfeed-style', 'registered' ) ) {
				$this->register_assets();
			}

			$layout = $feed['layout'];
			$this->enqueue_assets( $layout );

			++$this->instance;
			$element_id = 'bpfeed-' . $post_id . '-' . $this->instance;

			$classes = array( 'bpfeed-feed', 'bpfeed-layout-' . $layout );
			if ( $feed['isOverly'] ) {
				$classes[] = 'bpfeed-has-overlay';
			}
			if ( $feed['isTransform'] ) {
				$classes[] = 'bpfeed-has-zoom';
			}
			if ( 'justified' === $layout && ! $feed['isCssAnimation'] ) {
				$classes[] = 'bpfeed-no-fade';
			}

			if ( 'slider' === $layout ) {
				$items = '<div class="swiper bpfeed-swiper"><div class="swiper-wrapper bpfeed-items"></div>'
					. '<div class="swiper-button-prev"></div><div class="swiper-button-next"></div></div>';
			} else {
				$items = '<div class="bpfeed-items"></div>';
			}

			return sprintf(
				'<div id="%1$s" class="%2$s" style="%3$s" data-bpfeed="%4$s">%5$s<p class="bpfeed-message" role="status" hidden></p></div>',
				esc_attr( $element_id ),
				esc_attr( implode( ' ', $classes ) ),
				esc_attr( $this->style_properties( $feed ) ),
				esc_attr( wp_json_encode( $this->script_options( $feed ) ) ),
				wp_kses_post( $items )
			);
		}

		/**
		 * Enqueues the assets the layout needs.
		 *
		 * @param string $layout Layout.
		 */
		private function enqueue_assets( $layout ) {
			wp_enqueue_style( 'bpfeed-style' );
			wp_enqueue_script( 'bpfeed-feed' );

			if ( 'slider' === $layout ) {
				wp_enqueue_style( 'bpfeed-swiper' );
				wp_enqueue_script( 'bpfeed-swiper' );
			} elseif ( 'masonry' === $layout ) {
				wp_enqueue_script( 'bpfeed-minimasonry' );
			} elseif ( 'justified' === $layout ) {
				wp_enqueue_style( 'bpfeed-justified-gallery' );
				wp_enqueue_script_module( '@bpfeed/justified' );
			}
		}

		/**
		 * CSS custom properties of one feed. Every value comes from
		 * BPFEED_Options::sanitize_feed(): whole numbers, listed keywords or hex colors.
		 *
		 * @param array $feed Sanitized feed settings.
		 * @return string
		 */
		private function style_properties( $feed ) {
			$ratios = array(
				'landscape'  => '56.25%',
				'horizontal' => '75%',
				'square'     => '100%',
				'vertical'   => '133.3333%',
				'potrait'    => '177.7778%',
			);
			$border = $feed['border'];

			$properties = array(
				'--bpfeed-columns'        => (int) $feed['column'],
				'--bpfeed-columns-tablet' => (int) $feed['col_tablet'],
				'--bpfeed-columns-mobile' => (int) $feed['col_mobile'],
				'--bpfeed-row-gap'        => (int) $feed['bpinterest_row_gap'] . 'px',
				'--bpfeed-column-gap'     => (int) $feed['bpinterest_col_gap'] . 'px',
				'--bpfeed-ratio'          => $ratios[ $feed['ratio'] ],
				'--bpfeed-overlay'        => $feed['overlyColor'],
				'--bpfeed-border-width'   => sprintf( '%dpx %dpx %dpx %dpx', $border['top'], $border['right'], $border['bottom'], $border['left'] ),
				'--bpfeed-border-style'   => $border['style'],
				'--bpfeed-border-color'   => $border['color'],
				'--bpfeed-radius'         => (int) $feed['borderRadius'] . 'px',
			);

			$css = '';
			foreach ( $properties as $name => $value ) {
				$css .= $name . ':' . $value . ';';
			}
			return $css;
		}

		/**
		 * Options read by public/assets/js/feed.js.
		 *
		 * @param array $feed Sanitized feed settings.
		 * @return array
		 */
		private function script_options( $feed ) {
			return array(
				'user'      => $feed['kp-pinterest-username'],
				'board'     => $feed['kp-pinterest-boardName'],
				'layout'    => $feed['layout'],
				'popup'     => BPFEED_Options::popup_enabled(),
				'masonry'   => array(
					'columns' => (int) $feed['masonry_col'],
					'rowGap'  => (int) $feed['bpinterest_row_gap'],
					'colGap'  => (int) $feed['bpinterest_col_gap'],
				),
				'slider'    => array(
					'desktop'    => (int) $feed['slider_column'],
					'tablet'     => (int) $feed['slider_col_tablet'],
					'mobile'     => (int) $feed['slider_col_mobile'],
					'gap'        => (int) $feed['slider_item_gap'],
					'loop'       => (bool) $feed['loop'],
					'mousewheel' => (bool) $feed['mouseWheel'],
					'autoplay'   => (bool) $feed['autoPlay'],
					'delay'      => (int) $feed['delay'],
					'effect'     => 'none' === $feed['effect'] ? 'slide' : $feed['effect'],
				),
				'justified' => array(
					'margin'  => (int) $feed['bpinterest_justified_margin'],
					'lastRow' => $feed['lastrow'],
				),
			);
		}
	}
}
