<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Review_Flow {
	/**
	 * Uruchamia moduł i rejestruje jego hooki.
	 */
	public static function init() {
		add_action( 'woocommerce_checkout_order_processed', array( __CLASS__, 'process_order' ), 10, 3 );
		add_action( 'review_flow_send_review_request', array( 'Review_Email', 'send_scheduled_order' ), 10, 1 );

		$routes = new Review_Routes();
		$routes->register();
	}

	/**
	 * Planuje wysłanie prośby o opinię 14 dni po złożeniu zamówienia.
	 *
	 * @param int      $order_id    ID zamówienia.
	 * @param array    $posted_data Dane checkoutu.
	 * @param WC_Order $order       Zamówienie WooCommerce.
	 */
	public static function process_order( $order_id, $posted_data = array(), $order = null ) {
		$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );

		if ( ! $order ) {
			return;
		}

		Review_Email::schedule_order( $order );
	}
}
