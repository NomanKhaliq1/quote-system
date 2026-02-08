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

        <div class="qs-form-row qs-grid-2">
            <div class="qs-form-group">
                <select id="qs-material" name="material">
                    <option value="" disabled selected hidden><?php _e( 'Material', 'quote-system' ); ?></option>
                    <option value="need-consultation"><?php _e( 'Need Consultation', 'quote-system' ); ?></option>
                    <option value="white"><?php _e( 'White', 'quote-system' ); ?></option>
                    <option value="kraft"><?php _e( 'Kraft', 'quote-system' ); ?></option>
                    <option value="white-film"><?php _e( 'White Film', 'quote-system' ); ?></option>
                    <option value="clear-film"><?php _e( 'Clear Film', 'quote-system' ); ?></option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-quantity-select" name="quantity_select">
                    <option value="" disabled selected hidden><?php _e( 'Quantity', 'quote-system' ); ?></option>
                    <option value="10000">10000</option>
                    <option value="20000">20000</option>
                    <option value="30000">30000</option>
                    <option value="40000">40000</option>
                    <option value="50000">50000</option>
                    <option value="60000">60000</option>
                    <option value="70000">70000</option>
                    <option value="80000">80000</option>
                    <option value="90000">90000</option>
                    <option value="100000">100000</option>
                </select>
                <input type="number" id="qs-quantity-custom" name="quantity" placeholder="<?php _e( 'Enter Quantity', 'quote-system' ); ?>" style="display:none; margin-top: 5px;">
            </div>
        </div>

        <div class="qs-form-row qs-grid-2">
            <div class="qs-form-group">
                <select id="qs-options" name="options">
                    <option value="" disabled selected hidden><?php _e( 'Additional Options', 'quote-system' ); ?></option>
                    <option value="degassing-valve"><?php _e( 'Degassing Valve', 'quote-system' ); ?></option>
                    <option value="degassing-valve-compostable"><?php _e( 'Degassing Valve Compostable', 'quote-system' ); ?></option>
                    <option value="window"><?php _e( 'Window', 'quote-system' ); ?></option>
                    <option value="reclosable-zipper"><?php _e( 'Reclosable Zipper', 'quote-system' ); ?></option>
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
        </div>

        <div class="qs-file-upload-wrapper">
            <span class="qs-file-upload-label"><?php _e( 'Upload Artwork', 'quote-system' ); ?></span>
            <input type="file" id="qs-artwork" name="artwork" accept=".jpg,.jpeg,.png,.pdf">
        </div>

        <button type="submit" id="qs-submit-quote" class="button alt"><?php _e( 'Add to Quote', 'quote-system' ); ?></button>
    </form>
</div>
