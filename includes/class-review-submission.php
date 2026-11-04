<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Review_Submission {
	/** @var Review_Storage */
	private $storage;

	/** @var Review_Routes */
	private $routes;

	/**
	 * @param Review_Storage|null $storage Magazyn opinii.
	 * @param Review_Routes|null  $routes  Walidator żądań.
	 */
	public function __construct( $storage = null, $routes = null ) {
		$this->storage = $storage ? $storage : new Review_Storage();
		$this->routes  = $routes ? $routes : new Review_Routes();
	}

	/**
	 * Weryfikuje i zapisuje wyłącznie żądanie POST.
	 *
	 * @param string $method Metoda HTTP.
	 * @param array  $data   Dane żądania.
	 * @return array
	 */
	public function process( $method, $data ) {
		if ( 'POST' !== strtoupper( (string) $method ) ) {
			return $this->failure( __( 'Wysłanie formularza jest wymagane.', 'rewiev-flow-woocommerce' ) );
		}

		$nonce = isset( $data['rf_review_nonce'] ) ? sanitize_text_field( $data['rf_review_nonce'] ) : '';

		if ( ! wp_verify_nonce( $nonce, 'rf_submit_review' ) ) {
			return $this->failure( __( 'Weryfikacja formularza nie powiodła się.', 'rewiev-flow-woocommerce' ) );
		}

		$order_id = isset( $data['order_id'] ) ? absint( $data['order_id'] ) : 0;
		$token    = isset( $data['token'] ) ? sanitize_text_field( $data['token'] ) : '';
		$view     = isset( $data['rf_view'] ) ? sanitize_key( $data['rf_view'] ) : '';
		$order    = $order_id ? wc_get_order( $order_id ) : false;
		$item_id  = isset( $data['item_id'] ) ? absint( $data['item_id'] ) : 0;

		if ( ! in_array( $view, array( 'order', 'product' ), true ) ) {
			return $this->failure( __( 'Nieprawidłowy typ formularza.', 'rewiev-flow-woocommerce' ) );
		}

		if ( ! $this->routes->validate_request( $order, $token, 'product' === $view ? $item_id : null ) ) {
			return $this->failure( __( 'Link jest nieprawidłowy lub wygasł.', 'rewiev-flow-woocommerce' ) );
		}

		$rating_input = isset( $data['rating'] ) ? (string) $data['rating'] : '';

		if ( ! preg_match( '/^[1-5]$/', $rating_input ) ) {
			return $this->failure( __( 'Wybierz ocenę od 1 do 5.', 'rewiev-flow-woocommerce' ) );
		}

		$rating = (int) $rating_input;

		if ( 'order' === $view ) {
			if ( ! $this->storage->save_order_rating( $order, $rating ) ) {
				return $this->failure( __( 'Ocena tego zamówienia została już wysłana.', 'rewiev-flow-woocommerce' ) );
			}
			Review_Email::send_notification($order, $rating);
		} else {
			$review = isset( $data['review'] ) ? sanitize_textarea_field( $data['review'] ) : '';
			$item   = $order->get_item( $item_id );

			if ( ! $item ) {
				return $this->failure( __( 'Nie znaleziono pozycji zamówienia.', 'rewiev-flow-woocommerce' ) );
			}

			$comment_id = wp_insert_comment(
				array(
					'comment_post_ID'   => $item->get_product_id(),
					'comment_author'    => trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
					'comment_author_email' => $order->get_billing_email(),
					'comment_content'   => $review,
					'comment_type'      => 'review',
					'comment_approved'  => 0,
				)
			);

			if ( ! $comment_id ) {
				return $this->failure( __( 'Nie udało się zapisać opinii.', 'rewiev-flow-woocommerce' ) );
			}

			add_comment_meta( $comment_id, 'rating', $rating, true );

			if ( ! $this->storage->save_product_review( $item, $rating, $review ) ) {
				wp_delete_comment( $comment_id, true );

				return $this->failure( __( 'Opinia dla tego produktu została już wysłana.', 'rewiev-flow-woocommerce' ) );
			}
		}

		return array(
			'success' => true,
			'message' => __( 'Dziękujemy! Twoja ocena została zapisana.', 'rewiev-flow-woocommerce' ),
		);
	}

	/**
	 * Tworzy ujednolicony wynik błędu.
	 *
	 * @param string $message Komunikat.
	 * @return array
	 */
	private function failure( $message ) {
		return array(
			'success' => false,
			'message' => $message,
		);
	}
}
