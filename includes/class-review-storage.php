<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Review_Storage {
	const ORDER_RATING_META = '_rf_order_rating';
	const PRODUCT_RATING_META = '_rf_product_rating';
	const PRODUCT_REVIEW_META = '_rf_product_review';
	const EMAIL_SENT_META = '_rf_review_request_sent';

	/**
	 * Sprawdza, czy ocena zamówienia została już zapisana.
	 *
	 * @param WC_Order $order Zamówienie.
	 * @return bool
	 */
	public function has_order_rating( $order ) {
		return '' !== $order->get_meta( self::ORDER_RATING_META, true );
	}

	/**
	 * Sprawdza, czy opinia pozycji zamówienia została już zapisana.
	 *
	 * @param WC_Order_Item_Product $item Pozycja zamówienia.
	 * @return bool
	 */
	public function has_product_review( $item ) {
		return '' !== $item->get_meta( self::PRODUCT_RATING_META, true );
	}

	/**
	 * Zapisuje ocenę zamówienia tylko raz.
	 *
	 * @param WC_Order $order  Zamówienie.
	 * @param int      $rating Ocena 1–5.
	 * @return bool Czy ocena została zapisana.
	 */
	public function save_order_rating( $order, $rating ) {
		if ( $this->has_order_rating( $order ) ) {
			return false;
		}

		$lock_key = '_rf_order_rating_lock_' . absint( $order->get_id() );

		if ( ! add_option( $lock_key, time(), '', 'no' ) ) {
			return false;
		}

		try {
			if ( $this->has_order_rating( $order ) ) {
				return false;
			}

			$order->update_meta_data( self::ORDER_RATING_META, $rating );
			$order->save();
			$order->add_order_note(
				sprintf(
					/* translators: %d: rating from 1 to 5 */
					__( 'Ocena zamówienia: %d/5.', 'rewiev-flow-woocommerce' ),
					$rating
				)
			);

			return true;
		} finally {
			delete_option( $lock_key );
		}
	}

	/**
	 * Zapisuje opinię przy pozycji zamówienia tylko raz.
	 *
	 * @param WC_Order_Item_Product $item   Pozycja zamówienia.
	 * @param int                   $rating Ocena 1–5.
	 * @param string                $review Treść opinii.
	 * @return bool Czy opinia została zapisana.
	 */
	public function save_product_review( $item, $rating, $review ) {
		if ( $this->has_product_review( $item ) ) {
			return false;
		}

		$lock_key = '_rf_product_review_lock_' . absint( $item->get_id() );

		if ( ! add_option( $lock_key, time(), '', 'no' ) ) {
			return false;
		}

		try {
			if ( $this->has_product_review( $item ) ) {
				return false;
			}

			$item->update_meta_data( self::PRODUCT_RATING_META, $rating );
			$item->update_meta_data( self::PRODUCT_REVIEW_META, $review );
			$item->save();

			return true;
		} finally {
			delete_option( $lock_key );
		}
	}
}
