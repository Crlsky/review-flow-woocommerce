<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html lang="pl">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html__( 'Oceń swoje zamówienie', 'rewiev-flow-woocommerce' ); ?></title>
</head>
<body style="margin:0;padding:24px;background:#f4f2ef;color:#141413;font-family:Arial,Helvetica,sans-serif">
	<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
		<tr>
			<td align="center">
				<table role="presentation" width="600" cellpadding="24" cellspacing="0" border="0" style="max-width:600px;background:#fff">
					<tr>
						<td>
							<h1><?php echo esc_html__( 'Jak oceniasz swoje zamówienie?', 'rewiev-flow-woocommerce' ); ?></h1>
							<p>
								<?php
								printf(
									/* translators: %s: order number */
									esc_html__( 'Dziękujemy za zamówienie nr %s. Wybierz ocenę, aby przejść do bezpiecznego formularza.', 'rewiev-flow-woocommerce' ),
									esc_html( $order->get_order_number() )
								);
								?>
							</p>

							<table role="presentation" cellpadding="6" cellspacing="0" border="0">
								<tr>
									<?php for ( $rating = 1; $rating <= 5; $rating++ ) : ?>
										<td align="center">
											<a href="<?php echo esc_url( add_query_arg( 'rating', $rating, $order_url ) ); ?>" style="color:#8c383c;font-size:28px;text-decoration:none" aria-label="<?php echo esc_attr( sprintf( __( 'Oceń na %d z 5', 'rewiev-flow-woocommerce' ), $rating ) ); ?>">&#9733;</a>
											<div><?php echo esc_html( (string) $rating ); ?></div>
										</td>
									<?php endfor; ?>
								</tr>
							</table>

							<h2><?php echo esc_html__( 'Oceń produkty z zamówienia', 'rewiev-flow-woocommerce' ); ?></h2>
							<ul>
								<?php foreach ( $product_urls as $product ) : ?>
									<li>
										<a href="<?php echo esc_url( $product['url'] ); ?>">
											<img src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>" width="100" style="display:block;width:100px;height:auto;border:0">
											<?php echo esc_html( $product['name'] ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
							<p><?php echo esc_html__( 'Kliknięcie linku otworzy formularz. Ocena zostanie zapisana dopiero po wysłaniu formularza.', 'rewiev-flow-woocommerce' ); ?></p>
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
</body>
</html>
