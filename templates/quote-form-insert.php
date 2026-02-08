<div id="qs-quote-form-wrapper" class="qs-inline-form">
    <h3><?php _e( 'Get Instant Quote', 'quote-system' ); ?></h3>
    <form id="qs-quote-form" enctype="multipart/form-data">
        <input type="hidden" id="qs-product-id" name="product_id" value="<?php echo get_the_ID(); ?>">
        <div class="qs-form-message" role="alert"></div>
        
        <div class="qs-form-row qs-grid-3">
            <div class="qs-form-group">
                <input type="number" id="qs-length" name="length" placeholder="<?php _e( 'Length (cm)', 'quote-system' ); ?>" step="0.01" min="0">
            </div>
            <div class="qs-form-group">
                <input type="number" id="qs-width" name="width" placeholder="<?php _e( 'Width (cm)', 'quote-system' ); ?>" step="0.01" min="0">
            </div>
            <div class="qs-form-group">
                <input type="number" id="qs-depth" name="depth" placeholder="<?php _e( 'Depth (cm)', 'quote-system' ); ?>" step="0.01" min="0">
            </div>
        </div>

        <div class="qs-form-row qs-grid-3">
            <div class="qs-form-group">
                <select id="qs-number-of-products" name="number_of_products">
                    <option value="" disabled selected hidden><?php _e( 'Number of Products', 'quote-system' ); ?></option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                    <option value="8+">8+</option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-quantity-select" name="quantity_select">
                    <option value="" disabled selected hidden><?php _e( 'Quantity', 'quote-system' ); ?></option>
                    <option value="1000">1000</option>
                    <option value="2000">2000</option>
                    <option value="3000">3000</option>
                    <option value="4000">4000</option>
                    <option value="5000">5000</option>
                    <option value="7500">7500</option>
                    <option value="10000">10000</option>
                    <option value="20000">20000</option>
                    <option value="30000">30000</option>
                </select>
                <input type="number" id="qs-quantity-custom" name="quantity" placeholder="<?php _e( 'Enter Quantity', 'quote-system' ); ?>" style="display:none; margin-top: 5px;">
            </div>
            <div class="qs-form-group">
                <input type="number" id="qs-weight" name="weight" placeholder="<?php _e( 'Weight of the products', 'quote-system' ); ?>" step="0.01" min="0">
            </div>
        </div>

        <div class="qs-file-upload-wrapper">
            <span class="qs-file-upload-label"><?php _e( 'Upload Artwork', 'quote-system' ); ?></span>
            <input type="file" id="qs-artwork" name="artwork" accept=".jpg,.jpeg,.png,.pdf">
        </div>

        <button type="submit" id="qs-submit-quote" class="button alt"><?php _e( 'Add to Quote', 'quote-system' ); ?></button>
    </form>
</div>
