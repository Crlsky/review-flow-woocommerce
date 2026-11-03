<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Review_Routes {
	/**
	 * Rejestruje parametry routingu i obsługę żądań.
	 */
	public function register() {
		add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
		add_action( 'template_redirect', array( $this, 'dispatch' ) );
	}

	/**
	 * Dodaje własne parametry zapytania.
	 *
	 * @param array $vars Parametry WordPressa.
	 * @return array
	 */
	public function register_query_vars( $vars ) {
		$vars[] = 'rf_view';
		$vars[] = 'order_id';
		$vars[] = 'item_id';
		$vars[] = 'token';

		return $vars;
	}

	/**
	 * Weryfikuje zamówienie, podpis oraz opcjonalną pozycję.
	 *
	 * @param WC_Order $order  Zamówienie.
	 * @param string   $token  Token z linku.
	 * @param int|null $item_id ID pozycji zamówienia.
	 * @return bool
	 */
	public function validate_request( $order, $token, $item_id = null ) {
		if ( ! $order instanceof WC_Order || ! is_string( $token ) ) {
			return false;
		}

		$expected = Review_Email::create_token( $order );

		if ( ! hash_equals( $expected, $token ) ) {
			return false;
		}

		if ( null !== $item_id && ! $this->item_belongs_to_order( $order, $item_id ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Sprawdza, czy pozycja należy do zamówienia.
	 *
	 * @param WC_Order $order   Zamówienie.
	 * @param int      $item_id ID pozycji.
	 * @return bool
	 */
	public function item_belongs_to_order( $order, $item_id ) {
		foreach ( $order->get_items( 'line_item' ) as $existing_item_id => $item ) {
			if ( (int) $existing_item_id === (int) $item_id ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Obsługuje formularze i wyświetla właściwy widok.
	 */
	public function dispatch() {
		$request_method = strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' );
		$view_source    = 'POST' === $request_method ? $_POST : $_GET;
		$view           = isset( $view_source['rf_view'] ) ? sanitize_key( wp_unslash( $view_source['rf_view'] ) ) : '';

		if ( ! in_array( $view, array( 'order', 'product', 'result' ), true ) ) {
			return;
		}

		$this->enqueue_assets();

		if ( 'result' === $view ) {
			$this->render_result( __( 'Ocena została zapisana.', 'rewiev-flow-woocommerce' ), true );
		}

		$order_id = isset( $_REQUEST['order_id'] ) ? absint( wp_unslash( $_REQUEST['order_id'] ) ) : 0;
		$token    = isset( $_REQUEST['token'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['token'] ) ) : '';
		$order    = $order_id ? wc_get_order( $order_id ) : false;
		$item_id  = null;

		if ( 'product' === $view ) {
			$item_id = isset( $_REQUEST['item_id'] ) ? absint( wp_unslash( $_REQUEST['item_id'] ) ) : 0;
		}

		if ( ! $this->validate_request( $order, $token, 'product' === $view ? $item_id : null ) ) {
			$this->render_result( __( 'Link jest nieprawidłowy lub wygasł.', 'rewiev-flow-woocommerce' ), false );
		}

		if ( 'POST' === $request_method ) {
			$result = ( new Review_Submission( new Review_Storage(), $this ) )->process(
				'POST',
				wp_unslash( $_POST )
			);
			$this->render_result( $result['message'], $result['success'] );
		}

		$storage = new Review_Storage();

		if ( 'order' === $view && $storage->has_order_rating( $order ) ) {
			$this->render_result( __( 'Ocena tego zamówienia została już wysłana.', 'rewiev-flow-woocommerce' ), false );
		}

		if ( 'order' === $view ) {
			$rating_input = isset( $_GET['rating'] ) && is_scalar( $_GET['rating'] )
				? (string) wp_unslash( $_GET['rating'] )
				: '';

			if ( ! preg_match( '/^[1-5]$/', $rating_input ) ) {
				$this->render_result( __( 'Wybierz ocenę od 1 do 5.', 'rewiev-flow-woocommerce' ), false );
			}

			$rating = (int) $rating_input;
			$this->render_template(
				'rate-order.php',
				array(
					'order'  => $order,
					'token'  => $token,
					'rating' => $rating,
				)
			);
		}

		$item = $order->get_item( $item_id );

		if ( $item && $storage->has_product_review( $item ) ) {
			$this->render_result( __( 'Opinia dla tego produktu została już wysłana.', 'rewiev-flow-woocommerce' ), false );
		}

		$this->render_template(
			'rate-product.php',
			array(
				'order' => $order,
				'item'  => $item,
				'item_id' => $item_id,
				'token' => $token,
			)
		);
	}

	/**
	 * Enqueue modułowe style i skrypt.
	 */
	private function enqueue_assets() {
		wp_enqueue_style(
			'review-flow',
			REVIEW_FLOW_URL . 'assets/css/review-flow.css',
			array(),
			REVIEW_FLOW_VERSION
		);
		wp_enqueue_script(
			'review-flow',
			REVIEW_FLOW_URL . 'assets/js/review-flow.js',
			array(),
			REVIEW_FLOW_VERSION,
			true
		);
	}

	/**
	 * Renderuje szablon modułu i kończy żądanie.
	 *
	 * @param string $template Nazwa szablonu.
	 * @param array  $data     Dane szablonu.
	 */
	private function render_template( $template, $data ) {
		$path = REVIEW_FLOW_PATH . 'templates/' . $template;

		if ( ! is_readable( $path ) ) {
			$this->render_result( __( 'Nie udało się wczytać formularza.', 'rewiev-flow-woocommerce' ), false );
		}

		?>
		<!doctype html>
		<html <?php language_attributes(); ?>>
		<head>
			<meta charset="<?php bloginfo( 'charset' ); ?>">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<?php wp_head(); ?>
		</head>
		<body <?php body_class(); ?>>
			<?php wp_body_open(); ?>
			<div style="display: flex; justify-content: center">
				<img
					src="<?php echo esc_url( home_url( '/wp-content/uploads/2024/05/Cremini.png' ) ); ?>"
					alt="<?php echo esc_attr__( 'Cremini', 'rewiev-flow-woocommerce' ); ?>"
					style="display: block; max-width: 20%; height: auto;"
				>
			</div>
		<?php
		extract( $data, EXTR_SKIP );
		include $path;
		?>
		<div style="margin-bottom: 20%"></div>
		<?php
		get_footer();
		exit;
	}

	/**
	 * Renderuje widok wyniku.
	 *
	 * @param string $message Komunikat.
	 * @param bool   $success Czy operacja się powiodła.
	 */
	private function render_result( $message, $success ) {
		$this->render_template(
			'review-result.php',
			array(
				'message' => $message,
				'success' => $success,
			)
		);
	}
}
