<div class="qs-dashboard">
    <?php
    // --- Handle Delete Action ---
    if ( isset( $_GET['delete_quote'] ) && isset( $_GET['_wpnonce'] ) ) {
        $delete_id = intval( $_GET['delete_quote'] );
        if ( wp_verify_nonce( $_GET['_wpnonce'], 'delete_quote_' . $delete_id ) ) {
            // Verify ownership
            $quote_owner = get_post_meta( $delete_id, '_qs_user_email', true );
            $current_user_email = is_user_logged_in() ? wp_get_current_user()->user_email : '';
            
            if ( $quote_owner === $current_user_email ) {
                wp_delete_post( $delete_id, true );
                echo '<div class="qs-message-success">' . __( 'Quote request deleted successfully.', 'quote-system' ) . '</div>';
            }
        }
    }

    $view_quote_id = isset( $_GET['view_quote'] ) ? intval( $_GET['view_quote'] ) : 0;

    // --- Handle Update Action (single quote edit) ---
            if ( $view_quote_id && isset( $_POST['qs_update_quote'] ) && isset( $_POST['qs_update_quote_nonce'] ) ) {
        if ( wp_verify_nonce( $_POST['qs_update_quote_nonce'], 'qs_update_quote_' . $view_quote_id ) ) {
            $quote_owner = get_post_meta( $view_quote_id, '_qs_user_email', true );
            $current_user_email = is_user_logged_in() ? wp_get_current_user()->user_email : '';

            if ( $quote_owner === $current_user_email ) {
                // Capture current requirements before applying changes (for history).
                $old_values = array(
                    'quantity'  => get_post_meta( $view_quote_id, '_qs_quantity', true ),
                    'length'    => get_post_meta( $view_quote_id, '_qs_length', true ),
                    'width'     => get_post_meta( $view_quote_id, '_qs_width', true ),
                    'depth'     => get_post_meta( $view_quote_id, '_qs_depth', true ),
                    'material'  => get_post_meta( $view_quote_id, '_qs_material', true ),
                    'print'     => get_post_meta( $view_quote_id, '_qs_print', true ),
                    'finishing' => get_post_meta( $view_quote_id, '_qs_finishing', true ),
                    'options'   => get_post_meta( $view_quote_id, '_qs_options', true ),
                    'addon'     => get_post_meta( $view_quote_id, '_qs_addon', true ),
                );
                $old_cart_items = get_post_meta( $view_quote_id, '_qs_cart_items', true );
                if ( is_array( $old_cart_items ) && ! empty( $old_cart_items ) ) {
                    $old_item = $old_cart_items[0];
                    foreach ( $old_values as $key => $val ) {
                        if ( ( $val === '' || $val === null ) && isset( $old_item[ $key ] ) ) {
                            $old_values[ $key ] = $old_item[ $key ];
                        }
                    }
                }

                $updated = array(
                    'quantity'  => isset( $_POST['qs_quantity'] ) ? sanitize_text_field( $_POST['qs_quantity'] ) : '',
                    'length'    => isset( $_POST['qs_length'] ) ? sanitize_text_field( $_POST['qs_length'] ) : '',
                    'width'     => isset( $_POST['qs_width'] ) ? sanitize_text_field( $_POST['qs_width'] ) : '',
                    'depth'     => isset( $_POST['qs_depth'] ) ? sanitize_text_field( $_POST['qs_depth'] ) : '',
                    'material'  => isset( $_POST['qs_material'] ) ? sanitize_text_field( $_POST['qs_material'] ) : '',
                    'print'     => isset( $_POST['qs_print'] ) ? sanitize_text_field( $_POST['qs_print'] ) : '',
                    'finishing' => isset( $_POST['qs_finishing'] ) ? sanitize_text_field( $_POST['qs_finishing'] ) : '',
                    'options'   => isset( $_POST['qs_options'] ) ? sanitize_text_field( $_POST['qs_options'] ) : '',
                    'addon'     => isset( $_POST['qs_addon'] ) ? sanitize_text_field( $_POST['qs_addon'] ) : '',
                    'comments'  => isset( $_POST['qs_comments'] ) ? sanitize_textarea_field( $_POST['qs_comments'] ) : '',
                );

                update_post_meta( $view_quote_id, '_qs_quantity', $updated['quantity'] );
                update_post_meta( $view_quote_id, '_qs_length', $updated['length'] );
                update_post_meta( $view_quote_id, '_qs_width', $updated['width'] );
                update_post_meta( $view_quote_id, '_qs_depth', $updated['depth'] );
                update_post_meta( $view_quote_id, '_qs_material', $updated['material'] );
                update_post_meta( $view_quote_id, '_qs_print', $updated['print'] );
                update_post_meta( $view_quote_id, '_qs_finishing', $updated['finishing'] );
                update_post_meta( $view_quote_id, '_qs_options', $updated['options'] );
                update_post_meta( $view_quote_id, '_qs_addon', $updated['addon'] );
                update_post_meta( $view_quote_id, '_qs_comments', $updated['comments'] );

                $cart_items = get_post_meta( $view_quote_id, '_qs_cart_items', true );
                if ( is_array( $cart_items ) && ! empty( $cart_items ) ) {
                    $cart_items[0]['quantity'] = $updated['quantity'];
                    $cart_items[0]['length'] = $updated['length'];
                    $cart_items[0]['width'] = $updated['width'];
                    $cart_items[0]['depth'] = $updated['depth'];
                    $cart_items[0]['material'] = $updated['material'];
                    $cart_items[0]['print'] = $updated['print'];
                    $cart_items[0]['finishing'] = $updated['finishing'];
                    $cart_items[0]['options'] = $updated['options'];
                    $cart_items[0]['addon'] = $updated['addon'];
                    update_post_meta( $view_quote_id, '_qs_cart_items', $cart_items );
                }

                // If an amount was set, archive it with current requirements and clear price.
                $current_price = get_post_meta( $view_quote_id, '_qs_quote_price', true );
                if ( $current_price !== '' ) {
                    $history = get_post_meta( $view_quote_id, '_qs_quote_history', true );
                    if ( ! is_array( $history ) ) {
                        $history = array();
                    }
                    $history[] = array(
                        'timestamp' => current_time( 'mysql' ),
                        'amount'    => $current_price,
                        'details'   => array(
                            'quantity'  => $old_values['quantity'],
                            'length'    => $old_values['length'],
                            'width'     => $old_values['width'],
                            'depth'     => $old_values['depth'],
                            'material'  => $old_values['material'],
                            'print'     => $old_values['print'],
                            'finishing' => $old_values['finishing'],
                            'options'   => $old_values['options'],
                            'addon'     => $old_values['addon'],
                        ),
                    );
                    update_post_meta( $view_quote_id, '_qs_quote_history', $history );
                    delete_post_meta( $view_quote_id, '_qs_quote_price' );
                }

                echo '<div class="qs-message-success">' . __( 'Quote updated successfully.', 'quote-system' ) . '</div>';
            }
        }
    }

    if ( $view_quote_id ) {
        // ... (Single View Logic remains same) ...
        // --- Single Quote View ---
        $quote_post = get_post( $view_quote_id );
        
        // Security check: ensure user owns this quote
        $current_user_email = is_user_logged_in() ? wp_get_current_user()->user_email : '';
        $quote_email = get_post_meta( $view_quote_id, '_qs_user_email', true );

        if ( ! $quote_post || ( is_user_logged_in() && $quote_email !== $current_user_email ) ) {
            echo '<p>' . __( 'Invalid quote request.', 'quote-system' ) . '</p>';
            echo '<a href="' . remove_query_arg( 'view_quote' ) . '" class="button">' . __( 'Back to Quotes', 'quote-system' ) . '</a>';
        } else {
            // Retrieve Meta
            $product_id = get_post_meta( $view_quote_id, '_qs_product_id', true );
            $cart_items = get_post_meta( $view_quote_id, '_qs_cart_items', true );
            $first_item = ( is_array( $cart_items ) && ! empty( $cart_items ) ) ? $cart_items[0] : array();
            if ( ! $product_id && ! empty( $first_item['product_id'] ) ) {
                $product_id = $first_item['product_id'];
            }
            $product = $product_id ? wc_get_product( $product_id ) : null;
            $image = $product ? $product->get_image( array( 150, 150 ) ) : '';
            $product_name = $product ? $product->get_name() : get_the_title( $quote_post );
            
            $quantity = get_post_meta( $view_quote_id, '_qs_quantity', true );
            $length = get_post_meta( $view_quote_id, '_qs_length', true );
            $width = get_post_meta( $view_quote_id, '_qs_width', true );
            $depth = get_post_meta( $view_quote_id, '_qs_depth', true );
            $material = get_post_meta( $view_quote_id, '_qs_material', true );
            $print = get_post_meta( $view_quote_id, '_qs_print', true );
            $finishing = get_post_meta( $view_quote_id, '_qs_finishing', true );
            $options = get_post_meta( $view_quote_id, '_qs_options', true );
            $addon = get_post_meta( $view_quote_id, '_qs_addon', true );

            // Fallback to cart item data if single-field meta is empty
            if ( empty( $quantity ) && isset( $first_item['quantity'] ) ) $quantity = $first_item['quantity'];
            if ( empty( $length ) && isset( $first_item['length'] ) ) $length = $first_item['length'];
            if ( empty( $width ) && isset( $first_item['width'] ) ) $width = $first_item['width'];
            if ( empty( $depth ) && isset( $first_item['depth'] ) ) $depth = $first_item['depth'];
            if ( empty( $material ) && isset( $first_item['material'] ) ) $material = $first_item['material'];
            if ( empty( $print ) && isset( $first_item['print'] ) ) $print = $first_item['print'];
            if ( empty( $finishing ) && isset( $first_item['finishing'] ) ) $finishing = $first_item['finishing'];
            if ( empty( $options ) && isset( $first_item['options'] ) ) $options = $first_item['options'];
            if ( empty( $addon ) && isset( $first_item['addon'] ) ) $addon = $first_item['addon'];
            $comments = get_post_meta( $view_quote_id, '_qs_comments', true ); 
            ?>
            
            <div class="qs-single-quote-header">
                <div class="qs-header-title">
                    <p class="qs-header-kicker"><?php _e( 'Quote Details', 'quote-system' ); ?></p>
                    <h2><?php echo esc_html( $product_name ); ?></h2>
                </div>
                <div class="qs-header-actions">
                    <a href="<?php echo remove_query_arg( 'view_quote' ); ?>" class="button qs-back-btn"><?php _e( 'Back to List', 'quote-system' ); ?></a>
                    <button type="button" class="button qs-edit-toggle" data-qs-edit-target="qs-quote-form-<?php echo esc_attr( $view_quote_id ); ?>"><?php _e( 'Edit', 'quote-system' ); ?></button>
                </div>
            </div>

            <form class="qs-quote-details-wrapper qs-quote-form" id="qs-quote-form-<?php echo esc_attr( $view_quote_id ); ?>" method="post">
                <div class="qs-quote-item-row">
                    <div class="qs-quote-image">
                        <?php echo $image; ?>
                    </div>
                    <div class="qs-quote-info">
                        <div class="qs-specs-grid">
                            <div class="qs-spec-item">
                                <label for="qs_length"><strong>Length:</strong></label>
                                <input id="qs_length" name="qs_length" type="text" value="<?php echo esc_attr( $length ); ?>" class="qs-edit-input" readonly>
                            </div>
                            <div class="qs-spec-item">
                                <label for="qs_width"><strong>Width:</strong></label>
                                <input id="qs_width" name="qs_width" type="text" value="<?php echo esc_attr( $width ); ?>" class="qs-edit-input" readonly>
                            </div>
                            <div class="qs-spec-item">
                                <label for="qs_depth"><strong>Depth:</strong></label>
                                <input id="qs_depth" name="qs_depth" type="text" value="<?php echo esc_attr( $depth ); ?>" class="qs-edit-input" readonly>
                            </div>
                            <div class="qs-spec-item">
                                <label for="qs_material"><strong>Material:</strong></label>
                                <input id="qs_material" name="qs_material" type="text" value="<?php echo esc_attr( $material ); ?>" class="qs-edit-input" readonly>
                            </div>
                            <div class="qs-spec-item">
                                <label for="qs_print"><strong>Print:</strong></label>
                                <input id="qs_print" name="qs_print" type="text" value="<?php echo esc_attr( $print ); ?>" class="qs-edit-input" readonly>
                            </div>
                            <div class="qs-spec-item">
                                <label for="qs_finishing"><strong>Finishing:</strong></label>
                                <input id="qs_finishing" name="qs_finishing" type="text" value="<?php echo esc_attr( $finishing ); ?>" class="qs-edit-input" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="qs-quote-qty-col">
                        <label>Quantity</label>
                        <input type="text" name="qs_quantity" value="<?php echo esc_attr( $quantity ); ?>" class="qs-qty-input" readonly>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="qs-quote-comments">
                    <h4><?php _e( 'Your Comments', 'quote-system' ); ?></h4>
                    <textarea name="qs_comments" class="qs-edit-textarea" readonly><?php echo esc_textarea( $comments ); ?></textarea>
                </div>
                <div class="qs-quote-edit-actions">
                    <?php wp_nonce_field( 'qs_update_quote_' . $view_quote_id, 'qs_update_quote_nonce' ); ?>
                    <button type="submit" name="qs_update_quote" class="button alt qs-save-btn" disabled><?php _e( 'Save Changes', 'quote-system' ); ?></button>
                </div>
            </form>

            <?php
        }

    } else {
        // --- List View ---
        ?>
        <div class="qs-dashboard-header">
            <h2><?php _e( 'My Quotes', 'quote-system' ); ?></h2>
        </div>
        <div class="qs-cart-message" role="alert"></div>
        
        <?php
        $cart_items = array();
        if ( is_user_logged_in() ) {
            $user_id = get_current_user_id();
            $cart_items = get_user_meta( $user_id, '_qs_user_cart', true );
        } else {
            if ( ! session_id() ) {
                session_start();
            }
            $cart_items = isset( $_SESSION['qs_cart'] ) ? $_SESSION['qs_cart'] : array();
        }
        if ( ! is_array( $cart_items ) ) {
            $cart_items = array();
        }

        $company_name = '';
        $contact_name = '';
        $contact_email = '';
        $contact_phone = '';
        $contact_country = '';
        $contact_city = '';
        $contact_postal = '';

        if ( is_user_logged_in() ) {
            $user_id = get_current_user_id();
            $current_user = wp_get_current_user();

            $company_name = get_user_meta( $user_id, 'qs_company_name', true );
            if ( $company_name === '' ) {
                $company_name = get_user_meta( $user_id, 'billing_company', true );
            }

            $contact_name = get_user_meta( $user_id, 'qs_contact_name', true );
            if ( $contact_name === '' ) {
                $first_name = get_user_meta( $user_id, 'billing_first_name', true );
                $last_name = get_user_meta( $user_id, 'billing_last_name', true );
                $contact_name = trim( $first_name . ' ' . $last_name );
            }
            if ( $contact_name === '' ) {
                $contact_name = $current_user ? $current_user->display_name : '';
            }

            $contact_email = get_user_meta( $user_id, 'qs_contact_email', true );
            if ( $contact_email === '' ) {
                $contact_email = $current_user ? $current_user->user_email : '';
            }

            $contact_phone = get_user_meta( $user_id, 'qs_contact_phone', true );
            if ( $contact_phone === '' ) {
                $contact_phone = get_user_meta( $user_id, 'billing_phone', true );
            }

            $contact_country = get_user_meta( $user_id, 'qs_contact_country', true );
            if ( $contact_country === '' ) {
                $contact_country = get_user_meta( $user_id, 'billing_country', true );
            }

            $contact_city = get_user_meta( $user_id, 'qs_contact_city', true );
            if ( $contact_city === '' ) {
                $contact_city = get_user_meta( $user_id, 'billing_city', true );
            }

            $contact_postal = get_user_meta( $user_id, 'qs_contact_postal', true );
            if ( $contact_postal === '' ) {
                $contact_postal = get_user_meta( $user_id, 'billing_postcode', true );
            }
        }

        $view_item_index = isset( $_GET['view_item'] ) ? intval( $_GET['view_item'] ) : -1;
        if ( $view_item_index >= 0 ) {
            if ( ! isset( $cart_items[ $view_item_index ] ) ) {
                echo '<p>' . esc_html__( 'Item not found in quote cart.', 'quote-system' ) . '</p>';
                echo '<a href="' . esc_url( remove_query_arg( 'view_item' ) ) . '" class="button">' . esc_html__( 'Back to List', 'quote-system' ) . '</a>';
                return;
            }

            $item = $cart_items[ $view_item_index ];
            $product_id = isset( $item['product_id'] ) ? $item['product_id'] : 0;
            $product = $product_id ? wc_get_product( $product_id ) : null;
            $product_name = $product ? $product->get_name() : __( 'Unknown product', 'quote-system' );
            $image = $product ? $product->get_image( array( 120, 120 ) ) : '';

            echo '<div class="qs-single-quote-header">';
            echo '<div class="qs-header-title">';
            echo '<p class="qs-header-kicker">' . esc_html__( 'Quote Details', 'quote-system' ) . '</p>';
            echo '<h2>' . esc_html( $product_name ) . '</h2>';
            echo '</div>';
            echo '<div class="qs-header-actions">';
            echo '<a href="' . esc_url( remove_query_arg( 'view_item' ) ) . '" class="button qs-back-btn">' . esc_html__( 'Back to List', 'quote-system' ) . '</a>';
            echo '<button type="button" class="button qs-edit-toggle" data-qs-edit-target="qs-quote-edit-form">' . esc_html__( 'Edit', 'quote-system' ) . '</button>';
            echo '</div>';
            echo '</div>';

            echo '<form id="qs-quote-edit-form" class="qs-quote-form qs-quote-details-wrapper" method="post">';
            if ( $image ) {
                echo '<div class="qs-quote-image">' . $image . '</div>';
            }
            echo '<div class="qs-quote-info">';
            echo '<div class="qs-specs-grid">';

            $fields = array(
                'quantity' => 'Quantity',
                'length' => 'Length',
                'width' => 'Width',
                'depth' => 'Depth',
                'material' => 'Material',
                'print' => 'Print',
                'finishing' => 'Finishing',
                'options' => 'Options',
                'addon' => 'Add-on',
                'size' => 'Size',
                'lid' => 'Lid',
                'number_of_products' => 'Number of Products',
                'weight' => 'Weight',
                'handles' => 'Handles'
            );

            foreach ( $fields as $key => $label ) {
                if ( isset( $item[ $key ] ) && $item[ $key ] !== '' ) {
                    echo '<div class="qs-spec-item">';
                    echo '<label><strong>' . esc_html( $label ) . ':</strong></label>';
                    echo '<input type="text" class="qs-edit-input" name="cart_items[' . esc_attr( $view_item_index ) . '][' . esc_attr( $key ) . ']" value="' . esc_attr( $item[ $key ] ) . '" readonly>';
                    echo '</div>';
                }
            }

            echo '</div>';
            echo '</div>';
            wp_nonce_field( 'qs_update_quote_items_' . $view_quote_id, 'qs_update_quote_items_nonce' );
            echo '<div class="qs-quote-edit-actions">';
            echo '<button type="submit" name="qs_update_quote_items" class="button alt qs-save-btn" disabled>' . esc_html__( 'Save Changes', 'quote-system' ) . '</button>';
            echo '</div>';
            echo '</form>';
            return;
        }

        if ( ! empty( $cart_items ) ) : ?>
            <table class="qs-quote-table">
                <thead>
                    <tr>
                        <th><?php _e( 'Item', 'quote-system' ); ?></th>
                        <th><?php _e( 'Image', 'quote-system' ); ?></th>
                        <th><?php _e( 'Product', 'quote-system' ); ?></th>
                        <th><?php _e( 'Quantity', 'quote-system' ); ?></th>
                        <th><?php _e( 'Status', 'quote-system' ); ?></th>
                        <th><?php _e( 'Actions', 'quote-system' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $cart_items as $index => $item ) :
                        $product_id = isset( $item['product_id'] ) ? $item['product_id'] : 0;
                        $product = $product_id ? wc_get_product( $product_id ) : null;
                        $product_name = $product ? $product->get_name() : __( 'Unknown product', 'quote-system' );
                        $image = $product ? $product->get_image( array( 50, 50 ) ) : '';
                        $quantity = isset( $item['quantity'] ) ? $item['quantity'] : '';
                    ?>
                    <tr>
                        <td><?php echo esc_html( $index + 1 ); ?></td>
                        <td class="qs-list-image"><?php echo $image; ?></td>
                        <td class="qs-list-product-name"><?php echo esc_html( $product_name ); ?></td>
                        <td><?php echo esc_html( $quantity ); ?></td>
                        <td><span class="qs-status qs-status-pending"><?php esc_html_e( 'Pending submission', 'quote-system' ); ?></span></td>
                        <td>
                              <a class="button qs-view-btn" href="<?php echo esc_url( add_query_arg( 'view_item', $index ) ); ?>"><?php _e( 'View', 'quote-system' ); ?></a>
                              <button type="button" class="button qs-delete-btn qs-remove-cart-item" data-index="<?php echo esc_attr( $index ); ?>"><?php _e( 'Remove', 'quote-system' ); ?></button>
                          </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="qs-cart-footer">
                <form id="qs-guest-details-form" class="qs-guest-details-form" novalidate>
                    <div class="qs-guest-fields">
                        <div class="qs-guest-field">
                            <label for="qs_company_name"><?php _e( 'Company Name', 'quote-system' ); ?></label>
                            <input type="text" id="qs_company_name" name="company_name" value="<?php echo esc_attr( $company_name ); ?>" required>
                        </div>
                        <div class="qs-guest-field">
                            <label for="qs_contact_name"><?php _e( 'Contact Name', 'quote-system' ); ?></label>
                            <input type="text" id="qs_contact_name" name="contact_name" value="<?php echo esc_attr( $contact_name ); ?>" required>
                        </div>
                        <div class="qs-guest-field">
                            <label for="qs_contact_email"><?php _e( 'Email', 'quote-system' ); ?></label>
                            <input type="email" id="qs_contact_email" name="contact_email" value="<?php echo esc_attr( $contact_email ); ?>" required>
                        </div>
                        <div class="qs-guest-field">
                            <label for="qs_contact_phone"><?php _e( 'Phone (optional)', 'quote-system' ); ?></label>
                            <input type="tel" id="qs_contact_phone" name="contact_phone" value="<?php echo esc_attr( $contact_phone ); ?>">
                        </div>
                        <div class="qs-guest-field">
                            <label for="qs_contact_country"><?php _e( 'Country', 'quote-system' ); ?></label>
                            <input type="text" id="qs_contact_country" name="contact_country" value="<?php echo esc_attr( $contact_country ); ?>" required>
                        </div>
                        <div class="qs-guest-field">
                            <label for="qs_contact_city"><?php _e( 'City', 'quote-system' ); ?></label>
                            <input type="text" id="qs_contact_city" name="contact_city" value="<?php echo esc_attr( $contact_city ); ?>" required>
                        </div>
                        <div class="qs-guest-field">
                            <label for="qs_contact_postal"><?php _e( 'Postal Code', 'quote-system' ); ?></label>
                            <input type="text" id="qs_contact_postal" name="contact_postal" value="<?php echo esc_attr( $contact_postal ); ?>" required>
                        </div>
                    </div>
                </form>
                <button type="button" id="qs-submit-request-final" class="button alt"><?php _e( 'Submit Quote Request', 'quote-system' ); ?></button>
            </div>
        <?php else : ?>
            <div class="qs-empty-state">
                <p><?php _e( 'Your quote cart is empty.', 'quote-system' ); ?></p>
                <a href="/shop" class="button"><?php _e( 'Browse Products', 'quote-system' ); ?></a>
            </div>
        <?php endif; ?>
    <?php } ?>
</div>
