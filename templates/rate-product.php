<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<main class="rf-review">
	<h1><?php echo esc_html__( 'Oceń produkt', 'rewiev-flow-woocommerce' ); ?></h1>
	<p><?php echo esc_html( $item->get_name() ); ?></p>
	<form method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="rf-review__form">
		<input type="hidden" name="rf_view" value="product">
		<input type="hidden" name="order_id" value="<?php echo esc_attr( (string) $order->get_id() ); ?>">
		<input type="hidden" name="item_id" value="<?php echo esc_attr( (string) $item_id ); ?>">
		<input type="hidden" name="token" value="<?php echo esc_attr( $token ); ?>">
		<?php wp_nonce_field( 'rf_submit_review', 'rf_review_nonce' ); ?>
		<label for="rf-rating"><?php echo esc_html__( 'Ocena (od 1 do 5)', 'rewiev-flow-woocommerce' ); ?></label>
		<select id="rf-rating" name="rating" required>
			<option value=""><?php echo esc_html__( 'Wybierz ocenę', 'rewiev-flow-woocommerce' ); ?></option>
			<?php for ( $value = 1; $value <= 5; $value++ ) : ?>
				<option value="<?php echo esc_attr( (string) $value ); ?>"><?php echo esc_html( (string) $value ); ?></option>
			<?php endfor; ?>
		</select>
		<label for="rf-review"><?php echo esc_html__( 'Komentarz', 'rewiev-flow-woocommerce' ); ?></label>
		<textarea id="rf-review" name="review" rows="5"></textarea>
		<button type="submit"><?php echo esc_html__( 'Wyślij opinię', 'rewiev-flow-woocommerce' ); ?></button>
	</form>
</main>
