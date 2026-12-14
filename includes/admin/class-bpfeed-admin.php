<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'BPFEED_Admin' ) ) {
	/**
	 * Admin screens: feed list column, plugin links, help page and admin assets.
	 */
	class BPFEED_Admin {

		const HELP_PAGE   = 'bpfeed-help';
		const REVIEWS_URL = 'https://wordpress.org/support/plugin/b-pinterest-feed/reviews/';
		const VIDEO_URL   = 'https://www.youtube.com/watch?v=XyPDxhMZ8CE';

		/**
		 * Hooks.
		 */
		public function __construct() {
			$post_type = BPFEED_Options::POST_TYPE;

			add_action( 'admin_menu', array( $this, 'add_help_page' ), 20 );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
			add_filter( "manage_{$post_type}_posts_columns", array( $this, 'add_shortcode_column' ) );
			add_action( "manage_{$post_type}_posts_custom_column", array( $this, 'render_shortcode_column' ), 10, 2 );
			add_filter( 'post_updated_messages', array( $this, 'updated_messages' ) );
			add_filter( 'plugin_action_links_' . BPFEED_BASENAME, array( $this, 'action_links' ) );
			add_filter( 'plugin_row_meta', array( $this, 'row_meta' ), 10, 2 );
			add_filter( 'admin_footer_text', array( $this, 'footer_text' ) );
		}

		/**
		 * Whether the current screen belongs to this plugin.
		 *
		 * @return bool
		 */
		private function is_plugin_screen() {
			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
			if ( ! $screen ) {
				return false;
			}
			return BPFEED_Options::POST_TYPE === $screen->post_type
				|| false !== strpos( $screen->id, BPFEED_Settings_Page::PAGE )
				|| false !== strpos( $screen->id, self::HELP_PAGE );
		}

		/**
		 * Loads the admin styles and script on this plugin's screens only.
		 */
		public function enqueue_assets() {
			if ( ! $this->is_plugin_screen() ) {
				return;
			}

			wp_enqueue_style( 'bpfeed-admin', BPFEED_URL . 'admin/assets/css/admin.css', array(), BPFEED_VERSION );

			wp_enqueue_script( 'bpfeed-admin', BPFEED_URL . 'admin/assets/js/admin.js', array(), BPFEED_VERSION, true );
		}

		/**
		 * Adds Pinterest → Help.
		 */
		public function add_help_page() {
			add_submenu_page(
				'edit.php?post_type=' . BPFEED_Options::POST_TYPE,
				__( 'Pinterest Feed Help', 'b-pinterest-feed' ),
				__( 'Help', 'b-pinterest-feed' ),
				'manage_options',
				self::HELP_PAGE,
				array( $this, 'render_help_page' )
			);
		}

		/**
		 * Prints the help page. It only links out; nothing is loaded from other sites.
		 */
		public function render_help_page() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}
			$new_feed = admin_url( 'post-new.php?post_type=' . BPFEED_Options::POST_TYPE );
			?>
			<div class="wrap bpfeed-help">
				<h1><?php esc_html_e( 'Feeds for Pinterest', 'b-pinterest-feed' ); ?></h1>
				<p class="bpfeed-help__intro"><?php esc_html_e( 'Show the latest pins of a public Pinterest board as a grid, masonry, carousel or justified gallery.', 'b-pinterest-feed' ); ?></p>

				<div class="bpfeed-help__card">
					<h2><?php esc_html_e( 'Get started', 'b-pinterest-feed' ); ?></h2>
					<ol>
						<li>
							<?php
							printf(
								/* translators: %s: "Add Feed" link. */
								esc_html__( 'Go to %s.', 'b-pinterest-feed' ),
								'<a href="' . esc_url( $new_feed ) . '">' . esc_html__( 'Pinterest → Add Feed', 'b-pinterest-feed' ) . '</a>'
							);
							?>
						</li>
						<li><?php esc_html_e( 'Enter your Pinterest user name and the board, as they appear in the board address: pinterest.com/username/board-name/.', 'b-pinterest-feed' ); ?></li>
						<li><?php esc_html_e( 'Choose a layout and its options, then publish the feed.', 'b-pinterest-feed' ); ?></li>
						<li><?php esc_html_e( 'Copy the shortcode from the Shortcode box and paste it into a post, a page or a Shortcode block.', 'b-pinterest-feed' ); ?></li>
					</ol>
					<p>
						<a class="button" href="<?php echo esc_url( self::VIDEO_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Watch the tutorial on YouTube', 'b-pinterest-feed' ); ?></a>
					</p>
				</div>

				<div class="bpfeed-help__grid">
					<div class="bpfeed-help__card">
						<span class="dashicons dashicons-sos" aria-hidden="true"></span>
						<h2><?php esc_html_e( 'Need help?', 'b-pinterest-feed' ); ?></h2>
						<p><?php esc_html_e( 'Ask in the support forum and we will get back to you.', 'b-pinterest-feed' ); ?></p>
						<a class="button button-primary" href="https://wordpress.org/support/plugin/b-pinterest-feed/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support forum', 'b-pinterest-feed' ); ?></a>
					</div>
					<div class="bpfeed-help__card">
						<span class="dashicons dashicons-media-document" aria-hidden="true"></span>
						<h2><?php esc_html_e( 'Documentation', 'b-pinterest-feed' ); ?></h2>
						<p><?php esc_html_e( 'Read how every option works.', 'b-pinterest-feed' ); ?></p>
						<a class="button button-primary" href="https://pinterest-feed.bplugins.com" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Documentation', 'b-pinterest-feed' ); ?></a>
					</div>
					<div class="bpfeed-help__card">
						<span class="dashicons dashicons-star-filled" aria-hidden="true"></span>
						<h2><?php esc_html_e( 'Like this plugin?', 'b-pinterest-feed' ); ?></h2>
						<p><?php esc_html_e( 'Tell other users what you think in a review.', 'b-pinterest-feed' ); ?></p>
						<a class="button button-primary" href="<?php echo esc_url( self::REVIEWS_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Read and write reviews', 'b-pinterest-feed' ); ?></a>
					</div>
				</div>
			</div>
			<?php
		}

		/**
		 * Adds the Shortcode column to the feed list.
		 *
		 * @param array $columns Columns.
		 * @return array
		 */
		public function add_shortcode_column( $columns ) {
			$columns['shortcode'] = __( 'Shortcode', 'b-pinterest-feed' );
			return $columns;
		}

		/**
		 * Prints the Shortcode column.
		 *
		 * @param string $column  Column.
		 * @param int    $post_id Feed ID.
		 */
		public function render_shortcode_column( $column, $post_id ) {
			if ( 'shortcode' !== $column ) {
				return;
			}
			printf(
				'<input type="text" class="bpfeed-shortcode" readonly value="%1$s" aria-label="%2$s" />',
				esc_attr( sprintf( '[%s id="%d"]', BPFEED_Options::SHORTCODE, (int) $post_id ) ),
				esc_attr__( 'Shortcode', 'b-pinterest-feed' )
			);
		}

		/**
		 * Messages shown after a feed is saved.
		 *
		 * @param array $messages Messages by post type.
		 * @return array
		 */
		public function updated_messages( $messages ) {
			$messages[ BPFEED_Options::POST_TYPE ] = array(
				0  => '',
				1  => __( 'Feed updated.', 'b-pinterest-feed' ),
				4  => __( 'Feed updated.', 'b-pinterest-feed' ),
				6  => __( 'Feed published.', 'b-pinterest-feed' ),
				7  => __( 'Feed saved.', 'b-pinterest-feed' ),
				8  => __( 'Feed submitted.', 'b-pinterest-feed' ),
				10 => __( 'Feed draft updated.', 'b-pinterest-feed' ),
			);
			return $messages;
		}

		/**
		 * Links under the plugin name on the Plugins screen.
		 *
		 * @param array $links Links.
		 * @return array
		 */
		public function action_links( $links ) {
			$links[] = sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( admin_url( 'edit.php?post_type=' . BPFEED_Options::POST_TYPE . '&page=' . self::HELP_PAGE ) ),
				esc_html__( 'Help', 'b-pinterest-feed' )
			);
			$links[] = sprintf(
				'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
				esc_url( 'https://bplugins.com/products/my-social-feeds/' ),
				esc_html__( 'My Social Feeds Pro', 'b-pinterest-feed' )
			);
			return $links;
		}

		/**
		 * Links in the plugin description row.
		 *
		 * @param array  $meta Links.
		 * @param string $file Plugin file.
		 * @return array
		 */
		public function row_meta( $meta, $file ) {
			if ( BPFEED_BASENAME === $file ) {
				$meta[] = sprintf(
					'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
					esc_url( 'https://bblockswp.com/demo/b-pinterest-feed' ),
					esc_html__( 'Live Demo', 'b-pinterest-feed' )
				);
			}
			return $meta;
		}

		/**
		 * Footer text on this plugin's screens.
		 *
		 * @param string $text Footer text.
		 * @return string
		 */
		public function footer_text( $text ) {
			if ( ! $this->is_plugin_screen() ) {
				return $text;
			}
			return sprintf(
				/* translators: %s: link to the plugin's reviews on WordPress.org. */
				esc_html__( 'Enjoying Feeds for Pinterest? %s', 'b-pinterest-feed' ),
				'<a href="' . esc_url( self::REVIEWS_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Share your experience in a review.', 'b-pinterest-feed' ) . '</a>'
			);
		}
	}
}
