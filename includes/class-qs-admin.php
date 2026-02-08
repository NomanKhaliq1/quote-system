<?php

class QS_Admin {

    public function add_settings_page() {
        add_options_page(
            __( 'Quote System Email', 'quote-system' ),
            __( 'Quote Email', 'quote-system' ),
            'manage_options',
            'qs-email-settings',
            array( $this, 'render_settings_page' )
        );
    }
    public function add_docs_page() {
        add_submenu_page(
            'options-general.php',
            __( 'Quote System Docs', 'quote-system' ),
            __( 'Quote Docs', 'quote-system' ),
            'manage_options',
            'qs-docs',
            array( $this, 'render_docs_page' )
        );
    }


    public function register_settings() {
        register_setting(
            'qs_email_settings',
            'qs_email_settings',
            array( $this, 'sanitize_email_settings' )
        );

        add_settings_section(
            'qs_email_main',
            __( 'Email Settings', 'quote-system' ),
            '__return_false',
            'qs-email-settings'
        );

        add_settings_field( 'email_to', __( 'To', 'quote-system' ), array( $this, 'render_field_email_to' ), 'qs-email-settings', 'qs_email_main' );
        add_settings_field( 'email_cc', __( 'CC', 'quote-system' ), array( $this, 'render_field_email_cc' ), 'qs-email-settings', 'qs_email_main' );
        add_settings_field( 'email_bcc', __( 'BCC', 'quote-system' ), array( $this, 'render_field_email_bcc' ), 'qs-email-settings', 'qs_email_main' );
        add_settings_field( 'email_subject', __( 'Subject', 'quote-system' ), array( $this, 'render_field_email_subject' ), 'qs-email-settings', 'qs_email_main' );
        add_settings_field( 'email_body', __( 'Body', 'quote-system' ), array( $this, 'render_field_email_body' ), 'qs-email-settings', 'qs_email_main' );

    }

    public function sanitize_email_settings( $input ) {
        $clean = array();
        $clean['email_to'] = isset( $input['email_to'] ) ? sanitize_text_field( $input['email_to'] ) : '';
        $clean['email_cc'] = isset( $input['email_cc'] ) ? sanitize_text_field( $input['email_cc'] ) : '';
        $clean['email_bcc'] = isset( $input['email_bcc'] ) ? sanitize_text_field( $input['email_bcc'] ) : '';
        $clean['email_subject'] = isset( $input['email_subject'] ) ? sanitize_text_field( $input['email_subject'] ) : '';
        $clean['email_body'] = isset( $input['email_body'] ) ? wp_kses_post( $input['email_body'] ) : '';
        return $clean;
    }

    private function get_settings_value( $key, $default = '' ) {
        $settings = get_option( 'qs_email_settings', array() );
        return isset( $settings[ $key ] ) && $settings[ $key ] !== '' ? $settings[ $key ] : $default;
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Quote Email Settings', 'quote-system' ); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( 'qs_email_settings' );
                do_settings_sections( 'qs-email-settings' );
                submit_button();
                ?>
            </form>
            <p><?php esc_html_e( 'Placeholders: {product}, {name}, {email}, {quantity}, {length}, {width}, {depth}, {number_of_products}, {weight}, {handles}, {size}, {lid}, {material}, {print}, {finishing}, {options}, {addon}', 'quote-system' ); ?></p>
        </div>
        <?php
    }

    public function render_docs_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Quote System Docs', 'quote-system' ); ?></h1>
            <p><?php esc_html_e( 'Use these shortcodes and pages to display quote forms and manage quote requests.', 'quote-system' ); ?></p>

            <h2><?php esc_html_e( 'Core Shortcodes', 'quote-system' ); ?></h2>
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Shortcode', 'quote-system' ); ?></th>
                        <th><?php esc_html_e( 'Purpose', 'quote-system' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>[quote_dashboard]</td><td><?php esc_html_e( 'Quote cart page (list + submit).', 'quote-system' ); ?></td></tr>
                    <tr><td>[qs_quote_cart]</td><td><?php esc_html_e( 'Standalone quote cart table.', 'quote-system' ); ?></td></tr>
                    <tr><td>[qs_mini_cart]</td><td><?php esc_html_e( 'Quote cart sidebar icon + drawer.', 'quote-system' ); ?></td></tr>
                    <tr><td>[qs_quote_button]</td><td><?php esc_html_e( 'Default inline quote form (corrugated).', 'quote-system' ); ?></td></tr>
                </tbody>
            </table>

            <h2><?php esc_html_e( 'Form Shortcodes', 'quote-system' ); ?></h2>
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Form', 'quote-system' ); ?></th>
                        <th><?php esc_html_e( 'Shortcode', 'quote-system' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><?php esc_html_e( 'Corrugated', 'quote-system' ); ?></td><td>[qs_quote_form_corrugated]</td></tr>
                    <tr><td><?php esc_html_e( 'Display', 'quote-system' ); ?></td><td>[qs_quote_form_display]</td></tr>
                    <tr><td><?php esc_html_e( 'Folding Carton', 'quote-system' ); ?></td><td>[qs_quote_form_folding_carton]</td></tr>
                    <tr><td><?php esc_html_e( 'Insert', 'quote-system' ); ?></td><td>[qs_quote_form_insert]</td></tr>
                    <tr><td><?php esc_html_e( 'Mailer Bag', 'quote-system' ); ?></td><td>[qs_quote_form_mailer_bag]</td></tr>
                    <tr><td><?php esc_html_e( 'Paper Bag', 'quote-system' ); ?></td><td>[qs_quote_form_paper_bag]</td></tr>
                    <tr><td><?php esc_html_e( 'Pouches', 'quote-system' ); ?></td><td>[qs_quote_form_pouches]</td></tr>
                    <tr><td><?php esc_html_e( 'Restaurant', 'quote-system' ); ?></td><td>[qs_quote_form_restaurant]</td></tr>
                    <tr><td><?php esc_html_e( 'Restaurant Clear Cup', 'quote-system' ); ?></td><td>[qs_quote_form_restaurant_clear_cup]</td></tr>
                    <tr><td><?php esc_html_e( 'Restaurant Paper Bowl', 'quote-system' ); ?></td><td>[qs_quote_form_restaurant_paper_bowl]</td></tr>
                    <tr><td><?php esc_html_e( 'Restaurant Paper Cup', 'quote-system' ); ?></td><td>[qs_quote_form_restaurant_paper_cup]</td></tr>
                    <tr><td><?php esc_html_e( 'Reusable Bag', 'quote-system' ); ?></td><td>[qs_quote_form_reusable_bag]</td></tr>
                    <tr><td><?php esc_html_e( 'Rigid Box', 'quote-system' ); ?></td><td>[qs_quote_form_rigid_box]</td></tr>
                </tbody>
            </table>

            <h2><?php esc_html_e( 'Flow Summary', 'quote-system' ); ?></h2>
            <ul>
                <li><?php esc_html_e( 'Forms add items to the quote cart.', 'quote-system' ); ?></li>
                <li><?php esc_html_e( 'Submit Quote Request sends one email with all items.', 'quote-system' ); ?></li>
                <li><?php esc_html_e( 'Quote requests are stored as a custom post type: quote_request.', 'quote-system' ); ?></li>
            </ul>
        </div>
        <?php
    }

    public function render_field_email_to() {
        $value = $this->get_settings_value( 'email_to', get_option( 'admin_email' ) );
        echo '<input type="text" name="qs_email_settings[email_to]" value="' . esc_attr( $value ) . '" class="regular-text" />';
        echo '<p class="description">' . esc_html__( 'Comma-separated list of recipients.', 'quote-system' ) . '</p>';
    }

    public function render_field_email_cc() {
        $value = $this->get_settings_value( 'email_cc' );
        echo '<input type="text" name="qs_email_settings[email_cc]" value="' . esc_attr( $value ) . '" class="regular-text" />';
    }

    public function render_field_email_bcc() {
        $value = $this->get_settings_value( 'email_bcc' );
        echo '<input type="text" name="qs_email_settings[email_bcc]" value="' . esc_attr( $value ) . '" class="regular-text" />';
    }

    public function render_field_email_subject() {
        $value = $this->get_settings_value( 'email_subject', 'New Quote Request - {product}' );
        echo '<input type="text" name="qs_email_settings[email_subject]" value="' . esc_attr( $value ) . '" class="regular-text" />';
    }

    public function render_field_email_body() {
        $value = $this->get_settings_value( 'email_body', "New quote request\nProduct: {product}\nName: {name}\nEmail: {email}\nQuantity: {quantity}\nDimensions: {length} x {width} x {depth}\nMaterial: {material}\nPrint: {print}\nFinishing: {finishing}\nOptions: {options}\nAddon: {addon}\n" );
        echo '<textarea name="qs_email_settings[email_body]" rows="8" class="large-text">' . esc_textarea( $value ) . '</textarea>';
    }

    public function register_admin_columns() {
        add_filter( 'manage_quote_request_posts_columns', array( $this, 'add_quote_columns' ) );
        add_action( 'manage_quote_request_posts_custom_column', array( $this, 'render_quote_columns' ), 10, 2 );
    }

    public function add_quote_columns( $columns ) {
        $new_columns = array();
        foreach ( $columns as $key => $label ) {
            if ( 'title' === $key ) {
                $new_columns['title'] = $label;
                $new_columns['qs_customer'] = __( 'Customer', 'quote-system' );
                $new_columns['qs_email'] = __( 'Email', 'quote-system' );
            } else {
                $new_columns[ $key ] = $label;
            }
        }
        return $new_columns;
    }

    public function render_quote_columns( $column, $post_id ) {
        if ( 'qs_customer' === $column ) {
            $name = get_post_meta( $post_id, '_qs_user_name', true );
            echo esc_html( $name ? $name : '-' );
            return;
        }
        if ( 'qs_email' === $column ) {
            $email = get_post_meta( $post_id, '_qs_user_email', true );
            if ( $email ) {
                echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
            } else {
                echo esc_html__( '-', 'quote-system' );
            }
        }
    }

    public function add_meta_boxes() {
        add_meta_box(
            'qs_quote_details',
            __( 'Quote Details', 'quote-system' ),
            array( $this, 'render_quote_details_box' ),
            'quote_request',
            'normal',
            'high'
        );
    }

    public function render_quote_details_box( $post ) {
        // Retrieve metadata
        $cart_items = get_post_meta( $post->ID, '_qs_cart_items', true );
        $user_email = get_post_meta( $post->ID, '_qs_user_email', true );
        $quote_price = get_post_meta( $post->ID, '_qs_quote_price', true );
        $status = get_post_meta( $post->ID, '_qs_status', true );
        $quote_history = get_post_meta( $post->ID, '_qs_quote_history', true );

        // Fallback for old single-item quotes
        if ( ! $cart_items ) {
            $product_id = get_post_meta( $post->ID, '_qs_product_id', true );
            if ( $product_id ) {
                $cart_items = array( array(
                    'product_id' => $product_id,
                    'quantity' => get_post_meta( $post->ID, '_qs_quantity', true ),
                    // Add other fields if needed for fallback
                ) );
            }
        }

        // Nonce field
        wp_nonce_field( 'qs_save_quote_details', 'qs_quote_details_nonce' );

        ?>
        <div class="qs-admin-details">
            <p><strong><?php _e( 'User Email:', 'quote-system' ); ?></strong> <a href="mailto:<?php echo esc_attr( $user_email ); ?>"><?php echo esc_html( $user_email ); ?></a></p>
            <hr>
            
            <?php if ( $cart_items && is_array( $cart_items ) ) : ?>
                <table class="widefat fixed" cellspacing="0">
                    <thead>
                        <tr>
                            <th><?php _e( 'Image', 'quote-system' ); ?></th>
                            <th><?php _e( 'Product', 'quote-system' ); ?></th>
                            <th><?php _e( 'Specs', 'quote-system' ); ?></th>
                            <th><?php _e( 'Artwork', 'quote-system' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $cart_items as $item ) : 
                            $product = wc_get_product( $item['product_id'] );
                            $product_name = $product ? $product->get_name() : 'Unknown Product';
                            $product_image = $product ? $product->get_image( array( 50, 50 ) ) : '';
                            
                            // Specs String
                            $specs = [];
                            if ( ! empty( $item['quantity'] ) ) $specs[] = 'Qty: ' . $item['quantity'];
                            if ( ! empty( $item['length'] ) && ! empty( $item['width'] ) && ! empty( $item['depth'] ) ) {
                                $specs[] = 'Dim: ' . $item['length'] . 'x' . $item['width'] . 'x' . $item['depth'];
                            }
                            if ( ! empty( $item['length'] ) ) $specs[] = 'Length: ' . $item['length'];
                            if ( ! empty( $item['width'] ) ) $specs[] = 'Width: ' . $item['width'];
                            if ( ! empty( $item['depth'] ) ) $specs[] = 'Depth: ' . $item['depth'];
                            if ( ! empty( $item['number_of_products'] ) ) $specs[] = 'Products: ' . $item['number_of_products'];
                            if ( ! empty( $item['weight'] ) ) $specs[] = 'Weight: ' . $item['weight'];
                            if ( ! empty( $item['handles'] ) ) $specs[] = 'Handles: ' . $item['handles'];
                            if ( ! empty( $item['size'] ) ) $specs[] = 'Size: ' . $item['size'];
                            if ( ! empty( $item['lid'] ) ) $specs[] = 'Lid: ' . $item['lid'];
                            if ( ! empty( $item['material'] ) ) $specs[] = 'Mat: ' . $item['material'];
                            if ( ! empty( $item['print'] ) ) $specs[] = 'Print: ' . $item['print'];
                            
                            // Artwork
                            $artwork_link = '-';
                            if ( ! empty( $item['artwork_id'] ) ) {
                                $url = wp_get_attachment_url( $item['artwork_id'] );
                                $artwork_link = '<a href="' . esc_url( $url ) . '" target="_blank">View</a>';
                            }
                        ?>
                        <tr>
                            <td><?php echo $product_image; ?></td>
                            <td><?php echo esc_html( $product_name ); ?></td>
                            <td><?php echo implode( '<br>', array_map( 'esc_html', $specs ) ); ?></td>
                            <td><?php echo $artwork_link; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p><?php _e( 'No items found.', 'quote-system' ); ?></p>
            <?php endif; ?>
            
            <hr>

            <div class="qs-quote-actions">
                <p>
                    <label for="qs_quote_price"><strong><?php _e( 'Total Quote Price ($):', 'quote-system' ); ?></strong></label>
                    <input type="number" id="qs_quote_price" name="qs_quote_price" value="<?php echo esc_attr( $quote_price ); ?>" step="0.01">
                </p>
                <p>
                    <label for="qs_status"><strong><?php _e( 'Status:', 'quote-system' ); ?></strong></label>
                    <select id="qs_status" name="qs_status">
                        <option value="pending" <?php selected( $status, 'pending' ); ?>><?php _e( 'Pending', 'quote-system' ); ?></option>
                        <option value="quoted" <?php selected( $status, 'quoted' ); ?>><?php _e( 'Quoted', 'quote-system' ); ?></option>
                    </select>
                </p>
            </div>

            <?php if ( is_array( $quote_history ) && ! empty( $quote_history ) ) : ?>
                <hr>
                <h4><?php _e( 'Quote Amount History', 'quote-system' ); ?></h4>
                <table class="widefat fixed" cellspacing="0">
                    <thead>
                        <tr>
                            <th><?php _e( 'Date', 'quote-system' ); ?></th>
                            <th><?php _e( 'Amount', 'quote-system' ); ?></th>
                            <th><?php _e( 'Requirements Snapshot', 'quote-system' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $quote_history as $entry ) : 
                            $when = isset( $entry['timestamp'] ) ? $entry['timestamp'] : '';
                            $amount = isset( $entry['amount'] ) ? $entry['amount'] : '';
                            $details = isset( $entry['details'] ) && is_array( $entry['details'] ) ? $entry['details'] : array();
                            $parts = array();
                            if ( isset( $details['quantity'] ) && $details['quantity'] !== '' ) $parts[] = 'Qty: ' . $details['quantity'];
                            if ( isset( $details['length'] ) && $details['length'] !== '' ) $parts[] = 'Dim: ' . $details['length'] . 'x' . $details['width'] . 'x' . $details['depth'];
                            if ( isset( $details['material'] ) && $details['material'] !== '' ) $parts[] = 'Mat: ' . $details['material'];
                            if ( isset( $details['print'] ) && $details['print'] !== '' ) $parts[] = 'Print: ' . $details['print'];
                            if ( isset( $details['finishing'] ) && $details['finishing'] !== '' ) $parts[] = 'Fin: ' . $details['finishing'];
                        ?>
                        <tr>
                            <td><?php echo esc_html( $when ); ?></td>
                            <td><?php echo esc_html( $amount ); ?></td>
                            <td><?php echo esc_html( implode( ' | ', $parts ) ); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php
    }

    public function save_meta_box_data( $post_id ) {
        if ( ! isset( $_POST['qs_quote_details_nonce'] ) ) {
            return;
        }
        if ( ! wp_verify_nonce( $_POST['qs_quote_details_nonce'], 'qs_save_quote_details' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        if ( isset( $_POST['qs_quote_price'] ) ) {
            update_post_meta( $post_id, '_qs_quote_price', sanitize_text_field( $_POST['qs_quote_price'] ) );
        }
        if ( isset( $_POST['qs_status'] ) ) {
            update_post_meta( $post_id, '_qs_status', sanitize_text_field( $_POST['qs_status'] ) );
        }
    }
}
