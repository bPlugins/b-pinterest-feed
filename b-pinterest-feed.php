<?php
/**
 * Plugin Name:       Feeds for Pinterest – Turn Your Boards into a Beautiful Gallery
 * Description:       Display the latest pins of a Pinterest board as a gallery in posts, pages and widgets with a shortcode.
 * Version:           1.2.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            bPlugins
 * Author URI:        https://bplugins.com
 * License:           GPLv3 or later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       b-pinterest-feed
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BPFEED_VERSION', '1.2.0' );
define( 'BPFEED_FILE', __FILE__ );
define( 'BPFEED_DIR', plugin_dir_path( __FILE__ ) );
define( 'BPFEED_URL', plugin_dir_url( __FILE__ ) );
define( 'BPFEED_BASENAME', plugin_basename( __FILE__ ) );

require_once BPFEED_DIR . 'includes/class-bpfeed-options.php';

if ( ! class_exists( 'BPFEED_Plugin' ) ) {
	/**
	 * Loads the plugin, unless the Pinterest feed of My Social Feeds Pro is running.
	 */
	class BPFEED_Plugin {

		/**
		 * Hooks the loader.
		 */
		public static function init() {
			add_action( 'plugins_loaded', array( __CLASS__, 'load' ) );
		}

		/**
		 * My Social Feeds Pro ships its own copy of this feed (same post type and shortcode).
		 * While that copy runs, this plugin stands aside so feeds are not handled twice.
		 *
		 * @return bool
		 */
		public static function pro_is_running() {
			return class_exists( 'KP_Pinterest_FREE', false );
		}

		/**
		 * Loads the plugin files.
		 */
		public static function load() {
			if ( self::pro_is_running() ) {
				add_filter( 'plugin_row_meta', array( __CLASS__, 'pro_running_row_meta' ), 10, 2 );
				return;
			}

			require_once BPFEED_DIR . 'includes/class-bpfeed-post-type.php';
			require_once BPFEED_DIR . 'includes/class-bpfeed-shortcode.php';

			new BPFEED_Post_Type();
			new BPFEED_Shortcode();

			if ( is_admin() ) {
				// Codestar Framework (bPlugins build, see readme): builds the feed settings box and the Settings page.
				require_once BPFEED_DIR . 'vendor/codestar-framework/codestar-framework.php';
				require_once BPFEED_DIR . 'includes/admin/class-bpfeed-admin.php';
				require_once BPFEED_DIR . 'includes/admin/class-bpfeed-meta-box.php';
				require_once BPFEED_DIR . 'includes/admin/class-bpfeed-settings-page.php';

				new BPFEED_Admin();
				new BPFEED_Meta_Box();
				new BPFEED_Settings_Page();
			}
		}

		/**
		 * Explains on the Plugins screen why this plugin is idle.
		 *
		 * @param array  $meta Plugin row meta.
		 * @param string $file Plugin file.
		 * @return array
		 */
		public static function pro_running_row_meta( $meta, $file ) {
			if ( BPFEED_BASENAME === $file ) {
				$meta[] = esc_html__( 'Your Pinterest feeds are shown by My Social Feeds Pro while it is active.', 'b-pinterest-feed' );
			}
			return $meta;
		}
	}

	BPFEED_Plugin::init();
}
