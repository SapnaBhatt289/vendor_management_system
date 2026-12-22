define([
    "jquery",
    'mage/translate',
    'Magento_Ui/js/modal/alert',
    'mage/template'
], function ($, $t, alert, mageTemplate) {
    'use strict';

    $.widget('mage.defectedImg', {
        _create: function () {
            var self = this;

            // Trigger search on Enter key
            $('#item_id').on("keypress", function(event) {
                if (event.key === "Enter") {
                    event.preventDefault();
                    $('.search-img').trigger('click');
                }
            });

            // Search click handler
            $('.search-img').click(function() {
                let itemId = $('#item_id').val();
                if (!itemId) return;

                // Update URL without reloading
                const url = new URL(window.location.href);
                url.searchParams.set('id', itemId);
                window.history.pushState({}, '', url.toString());

                // Clear old images
                $('.defected-image').empty();

                // Ajax call
                $.ajax({
                    url: self.options.get_images,
                    type: "POST",
                    data: { item_id: itemId },
                    dataType: 'json',
                    showLoader: true,
                    success: function(result) {
                        if (result.error) {
                            alert({ content: result.msg });
                            // $('.no-record').removeClass('display-none');
                        } else {
                            const imgUrls = result.images;
                            const progressTmpl = mageTemplate('#img-template');
                            $.each(imgUrls, function(k, v) {
                                const tmpl = progressTmpl({
                                    data: { image_url: v }
                                });
                                $('.defected-image').append(tmpl);
                            });
                        }
                    },
                    error: function() {
                        alert({ content: self.options.ajaxErrorMessage || 'Something went wrong.' });
                    }
                });
            });

            // window.addEventListener('DOMContentLoaded', function () {
                const urlParams = new URLSearchParams(window.location.search);
                const preloadedItemId = urlParams.get('id');
              
                if (preloadedItemId) {
                  const input = $('#item_id');
                  if (input.length && !input.data('autofilled')) {
                    input.val(preloadedItemId);
                    input.data('autofilled', true); // Prevent multiple execution
                    $('.search-img').trigger('click');
                  }
                }
            //   });
        }
    });

    return $.mage.defectedImg;
});
