<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Review_Email {
    private const NOTIFICATION_EMAIL = 'biuro@cremini.com.pl';

	/**
	 * Tworzy podpisany token powiązany z ID i kluczem zamówienia.
	 *
	 * @param WC_Order $order Zamówienie WooCommerce.
	 * @return string
	 */
	public static function create_token( $order ) {
		$payload = (string) $order->get_id() . '|' . (string) $order->get_order_key();

		return hash_hmac( 'sha256', $payload, wp_salt( 'auth' ) );
	}

	/**
	 * Planuje wysłanie prośby o opinię za 14 dni.
	 *
	 * @param WC_Order $order Zamówienie WooCommerce.
	 * @return bool
	 */
	public static function schedule_order( $order ) {
		if (
			! $order instanceof WC_Order ||
			$order->get_meta( Review_Storage::EMAIL_SENT_META ) ||
			! function_exists( 'as_schedule_single_action' )
		) {
			return false;
		}

		as_schedule_single_action(
			time() + 14 * DAY_IN_SECONDS,
			'review_flow_send_review_request',
			array( $order->get_id() ),
			'review-flow',
			true
		);

		return true;
	}

	/**
	 * Wysyła zaplanowaną prośbę o opinię.
	 *
	 * @param int $order_id ID zamówienia.
	 * @return bool
	 */
	public static function send_scheduled_order( $order_id ) {
		$order = wc_get_order( $order_id );

		if ( ! $order ) {
			return false;
		}

		return self::send_order( $order );
	}

	/**
	 * Wysyła wiadomość z prośbą o ocenę, najwyżej raz na zamówienie.
	 *
	 * @param WC_Order $order Zamówienie WooCommerce.
	 * @return bool
	 */
	public static function send_order( $order ) {
		if ( ! $order instanceof WC_Order || $order->get_meta( Review_Storage::EMAIL_SENT_META ) ) {
			return false;
		}

		$token       = self::create_token( $order );
		$order_url   = add_query_arg(
			array(
				'rf_view'  => 'order',
				'order_id' => $order->get_id(),
				'token'    => $token,
			),
			home_url( '/' )
		);
		$product_urls = array();

		foreach ( $order->get_items( 'line_item' ) as $item_id => $item ) {
			$product       = $item->get_product();
			$image_id      = $product ? $product->get_image_id() : 0;
			$product_urls[] = array(
				'name'  => $item->get_name(),
				'image' => $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src(),
				'url'   => add_query_arg(
					array(
						'rf_view'  => 'product',
						'order_id' => $order->get_id(),
						'item_id'  => $item_id,
						'token'    => $token,
					),
					home_url( '/' )
				),
			);
		}

		$template = REVIEW_FLOW_PATH . 'templates/email-review-request.php';

		if ( ! is_readable( $template ) ) {
			return false;
		}

		ob_start();
		include $template;
		$message = ob_get_clean();

		$sent = wc_mail(
			$order->get_billing_email(),
			sprintf(
				__( 'Jak oceniasz zamówienie nr %s?', 'rewiev-flow-woocommerce' ),
				$order->get_order_number()
			),
			$message,
			array( 'Content-Type: text/html; charset=UTF-8' )
		);

		if ( $sent ) {
			$order->update_meta_data( Review_Storage::EMAIL_SENT_META, current_time( 'mysql', true ) );
			$order->save();
			return true;
		}

		return false;
	}

	public static function send_notification($order, $rating) {
		wc_mail(self::NOTIFICATION_EMAIL, 'Ocena zamównienia', sprintf('Zamównienie %s oceniono na %s', $order->get_order_number(), $rating));
	}
}
