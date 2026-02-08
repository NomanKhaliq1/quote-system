<div id="qs-quote-form-wrapper" class="qs-inline-form">
    <h3><?php _e( 'Get Instant Quote', 'quote-system' ); ?></h3>
    <form id="qs-quote-form" enctype="multipart/form-data">
        <input type="hidden" id="qs-product-id" name="product_id" value="<?php echo get_the_ID(); ?>">
        <div class="qs-form-message" role="alert"></div>
        
        <div class="qs-form-row qs-grid-3">
            <div class="qs-form-group">
                <select id="qs-size" name="size">
                    <option value="" disabled selected hidden><?php _e( 'Size', 'quote-system' ); ?></option>
                    <option value="18oz-500ml"><?php _e( '18oz / 500ml', 'quote-system' ); ?></option>
                    <option value="25oz-750ml"><?php _e( '25oz / 750ml', 'quote-system' ); ?></option>
                    <option value="35oz-1000ml"><?php _e( '35oz / 1000ml', 'quote-system' ); ?></option>
                    <option value="40oz-1100ml"><?php _e( '40oz / 1100ml', 'quote-system' ); ?></option>
                    <option value="42oz-1200ml"><?php _e( '42oz / 1200ml', 'quote-system' ); ?></option>
                    <option value="46oz-1300ml"><?php _e( '46oz / 1300ml', 'quote-system' ); ?></option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-quantity-select" name="quantity_select">
                    <option value="" disabled selected hidden><?php _e( 'Quantity', 'quote-system' ); ?></option>
                    <option value="30000">30000</option>
                    <option value="40000">40000</option>
                    <option value="50000">50000</option>
                    <option value="100000">100000</option>
                </select>
                <input type="number" id="qs-quantity-custom" name="quantity" placeholder="<?php _e( 'Enter Quantity', 'quote-system' ); ?>" style="display:none; margin-top: 5px;">
            </div>
            <div class="qs-form-group">
                <select id="qs-print" name="print">
                    <option value="" disabled selected hidden><?php _e( 'Print', 'quote-system' ); ?></option>
                    <option value="no-print"><?php _e( 'No Print', 'quote-system' ); ?></option>
                    <option value="print-outside"><?php _e( 'Print Outside', 'quote-system' ); ?></option>
                </select>
            </div>
        </div>

        <div class="qs-form-row qs-grid-2">
            <div class="qs-form-group">
                <select id="qs-options" name="options">
                    <option value="" disabled selected hidden><?php _e( 'Additional Options', 'quote-system' ); ?></option>
                    <option value="with-plastic-lid"><?php _e( 'With Plastic Lid', 'quote-system' ); ?></option>
                    <option value="labels"><?php _e( 'Labels', 'quote-system' ); ?></option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-material" name="material">
                    <option value="" disabled selected hidden><?php _e( 'Material', 'quote-system' ); ?></option>
                    <option value="kraft-paper"><?php _e( 'Kraft Paper', 'quote-system' ); ?></option>
                    <option value="white-paper"><?php _e( 'White Paper', 'quote-system' ); ?></option>
                </select>
            </div>
        </div>

        <div class="qs-file-upload-wrapper">
            <span class="qs-file-upload-label"><?php _e( 'Upload Artwork', 'quote-system' ); ?></span>
            <input type="file" id="qs-artwork" name="artwork" accept=".jpg,.jpeg,.png,.pdf">
        </div>

        <button type="submit" id="qs-submit-quote" class="button alt"><?php _e( 'Add to Quote', 'quote-system' ); ?></button>
    </form>
</div>
