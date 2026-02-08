<?php

class QS_Loader {

	public function run() {
        if ( ! session_id() ) {
            session_start();
        }
		$this->includes();
		$this->init_hooks();
	}

	private function includes() {
		require_once QS_PLUGIN_DIR . 'includes/class-qs-post-types.php';
		require_once QS_PLUGIN_DIR . 'includes/class-qs-frontend.php';
		require_once QS_PLUGIN_DIR . 'includes/class-qs-admin.php';
		require_once QS_PLUGIN_DIR . 'includes/class-qs-ajax.php';
		require_once QS_PLUGIN_DIR . 'includes/class-qs-debug-logger.php';
	}

	private function init_hooks() {
		$post_types = new QS_Post_Types();
		add_action( 'init', array( $post_types, 'register_post_types' ) );

		$frontend = new QS_Frontend();
		add_action( 'wp_enqueue_scripts', array( $frontend, 'enqueue_scripts' ) );
		
        // Hook for removing Add to Cart and adding Quote button
        add_action( 'woocommerce_single_product_summary', array( $frontend, 'replace_add_to_cart' ), 30 );
        
        // Remove standard add to cart (Aggressive removal)
        remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
        remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 10 );
        remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 20 );

        // Add modal to footer
        add_action( 'wp_footer', array( $frontend, 'render_quote_modal' ) );

        // Shortcodes
        add_shortcode( 'quote_dashboard', array( $frontend, 'render_quote_dashboard' ) );
        add_shortcode( 'qs_quote_button', array( $frontend, 'render_quote_button_shortcode' ) );
        add_shortcode( 'qs_mini_cart', array( $frontend, 'render_mini_cart' ) );
        add_shortcode( 'qs_quote_cart', array( $frontend, 'render_quote_cart' ) );
        add_shortcode( 'qs_quote_form_corrugated', array( $frontend, 'render_quote_form_corrugated' ) );
        add_shortcode( 'qs_quote_form_display', array( $frontend, 'render_quote_form_display' ) );
        add_shortcode( 'qs_quote_form_folding_carton', array( $frontend, 'render_quote_form_folding_carton' ) );
        add_shortcode( 'qs_quote_form_insert', array( $frontend, 'render_quote_form_insert' ) );
        add_shortcode( 'qs_quote_form_mailer_bag', array( $frontend, 'render_quote_form_mailer_bag' ) );
        add_shortcode( 'qs_quote_form_paper_bag', array( $frontend, 'render_quote_form_paper_bag' ) );
        add_shortcode( 'qs_quote_form_pouches', array( $frontend, 'render_quote_form_pouches' ) );
        add_shortcode( 'qs_quote_form_restaurant', array( $frontend, 'render_quote_form_restaurant' ) );
        add_shortcode( 'qs_quote_form_restaurant_clear_cup', array( $frontend, 'render_quote_form_restaurant_clear_cup' ) );
        add_shortcode( 'qs_quote_form_restaurant_paper_bowl', array( $frontend, 'render_quote_form_restaurant_paper_bowl' ) );
        add_shortcode( 'qs_quote_form_restaurant_paper_cup', array( $frontend, 'render_quote_form_restaurant_paper_cup' ) );
        add_shortcode( 'qs_quote_form_reusable_bag', array( $frontend, 'render_quote_form_reusable_bag' ) );
        add_shortcode( 'qs_quote_form_rigid_box', array( $frontend, 'render_quote_form_rigid_box' ) );

		$admin = new QS_Admin();
        add_action( 'add_meta_boxes', array( $admin, 'add_meta_boxes' ) );
        add_action( 'save_post', array( $admin, 'save_meta_box_data' ) );
        add_action( 'admin_init', array( $admin, 'register_admin_columns' ) );
        add_action( 'admin_menu', array( $admin, 'add_settings_page' ) );
        add_action( 'admin_menu', array( $admin, 'add_docs_page' ) );
        add_action( 'admin_init', array( $admin, 'register_settings' ) );

		$ajax = new QS_Ajax();
        add_action( 'wp_ajax_qs_submit_quote', array( $ajax, 'handle_quote_submission' ) );
        add_action( 'wp_ajax_nopriv_qs_submit_quote', array( $ajax, 'handle_quote_submission' ) );
        add_action( 'wp_ajax_qs_finalize_quote', array( $ajax, 'handle_finalize_quote' ) );
        add_action( 'wp_ajax_nopriv_qs_finalize_quote', array( $ajax, 'handle_finalize_quote' ) );
        add_action( 'wp_ajax_qs_remove_cart_item', array( $ajax, 'handle_remove_cart_item' ) );
        add_action( 'wp_ajax_nopriv_qs_remove_cart_item', array( $ajax, 'handle_remove_cart_item' ) );

		// Always keep a lightweight fatal logger handy for field debugging.
		QS_Debug_Logger::boot();
	}
}
