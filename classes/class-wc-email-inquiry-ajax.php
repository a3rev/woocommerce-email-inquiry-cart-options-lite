<?php

namespace A3Rev\WCEmailInquiry;

// File Security Check
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ajax
{

	public function __construct() {
		$this->add_ajax_events();
	}

	/**
	 * Hook in methods - uses WordPress ajax handlers (admin-ajax).
	 */
	public function add_ajax_events() {
		$ajax_events = array(
			'submit_form'     => true,
		);

		foreach ( $ajax_events as $ajax_event => $nopriv ) {
			add_action( 'wp_ajax_wc_email_inquiry_' . $ajax_event, array( $this, str_replace( '-', '_', $ajax_event ) . '_ajax' ) );

			if ( $nopriv ) {
				add_action( 'wp_ajax_nopriv_wc_email_inquiry_' . $ajax_event, array( $this, str_replace( '-', '_', $ajax_event ) . '_ajax' ) );
			}
		}
	}

	public function submit_form_ajax() {

		$json_var = array(
			'status'  => 'error',
			'message' => __( "Sorry, this product don't enable email inquiry.", 'woocommerce-email-inquiry-cart-options' ),
		);

		if ( ! check_ajax_referer( 'wc-ei-default-form', 'security', false ) ) {
			wp_send_json( $json_var );
			die();
		}

		$product_id         = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$your_name          = isset( $_POST['your_name'] ) ? sanitize_text_field( wp_unslash( $_POST['your_name'] ) ) : '';
		$your_email         = isset( $_POST['your_email'] ) ? wp_unslash( wp_strip_all_tags( $_POST['your_email'] ) ) : '';
		$your_phone         = isset( $_POST['your_phone'] ) ? wp_unslash( wp_strip_all_tags( $_POST['your_phone'] ) ) : '';
		$your_message       = isset( $_POST['your_message'] ) ? wp_unslash( wp_strip_all_tags( $_POST['your_message'] ) ) : '';
		$send_copy_yourself = isset( $_POST['send_copy'] ) ? wp_unslash( wp_strip_all_tags( $_POST['send_copy'] ) ) : '';

		if ( ! is_email( $your_email ) ) {
			wp_send_json( $json_var );
			die();
		}

		global $wc_email_inquiry_contact_form_settings;
		$required_error = ' ' . __( 'is required', 'woocommerce-email-inquiry-cart-options' );
		$form_errors    = array();

		if ( isset( $wc_email_inquiry_contact_form_settings['name_required'] ) && 'no' !== $wc_email_inquiry_contact_form_settings['name_required'] && '' === trim( $your_name ) ) {
			$form_errors[] = __( 'Name', 'woocommerce-email-inquiry-cart-options' ) . $required_error;
		}

		if ( isset( $wc_email_inquiry_contact_form_settings['show_phone'] ) && 'no' !== $wc_email_inquiry_contact_form_settings['show_phone']
			&& isset( $wc_email_inquiry_contact_form_settings['phone_required'] ) && 'no' !== $wc_email_inquiry_contact_form_settings['phone_required'] && '' === trim( $your_phone ) ) {
			$form_errors[] = __( 'Phone', 'woocommerce-email-inquiry-cart-options' ) . $required_error;
		}

		if ( isset( $wc_email_inquiry_contact_form_settings['message_required'] ) && 'no' !== $wc_email_inquiry_contact_form_settings['message_required'] && '' === trim( $your_message ) ) {
			$form_errors[] = __( 'Message', 'woocommerce-email-inquiry-cart-options' ) . $required_error;
		}

		if ( ! ( isset( $wc_email_inquiry_contact_form_settings['acceptance'] ) && 'no' === $wc_email_inquiry_contact_form_settings['acceptance'] ) && empty( $_POST['agree_terms'] ) ) {
			$form_errors[] = __( 'You need to agree to the website terms and conditions if want to submit this inquiry', 'woocommerce-email-inquiry-cart-options' );
		}

		if ( ! empty( $form_errors ) ) {
			$json_var['message'] = implode( '<br />', array_map( 'esc_html', $form_errors ) );
			wp_send_json( $json_var );
			die();
		}

		$email_result = Functions::email_inquiry( $product_id, $your_name, $your_email, $your_phone, $your_message, $send_copy_yourself );

		if ( false !== $email_result ) {
			$json_var['status']  = 'success';
			$json_var['message'] = $email_result;
		}

		wp_send_json( $json_var );

		die();
	}
}
