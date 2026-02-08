<?php

class QS_Frontend {

	public function enqueue_scripts() {
		wp_enqueue_style( 'qs-style', QS_PLUGIN_URL . 'assets/css/style.css', array(), '1.0.0' );
		wp_enqueue_script( 'qs-script', QS_PLUGIN_URL . 'assets/js/script.js', array( 'jquery' ), '1.0.0', true );

		wp_localize_script( 'qs-script', 'qs_vars', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'qs_quote_nonce' )
		) );
	}

    public function replace_add_to_cart() {
        global $product;
        // Include the inline form template
        include QS_PLUGIN_DIR . 'templates/quote-form.php';
    }

    public function render_quote_button_shortcode() {
        ob_start();
        $this->replace_add_to_cart();
        return ob_get_clean();
    }

    public function render_quote_form_corrugated() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form.php';
        return ob_get_clean();
    }

    public function render_quote_form_display() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-display.php';
        return ob_get_clean();
    }

    public function render_quote_form_folding_carton() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-folding-carton.php';
        return ob_get_clean();
    }

    public function render_quote_form_insert() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-insert.php';
        return ob_get_clean();
    }

    public function render_quote_form_mailer_bag() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-mailer-bag.php';
        return ob_get_clean();
    }

    public function render_quote_form_paper_bag() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-paper-bag.php';
        return ob_get_clean();
    }

    public function render_quote_form_pouches() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-pouches.php';
        return ob_get_clean();
    }

    public function render_quote_form_restaurant() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-restaurant.php';
        return ob_get_clean();
    }

    public function render_quote_form_restaurant_clear_cup() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-restaurant-clear-cup.php';
        return ob_get_clean();
    }

    public function render_quote_form_restaurant_paper_bowl() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-restaurant-paper-bowl.php';
        return ob_get_clean();
    }

    public function render_quote_form_restaurant_paper_cup() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-restaurant-paper-cup.php';
        return ob_get_clean();
    }

    public function render_quote_form_reusable_bag() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-reusable-bag.php';
        return ob_get_clean();
    }

    public function render_quote_form_rigid_box() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-form-rigid-box.php';
        return ob_get_clean();
    }
    
    // Deprecated modal renderer, keeping empty or removing if no longer needed
    public function render_quote_modal() {
        // No-op as we switched to inline
    }

    public function render_quote_dashboard() {
        ob_start();
        include QS_PLUGIN_DIR . 'templates/quote-dashboard.php';
        return ob_get_clean();
    }

    public function render_mini_cart() {
        ob_start();

        $cart_items = array();
        if ( is_user_logged_in() ) {
            $user_id = get_current_user_id();
            $cart_items = get_user_meta( $user_id, '_qs_user_cart', true );
        } else {
            $cart_items = isset( $_SESSION['qs_cart'] ) ? $_SESSION['qs_cart'] : array();
        }
        if ( ! is_array( $cart_items ) ) {
            $cart_items = array();
        }
        $cart_count = count( $cart_items );
        ?>
        <div class="qs-mini-cart-wrapper">
            <button type="button" class="qs-cart-icon" id="qs-cart-toggle" aria-expanded="false" aria-controls="qs-mini-cart-dropdown" aria-label="<?php esc_attr_e( 'Toggle quote list', 'quote-system' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-bag"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                <span class="qs-cart-count" aria-label="<?php esc_attr_e( 'Quote cart items', 'quote-system' ); ?>"><?php echo $cart_count; ?></span>
            </button>
            <div class="qs-mini-cart-backdrop" aria-hidden="true"></div>
            <div class="qs-mini-cart-dropdown" id="qs-mini-cart-dropdown" aria-hidden="true">
                <?php if ( $cart_count > 0 ) : ?>
                    <div class="qs-mini-cart-header">
                        <div>
                            <p class="qs-mini-cart-title"><?php _e( 'Quote cart', 'quote-system' ); ?></p>
                            <p class="qs-mini-cart-subtitle"><?php echo sprintf( _n( '%d item', '%d items', $cart_count, 'quote-system' ), $cart_count ); ?></p>
                        </div>
                        <span class="qs-cart-count qs-cart-count-inline"><?php echo $cart_count; ?></span>
                    </div>
                    <ul class="qs-cart-list">
                        <?php foreach ( $cart_items as $item ) :
                            $product_id = isset( $item['product_id'] ) ? $item['product_id'] : 0;
                            $product = $product_id ? wc_get_product( $product_id ) : null;
                            $image   = $product ? $product->get_image( array( 50, 50 ) ) : '';
                            $name    = $product ? $product->get_name() : __( 'Unknown product', 'quote-system' );
                        ?>
                        <li>
                            <div class="qs-cart-item-img"><?php echo $image; ?></div>
                            <div class="qs-cart-item-details">
                                <h4><?php echo esc_html( $name ); ?></h4>
                                <p class="qs-quote-meta"><?php esc_html_e( 'Pending submission', 'quote-system' ); ?></p>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="qs-cart-actions">
                        <a href="/quote-request" class="button qs-view-cart-btn"><?php _e( 'View Quote Cart', 'quote-system' ); ?></a>
                    </div>
                <?php elseif ( ! is_user_logged_in() ) : ?>
                    <div class="qs-empty-mini-cart">
                        <p><?php _e( 'Your quote cart is empty.', 'quote-system' ); ?></p>
                        <a href="/my-account" class="button qs-browse-btn"><?php _e( 'Login', 'quote-system' ); ?></a>
                    </div>
                <?php else : ?>
                    <div class="qs-empty-mini-cart">
                        <p><?php _e( 'Your quote cart is empty.', 'quote-system' ); ?></p>
                        <a href="/shop" class="button qs-browse-btn"><?php _e( 'Browse Products', 'quote-system' ); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function render_quote_cart() {
        ob_start();
        
        $cart_items = array();
        if ( is_user_logged_in() ) {
            $user_id = get_current_user_id();
            $cart_items = get_user_meta( $user_id, '_qs_user_cart', true );
            if ( ! is_array( $cart_items ) ) $cart_items = array();
        } else {
            $cart_items = isset( $_SESSION['qs_cart'] ) ? $_SESSION['qs_cart'] : array();
        }

        include QS_PLUGIN_DIR . 'templates/quote-cart.php';
        return ob_get_clean();
    }

    /**
     * Safe wrapper for footer hook expecting a mini cart renderer.
     */
    public function output_mini_cart() {
        echo $this->render_mini_cart();
    }
}
