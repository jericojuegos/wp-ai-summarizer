<?php
/**
 * Handles AI summarization logic.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_AI_Summarizer_Logic {

	/**
	 * Gemini API Endpoint URL.
	 */
	private $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent';

	/**
	 * Summarize the provided text using Gemini AI.
	 *
	 * @param string $text The text to summarize.
	 * @param string $api_key The Gemini API Key.
	 * @return string|WP_Error The summary or an error object.
	 */
	public function summarize_text( $text, $api_key ) {
		if ( empty( $api_key ) ) {
			return new WP_Error( 'missing_api_key', 'Gemini API Key is required.' );
		}

		$body = array(
			'contents' => array(
				array(
					'parts' => array(
						array(
							'text' => "Please provide a concise summary of the following text:\n\n" . $text,
						),
					),
				),
			),
		);

		$response = wp_remote_post(
			add_query_arg( 'key', $api_key, $this->api_url ),
			array(
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode( $body ),
				'timeout' => 30,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );

		if ( 200 !== $response_code ) {
			return new WP_Error( 'api_error', 'API Response Error: ' . $response_body );
		}

		$data = json_decode( $response_body, true );

		if ( isset( $data['candidates'][0]['content']['parts'][0]['text'] ) ) {
			return $data['candidates'][0]['content']['parts'][0]['text'];
		}

		return new WP_Error( 'invalid_format', 'Invalid response format from Gemini API.' );
	}

	/**
	 * Translate the provided text into a target language.
	 *
	 * @param string $text The text to translate.
	 * @param string $target_language The target language name.
	 * @param string $api_key The Gemini API Key.
	 * @return string|WP_Error The translation or an error object.
	 */
	public function translate_text( $text, $target_language, $api_key ) {
		if ( empty( $api_key ) ) {
			return new WP_Error( 'missing_api_key', 'Gemini API Key is required.' );
		}

		$body = array(
			'contents' => array(
				array(
					'parts' => array(
						array(
							'text' => "Translate the following text into $target_language. Provide only the translation, no introductory text or explanations:\n\n" . $text,
						),
					),
				),
			),
		);

		$response = wp_remote_post(
			add_query_arg( 'key', $api_key, $this->api_url ),
			array(
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode( $body ),
				'timeout' => 30,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );

		if ( 200 !== $response_code ) {
			return new WP_Error( 'api_error', 'API Response Error: ' . $response_body );
		}

		$data = json_decode( $response_body, true );

		if ( isset( $data['candidates'][0]['content']['parts'][0]['text'] ) ) {
			return $data['candidates'][0]['content']['parts'][0]['text'];
		}

		return new WP_Error( 'invalid_format', 'Invalid response format from Gemini API.' );
	}
}
