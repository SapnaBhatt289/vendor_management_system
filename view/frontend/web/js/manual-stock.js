define([
    "jquery",
    'Magento_Ui/js/modal/modal',
    'Magento_Ui/js/modal/alert',
    'Magento_Ui/js/modal/confirm',
    "jquery/ui",
    'mage/calendar'
], function ($, modal, alert, confirmation) {
    'use strict';
   
    $.widget('mage.manualstock', {
        _create: function () {
            let self = this;
            let $vendorNameInput = $('#vendor-name');
            let $suggestions = $('#vendor-suggestions');
            // let sku = $('#sku');

            function debounce(func, wait) {            
                let timeout;
                return function(...args) {
                    const context = this;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), wait);
                };           
            }

            $('body').off('keyup', '#sku').on('keyup', '#sku', debounce(function (event) {
                $('.sku-success').addClass('display-none');
                $('.sku-error').addClass('display-none');
                $('#save-btn').attr('disabled', true);
                let sku = $(this).val().trim();
                let vendor = $vendorNameInput.val();
                if(vendor == ''){
                    $(this).val('');
                    $('.select-vendor').removeClass('display-none');
                    return false;
                }
                if(sku){
                    // check number registered
                    let url = self.options.validate_sku;
                    let postData = {'url': url, 'vendor': vendor, 'sku': sku, 'action': 'validate-sku'};
                    self.callAjax(postData);
                }
                if(sku == ''){
                    $('#save-btn').removeAttr('disabled');
                }
            }, 500));

            $('body').off('keyup', '#item_id').on('keyup', '#item_id', debounce(function (event) {
                $('.item-success').addClass('display-none');
                $('.item-error').addClass('display-none');
                $('#save-btn').attr('disabled', true);
                let itemId = $(this).val().trim();
                if(itemId){
                    // check number registered
                    let url = self.options.validate_itemId;
                    let postData = {'url': url, 'item_id': itemId,  'action': 'validate-itemId'};
                    self.callAjax(postData);
                }
                if(itemId == ''){
                    $('#save-btn').removeAttr('disabled');
                }
            }, 500));


            $vendorNameInput.on('input', function () {
                let search = $vendorNameInput.val().toLowerCase();
                let hasMatch = false;

                if (search === '') {
                    $suggestions.addClass('display-none');
                    return;
                }
                $('.select-vendor').addClass('display-none');
                $suggestions.children('li').each(function () {
                    let text = $(this).text().toLowerCase();
                    if (text.includes(search)) {
                        $(this).removeClass('display-none');
                        hasMatch = true;
                    } else {
                        $(this).addClass('display-none');
                    }
                });

                hasMatch ? $suggestions.removeClass('display-none') : $suggestions.addClass('display-none');
            });

            $suggestions.on('click', 'li', function () {
                let vendorId = $(this).data('vendorid');
                $vendorNameInput.val($(this).text());
                $('#vendor_id').val(vendorId);
                $suggestions.addClass('display-none');
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('.listed-vendor').length) {
                    $suggestions.addClass('display-none');
                }
            });
        },

        callAjax: function(postData)
        {
            let self = this;
            self.error = false;
            $.ajax({
                url: postData['url'], 
                type: "POST",
                data: postData,
                dataType: 'json',
                showLoader: true,
                success: function(result){
                   
                    if(postData.action == 'validate-sku') {
                        if(result.success){
                            $('#save-btn').removeAttr('disabled');
                            $('.sku-success').removeClass('display-none');
                            $('#prod_name').val(result.product_name)
                            let responseSize = result.size;
                            let size = $('#size');
                            size.empty();
                            size.append('<option value="">-- Select Option --</option>');
                            responseSize.forEach(function (v) {
                                size.append(
                                    $('<option></option>')
                                        .val(v)
                                        .text(v)
                                );
                            });
                       }
                       if(result.error){
                            $('.sku-error').removeClass('display-none');
                       }
                    }
                    
                    if(postData.action == 'validate-itemId'){
                        if(result.success){
                            $('.item-success').removeClass('display-none');
                            $('#order_id').val(result.order_id)
                        }
                        if(result.error){
                            $('.item-error').removeClass('display-none');
                       }
                    }
                }
            })
        },

    });

    return $.mage.manualstock;
});