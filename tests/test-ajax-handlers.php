<?php
/**
 * Timeliner AJAX handler integration tests.
 *
 * Intended for execution in a WordPress core test suite where this theme is active.
 */

if ( ! class_exists( 'WP_Ajax_UnitTestCase' ) ) {
	return;
}

class Timeliner_Ajax_Handlers_Test extends WP_Ajax_UnitTestCase {
	public function set_up() {
		parent::set_up();
		$_POST = array();
	}

	private function run_ajax_action( $action ) {
		try {
			$this->_handleAjax( $action );
		} catch ( WPAjaxDieStopException $e ) {
			// Expected for wp_send_json/wp_die during AJAX handlers.
		} catch ( WPAjaxDieContinueException $e ) {
			// Some handlers may use continue behavior in WP test environment.
		}

		return json_decode( $this->_last_response, true );
	}

	public function test_contact_rejects_invalid_nonce() {
		$_POST = array(
			'action' => 'contact',
			'name' => 'Test User',
			'email' => 'test@example.com',
			'subject' => 'Hello',
			'message' => 'Body',
			'nonce' => 'invalid',
		);

		$response = $this->run_ajax_action( 'contact' );
		$this->assertIsArray( $response );
		$this->assertArrayHasKey( 'error', $response );
	}

	public function test_contact_rejects_invalid_email() {
		$_POST = array(
			'action' => 'contact',
			'name' => 'Test User',
			'email' => 'not-an-email',
			'subject' => 'Hello',
			'message' => 'Body',
			'nonce' => wp_create_nonce( 'timeliner_ajax' ),
		);

		$response = $this->run_ajax_action( 'contact' );
		$this->assertSame( 'E-mail address is not valid.', $response['error'] );
	}

	public function test_subscribe_rejects_invalid_email() {
		$_POST = array(
			'action' => 'subscribe',
			'email' => 'bad-email',
			'nonce' => wp_create_nonce( 'timeliner_ajax' ),
		);

		$response = $this->run_ajax_action( 'subscribe' );
		$this->assertSame( 'Email is empty or invalid.', $response['error'] );
	}

	public function test_likes_rejects_missing_post_id() {
		$_POST = array(
			'action' => 'likes',
			'nonce' => wp_create_nonce( 'timeliner_ajax' ),
		);

		$response = $this->run_ajax_action( 'likes' );
		$this->assertSame( 'Invalid post.', $response['error'] );
	}
}
