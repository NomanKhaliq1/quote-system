<div id="qs-quote-form-wrapper" class="qs-inline-form">
    <h3><?php _e( 'Get Instant Quote', 'quote-system' ); ?></h3>
    <form id="qs-quote-form" enctype="multipart/form-data">
        <input type="hidden" id="qs-product-id" name="product_id" value="<?php echo get_the_ID(); ?>">
        <div class="qs-form-message" role="alert"></div>
        
        <div class="qs-form-row qs-grid-3">
            <div class="qs-form-group">
                <select id="qs-size" name="size">
                    <option value="" disabled selected hidden><?php _e( 'Size', 'quote-system' ); ?></option>
                    <option value="12oz-350ml"><?php _e( '12oz / 350ml', 'quote-system' ); ?></option>
                    <option value="14oz-400ml"><?php _e( '14oz / 400ml', 'quote-system' ); ?></option>
                    <option value="16oz-500ml"><?php _e( '16oz / 500ml', 'quote-system' ); ?></option>
                    <option value="22oz-700ml"><?php _e( '22oz / 700ml', 'quote-system' ); ?></option>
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
                <select id="qs-lid" name="lid">
                    <option value="" disabled selected hidden><?php _e( 'Lid', 'quote-system' ); ?></option>
                    <option value="need-consultation"><?php _e( 'Need Consultation', 'quote-system' ); ?></option>
                    <option value="no-lid"><?php _e( 'No Lid', 'quote-system' ); ?></option>
                    <option value="dome-hot-coffee"><?php _e( 'Dome Hot Coffee', 'quote-system' ); ?></option>
                    <option value="coffee-lid-with-plug"><?php _e( 'Coffee Lid with Plug', 'quote-system' ); ?></option>
                    <option value="clear-plastic-dome-lids"><?php _e( 'Clear Plastic Dome Lids', 'quote-system' ); ?></option>
                </select>
            </div>
        </div>

        <div class="qs-form-row qs-grid-3">
            <div class="qs-form-group">
                <select id="qs-options" name="options">
                    <option value="" disabled selected hidden><?php _e( 'Additional Options', 'quote-system' ); ?></option>
                    <option value="labels"><?php _e( 'Labels', 'quote-system' ); ?></option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-print" name="print">
                    <option value="" disabled selected hidden><?php _e( 'Print', 'quote-system' ); ?></option>
                    <option value="need-consultation"><?php _e( 'Need Consultation', 'quote-system' ); ?></option>
                    <option value="no-print"><?php _e( 'No Print', 'quote-system' ); ?></option>
                    <option value="print-outside"><?php _e( 'Print Outside', 'quote-system' ); ?></option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-material" name="material">
                    <option value="" disabled selected hidden><?php _e( 'Material', 'quote-system' ); ?></option>
                    <option value="need-consultation"><?php _e( 'Need Consultation', 'quote-system' ); ?></option>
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
