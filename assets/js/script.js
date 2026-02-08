jQuery(document).ready(function($) {
    
    // Modal Logic
    var modal = $('#qs-quote-modal');
    var btn = $('#qs-trigger-quote');
    var span = $('.qs-close');

    btn.on('click', function(e) {
        e.preventDefault();
        modal.show();
    });

    span.on('click', function() {
        modal.hide();
    });

    $(window).on('click', function(event) {
        if (event.target == modal[0]) {
            modal.hide();
        }
    });

    // Form Submission
    $(document).on('submit', '#qs-quote-form', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var $message = form.find('.qs-form-message');
        var submitBtn = $('#qs-submit-quote');
        var originalText = submitBtn.text();

        submitBtn.text('Sending...').prop('disabled', true);
        if ($message.length) {
            $message.removeClass('is-success is-error').text('');
        }

        // Use FormData for file uploads
        var formData = new FormData(this);
        formData.append('action', 'qs_submit_quote');
        formData.append('nonce', qs_vars.nonce);

        $.ajax({
            url: qs_vars.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    if (response.data && response.data.mini_cart_html) {
                        // Replace mini cart with latest cart state
                        $('.qs-mini-cart-wrapper').replaceWith(response.data.mini_cart_html);
                    } else if (response.data && response.data.cart_cleared) {
                        $('.qs-cart-count').text('0');
                        $('.qs-mini-cart-dropdown').removeClass('is-open').attr('aria-hidden', 'true').html('<p>No submitted quotes yet.</p>');
                    }

                    form[0].reset();
                    $('#qs-quantity-custom').hide(); 

                    if ($message.length) {
                        $message.addClass('is-success').text(response.data.message || 'Quote request submitted successfully.');
                    }
                } else {
                    if ($message.length) {
                        $message.addClass('is-error').text(response.data && response.data.message ? response.data.message : 'Please check the form and try again.');
                    }
                }
                submitBtn.text(originalText).prop('disabled', false);
            },
            error: function() {
                if ($message.length) {
                    $message.addClass('is-error').text('An error occurred.');
                }
                submitBtn.text(originalText).prop('disabled', false);
            }
        });
    });

    // Quantity Custom Logic
    $('#qs-quantity-select').on('change', function() {
        if ($(this).val() === 'custom') {
            $('#qs-quantity-custom').show().prop('required', true);
        } else {
            $('#qs-quantity-custom').hide().prop('required', false);
        }
    });

    // Mini Cart Toggle + close on outside click / ESC (robust for multiple instances)
    function closeAllMiniCarts() {
        $('.qs-mini-cart-dropdown').removeClass('is-open').attr('aria-hidden', 'true');
        $('.qs-cart-icon').attr('aria-expanded', 'false');
        $('.qs-mini-cart-backdrop').removeClass('is-open');
    }

    $(document).on('click', '.qs-cart-icon', function(e) {
        e.preventDefault();
        var $toggle = $(this);
        var $dropdown = $toggle.closest('.qs-mini-cart-wrapper').find('.qs-mini-cart-dropdown');
        var wasOpen = $dropdown.hasClass('is-open');

        closeAllMiniCarts();
        if (!wasOpen) {
            $dropdown.addClass('is-open').attr('aria-hidden', 'false');
            $toggle.attr('aria-expanded', 'true');
            $toggle.closest('.qs-mini-cart-wrapper').find('.qs-mini-cart-backdrop').addClass('is-open');
        }
    });

    $(document).on('click', '.qs-mini-cart-backdrop', function() {
        closeAllMiniCarts();
    });

    $(document).on('click', function(e) {
        if ($(e.target).closest('.qs-mini-cart-wrapper').length === 0) {
            closeAllMiniCarts();
        }
    });

    $(document).on('keyup', function(e) {
        if (e.key === 'Escape') {
            closeAllMiniCarts();
        }
    });

    // Quote detail edit toggle
    $(document).on('click', '.qs-edit-toggle', function() {
        var targetId = $(this).data('qs-edit-target');
        var $form = $(this).closest('.qs-quote-form');
        if (!$form.length && targetId) {
            $form = $('#' + targetId);
        }
        var isEditing = $form.hasClass('is-editing');
        if (isEditing) {
            return;
        }
        $form.addClass('is-editing');
        $form.find('.qs-edit-input, .qs-edit-textarea, .qs-qty-input').prop('readonly', false);
        $form.find('.qs-save-btn').prop('disabled', false);
        $(this).text('Editing');
    });

    // Update Cart Count on Success
    var originalSuccess = $.ajaxSettings.success; 
    
    // Submit Request Handler (finalize quote cart)
    $(document).on('click', '#qs-submit-request-final', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        var originalText = btn.text();
        var $cartMessage = $('.qs-cart-message');
        btn.text('Submitting...').prop('disabled', true);

        var payload = {
            action: 'qs_finalize_quote',
            nonce: qs_vars.nonce
        };

        var $guestForm = $('#qs-guest-details-form');
        if ($guestForm.length) {
            if ($cartMessage.length) {
                $cartMessage.removeClass('is-success is-error').text('').hide();
            }

            $guestForm.find('input[type="text"], input[type="email"], input[type="tel"]').each(function() {
                var $field = $(this);
                var value = $field.val();
                var name = $field.attr('name');

                if (name === 'contact_phone') {
                    value = value.replace(/[^0-9+()\\-\\s]/g, '');
                } else if (name === 'contact_postal') {
                    value = value.replace(/[^a-zA-Z0-9\\-\\s]/g, '');
                } else if (name === 'contact_email') {
                    value = value.trim();
                } else {
                    value = value.replace(/[^a-zA-Z\\-\\s.']/g, '');
                }
                $field.val(value);
            });

            var requiredMissing = false;
            $guestForm.find('[required]').each(function() {
                if (!$(this).val()) {
                    requiredMissing = true;
                }
            });

            if (requiredMissing) {
                if ($cartMessage.length) {
                    $cartMessage.addClass('is-error').text('Please fill all required fields.').show();
                }
                btn.text(originalText).prop('disabled', false);
                return;
            }

            $guestForm.serializeArray().forEach(function(field) {
                payload[field.name] = field.value;
            });
        }

        $.post(qs_vars.ajax_url, payload, function(response) {
            if (response.success) {
                if ($cartMessage.length) {
                    $cartMessage.removeClass('is-error').addClass('is-success')
                        .text(response.data.message || 'Quote request submitted.')
                        .show();
                }
                if (response.data && response.data.mini_cart_html) {
                    $('.qs-mini-cart-wrapper').replaceWith(response.data.mini_cart_html);
                } else {
                    $('.qs-cart-count').text('0');
                    $('.qs-mini-cart-dropdown').removeClass('is-open').attr('aria-hidden', 'true').html('<p>No items in quote cart.</p>');
                }
                if ($guestForm.length) {
                    $guestForm[0].reset();
                }
                var $quoteTable = $('.qs-quote-table');
                if ($quoteTable.length) {
                    $quoteTable.remove();
                    $('.qs-cart-footer').remove();
                    $('.qs-empty-state').remove();
                    $('.qs-dashboard-header').after('<div class="qs-empty-state"><p>Your quote cart is empty.</p><a href="/shop" class="button">Browse Products</a></div>');
                }
                // Optionally redirect to dashboard or thank-you page
                // window.location.href = '/quote-request/';
            } else {
                if ($cartMessage.length) {
                    $cartMessage.removeClass('is-success').addClass('is-error')
                        .text(response.data && response.data.message ? response.data.message : 'Failed to submit quote.')
                        .show();
                }
            }
            btn.text(originalText).prop('disabled', false);
        });
    });


    $(document).on('click', '.qs-remove-cart-item', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var index = parseInt($btn.data('index'), 10);
        var $row = $btn.closest('tr');
        var $cartMessage = $('.qs-cart-message');

        $.post(qs_vars.ajax_url, {
            action: 'qs_remove_cart_item',
            nonce: qs_vars.nonce,
            index: index
        }, function(response) {
            if (response.success) {
                if ($cartMessage.length) {
                    $cartMessage.removeClass('is-error').addClass('is-success')
                        .text(response.data.message || 'Item removed.')
                        .show();
                }
                if (response.data && response.data.mini_cart_html) {
                    $('.qs-mini-cart-wrapper').replaceWith(response.data.mini_cart_html);
                }
                $row.remove();
                var $rows = $('.qs-quote-table tbody tr');
                if ($rows.length) {
                    $rows.each(function(i) {
                        $(this).find('td').first().text(i + 1);
                        $(this).find('.qs-remove-cart-item').data('index', i);
                    });
                } else {
                    $('.qs-quote-table').remove();
                    $('.qs-cart-footer').remove();
                    $('.qs-empty-state').remove();
                    $('.qs-dashboard-header').after('<div class="qs-empty-state"><p>Your quote cart is empty.</p><a href="/shop" class="button">Browse Products</a></div>');
                }
            } else {
                if ($cartMessage.length) {
                    $cartMessage.removeClass('is-success').addClass('is-error')
                        .text(response.data && response.data.message ? response.data.message : 'Failed to remove item.')
                        .show();
                }
            }
        });
    });

});
