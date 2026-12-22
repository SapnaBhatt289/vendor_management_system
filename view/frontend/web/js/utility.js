define([
    "jquery",
    'Magento_Ui/js/modal/alert',
    "mage/mage",    
    'Magento_Ui/js/modal/modal',
    'Magento_Ui/js/modal/confirm',
    'datatables.net',
    'datatables.net-colreorder',
    'mage/calendar'
], function ($, alert, mageTemplate, modal, confirmation) {
    'use strict';

    $.widget('mage.utility', {
        _create: function () {
            var self = this;
            // $('#vendor-delivery-challlan').DataTable({
            //     responsive: true,
            //     colReorder: true,
            //     // searching: true,
            //     paging: false,
            //     order: [],
            //     // language: {
            //     //     searchPlaceholder: "Search record"
            //     // }
            // });

            // $('#vendor-returns').DataTable({
            //     responsive: true,
            //     colReorder: true,
            //     // searching: true,
            //     paging: false,
            //     // order: [],
            //     // language: {
            //     //     searchPlaceholder: "Search record"
            //     // }
            // });

            $(".wk-mp-body").dateRange({
                'dateFormat':'yy-mm-dd',
                'from': {
                    'id': 'order-date-from'
                },
                'to': {
                    'id': 'order-date-to'
                }
            });

            $('.update-dc-awb').unbind('click').bind('click', function () {
                let id = $(this).data('dc-id');
                self.openPopup(id, 'update-dc-awb');  
            });

            $('.update-rc-awb').unbind('click').bind('click', function () {
                let id = $(this).data('rc-id');
                self.openPopup(id, 'update-rc-awb');                   
            })

            $('.export-rc-csv').unbind('click').bind('click', function () {
                let rcId = $(this).data('rcid');
                let vendorId = $(this).data('vendor-id');
                let postData = {
                    'rc_id' : rcId,
                    'vendor_id' : vendorId,
                    'action' : 'download-csv'
                }
                let ajaxUrl = self.options.get_csv_data
                self.callAjax(postData, ajaxUrl);
            })

            $('.cancel-dc').unbind('click').bind('click', function () {
                let id = $(this).data('dc-id');
                confirmation({
                    title: 'Confirmation!',
                    content: 'Are you sure?',
                    actions: {
                        confirm: function(){       
                            let postData = {
                                'dc_id' : id,
                                'is_received' : 2
                            }
                            let ajaxUrl = self.options.cancel_dc
                            self.callAjax(postData, ajaxUrl)
                        }
                    }
                }) 
            })

            const fixedScroll = document.querySelector('.table-wrapper');
            const bodyScrollbar = document.getElementById('body-scrollbar');
            const scrollbarContent = document.getElementById('scrollbar-content');
    
            if (fixedScroll && bodyScrollbar && scrollbarContent) {
                fixedScroll.addEventListener('scroll', () => {
                    bodyScrollbar.scrollLeft = fixedScroll.scrollLeft;
                });
    
                bodyScrollbar.addEventListener('scroll', () => {
                    fixedScroll.scrollLeft = bodyScrollbar.scrollLeft;
                });
    
                function updateScrollbarVisibility() {
                    const isScrollable = fixedScroll.scrollWidth > fixedScroll.clientWidth;
                    bodyScrollbar.style.display = isScrollable ? 'block' : 'none';
                    scrollbarContent.style.width = fixedScroll.scrollWidth + 'px';
                }
    
                // Initial check + resize listener
                updateScrollbarVisibility();
                window.addEventListener('resize', updateScrollbarVisibility);
            }

            // ========================filter js==================
            const toggleButton = $('#toggleFilterBtn');
            const filterPanel = $('#filterPanel');
            const cancelBtn = $('#cancelBtn');
            const activeFiltersBar = $('#activeFiltersBar');
            const pillsContainer = $('#pillsContainer');
            const clearAllBtn = $('#clearAllBtn');
    
            // Toggle filter panel
            toggleButton.on('click', function () {
                filterPanel.toggleClass('hidden');
                toggleButton.toggleClass('active');
            });
    
            cancelBtn.on('click', function () {
                filterPanel.addClass('hidden');
                toggleButton.removeClass('active');
            });
    
            // Exit if no active filter bar
            if (!activeFiltersBar.length) {
                return;
            }
    
            // Handle removing individual pills
            pillsContainer.on('click', '.remove-pill', function () {
                const pill = $(this).closest('.filter-pill');
                const inputId = pill.data('input-id');
    
                if (inputId === 'order-date') {
                    $('#order-date-from').val('');
                    $('#order-date-to').val('');
                } else {
                    const formInput = $('#' + inputId);
                    if (formInput.length) {
                        formInput.val('');
                    }
                }
    
                pill.remove();
    
                if (!pillsContainer.children().length) {
                    activeFiltersBar.hide();
                }
                self.submitForm();
            });
    
            // Clear all filters
            clearAllBtn.on('click', function (e) {
                e.preventDefault();
    
                pillsContainer.find('.filter-pill').each(function () {
                    const inputId = $(this).data('input-id');
                    if (inputId === 'order-date') {
                        $('#order-date-from').val('');
                        $('#order-date-to').val('');
                    } else {
                        const formInput = $('#' + inputId);
                        if (formInput.length) {
                            formInput.val('');
                        }
                    }
                });
    
                pillsContainer.empty();
                activeFiltersBar.hide();
                self.submitForm();
            }); 
        },

        submitForm: function()
        {
            if ($('#vendor-challan-filter').length) {
                $('#vendor-challan-filter').submit();
            } else if ($('#vendor-stock-filter').length) {
                $('#vendor-stock-filter').first().submit();
            } else if ($('#admin-dc-filter').length) {
                $('#admin-dc-filter').first().submit();
            } else if ($('#admin-return-filter').length) {
                $('#admin-return-filter').first().submit();
            }
             
        },

        openPopup: function(id, action)
        {
            let self = this;
            let ajaxUrl = '';
            var options = {
                type: 'popup',
                responsive: true,
                innerScroll: true,
                title: 'Update AWB',
                buttons: [{
                    text: $.mage.__('Submit'),
                    class: 'update-awb',
                    click: function () { 
                        // validate details
                        let awb = self.validateDetails($('.awb-'+id));   
                        let partner = self.validateDetails($('.partner-'+id));                
                        if(awb && partner){
                            let postData = {
                                'id' : id,
                                'awb' : awb,
                                'courier_partner' : partner
                            }
                            if(action == 'update-rc-awb') {
                                ajaxUrl = self.options.update_rc_awb;
                            }
                            if(action == 'update-dc-awb'){
                                ajaxUrl = self.options.update_dc_awb;
                            }                           
                            self.callAjax(postData, ajaxUrl)
                            this.closeModal();       
                        } else {
                            return false;
                        }                      
                    }
                }]
            };

            if(action == 'update-rc-awb') {
                $('.update-rc-awb-'+id).removeClass('display-none');
                var popup = modal(options, $('.update-rc-awb-'+id));
                $('.update-rc-awb-'+id).modal('openModal');
            }
            if(action == 'update-dc-awb'){
                $('.update-awb-'+id).removeClass('display-none');
                var popup = modal(options, $('.update-awb-'+id));
                $('.update-awb-'+id).modal('openModal');
            }  
        },

        validateDetails: function(element, checkedCount)
        {
           if(element.val()){  
                element.removeClass("shouldFill").css("border", "1px solid grey");
                return element.val();  
           } else {
                element.addClass("shouldFill").css("border", "1px solid #FF0B17");
                return "";
           }
        },

        callAjax: function(postData, ajaxUrl)
        {
            let self = this;
            $.ajax({
                url: ajaxUrl,
                type: "POST",
                data: postData,
                dataType: 'json',
                showLoader: true,
                success: function(result) {
                    if (result.error) {
                        alert({ content: result.msg });
                    } else {
                        if (postData.action !== undefined) {
                            let data = result.data;
                            self.downloadCSV(data);
                        }
                        alert({
                            title: 'Success!',
                            content: result.msg,
                            actions: {
                                always: function(){
                                    location.reload();
                                }
                            }
                        }); 
                    }
                },
                error: function() {
                    alert({ content: 'Something went wrong.' });
                }
            });
        },

        downloadCSV: function(data, filename = 'vendor-reteuns-data.csv') 
        {
            if (!data || !data.length) return;
        
            const headers = Object.keys(data[0]);
            const csvRows = [];
        
            // Add headers row
            csvRows.push(headers.join(','));
        
            // Add data rows
            data.forEach(row => {
                const values = headers.map(header => {
                    let val = row[header] !== null ? row[header] : '';
                    // Escape double quotes and wrap in quotes if necessary
                    val = String(val).replace(/"/g, '""');
                    if (val.search(/("|,|\n)/g) >= 0) {
                        val = `"${val}"`;
                    }
                    return val;
                });
                csvRows.push(values.join(','));
            });
        
            // Create a blob and download it
            const csvContent = csvRows.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
        
            const link = document.createElement("a");
            link.setAttribute("href", url);
            link.setAttribute("download", filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },
    });

    return $.mage.utility;
});
