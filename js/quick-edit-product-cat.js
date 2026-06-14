(function($) {
    // Quick edit
    var $wp_inline_edit = inlineEditPost.edit;
    inlineEditPost.edit = function(id) {
        $wp_inline_edit.apply(this, arguments);
        
        var $post_id = typeof(id) == 'object' ? parseInt(this.getId(id)) : id;
        console.log('Quick editing post ID:', $post_id);
        
        if ($post_id > 0) {
            var $edit_row = $('#edit-' + $post_id);
            var $post_row = $('#post-' + $post_id);
            
            // Get the product categories from the hidden span
            var $product_cat_div = $('div.product_cat', $post_row);
            console.log('Product cat div:', $product_cat_div.prop('outerHTML'));
            
            var $product_cat = $product_cat_div.data('terms');
            console.log('Retrieved product categories:', $product_cat, $post_row);
            
            // Log the structure of the quick edit form
            console.log('Quick edit form structure:', $edit_row.html());
            
            // Uncheck all categories first
            $('ul.product-cat-checklist :input', $edit_row).prop('checked', false);
            console.log('Unchecked all categories');
            
            // Check the appropriate categories
            if ($product_cat && $product_cat.length > 0) {
                $product_cat.forEach(function(term_id) {
                    var $checkbox = $('ul.product-cat-checklist :input[value="' + term_id + '"]', $edit_row);
                    console.log('Checkbox for term ' + term_id + ':', $checkbox.prop('outerHTML'));
                    $checkbox.prop('checked', true);
                    console.log('Checked category:', term_id, $checkbox.length > 0 ? 'found' : 'not found');
                });
            } else {
                console.log('No categories to check');
            }

            // Log all checked categories after setting
            var checkedCategories = $('ul.product-cat-checklist :input:checked', $edit_row).map(function() {
                return $(this).val();
            }).get();
            console.log('Currently checked categories:', checkedCategories);
        }
    };

    // Override the save function for quick edit
    var $wp_inline_save = inlineEditPost.save;
    inlineEditPost.save = function(id) {
        var $post_id = typeof(id) == 'object' ? parseInt(this.getId(id)) : id;
        var $edit_row = $('#edit-' + $post_id);

        // Get the selected categories
        var $product_cats = $(':input[name="tax_input[product_cat][]"]:checked', $edit_row).map(function() {
            return $(this).val();
        }).get();

        // Prepare the data to be sent
        var data = {
            action: 'inline-save',
            post_ID: $post_id,
            post_type: 'product',
            tax_input: {
                product_cat: $product_cats
            }
        };

        // Add the inline edit nonce
        data._inline_edit = $('#_inline_edit').val();

        // Send the AJAX request
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: data,
            success: function(response) {
                if (response.success) {
                    console.log('Quick edit save successful:', response.data);
                    // Refresh the product categories column
                    refreshProductCatColumn($post_id, $product_cats);
                    // Revert the quick edit form
                    inlineEditPost.revert();
                } else {
                    console.error('Quick edit save error:', response.data);
                    alert('Error saving product categories: ' + response.data);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX error:', textStatus, errorThrown);
                alert('An error occurred while saving. Please try again.');
            }
        });

        return false; // Prevent the default form submission
    };

    // Function to refresh the product categories column
    function refreshProductCatColumn(postId, categoryIds) {
        console.log('Refreshing product categories for post:', postId);
        console.log('New category IDs:', categoryIds);

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'refresh_product_cat_column',
                post_id: postId,
                category_ids: categoryIds,
                security: productCatRefreshNonce // Use the nonce we added to the page
            },
            success: function(response) {
                console.log('AJAX response:', response);
                if (response.success) {
                    $('#post-' + postId + ' .column-product_cat').html(response.data);
                } else {
                    console.error('Error refreshing product categories:', response.data);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX error when refreshing categories:');
                console.error('Status:', textStatus);
                console.error('Error:', errorThrown);
                console.error('Response:', jqXHR.responseText);
            }
        });
    }

    // Bulk edit
    $('#bulk_edit').on('click', function() {
        // Get the selected post IDs that are being edited
        var $post_ids = [];
        $('tbody th.check-column input[type="checkbox"]:checked').each(function() {
            $post_ids.push($(this).val());
        });

        // Get the data from the bulk edit form
        var $product_cats = $('input[name="tax_input[product_cat][]"]:checked').map(function() {
            return $(this).val();
        }).get();

        // Save the data
        $.ajax({
            url: ajaxurl, // This is a global variable that WordPress defines
            type: 'POST',
            async: false,
            cache: false,
            data: {
                action: 'save_bulk_edit_product_cat',
                post_ids: $post_ids,
                tax_input: {
                    product_cat: $product_cats
                },
                nonce: $('#bulk_edit_nonce').val()
            }
        });
    });
})(jQuery);
