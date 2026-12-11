<?php
/**
 * Front-end output of the maintenance page.
 *
 * @package Maintenance_Mode_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Intercepts front-end requests while maintenance mode is on.
 */
class MMLITE_Frontend {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'template_redirect', array( $this, 'maybe_serve' ), 0 );
	}

	/**
	 * Whether the current visitor skips the maintenance page.
	 *
	 * @return bool
	 */
	public function visitor_bypasses() {
		$bypass = is_user_logged_in() && current_user_can( MMLITE_Settings::bypass_capability() );
		if ( wp_doing_cron() || wp_doing_ajax() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			$bypass = true;
		}
		/**
		 * Filters whether the current request bypasses maintenance mode.
		 *
		 * @param bool $bypass Whether to bypass.
		 */
		return (bool) apply_filters( 'mmlite_bypass', $bypass );
	}

	/**
	 * Whether this request is an administrator previewing the page.
	 *
	 * @return bool
	 */
	private function is_preview() {
		// Read-only flag; access is gated by a capability check, nothing is changed.
		return isset( $_GET['mmlite_preview'] ) && current_user_can( 'manage_options' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}

	/**
	 * Serve the maintenance page when appropriate.
	 *
	 * @return void
	 */
	public function maybe_serve() {
		$preview = $this->is_preview();
		if ( ! $preview && ( ! MMLITE_Settings::is_enabled() || $this->visitor_bypasses() ) ) {
			return;
		}

		$settings = MMLITE_Settings::all();
		$is_503   = 'maintenance' === $settings['mode'] && ! $preview;

		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Standard cache-plugin constant.
		}
		status_header( $is_503 ? 503 : 200 );
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		if ( $is_503 ) {
			header( 'Retry-After: ' . ( (int) $settings['retry_after'] * HOUR_IN_SECONDS ) );
		}

		$mmlite = $settings; // Used by the template.
		include MMLITE_DIR . 'templates/maintenance-page.php';
		exit;
	}
}
