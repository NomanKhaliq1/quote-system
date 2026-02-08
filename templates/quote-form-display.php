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
                <select id="qs-material" name="material">
                    <option value="" disabled selected hidden><?php _e( 'Material', 'quote-system' ); ?></option>
                    <option value="need-consultaion"><?php _e( 'Need Consultaion', 'quote-system' ); ?></option>
                    <option value="white"><?php _e( 'White', 'quote-system' ); ?></option>
                    <option value="kraft"><?php _e( 'Kraft', 'quote-system' ); ?></option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-print" name="print">
                    <option value="" disabled selected hidden><?php _e( 'Print', 'quote-system' ); ?></option>
                    <option value="yes"><?php _e( 'Yes', 'quote-system' ); ?></option>
                    <option value="no"><?php _e( 'No', 'quote-system' ); ?></option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-quantity-select" name="quantity_select">
                    <option value="" disabled selected hidden><?php _e( 'Quantity', 'quote-system' ); ?></option>
                    <option value="100">100</option>
                    <option value="250">250</option>
                    <option value="300">300</option>
                    <option value="400">400</option>
                    <option value="500">500</option>
                    <option value="600">600</option>
                    <option value="700">700</option>
                    <option value="800">800</option>
                    <option value="900">900</option>
                    <option value="1000">1000</option>
                </select>
                <input type="number" id="qs-quantity-custom" name="quantity" placeholder="<?php _e( 'Enter Quantity', 'quote-system' ); ?>" style="display:none; margin-top: 5px;">
            </div>
        </div>

        <div class="qs-form-row qs-grid-2">
            <div class="qs-form-group">
                <select id="qs-options" name="options">
                    <option value="" disabled selected hidden><?php _e( 'Additional Options', 'quote-system' ); ?></option>
                    <option value="foil-stamping"><?php _e( 'Foil Stamping', 'quote-system' ); ?></option>
                </select>
            </div>
            <div class="qs-form-group">
                <select id="qs-finishing" name="finishing">
                    <option value="" disabled selected hidden><?php _e( 'Finishing', 'quote-system' ); ?></option>
                    <option value="need-consultation"><?php _e( 'Need Consultation', 'quote-system' ); ?></option>
                    <option value="none"><?php _e( 'None', 'quote-system' ); ?></option>
                    <option value="gloss-aq"><?php _e( 'Gloss AQ', 'quote-system' ); ?></option>
                    <option value="gloss-uv"><?php _e( 'Gloss UV', 'quote-system' ); ?></option>
                    <option value="soft-touch-coating"><?php _e( 'Soft Touch Coating', 'quote-system' ); ?></option>
                    <option value="gloss-lamination"><?php _e( 'Gloss Lamination', 'quote-system' ); ?></option>
                    <option value="matte-lamination"><?php _e( 'Matte Lamination', 'quote-system' ); ?></option>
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
