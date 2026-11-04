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
	<title><?php echo esc_html__( 'Mail Ocena Zamówienia', 'rewiev-flow-woocommerce' ); ?></title>
	<style>
		body { margin: 0; padding: 0; background: #EBEBEA; }
		table { border-collapse: collapse; }
		a { color: #8C383C; }
		@media only screen and (max-width: 620px) {
			.wrap { width: 100% !important; }
			.pad { padding-left: 20px !important; padding-right: 20px !important; }
			.h1 { font-size: 26px !important; line-height: 32px !important; }
		}
	</style>
</head>
<body style="background:#EBEBEA;margin:0">
	<div style="display:none;max-height:0;overflow:hidden;mso-hide:all">Jedno kliknięcie wystarczy. Powiedz nam, jak oceniasz zamówienie i produkty Cremini.&#8199;&#847;&#8199;&#847;&#8199;&#847;&#8199;&#847;&#8199;&#847;</div>
	<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#EBEBEA">
		<tr>
			<td align="center" style="padding:24px 10px">
				<table role="presentation" class="wrap" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background:#FFFFFF">
					<tr>
						<td align="center" bgcolor="#8C383C" style="padding:10px 20px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:11px;letter-spacing:1.5px;color:#FFFFFF">DZIĘKUJEMY ZA ZAKUPY W CREMINI</td>
					</tr>
					<tr>
						<td align="center" style="padding:28px 20px 24px;border-bottom:1px solid #DADAD8">
							<a href="https://cremini.com.pl/?utm_source=getresponse&amp;utm_medium=email&amp;utm_campaign=ocena_zamowienia" target="_blank" style="font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:28px;font-weight:700;letter-spacing:4px;color:#8C383C;text-decoration:none">
								<img
									src="<?php echo esc_url( home_url( '/wp-content/uploads/2024/05/Cremini.png' ) ); ?>"
									alt="<?php echo esc_attr__( 'Cremini', 'rewiev-flow-woocommerce' ); ?>"
									style="display: block; max-width: 20%; height: auto;"
								>
							</a>
						</td>
					</tr>

					<tr>
						<td class="pad" align="center" bgcolor="#F4F2EF" style="padding:48px 48px 44px">
							<p style="margin:0 0 10px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:11px;font-weight:700;letter-spacing:2px;color:#8C383C;text-transform:uppercase">TWOJA OPINIA</p>
							<h1 class="h1" style="margin:0 0 16px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:30px;line-height:36px;font-weight:700;color:#000000">Jak oceniasz swoje zamówienie?</h1>
							<p style="margin:0 0 28px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:15px;line-height:24px;color:#333333">Mamy nadzieję, że paczka dotarła sprawnie, a kosmetyki już działają.<br>Kliknij gwiazdkę i powiedz nam, jak było: od zamówienia po dostawę.</p>
							<table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0">
								<tr>
									<?php for ( $rating = 1; $rating <= 5; $rating++ ) : ?>
										<td align="center" style="padding:0 5px">
											<a href="<?php echo esc_url( add_query_arg( 'rating', $rating, $order_url ) ); ?>" target="_blank" aria-label="<?php echo esc_attr( sprintf( __( 'Oceń na %d z 5', 'rewiev-flow-woocommerce' ), $rating ) ); ?>" style="display:inline-block;width:52px;height:52px;line-height:52px;border:1.5px solid #8C383C;border-radius:50%;background:#FFFFFF;font-family:Arial,Helvetica,sans-serif;font-size:24px;color:#8C383C;text-decoration:none;text-align:center">&#9733;</a>
											<p style="margin:6px 0 0;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;color:#000000"><?php echo esc_html( (string) $rating ); ?></p>
										</td>
									<?php endfor; ?>
								</tr>
							</table>
							<table role="presentation" width="300" align="center" cellpadding="0" cellspacing="0" border="0" style="margin-top:10px">
								<tr>
									<td align="left" style="font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:11px;color:#777777">1 – słabo</td>
									<td align="right" style="font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:11px;color:#777777">5 – świetnie</td>
								</tr>
							</table>
							<p style="margin:22px 0 0;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:12px;line-height:18px;color:#777777">Po kliknięciu otworzy się formularz oceny zamówienia. Ocena zostanie zapisana dopiero po wysłaniu formularza.</p>
						</td>
					</tr>

					<tr>
						<td class="pad" style="padding:44px 40px 20px">
							<div style="padding:0 6px;text-align:center">
								<p style="margin:0 0 10px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:11px;font-weight:700;letter-spacing:2px;color:#8C383C;text-transform:uppercase">MINUTA, KTÓRA POMAGA INNYM</p>
								<h2 style="margin:0 0 16px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:22px;line-height:28px;font-weight:700;letter-spacing:0.5px;color:#000000;text-transform:uppercase">Oceń produkty, których używasz</h2>
								<p style="margin:0 0 30px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:15px;line-height:24px;color:#333333">Twoja opinia pojawi się na stronie produktu i pomoże innym osobom dobrać pielęgnację do swojej skóry. Wybierz kosmetyk z zamówienia, przewiń do sekcji opinii i zostaw ocenę.</p>
							</div>
							<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
								<?php foreach ( $product_urls as $index => $product ) : ?>
									<?php if ( 0 === $index % 3 ) : ?>
										<tr>
									<?php endif; ?>
									<td width="33%" valign="top" align="center" style="padding:0 6px 22px">
										<a href="<?php echo esc_url( $product['url'] ); ?>" target="_blank"><img src="<?php echo esc_url( $product['image'] ); ?>" width="160" alt="<?php echo esc_attr( $product['name'] ); ?>" style="display:block;width:100%;max-width:160px;height:auto;border:0;border-radius:6px;margin:0 auto"></a>
										<p style="margin:10px 0 8px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:12px;line-height:16px;font-weight:700;color:#000000"><?php echo esc_html( $product['name'] ); ?></p>
										<a href="<?php echo esc_url( $product['url'] ); ?>" target="_blank" style="font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:11px;font-weight:700;letter-spacing:1px;color:#8C383C;text-decoration:underline">OCEŃ &#9733;</a>
									</td>
									<?php if ( 2 === $index % 3 ) : ?>
										</tr>
									<?php endif; ?>
								<?php endforeach; ?>
								<?php if ( ! empty( $product_urls ) && 0 !== count( $product_urls ) % 3 ) : ?>
									<?php for ( $empty_cell = 0; $empty_cell < 3 - count( $product_urls ) % 3; $empty_cell++ ) : ?>
										<td width="33%">&nbsp;</td>
									<?php endfor; ?>
									</tr>
								<?php endif; ?>
							</table>
						</td>
					</tr>

					<tr>
						<td class="pad" style="padding:0 48px 44px">
							<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-left:3px solid #8C383C;background:#F4F2EF">
								<tr>
									<td style="padding:22px 24px">
										<p style="margin:0 0 8px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;color:#000000">Nie wiesz, co napisać?</p>
										<p style="margin:0;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:14px;line-height:22px;color:#333333">Wystarczą 2–3 zdania: jaką masz skórę, jak długo używasz produktu i co zauważasz. Taka opinia jest dla innych najcenniejsza.</p>
									</td>
								</tr>
							</table>
						</td>
					</tr>

					<tr>
						<td class="pad" align="center" bgcolor="#8C383C" style="padding:44px 48px">
							<p style="margin:0 0 8px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:11px;font-weight:700;letter-spacing:2px;color:#C9A67E">COŚ POSZŁO NIE TAK?</p>
							<p style="margin:0 0 14px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:20px;line-height:26px;font-weight:700;color:#FFFFFF">Napisz do nas – rozwiążemy to</p>
							<p style="margin:0 0 22px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:14px;line-height:22px;color:#DDDDDD">Uszkodzona paczka, pytanie o stosowanie albo produkt nie spełnił oczekiwań? Odpowiemy i pomożemy.</p>
							<table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0">
								<tr>
									<td align="center" bgcolor="#FFFFFF" style="border-radius:4px"><a href="mailto:biuro@cremini.com.pl?subject=Moje%20zam%C3%B3wienie%20Cremini" target="_blank" style="display:inline-block;padding:16px 28px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;letter-spacing:1px;color:#8C383C;text-decoration:none;border-radius:4px">NAPISZ DO NAS</a></td>
								</tr>
							</table>
							<p style="margin:16px 0 0;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:13px;color:#DDDDDD">lub zadzwoń: <a href="tel:+48601708728" style="color:#FFFFFF;text-decoration:none;font-weight:700">601 708 728</a></p>
						</td>
					</tr>

					<tr>
						<td class="pad" align="center" style="padding:32px 48px 36px">
							<p style="margin:0 0 12px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:14px;line-height:22px;color:#333333">Dziękujemy, że jesteś z nami.<br><b>Zespół Cremini</b></p>
							<p style="margin:0;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:13px;line-height:20px;color:#555555"><a href="https://cremini.com.pl/?utm_source=getresponse&amp;utm_medium=email&amp;utm_campaign=ocena_zamowienia" target="_blank" style="color:#555555">cremini.com.pl</a> · biuro@cremini.com.pl · 601 708 728</p>
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
</body>
</html>
