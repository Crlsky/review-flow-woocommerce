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
	 * Zapisuje ocenę zamówienia.
	 *
	 * @param WC_Order $order  Zamówienie.
	 * @param int      $rating Ocena 1–5.
	 */
	public function save_order_rating( $order, $rating ) {
		$order->update_meta_data( self::ORDER_RATING_META, $rating );
		$order->save();
		$order->add_order_note(
			sprintf(
				/* translators: %d: rating from 1 to 5 */
				__( 'Ocena zamówienia: %d/5.', 'rewiev-flow-woocommerce' ),
				$rating
			)
		);
	}

	/**
	 * Zapisuje opinię przy pozycji zamówienia, bez publikowania recenzji produktu.
	 *
	 * @param WC_Order_Item_Product $item   Pozycja zamówienia.
	 * @param int                   $rating Ocena 1–5.
	 * @param string                $review Treść opinii.
	 */
	public function save_product_review( $item, $rating, $review ) {
		$item->update_meta_data( self::PRODUCT_RATING_META, $rating );
		$item->update_meta_data( self::PRODUCT_REVIEW_META, $review );
		$item->save();
	}
}
