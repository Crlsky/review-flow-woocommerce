<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<main class="rf-review">
	<h1><?php echo esc_html__( 'Potwierdź ocenę zamówienia', 'rewiev-flow-woocommerce' ); ?></h1>
	<p><?php echo esc_html( sprintf( __( 'Zamówienie nr %s', 'rewiev-flow-woocommerce' ), $order->get_order_number() ) ); ?></p>
	<p><?php echo esc_html( sprintf( __( 'Wybrana ocena: %d/5', 'rewiev-flow-woocommerce' ), $rating ) ); ?></p>
	<form method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="rf-review__form">
		<input type="hidden" name="rf_view" value="order">
		<input type="hidden" name="order_id" value="<?php echo esc_attr( (string) $order->get_id() ); ?>">
		<input type="hidden" name="token" value="<?php echo esc_attr( $token ); ?>">
		<?php wp_nonce_field( 'rf_submit_review', 'rf_review_nonce' ); ?>
		<input type="hidden" name="rating" value="<?php echo esc_attr( (string) $rating ); ?>">
		<button type="submit"><?php echo esc_html__( 'Potwierdź ocenę', 'rewiev-flow-woocommerce' ); ?></button>
	</form>
</main>
