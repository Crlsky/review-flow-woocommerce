<?php

class Test_Review_Submission extends WP_UnitTestCase {
	public function test_get_request_does_not_save_an_rating() {
		$storage = $this->createMock( 'Review_Storage' );
		$storage->expects( $this->never() )->method( 'save_order_rating' );
		$submission = new Review_Submission( $storage );

		$result = $submission->process( 'GET', array() );

		$this->assertFalse( $result['success'] );
	}

	public function test_rejects_ratings_outside_one_to_five() {
		$order = $this->create_order();
		$storage = $this->createMock( 'Review_Storage' );
		$storage->expects( $this->never() )->method( 'save_order_rating' );
		$routes = $this->createMock( 'Review_Routes' );
		$routes->method( 'validate_request' )->willReturn( true );
		$submission = new Review_Submission( $storage, $routes );

		$result = $submission->process(
			'POST',
			array(
				'rf_review_nonce' => wp_create_nonce( 'rf_submit_review' ),
				'order_id'        => 42,
				'token'           => 'valid-token',
				'rf_view'          => 'order',
				'rating'          => '6',
			)
		);

		$this->assertFalse( $result['success'] );
	}

	public function test_saves_a_valid_order_rating_from_post() {
		$order = $this->create_order();
		$storage = $this->createMock( 'Review_Storage' );
		$storage->expects( $this->once() )
			->method( 'save_order_rating' )
			->with( $order, 5 );
		$routes = $this->createMock( 'Review_Routes' );
		$routes->method( 'validate_request' )->willReturn( true );
		$submission = new Review_Submission( $storage, $routes );

		$result = $submission->process(
			'POST',
			array(
				'rf_review_nonce' => wp_create_nonce( 'rf_submit_review' ),
				'order_id'        => 42,
				'token'           => 'valid-token',
				'rf_view'          => 'order',
				'rating'          => '5',
			)
		);

		$this->assertTrue( $result['success'] );
	}

	public function test_storage_saves_order_rating_and_adds_internal_order_note() {
		$order = $this->getMockBuilder( 'WC_Order' )
			->disableOriginalConstructor()
			->onlyMethods( array( 'update_meta_data', 'save', 'add_order_note' ) )
			->getMock();

		$order->expects( $this->once() )
			->method( 'update_meta_data' )
			->with( Review_Storage::ORDER_RATING_META, 5 );
		$order->expects( $this->once() )->method( 'save' );
		$order->expects( $this->once() )
			->method( 'add_order_note' )
			->with( 'Ocena zamówienia: 5/5.' );

		$storage = new Review_Storage();
		$storage->save_order_rating( $order, 5 );
	}

	private function create_order() {
		return $this->getMockBuilder( 'WC_Order' )
			->disableOriginalConstructor()
			->onlyMethods( array( 'get_id', 'get_order_key' ) )
			->getMock();
	}
}
