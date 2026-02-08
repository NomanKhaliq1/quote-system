<?php

class QS_Debug_Logger {

	/**
	 * Register a shutdown hook to capture fatal errors into a plugin-local log.
	 */
	public static function boot() {
		static $registered = false;
		if ( $registered ) {
			return;
		}
		$registered = true;

		register_shutdown_function( array( __CLASS__, 'log_last_error' ) );
	}

	/**
	 * Capture the last PHP error (if fatal) and append to qs-error.log.
	 */
	public static function log_last_error() {
		$error = error_get_last();
		if ( ! $error ) {
			return;
		}

		$fatal_types = array(
			E_ERROR,
			E_PARSE,
			E_CORE_ERROR,
			E_COMPILE_ERROR,
			E_USER_ERROR,
			E_RECOVERABLE_ERROR,
		);

		if ( ! in_array( $error['type'], $fatal_types, true ) ) {
			return;
		}

		$log_file = QS_PLUGIN_DIR . 'qs-error.log';
		$uri      = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
		$user     = is_user_logged_in() ? wp_get_current_user()->user_login : 'guest';

		$line = sprintf(
			'[%s] %s in %s:%s | URL: %s | User: %s',
			date( 'c' ),
			isset( $error['message'] ) ? $error['message'] : 'Unknown error',
			isset( $error['file'] ) ? $error['file'] : 'n/a',
			isset( $error['line'] ) ? $error['line'] : 'n/a',
			$uri,
			$user
		);

		// Fallback to error_log if direct file write fails.
		if ( ! @file_put_contents( $log_file, $line . PHP_EOL, FILE_APPEND ) ) {
			error_log( $line );
		}
	}
}
