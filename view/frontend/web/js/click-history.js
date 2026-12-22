define([
    "jquery",
    'mage/translate',
    'Magento_Ui/js/modal/alert',
    'mage/template',
    'datatables.net',
    'datatables.net-colreorder'
], function ($, $t, alert, mageTemplate) {
    'use strict';

    $.widget('mage.clickhistory', {
        _create: function () {
            var self = this;

             // Trigger search on Enter key
             $('#action_id').on("keypress", function(event) {
                if (event.key === "Enter") {
                    event.preventDefault();
                    $('.search-img').trigger('click');
                }
            });

            // Search click handler
            $('.search-img').click(function() {
                let itemId = $('#action_id').val();
                if (!itemId) return;

                // Update URL without reloading
                const url = new URL(window.location.href);
                url.searchParams.set('id', itemId);
                window.history.pushState({}, '', url.toString());

                 // Show Magento loader if available
                 $('body').trigger('processStart');

                 // Make AJAX call to fetch history data
                 $.ajax({
                     url: self.options.get_history,
                     type: "POST",
                     data: { item_id: preloadedItemId },
                     dataType: 'json',
                     success: function (result) {
                         $('body').trigger('processStop'); // Hide loader

                         if (result.error) {
                             alert({ content: result.msg || 'No data found.' });
                         } else {
                             $('#item_id').text(result.item_id); // Display item ID

                             let actionData = Object.values(result.history || []);

                             $('#click-history-tbl').DataTable().clear().destroy();
                             $('#click-history-tbl tbody').empty();
                             
                             // Initialize or re-initialize DataTable
                             $('#click-history-tbl').DataTable({
                                 data: actionData,
                                 columns: [
                                     { data: 'action' },
                                     { data: 'action_by' },
                                     { data: 'action_time' },
                                     { data: 'remarks' }
                                 ],
                                 destroy: true, // Allow re-init if needed
                                 responsive: true,
                                 colReorder: true,
                                 searching: true,
                                 autoWidth: false,
                                 // paging: false,
                                 order: [],
                                 language: {
                                     searchPlaceholder: "Search record",
                                     emptyTable: "No history found."
                                 }
                             });
                         }
                     },
                     error: function () {
                         $('body').trigger('processStop'); // Hide loader
                         alert({ content: self.options.ajaxErrorMessage || 'Something went wrong.' });
                     }
                 });

            });

           // Parse URL parameter
            const urlParams = new URLSearchParams(window.location.search);
            const preloadedItemId = urlParams.get('id');

            if (preloadedItemId) {
                const input = $('#action_id');
                
                if (input.length && !input.data('autofilled')) {
                    // Set value and mark as autofilled to prevent rerun
                    input.val(preloadedItemId);
                    input.data('autofilled', true);
                    $('.search-img').trigger('click');                   
                }
            }

        }
    });

    return $.mage.clickhistory;
});
