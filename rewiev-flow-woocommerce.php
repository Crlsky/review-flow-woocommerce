<?php
/**
 * Plugin Name: Review Flow for WooCommerce
 * Description: Wysyła prośby o ocenę zamówień i zapisuje opinie przy pozycjach zamówienia.
 * Version: 1.0.0
 * Requires Plugins: woocommerce
 * Text Domain: rewiev-flow-woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REVIEW_FLOW_VERSION', '1.0.0' );
define( 'REVIEW_FLOW_FILE', __FILE__ );
define( 'REVIEW_FLOW_PATH', plugin_dir_path( __FILE__ ) );
define( 'REVIEW_FLOW_URL', plugin_dir_url( __FILE__ ) );

add_action(
	'plugins_loaded',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action(
				'admin_notices',
				static function () {
					echo '<div class="notice notice-error"><p>';
					echo esc_html__( 'Review Flow wymaga aktywnej wtyczki WooCommerce.', 'rewiev-flow-woocommerce' );
					echo '</p></div>';
				}
			);
			return;
		}

		require_once REVIEW_FLOW_PATH . 'includes/class-review-storage.php';
		require_once REVIEW_FLOW_PATH . 'includes/class-review-email.php';
		require_once REVIEW_FLOW_PATH . 'includes/class-review-submission.php';
		require_once REVIEW_FLOW_PATH . 'includes/class-review-routes.php';
		require_once REVIEW_FLOW_PATH . 'includes/class-review-flow.php';

		Review_Flow::init();
	}
);
