<?php

class QS_Ajax {

    private function build_email_content( $subject, $body, $data ) {
        $placeholders = array(
            '{product}',
            '{product_code}',
            '{name}',
            '{email}',
            '{quantity}',
            '{length}',
            '{width}',
            '{depth}',
            '{number_of_products}',
            '{weight}',
            '{handles}',
            '{size}',
            '{lid}',
            '{material}',
            '{print}',
            '{finishing}',
            '{options}',
            '{addon}',
        );

        $replacements = array(
            $data['product'],
            $data['product_code'],
            $data['name'],
            $data['email'],
            $data['quantity'],
            $data['length'],
            $data['width'],
            $data['depth'],
            $data['number_of_products'],
            $data['weight'],
            $data['handles'],
            $data['size'],
            $data['lid'],
            $data['material'],
            $data['print'],
            $data['finishing'],
            $data['options'],
            $data['addon'],
        );

        return array(
            str_replace( $placeholders, $replacements, $subject ),
            str_replace( $placeholders, $replacements, $body ),
        );
    }

    private function build_email_body_fallback( $data ) {
        $lines = array();
        $lines[] = 'New quote request';
        $lines[] = 'Product: ' . $data['product'];
        if ( $data['product_code'] !== '' ) {
            $lines[] = 'Product Code: ' . $data['product_code'];
        }
        $lines[] = 'Name: ' . ( $data['name'] !== '' ? $data['name'] : 'Guest' );
        $lines[] = 'Email: ' . ( $data['email'] !== '' ? $data['email'] : '-' );

        $field_map = array(
            'quantity' => 'Quantity',
            'length' => 'Length',
            'width' => 'Width',
            'depth' => 'Depth',
            'size' => 'Size',
            'number_of_products' => 'Number of Products',
            'weight' => 'Weight',
            'material' => 'Material',
            'print' => 'Print',
            'finishing' => 'Finishing',
            'options' => 'Additional Options',
            'addon' => 'Add-on',
            'handles' => 'Handles',
            'lid' => 'Lid',
        );

        foreach ( $field_map as $key => $label ) {
            if ( isset( $data[ $key ] ) && $data[ $key ] !== '' ) {
                $lines[] = $label . ': ' . $data[ $key ];
            }
        }

        return implode( "\n", $lines );
    }

    private function send_quote_email( $item, $product_name, $user_name, $user_email ) {
        $settings = get_option( 'qs_email_settings', array() );
        $to = isset( $settings['email_to'] ) && $settings['email_to'] ? $settings['email_to'] : get_option( 'admin_email' );
        $subject = isset( $settings['email_subject'] ) && $settings['email_subject'] ? $settings['email_subject'] : 'New Quote Request - {product}';
        $body = isset( $settings['email_body'] ) ? $settings['email_body'] : '';

        $data = array(
            'product'   => $product_name,
            'product_code' => isset( $item['product_code'] ) ? $item['product_code'] : '',
            'name'      => $user_name,
            'email'     => $user_email,
            'quantity'  => isset( $item['quantity'] ) ? $item['quantity'] : '',
            'length'    => isset( $item['length'] ) ? $item['length'] : '',
            'width'     => isset( $item['width'] ) ? $item['width'] : '',
            'depth'     => isset( $item['depth'] ) ? $item['depth'] : '',
            'number_of_products' => isset( $item['number_of_products'] ) ? $item['number_of_products'] : '',
            'weight'    => isset( $item['weight'] ) ? $item['weight'] : '',
            'handles'   => isset( $item['handles'] ) ? $item['handles'] : '',
            'size'      => isset( $item['size'] ) ? $item['size'] : '',
            'lid'       => isset( $item['lid'] ) ? $item['lid'] : '',
            'material'  => isset( $item['material'] ) ? $item['material'] : '',
            'print'     => isset( $item['print'] ) ? $item['print'] : '',
            'finishing' => isset( $item['finishing'] ) ? $item['finishing'] : '',
            'options'   => isset( $item['options'] ) ? $item['options'] : '',
            'addon'     => isset( $item['addon'] ) ? $item['addon'] : '',
        );

        if ( $body === '' ) {
            $body = $this->build_email_body_fallback( $data );
        }

        list( $subject, $body ) = $this->build_email_content( $subject, $body, $data );

        $headers = array();
        if ( ! empty( $settings['email_cc'] ) ) {
            $headers[] = 'Cc: ' . $settings['email_cc'];
        }
        if ( ! empty( $settings['email_bcc'] ) ) {
            $headers[] = 'Bcc: ' . $settings['email_bcc'];
        }

        wp_mail( $to, $subject, $body, $headers );
    }

    private function send_quote_email_summary( $cart, $user_name, $user_email, $guest_details = array() ) {
        if ( ! is_array( $cart ) || empty( $cart ) ) {
            return;
        }

        $settings = get_option( 'qs_email_settings', array() );
        $to = isset( $settings['email_to'] ) && $settings['email_to'] ? $settings['email_to'] : get_option( 'admin_email' );
        $subject = isset( $settings['email_subject'] ) && $settings['email_subject'] ? $settings['email_subject'] : 'New Quote Request';

        $first_item = $cart[0];
        $first_product_id = isset( $first_item['product_id'] ) ? $first_item['product_id'] : 0;
        $first_product = $first_product_id ? wc_get_product( $first_product_id ) : null;
        $first_product_name = $first_product ? $first_product->get_name() : 'Product';
        $first_product_code = $first_product ? $first_product->get_sku() : '';

        $data = array(
            'product'   => $first_product_name,
            'product_code' => $first_product_code,
            'name'      => $user_name,
            'email'     => $user_email,
            'quantity'  => isset( $first_item['quantity'] ) ? $first_item['quantity'] : '',
            'length'    => isset( $first_item['length'] ) ? $first_item['length'] : '',
            'width'     => isset( $first_item['width'] ) ? $first_item['width'] : '',
            'depth'     => isset( $first_item['depth'] ) ? $first_item['depth'] : '',
            'number_of_products' => isset( $first_item['number_of_products'] ) ? $first_item['number_of_products'] : '',
            'weight'    => isset( $first_item['weight'] ) ? $first_item['weight'] : '',
            'handles'   => isset( $first_item['handles'] ) ? $first_item['handles'] : '',
            'size'      => isset( $first_item['size'] ) ? $first_item['size'] : '',
            'lid'       => isset( $first_item['lid'] ) ? $first_item['lid'] : '',
            'material'  => isset( $first_item['material'] ) ? $first_item['material'] : '',
            'print'     => isset( $first_item['print'] ) ? $first_item['print'] : '',
            'finishing' => isset( $first_item['finishing'] ) ? $first_item['finishing'] : '',
            'options'   => isset( $first_item['options'] ) ? $first_item['options'] : '',
            'addon'     => isset( $first_item['addon'] ) ? $first_item['addon'] : '',
        );

        list( $subject ) = $this->build_email_content( $subject, '', $data );

        $lines = array();
        $lines[] = 'New quote request (' . count( $cart ) . ' items)';
        $lines[] = 'Name: ' . ( $user_name !== '' ? $user_name : 'Guest' );
        $lines[] = 'Email: ' . ( $user_email !== '' ? $user_email : '-' );

        if ( ! empty( $guest_details ) ) {
            if ( ! empty( $guest_details['company_name'] ) ) {
                $lines[] = 'Company Name: ' . $guest_details['company_name'];
            }
            if ( ! empty( $guest_details['contact_name'] ) ) {
                $lines[] = 'Contact Name: ' . $guest_details['contact_name'];
            }
            if ( ! empty( $guest_details['contact_email'] ) ) {
                $lines[] = 'Contact Email: ' . $guest_details['contact_email'];
            }
            if ( ! empty( $guest_details['contact_phone'] ) ) {
                $lines[] = 'Contact Phone: ' . $guest_details['contact_phone'];
            }
            if ( ! empty( $guest_details['contact_country'] ) ) {
                $lines[] = 'Country: ' . $guest_details['contact_country'];
            }
            if ( ! empty( $guest_details['contact_city'] ) ) {
                $lines[] = 'City: ' . $guest_details['contact_city'];
            }
            if ( ! empty( $guest_details['contact_postal'] ) ) {
                $lines[] = 'Postal Code: ' . $guest_details['contact_postal'];
            }
        }

        $field_map = array(
            'quantity' => 'Quantity',
            'length' => 'Length',
            'width' => 'Width',
            'depth' => 'Depth',
            'size' => 'Size',
            'number_of_products' => 'Number of Products',
            'weight' => 'Weight',
            'material' => 'Material',
            'print' => 'Print',
            'finishing' => 'Finishing',
            'options' => 'Additional Options',
            'addon' => 'Add-on',
            'handles' => 'Handles',
            'lid' => 'Lid',
        );

        foreach ( $cart as $index => $item ) {
            $product_id = isset( $item['product_id'] ) ? $item['product_id'] : 0;
            $product = $product_id ? wc_get_product( $product_id ) : null;
            $product_name = $product ? $product->get_name() : 'Product';
            $product_code = $product ? $product->get_sku() : '';

            $lines[] = '';
            $lines[] = 'Item ' . ( $index + 1 ) . ': ' . $product_name;
            if ( $product_code !== '' ) {
                $lines[] = 'Product Code: ' . $product_code;
            }

            foreach ( $field_map as $key => $label ) {
                if ( isset( $item[ $key ] ) && $item[ $key ] !== '' ) {
                    $lines[] = $label . ': ' . $item[ $key ];
                }
            }
        }

        $body = implode( "\n", $lines );

        $headers = array();
        if ( ! empty( $settings['email_cc'] ) ) {
            $headers[] = 'Cc: ' . $settings['email_cc'];
        }
        if ( ! empty( $settings['email_bcc'] ) ) {
            $headers[] = 'Bcc: ' . $settings['email_bcc'];
        }

        wp_mail( $to, $subject, $body, $headers );
    }

    public function handle_quote_submission() {
        check_ajax_referer( 'qs_quote_nonce', 'nonce' );

        $product_id = isset( $_POST['product_id'] ) ? intval( $_POST['product_id'] ) : 0;
        
        // Handle Quantity
        $quantity_select = isset( $_POST['quantity_select'] ) ? sanitize_text_field( $_POST['quantity_select'] ) : '';
        $quantity_custom = isset( $_POST['quantity'] ) ? intval( $_POST['quantity'] ) : 0;
        $quantity = ( $quantity_select === 'custom' && $quantity_custom > 0 ) ? $quantity_custom : intval( $quantity_select );

        if ( ! $product_id ) {
            wp_send_json_error( array( 'message' => 'Missing required fields.' ) );
        }

        $length = isset( $_POST['length'] ) ? sanitize_text_field( $_POST['length'] ) : '';
        $width = isset( $_POST['width'] ) ? sanitize_text_field( $_POST['width'] ) : '';
        $depth = isset( $_POST['depth'] ) ? sanitize_text_field( $_POST['depth'] ) : '';
        $material = isset( $_POST['material'] ) ? sanitize_text_field( $_POST['material'] ) : '';
        $print = isset( $_POST['print'] ) ? sanitize_text_field( $_POST['print'] ) : '';
        $options = isset( $_POST['options'] ) ? sanitize_text_field( $_POST['options'] ) : '';
        $addon = isset( $_POST['addon'] ) ? sanitize_text_field( $_POST['addon'] ) : '';
        $finishing = isset( $_POST['finishing'] ) ? sanitize_text_field( $_POST['finishing'] ) : '';
        $number_of_products = isset( $_POST['number_of_products'] ) ? sanitize_text_field( $_POST['number_of_products'] ) : '';
        $weight = isset( $_POST['weight'] ) ? sanitize_text_field( $_POST['weight'] ) : '';

        $required_fields = array();
        if ( isset( $_POST['quantity_select'] ) ) {
            $required_fields['quantity_select'] = $quantity_select;
        }
        if ( isset( $_POST['length'] ) ) $required_fields['length'] = $length;
        if ( isset( $_POST['width'] ) ) $required_fields['width'] = $width;
        if ( isset( $_POST['depth'] ) ) $required_fields['depth'] = $depth;
        if ( isset( $_POST['material'] ) ) $required_fields['material'] = $material;
        if ( isset( $_POST['print'] ) ) $required_fields['print'] = $print;
        if ( isset( $_POST['options'] ) ) $required_fields['options'] = $options;
        if ( isset( $_POST['addon'] ) ) $required_fields['addon'] = $addon;
        if ( isset( $_POST['finishing'] ) ) $required_fields['finishing'] = $finishing;
        if ( isset( $_POST['number_of_products'] ) ) $required_fields['number_of_products'] = $number_of_products;
        if ( isset( $_POST['weight'] ) ) $required_fields['weight'] = $weight;
        if ( isset( $_POST['handles'] ) ) $required_fields['handles'] = isset( $_POST['handles'] ) ? sanitize_text_field( $_POST['handles'] ) : '';
        if ( isset( $_POST['size'] ) ) $required_fields['size'] = isset( $_POST['size'] ) ? sanitize_text_field( $_POST['size'] ) : '';
        if ( isset( $_POST['lid'] ) ) $required_fields['lid'] = isset( $_POST['lid'] ) ? sanitize_text_field( $_POST['lid'] ) : '';

        foreach ( $required_fields as $value ) {
            if ( $value === '' || $value === null ) {
                wp_send_json_error( array( 'message' => 'Please fill all required fields.' ) );
            }
        }

        if ( isset( $_POST['quantity_select'] ) && $quantity <= 0 ) {
            wp_send_json_error( array( 'message' => 'Please select a valid quantity.' ) );
        }

        if ( ( $length !== '' && ! is_numeric( $length ) ) || ( $width !== '' && ! is_numeric( $width ) ) || ( $depth !== '' && ! is_numeric( $depth ) ) ) {
            wp_send_json_error( array( 'message' => 'Dimensions must be numeric.' ) );
        }
        if ( $weight !== '' && ! is_numeric( $weight ) ) {
            wp_send_json_error( array( 'message' => 'Weight must be numeric.' ) );
        }

        // Collect Item Data
        $handles = isset( $_POST['handles'] ) ? sanitize_text_field( $_POST['handles'] ) : '';
        $size = isset( $_POST['size'] ) ? sanitize_text_field( $_POST['size'] ) : '';
        $lid = isset( $_POST['lid'] ) ? sanitize_text_field( $_POST['lid'] ) : '';
        $item = array(
            'product_id' => $product_id,
            'quantity'   => $quantity,
            'length'     => $length,
            'width'      => $width,
            'depth'      => $depth,
            'size'       => $size,
            'lid'        => $lid,
            'material'   => $material,
            'print'      => $print,
            'options'    => $options,
            'addon'      => $addon,
            'finishing'  => $finishing,
            'number_of_products' => $number_of_products,
            'weight'    => $weight,
            'handles'   => $handles,
            'artwork_id' => 0 // will hold attachment id if uploaded
        );

        // Handle File Upload
        if ( ! empty( $_FILES['artwork']['name'] ) ) {
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
            require_once( ABSPATH . 'wp-admin/includes/file.php' );
            require_once( ABSPATH . 'wp-admin/includes/media.php' );
            $attachment_id = media_handle_upload( 'artwork', 0 );
            if ( ! is_wp_error( $attachment_id ) ) {
                $item['artwork_id'] = $attachment_id;
            }
        }

        $product      = wc_get_product( $product_id );
        $product_name = $product ? $product->get_name() : 'Product';
        $product_code = $product ? $product->get_sku() : '';
        $item['product_code'] = $product_code;

        $current_user = wp_get_current_user();
        $user_email   = $current_user && $current_user->exists() ? $current_user->user_email : '';
        $user_name    = $current_user && $current_user->exists() ? $current_user->display_name : 'Guest';
        $item['user_name'] = $user_name;
        $item['user_email'] = $user_email;

        if ( is_user_logged_in() ) {
            $user_id = $current_user->ID;
            $cart_items = get_user_meta( $user_id, '_qs_user_cart', true );
            if ( ! is_array( $cart_items ) ) {
                $cart_items = array();
            }
            $cart_items[] = $item;
            update_user_meta( $user_id, '_qs_user_cart', $cart_items );
        } else {
            if ( ! session_id() ) {
                session_start();
            }
            if ( ! isset( $_SESSION['qs_cart'] ) || ! is_array( $_SESSION['qs_cart'] ) ) {
                $_SESSION['qs_cart'] = array();
            }
            $_SESSION['qs_cart'][] = $item;
        }

        $frontend = new QS_Frontend();
        $mini_cart_html = $frontend->render_mini_cart();

        wp_send_json_success( array(
            'message' => 'Quote added in the cart successfully',
            'mini_cart_html' => $mini_cart_html
        ) );
    }


    public function handle_remove_cart_item() {
        check_ajax_referer( 'qs_quote_nonce', 'nonce' );

        $index = isset( $_POST['index'] ) ? intval( $_POST['index'] ) : -1;
        if ( $index < 0 ) {
            wp_send_json_error( array( 'message' => 'Invalid item.' ) );
        }

        $cart = array();
        if ( is_user_logged_in() ) {
            $user_id = get_current_user_id();
            $cart = get_user_meta( $user_id, '_qs_user_cart', true );
        } else {
            if ( ! session_id() ) {
                session_start();
            }
            $cart = isset( $_SESSION['qs_cart'] ) ? $_SESSION['qs_cart'] : array();
        }

        if ( ! is_array( $cart ) || ! isset( $cart[ $index ] ) ) {
            wp_send_json_error( array( 'message' => 'Item not found.' ) );
        }

        unset( $cart[ $index ] );
        $cart = array_values( $cart );

        if ( is_user_logged_in() ) {
            update_user_meta( $user_id, '_qs_user_cart', $cart );
        } else {
            $_SESSION['qs_cart'] = $cart;
        }

        $frontend = new QS_Frontend();
        $mini_cart_html = $frontend->render_mini_cart();

        wp_send_json_success( array(
            'message' => 'Item removed from quote cart.',
            'count' => count( $cart ),
            'mini_cart_html' => $mini_cart_html
        ) );
    }

    public function handle_finalize_quote() {
        check_ajax_referer( 'qs_quote_nonce', 'nonce' );

        $cart = array();
        if ( is_user_logged_in() ) {
            $user_id = get_current_user_id();
            $cart = get_user_meta( $user_id, '_qs_user_cart', true );
        } else {
            if ( ! session_id() ) {
                session_start();
            }
            $cart = isset( $_SESSION['qs_cart'] ) ? $_SESSION['qs_cart'] : array();
        }

        if ( empty( $cart ) || ! is_array( $cart ) ) {
            wp_send_json_error( array( 'message' => 'Cart is empty.' ) );
        }
        
        $current_user = wp_get_current_user();
        $name = $current_user && $current_user->exists() ? $current_user->display_name : '';
        $email = $current_user && $current_user->exists() ? $current_user->user_email : '';

        $company_name = isset( $_POST['company_name'] ) ? sanitize_text_field( $_POST['company_name'] ) : '';
        $contact_name = isset( $_POST['contact_name'] ) ? sanitize_text_field( $_POST['contact_name'] ) : '';
        $contact_email = isset( $_POST['contact_email'] ) ? sanitize_email( $_POST['contact_email'] ) : '';
        $contact_phone = isset( $_POST['contact_phone'] ) ? sanitize_text_field( $_POST['contact_phone'] ) : '';
        $contact_country = isset( $_POST['contact_country'] ) ? sanitize_text_field( $_POST['contact_country'] ) : '';
        $contact_city = isset( $_POST['contact_city'] ) ? sanitize_text_field( $_POST['contact_city'] ) : '';
        $contact_postal = isset( $_POST['contact_postal'] ) ? sanitize_text_field( $_POST['contact_postal'] ) : '';

        if ( $company_name === '' || $contact_name === '' || $contact_email === '' || $contact_country === '' || $contact_city === '' || $contact_postal === '' ) {
            wp_send_json_error( array( 'message' => 'Please fill all required fields.' ) );
        }

        if ( $contact_name !== '' ) {
            $name = $contact_name;
        }
        if ( $contact_email !== '' ) {
            $email = $contact_email;
        }

        if ( $name === '' ) {
            $first_item = $cart[0];
            $name = isset( $first_item['user_name'] ) ? $first_item['user_name'] : 'Guest';
            $email = isset( $first_item['user_email'] ) ? $first_item['user_email'] : '';
        }

        // Create Quote Request Post
        $post_title = 'Quote Request - ' . $name . ' (' . count($cart) . ' items)';
        
        $post_id = wp_insert_post( array(
            'post_title'  => $post_title,
            'post_type'   => 'quote_request',
            'post_status' => 'publish',
        ) );

        if ( is_wp_error( $post_id ) ) {
            wp_send_json_error( array( 'message' => 'Failed to create quote request.' ) );
        }

        $post_content_lines = array();

        foreach ( $cart as $index => $item ) {
            $product_id = isset( $item['product_id'] ) ? $item['product_id'] : 0;
            $product = $product_id ? wc_get_product( $product_id ) : null;
            $product_name = $product ? $product->get_name() : 'Product';
            $product_code = $product ? $product->get_sku() : '';
            $item['product_code'] = $product_code;
            $cart[ $index ] = $item;

            $post_content_lines[] = 'Item ' . ( $index + 1 ) . ': ' . $product_name;
            if ( $item['length'] !== '' || $item['width'] !== '' || $item['depth'] !== '' ) {
                $post_content_lines[] = 'Dimensions: ' . $item['length'] . ' x ' . $item['width'] . ' x ' . $item['depth'];
            }
            if ( $item['quantity'] !== '' ) {
                $post_content_lines[] = 'Quantity: ' . $item['quantity'];
            }
            if ( $item['material'] !== '' ) {
                $post_content_lines[] = 'Material: ' . $item['material'];
            }
            if ( $item['print'] !== '' ) {
                $post_content_lines[] = 'Print: ' . $item['print'];
            }
            if ( $item['finishing'] !== '' ) {
                $post_content_lines[] = 'Finishing: ' . $item['finishing'];
            }
            if ( $item['options'] !== '' ) {
                $post_content_lines[] = 'Options: ' . $item['options'];
            }
            if ( $item['addon'] !== '' ) {
                $post_content_lines[] = 'Add-on: ' . $item['addon'];
            }
            if ( $item['handles'] !== '' ) {
                $post_content_lines[] = 'Handles: ' . $item['handles'];
            }
            if ( $item['size'] !== '' ) {
                $post_content_lines[] = 'Size: ' . $item['size'];
            }
            if ( $item['lid'] !== '' ) {
                $post_content_lines[] = 'Lid: ' . $item['lid'];
            }
            if ( $item['number_of_products'] !== '' ) {
                $post_content_lines[] = 'Number of Products: ' . $item['number_of_products'];
            }
            if ( $item['weight'] !== '' ) {
                $post_content_lines[] = 'Weight: ' . $item['weight'];
            }
            $post_content_lines[] = '';

        }

        $post_content = trim( implode( "\n", $post_content_lines ) );
        if ( $post_content !== '' ) {
            wp_update_post( array(
                'ID' => $post_id,
                'post_content' => $post_content,
            ) );
        }

        // Save Cart Data
        update_post_meta( $post_id, '_qs_cart_items', $cart );
        update_post_meta( $post_id, '_qs_user_name', $name );
        update_post_meta( $post_id, '_qs_user_email', $email );
        update_post_meta( $post_id, '_qs_status', 'pending' );
        if ( $company_name !== '' ) {
            update_post_meta( $post_id, '_qs_company_name', $company_name );
        }
        if ( $contact_name !== '' ) {
            update_post_meta( $post_id, '_qs_contact_name', $contact_name );
        }
        if ( $contact_email !== '' ) {
            update_post_meta( $post_id, '_qs_contact_email', $contact_email );
        }
        if ( $contact_phone !== '' ) {
            update_post_meta( $post_id, '_qs_contact_phone', $contact_phone );
        }
        if ( $contact_country !== '' ) {
            update_post_meta( $post_id, '_qs_contact_country', $contact_country );
        }
        if ( $contact_city !== '' ) {
            update_post_meta( $post_id, '_qs_contact_city', $contact_city );
        }
        if ( $contact_postal !== '' ) {
            update_post_meta( $post_id, '_qs_contact_postal', $contact_postal );
        }

        if ( is_user_logged_in() ) {
            $user_id = get_current_user_id();
            update_user_meta( $user_id, 'qs_company_name', $company_name );
            update_user_meta( $user_id, 'qs_contact_name', $contact_name );
            update_user_meta( $user_id, 'qs_contact_email', $contact_email );
            update_user_meta( $user_id, 'qs_contact_phone', $contact_phone );
            update_user_meta( $user_id, 'qs_contact_country', $contact_country );
            update_user_meta( $user_id, 'qs_contact_city', $contact_city );
            update_user_meta( $user_id, 'qs_contact_postal', $contact_postal );
        }

        $guest_details = array(
            'company_name' => $company_name,
            'contact_name' => $contact_name,
            'contact_email' => $contact_email,
            'contact_phone' => $contact_phone,
            'contact_country' => $contact_country,
            'contact_city' => $contact_city,
            'contact_postal' => $contact_postal,
        );

        $this->send_quote_email_summary( $cart, $name, $email, $guest_details );

        // Clear Cart
        if ( is_user_logged_in() ) {
            delete_user_meta( $user_id, '_qs_user_cart' );
        } else {
            unset( $_SESSION['qs_cart'] );
        }

        $frontend = new QS_Frontend();
        $mini_cart_html = $frontend->render_mini_cart();

        wp_send_json_success( array(
            'message' => 'Quote Request Submitted Successfully!',
            'mini_cart_html' => $mini_cart_html
        ) );
    }
}
