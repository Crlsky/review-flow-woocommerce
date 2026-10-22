<?php

class Test_Review_Email extends WP_UnitTestCase {
	public function test_does_not_send_a_second_request_for_an_order() {
		$order = $this->getMockBuilder( 'WC_Order' )
			->disableOriginalConstructor()
			->onlyMethods( array( 'get_meta' ) )
			->getMock();

		$order->expects( $this->once() )
			->method( 'get_meta' )
			->with( Review_Storage::EMAIL_SENT_META )
			->willReturn( '2026-01-01 10:00:00' );

		$this->assertFalse( Review_Email::send_order( $order ) );
	}

	public function test_token_is_signed_using_order_id_and_order_key() {
		$order = $this->getMockBuilder( 'WC_Order' )
			->disableOriginalConstructor()
			->onlyMethods( array( 'get_id', 'get_order_key' ) )
			->getMock();

		$order->method( 'get_id' )->willReturn( 42 );
		$order->method( 'get_order_key' )->willReturn( 'order-key' );

		$this->assertSame(
			hash_hmac( 'sha256', '42|order-key', wp_salt( 'auth' ) ),
			Review_Email::create_token( $order )
		);
	}
}
