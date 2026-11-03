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
			->with( $order, 5 )
			->willReturn( true );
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
			->onlyMethods( array( 'get_id', 'get_meta', 'update_meta_data', 'save', 'add_order_note' ) )
			->getMock();

		$order->method( 'get_id' )->willReturn( 42 );
		$order->expects( $this->exactly( 2 ) )
			->method( 'get_meta' )
			->with( Review_Storage::ORDER_RATING_META, true )
			->willReturn( '' );
		$order->expects( $this->once() )
			->method( 'update_meta_data' )
			->with( Review_Storage::ORDER_RATING_META, 5 );
		$order->expects( $this->once() )->method( 'save' );
		$order->expects( $this->once() )
			->method( 'add_order_note' )
			->with( 'Ocena zamówienia: 5/5.' );

		$storage = new Review_Storage();
		$this->assertTrue( $storage->save_order_rating( $order, 5 ) );
	}

	public function test_storage_does_not_save_or_add_a_second_order_rating() {
		$order = $this->getMockBuilder( 'WC_Order' )
			->disableOriginalConstructor()
			->onlyMethods( array( 'get_meta', 'update_meta_data', 'save', 'add_order_note' ) )
			->getMock();

		$order->expects( $this->once() )
			->method( 'get_meta' )
			->with( Review_Storage::ORDER_RATING_META, true )
			->willReturn( '5' );
		$order->expects( $this->never() )->method( 'update_meta_data' );
		$order->expects( $this->never() )->method( 'save' );
		$order->expects( $this->never() )->method( 'add_order_note' );

		$this->assertFalse( ( new Review_Storage() )->save_order_rating( $order, 4 ) );
	}

	public function test_saves_product_review_to_the_order_item_once() {
		$product_id = self::factory()->post->create(
			array(
				'post_type' => 'product',
			)
		);
		$order = $this->getMockBuilder( 'WC_Order' )
			->disableOriginalConstructor()
			->onlyMethods( array( 'get_id', 'get_order_key', 'get_item' ) )
			->getMock();
		$order->method( 'get_id' )->willReturn( 42 );
		$item = $this->getMockBuilder( 'WC_Order_Item_Product' )
			->disableOriginalConstructor()
			->getMock();
		$order->method( 'get_item' )->with( 7 )->willReturn( $item );

		$storage = $this->createMock( 'Review_Storage' );
		$storage->expects( $this->once() )
			->method( 'save_product_review' )
			->with( $item, 4, 'Świetny produkt.' )
			->willReturn( true );
		$routes = $this->createMock( 'Review_Routes' );
		$routes->method( 'validate_request' )->willReturn( true );
		$submission = new Review_Submission( $storage, $routes );

		$result = $submission->process(
			'POST',
			array(
				'rf_review_nonce' => wp_create_nonce( 'rf_submit_review' ),
				'order_id'        => 42,
				'item_id'         => 7,
				'token'           => 'valid-token',
				'rf_view'          => 'product',
				'rating'           => '4',
				'review'           => 'Świetny produkt.',
			)
		);

		$this->assertTrue( $result['success'] );
	}

	public function test_rejects_a_second_order_rating() {
		$order = $this->create_order();
		$storage = $this->createMock( 'Review_Storage' );
		$storage->expects( $this->once() )
			->method( 'save_order_rating' )
			->willReturn( false );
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
				'rating'           => '5',
			)
		);

		$this->assertFalse( $result['success'] );
	}

	public function test_rejects_a_second_product_review() {
		$order = $this->create_order();
		$item = $this->getMockBuilder( 'WC_Order_Item_Product' )
			->disableOriginalConstructor()
			->getMock();
		$order->method( 'get_item' )->with( 7 )->willReturn( $item );

		$storage = $this->createMock( 'Review_Storage' );
		$storage->expects( $this->once() )
			->method( 'save_product_review' )
			->with( $item, 4, 'Świetny produkt.' )
			->willReturn( false );
		$routes = $this->createMock( 'Review_Routes' );
		$routes->method( 'validate_request' )->willReturn( true );
		$submission = new Review_Submission( $storage, $routes );

		$result = $submission->process(
			'POST',
			array(
				'rf_review_nonce' => wp_create_nonce( 'rf_submit_review' ),
				'order_id'        => 42,
				'item_id'         => 7,
				'token'           => 'valid-token',
				'rf_view'          => 'product',
				'rating'           => '4',
				'review'           => 'Świetny produkt.',
			)
		);

		$this->assertFalse( $result['success'] );
	}

	private function create_order() {
		return $this->getMockBuilder( 'WC_Order' )
			->disableOriginalConstructor()
			->onlyMethods( array( 'get_id', 'get_order_key' ) )
			->getMock();
	}
}
