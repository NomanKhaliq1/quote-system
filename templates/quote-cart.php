<div class="qs-quote-cart-wrapper">
    <h2><?php _e( 'Your Quote Request', 'quote-system' ); ?></h2>
    
    <?php if ( ! empty( $cart_items ) ) : ?>
        <form id="qs-cart-form">
            <table class="qs-cart-table">
                <thead>
                    <tr>
                        <th><?php _e( 'Product', 'quote-system' ); ?></th>
                        <th><?php _e( 'Details', 'quote-system' ); ?></th>
                        <th><?php _e( 'Quantity', 'quote-system' ); ?></th>
                        <th><?php _e( 'Actions', 'quote-system' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $cart_items as $key => $item ) : 
                        $product = wc_get_product( $item['product_id'] );
                        $image = $product ? $product->get_image( array( 80, 80 ) ) : '';
                        $name = $product ? $product->get_name() : 'Unknown';
                    ?>
                    <tr data-key="<?php echo esc_attr( $key ); ?>">
                        <td class="qs-cart-product">
                            <?php echo $image; ?>
                            <span class="qs-product-name"><?php echo esc_html( $name ); ?></span>
                        </td>
                        <td class="qs-cart-details">
                            <ul>
                                <?php if ( ! empty( $item['length'] ) ) : ?>
                                    <li><strong>Dim:</strong> <?php echo esc_html( $item['length'] . 'x' . $item['width'] . 'x' . $item['depth'] ); ?></li>
                                <?php endif; ?>
                                <?php if ( ! empty( $item['material'] ) ) : ?>
                                    <li><strong>Mat:</strong> <?php echo esc_html( $item['material'] ); ?></li>
                                <?php endif; ?>
                                <!-- Add other details as needed -->
                            </ul>
                        </td>
                        <td class="qs-cart-quantity">
                            <input type="number" name="cart[<?php echo $key; ?>][quantity]" value="<?php echo esc_attr( $item['quantity'] ); ?>" min="1">
                        </td>
                        <td class="qs-cart-actions">
                            <button type="button" class="qs-remove-item button" data-key="<?php echo esc_attr( $key ); ?>">&times;</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="qs-cart-footer">
                <button type="button" id="qs-update-cart" class="button"><?php _e( 'Update Cart', 'quote-system' ); ?></button>
                <button type="button" id="qs-submit-request-final" class="button alt"><?php _e( 'Submit Quote Request', 'quote-system' ); ?></button>
            </div>
        </form>
    <?php else : ?>
        <p class="qs-empty-cart"><?php _e( 'Your quote request is empty.', 'quote-system' ); ?></p>
        <a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>" class="button"><?php _e( 'Browse Products', 'quote-system' ); ?></a>
    <?php endif; ?>
</div>
