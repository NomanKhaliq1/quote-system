<div id="qs-quote-modal" class="qs-modal">
    <div class="qs-modal-content">
        <span class="qs-close">&times;</span>
        <h2><?php _e( 'Get Instant Quote', 'quote-system' ); ?></h2>
        <form id="qs-quote-form">
            <input type="hidden" id="qs-product-id" value="<?php echo get_the_ID(); ?>">
            
            <div class="qs-form-group">
                <label for="qs-name"><?php _e( 'Name', 'quote-system' ); ?></label>
                <input type="text" id="qs-name" required>
            </div>

            <div class="qs-form-group">
                <label for="qs-email"><?php _e( 'Email', 'quote-system' ); ?></label>
                <input type="email" id="qs-email" required>
            </div>

            <div class="qs-form-group">
                <label for="qs-quantity"><?php _e( 'Quantity', 'quote-system' ); ?></label>
                <input type="number" id="qs-quantity" value="1" min="1" required>
            </div>

            <div class="qs-form-group">
                <label for="qs-message"><?php _e( 'Additional Notes', 'quote-system' ); ?></label>
                <textarea id="qs-message" rows="3"></textarea>
            </div>

            <button type="submit" id="qs-submit-quote"><?php _e( 'Request Quote', 'quote-system' ); ?></button>
        </form>
    </div>
</div>
