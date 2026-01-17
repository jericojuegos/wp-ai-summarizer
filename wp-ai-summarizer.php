<?php
/**
 * Plugin Name: AI Spark Summarizer
 * Description: A simple WordPress plugin that uses AI to summarize post content.
 * Version: 1.0.0
 * Author: Jerico
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define plugin constants
define( 'WP_AI_SUMMARIZER_PATH', plugin_dir_path( __FILE__ ) );
define( 'WP_AI_SUMMARIZER_URL', plugin_dir_url( __FILE__ ) );

/**
 * Simple .env loader
 */
function wp_ai_summarizer_load_env() {
	$file = WP_AI_SUMMARIZER_PATH . '.env';
	if ( ! file_exists( $file ) ) {
		return;
	}

	$lines = file( $file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
	foreach ( $lines as $line ) {
		if ( strpos( trim( $line ), '#' ) === 0 ) {
			continue;
		}

		list( $name, $value ) = explode( '=', $line, 2 );
		$name  = trim( $name );
		$value = trim( $value );

		if ( ! defined( $name ) ) {
			define( $name, $value );
		}
	}
}
wp_ai_summarizer_load_env();

// Include the logic class
require_once WP_AI_SUMMARIZER_PATH . 'includes/class-summarizer.php';

/**
 * Main plugin class
 */
class AI_Spark_Summarizer {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'wp_ajax_test_ai_summary', array( $this, 'ajax_test_ai_summary' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_ai_meta_box' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
	}

	/**
	 * Enqueue scripts for the admin post editor.
	 */
	public function enqueue_admin_scripts( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		wp_enqueue_script(
			'ai-spark-editor',
			WP_AI_SUMMARIZER_URL . 'assets/js/admin-editor.js',
			array( 'jquery' ),
			'1.0.0',
			true
		);

		// Pass data to JS
		wp_localize_script( 'ai-spark-editor', 'ai_spark_params', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'ai_spark_nonce' ),
		) );
	}

	/**
	 * Add AI Meta Box to posts and pages.
	 */
	public function add_ai_meta_box() {
		add_meta_box(
			'ai_spark_summarizer_box',
			'AI Spark Summarizer',
			array( $this, 'render_ai_meta_box' ),
			array( 'post', 'page' ),
			'side',
			'high'
		);
	}

	/**
	 * Render the Meta Box content.
	 */
	public function render_ai_meta_box( $post ) {
		$languages = array(
			''   => 'No Translation (English)',
			'es' => 'Spanish',
			'fr' => 'French',
			'ja' => 'Japanese',
			'de' => 'German'
		);
		?>
		<div id="ai-spark-meta-container">
			<p>Select target language for the summary:</p>
			<select id="ai-spark-language" style="width: 100%; margin-bottom: 15px;">
				<?php foreach ( $languages as $code => $name ) : ?>
					<option value="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $name ); ?></option>
				<?php endforeach; ?>
			</select>

			<button type="button" id="ai-spark-summarize-btn" class="button button-secondary" style="width: 100%;">Summarize & Translate</button>
			
			<div id="ai-spark-summary-result" style="margin-top: 15px; display: none;">
				<strong>Summary:</strong>
				<div id="ai-spark-summary-text" style="padding: 10px; border: 1px solid #ddd; background: #f9f9f9; font-style: italic; margin-top: 5px;"></div>
			</div>
			
			<div id="ai-spark-loader" style="display: none; margin-top: 10px;">
				<span class="spinner is-active" style="float: none; margin: 0 5px 0 0;"></span> Processing...
			</div>
		</div>
		<?php
	}

	public function register_admin_menu() {
		add_menu_page(
			'AI Spark Summarizer',
			'AI Summarizer',
			'manage_options',
			'ai-spark-summarizer',
			array( $this, 'admin_page_callback' ),
			'dashicons-lightbulb',
			100
		);
	}

	public function admin_page_callback() {
		?>
		<div class="wrap">
			<h1>AI Spark Summarizer</h1>
			<p>Welcome! Use the form below to test the AI summarization.</p>
			
			<div class="card" style="max-width: 600px; padding: 20px;">
				<label for="ai-test-text"><strong>Text to Summarize:</strong></label><br>
				<textarea id="ai-test-text" style="width: 100%; height: 100px; margin: 10px 0;">WordPress is a free and open-source content management system (CMS) based on PHP and MySQL.</textarea>
				
				<label for="ai-api-key"><strong>Gemini API Key:</strong></label><br>
				<input type="password" id="ai-api-key" style="width: 100%; margin: 10px 0;" placeholder="Enter your Gemini API key">
				
				<button id="run-ai-test" class="button button-primary">Run Test</button>
				
				<div id="ai-test-result" style="margin-top: 20px; padding: 10px; border: 1px dashed #ccc; display: none;">
					<strong>Result:</strong>
					<div id="ai-result-content"></div>
				</div>
			</div>

			<script>
			jQuery(document).ready(function($) {
				$('#run-ai-test').click(function() {
					var text = $('#ai-test-text').val();
					var key = $('#ai-api-key').val();
					var $result = $('#ai-test-result');
					var $content = $('#ai-result-content');

					$result.show();
					$content.text('Processing...');

					$.post(ajaxurl, {
						action: 'test_ai_summary',
						text: text,
						api_key: key
					}, function(response) {
						if (response.success) {
							$content.html('<p>' + response.data + '</p>');
						} else {
							$content.html('<p style="color:red;">Error: ' + response.data + '</p>');
						}
					});
				});
			});
			</script>
		</div>
		<?php
	}

	public function ajax_test_ai_summary() {
		check_ajax_referer( 'ai_spark_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$raw_text   = isset( $_POST['text'] ) ? $_POST['text'] : '';
		$raw_lang   = isset( $_POST['target_language'] ) ? $_POST['target_language'] : '';
		$raw_key    = isset( $_POST['api_key'] ) ? $_POST['api_key'] : '';

		$text            = sanitize_textarea_field( $raw_text );
		$target_language = sanitize_text_field( $raw_lang );
		$api_key         = ! empty( $raw_key ) ? sanitize_text_field( $raw_key ) : ( defined( 'GEMINI_API_KEY' ) ? GEMINI_API_KEY : '' );

		if ( empty( $api_key ) ) {
			wp_send_json_error( 'Gemini API Key is missing. Please add it to your .env file or the form.' );
		}

		$logic = new WP_AI_Summarizer_Logic();
		
		// If a target language is specified, we translate after summarizing
		$result = $logic->summarize_text( $text, $api_key );

		if ( ! is_wp_error( $result ) && ! empty( $target_language ) ) {
			$result = $logic->translate_text( $result, $target_language, $api_key );
		}

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( $result->get_error_message() );
		}

		wp_send_json_success( $result );
	}
}

new AI_Spark_Summarizer();
