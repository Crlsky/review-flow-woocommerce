<?php

class Test_Review_Routes extends WP_UnitTestCase {
	public function test_rejects_an_invalid_token() {
		$order = $this->create_order_with_item( 12 );
		$routes = new Review_Routes();

		$this->assertFalse( $routes->validate_request( $order, 'invalid-token' ) );
	}

	public function test_rejects_a_product_item_not_in_the_order() {
		$order = $this->create_order_with_item( 12 );
		$routes = new Review_Routes();
		$token  = Review_Email::create_token( $order );

		$this->assertFalse( $routes->validate_request( $order, $token, 99 ) );
	}

	private function create_order_with_item( $item_id ) {
		$item = $this->getMockBuilder( 'WC_Order_Item_Product' )
			->disableOriginalConstructor()
			->getMock();

		return new class( $item_id, $item ) extends WC_Order {
			private $test_item_id;
			private $test_item;

			public function __construct( $item_id, $item ) {
				$this->test_item_id = $item_id;
				$this->test_item    = $item;
			}

			public function get_id() {
				return 42;
			}

			public function get_order_key() {
				return 'order-key';
			}

			public function get_items( $type = 'line_item' ) {
				return array( $this->test_item_id => $this->test_item );
			}
		};
	}
}
