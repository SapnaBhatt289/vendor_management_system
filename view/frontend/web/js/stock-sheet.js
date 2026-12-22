define([
    "jquery",
    'Magento_Ui/js/modal/modal',
    'Magento_Ui/js/modal/alert',
    'Magento_Ui/js/modal/confirm',
    "jquery/ui",
    'mage/calendar'
], function ($, modal, alert, confirmation) {
    'use strict';
    $.widget('mage.stocksheet', {
        _create: function () {
            var self = this;

            //  view product preview
            $('.admin-item-img').unbind('click').bind('click', function () { 
                let previewUrl = $(this).data('preview');
                window.open(previewUrl, '_blank');
            })

            // open mass action
            var $dropdowns = $('.action-select-wrap');    
            $dropdowns.each(function () {
                var $wrap = $(this);
                var $button = $wrap.find('.action-select');
                var $menu = $wrap.find('.action-menu');

                $button.on('click', function (e) {
                    e.stopPropagation();
                    $('.action-menu._active').not($menu).removeClass('_active');
                    $menu.toggleClass('_active');
                });
            });

            // Close on outside click
            $(document).on('click', function () {
                $('.action-menu._active').removeClass('_active');
            });

            // select all on click of select all chkbx
            $('.select-all').on('change', function () {
                const isChecked = $(this).is(':checked');
                // Scope only to visible checkboxes in current DOM page
                // (adjust selector if paginated structure is different)
                $('.item-grid.row input[type="checkbox"]').each(function () {
                    $(this).prop('checked', isChecked);
                });
            });

            // create shipemt for the products
            $('.create-shipemt').click(function (e) {
                let isAnyChecked = $('.item-grid.row input[type="checkbox"]:checked').length > 0;

                if (!isAnyChecked) {
                    alert({
                        title: 'Error!',
                        content: 'Please select at least one item.'
                    });                   
                    e.preventDefault();
                    return false;
                }
                
                let entityToItemMap = {};
                let error = false;
                let reallotedItem = [];
                $('.item-checkbox:checked').each(function () {
                    let realloted = $(this).data('realloted');
                    if(realloted){
                        error = true;
                        reallotedItem.push($(this).data('item-id'));
                    }
                    entityToItemMap[$(this).data('id')] = $(this).data('item-id');
                });
                
                if(error){
                    alert({
                        title: 'Error!',
                        content: 'Can not create shipment, as some item id are already realloted.'+'<br>'+reallotedItem
                    });     
                    return false;
                }

                let checkedCount = $('.item-grid.row input[type="checkbox"]:checked').length;
                $('.checkbx-count').text(checkedCount);
                var options = {
                    type: 'popup',
                    responsive: true,
                    innerScroll: true,
                    title: 'Create Shipment',
                    buttons: [{
                        text: $.mage.__('Submit'),
                        class: 'save-stock-shipment',
                        click: function () { 
                            // validate details
                            let awb = $('.awb_number').val();
                            let partner = $('.courier_partner').val();
                            let packetCount = self.validateDetails($('.packet_count'), checkedCount)          
                                             
                            if(packetCount){
                                self.saveReturnChallan(awb, partner, packetCount, entityToItemMap);
                                this.closeModal();       
                            } else {
                                return false;
                            }                      
                        }
                    }]
                };
                $('.submit-shipment').removeClass('display-none');
                var popup = modal(options, $('.submit-shipment'));
                $('.submit-shipment').modal('openModal');
                
            });

            $('.mark-unallot').click(function (e) {
                let selectedIds = self.validateStockSheetItemSelection(true);
                if(selectedIds){
                    let ajaxUrl = self.options.mark_unallotale;
                    self.itemAllotAction(selectedIds,'mark-unallotable',ajaxUrl);
                }
            });

            $('.mark-allotable').click(function(){
                let selectedIds = self.validateStockSheetItemSelection(true);
                if(selectedIds){
                    let ajaxUrl = self.options.mark_unallotale;
                    self.itemAllotAction(selectedIds,'mark-allotable',ajaxUrl);
                }
            });

            $('.cancel-reallot').click(function(){
                let selectedIds = self.validateStockSheetItemSelection();
                if(selectedIds){
                    let ajaxUrl = self.options.cancel_reallot;
                    self.itemAllotAction(selectedIds,'cancel-reallot',ajaxUrl);
                }
            });

            $('.delete-from-stocksheet').click(function(){
                let selectedIds = self.validateStockSheetItemSelection(true);
                if(selectedIds){
                    let ajaxUrl = self.options.delete_from_ss;
                    self.itemAllotAction(selectedIds,'delete-from-stocksheet',ajaxUrl);
                }
            });          
           
            $('.reallot-item-action').off('click').on('click', function () {
                let parentItemId = $(this).data('itemid');
                let parentSku = $(this).data('parentsku');
                let parentSize = $(this).data('size');
                let entityId = $(this).data('id');
                let ajaxUrl = self.options.reallot;
        
                let modalSelector = '.reallot-item-' + entityId;
                let $modalEl = $(modalSelector);
        
                // Modal options
                let options = {
                    type: 'popup',
                    responsive: true,
                    innerScroll: true,
                    title: 'ReAllot',
                    buttons: [{
                        text: $.mage.__('Submit'),
                        class: 'reallot-item',
                        click: function () {
                            let reallotItemId = $('.reallot-item-id-' + entityId).val();
                            let remarks = $('.reallot-txt-' + entityId).val();
                            if (reallotItemId) {
                                let itemArr = {
                                    'parent_item_id': parentItemId,
                                    'parent_sku': parentSku,
                                    'parent_size': parentSize,
                                    'realloted_item_id': reallotItemId,
                                    'entity_id': entityId,
                                    'remarks' : remarks
                                };
                                self.itemAllotAction(itemArr, 'reallot', ajaxUrl);
                                this.closeModal();
                            }
                        }
                    }]
                };
        
                // Initialize the modal only once
                if (!$modalEl.hasClass('ui-dialog-content')) {
                    modal(options, $modalEl);
                }        
                // Now open it
                $modalEl.removeClass('display-none');
                $modalEl.modal('openModal');
            });

            $('.hide-item-action').off('click').on('click', function () {
                let entityId = $(this).data('id');
                let ajaxUrl = self.options.mark_hide;
        
                let modalSelector = '.hide-item-' + entityId;
                let $modalEl = $(modalSelector);
        
                // Modal options
                let options = {
                    type: 'popup',
                    responsive: true,
                    innerScroll: true,
                    title: 'ReAllot',
                    buttons: [{
                        text: $.mage.__('Submit'),
                        class: 'reallot-item',
                        click: function () {
                            let remarks = $('.remarks-txt-' + entityId).val();
                            if (reallotItemId) {
                                let itemArr = {
                                    'remarks' : remarks,
                                    'entity_id': entityId
                                };
                                self.itemAllotAction(itemArr, 'hide', ajaxUrl);
                                this.closeModal();
                            }
                        }
                    }]
                };
        
                // Initialize the modal only once
                if (!$modalEl.hasClass('ui-dialog-content')) {
                    modal(options, $modalEl);
                }        
                // Now open it
                $modalEl.removeClass('display-none');
                $modalEl.modal('openModal');
            });

            $('.select-all-chkbx').on('change', function () {
                const isChecked = $(this).is(':checked');
                $('.challan-row input[type="checkbox"]').each(function () {
                    $(this).prop('checked', isChecked);
                });
            });

            $('.mark-dc-received').click(function(){
                let selectedIds = self.validateItemSelection();
                if(selectedIds){
                    let ajaxUrl = self.options.mark_dc_received;
                    let postData = {
                        'dc_id' : selectedIds
                    }
                    self.reallotForceFully(postData, ajaxUrl);
                }
               
            })

            $('.reallot-vendorwise').click(function(){
                confirmation({
                    title: 'Confirmation!',
                    content: 'Are you sure for VednorWise Reallotment?',
                    actions: {
                        confirm: function(){       
                            let ajaxUrl = self.options.vendorwise_reallot;
                            self.itemAllotAction([], 'vendorwise_allotment', ajaxUrl)
                        }
                    }
                }) 
            })

            $('.admin-cancel-dc').unbind('click').bind('click', function () {
                let selectedIds = self.validateItemSelection();
                if(selectedIds){
                    confirmation({
                        title: 'Confirmation!',
                        content: 'Are you sure?',
                        actions: {
                            confirm: function(){       
                                let postData = {
                                    'dc_id' : selectedIds
                                }
                                let ajaxUrl = self.options.cancel_dc
                                self.reallotForceFully(postData, ajaxUrl)
                            }
                        }
                    })                    
                }
            })

            // if vendor stock sheet page then get scanned item
            let vendorStockSheet = $('#vendor-stock-sheet');
            if(vendorStockSheet.length){
                setInterval(() => {
                    self.getScannedColl();            
                }, 3000);
            }
        },

        validateStockSheetItemSelection: function(getId = false)
        {
            let isAnyChecked = $('.item-grid.row input[type="checkbox"]:checked').length > 0;
            
            if (!isAnyChecked) {
                alert({
                    title: 'Error!',
                    content: 'Please select at least one item.'
                });                   
                e.preventDefault();
                return false;
            }
            // let selectedIds = [];
            let idArr = [];
            let reallotedItem = [];
            let error = false;
            $('.item-checkbox:checked').each(function () {
                if(getId){
                    let realloted = $(this).data('realloted');
                    if(realloted){
                        error = true;
                        reallotedItem.push($(this).data('item-id'));
                    }
                    if(!error){
                        idArr.push($(this).data('id'));
                    }
                } else {
                    idArr.push($(this).data('id'));
                }               
            });
            if(getId){
                if(error){
                    alert({
                        title: 'Error!',
                        content: 'Can not change item status, as following item id are already realloted.'+'<br>'+reallotedItem
                    });     
                    return false;
                }
                return idArr;
            }
            return idArr;
        },

        validateItemSelection: function()
        {
            let isAnyChecked = $('.challan-row input[type="checkbox"]:checked').length > 0;
            
            if (!isAnyChecked) {
                alert({
                    title: 'Error!',
                    content: 'Please select at least one item.'
                });                   
                e.preventDefault();
                return false;
            }
            let selectedIds = [];
            let awbNotAdded = [];
            let error = false;
            $('.item-checkbox:checked').each(function () {
                let awb = $(this).data('awb');
                if(awb){
                    selectedIds.push($(this).data('dc-row-id'));
                } else {
                    error = true;
                    awbNotAdded.push($(this).data('dcnumber'));
                }               
            });
            if(error){
                let contentTxt = 'Add AWB for following challan.\n' + awbNotAdded.join('\n');
                alert({
                    title: 'Error!',
                    content: contentTxt
                });     
                return false;
            }
            return selectedIds;
        },

        validateDetails: function(element, checkedCount)
        {
           if(element.val()){  
                if(checkedCount == element.val())    {
                    element.removeClass("shouldFill").css("border", "1px solid grey");
                    return element.val();  
                }          
                element.addClass("shouldFill").css("border", "1px solid #FF0B17");
                return "";
           } else {
                element.addClass("shouldFill").css("border", "1px solid #FF0B17");
                return "";
           }
        },

        saveReturnChallan: function(awb, partner, packetCount, entityToItemMap)
        {
            let self = this;
            let ajaxUrl = self.options.save_rc_challan;
            let postData = {
                // 'item_id' : itemIdArr,
                'awb' : awb,
                'partner' : partner,
                'item_count' : packetCount,
                'vendor_id' : self.options.vendor_id,
                // 'entity_id' : idArr
                'mapped_id' : entityToItemMap
            }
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
                       let rcId = result.rc_id;
                       let finalSubmit = self.options.rc_challan_print;
                       let finalUrl = finalSubmit + 'rc_id/' + rcId;
                       window.open(finalUrl, '_blank');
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

        itemAllotAction: function(itemIdArr, action, ajaxUrl)
        {
            let self = this;
          
            let postData = {
                'item_id' : itemIdArr,
                'vendor_id' : self.options.vendor_id,
                'action' : action
            }
            $.ajax({
                url: ajaxUrl,
                type: "POST",
                data: postData,
                dataType: 'json',
                showLoader: true,
                success: function(result) {
                    if(action == 'reallot'){
                        if(result.warning){
                            confirmation({
                                title: 'Confirmation!',
                                content: '<div>' +
                                        result.msg +
                                        '<br> <br> <label><input type="checkbox" id="confirm-reallot-checkbox"><strong> I confirm reallot action.</strong></label>' +
                                        '</div>',
                                actions: {
                                    confirm: function(){       
                                        if (document.getElementById('confirm-reallot-checkbox').checked) { 
                                            postData['force_reallot'] = true;                    
                                            self.reallotForceFully(postData, ajaxUrl);   
                                        } else {
                                            alert({ content: 'Check the confirmation check box.' });
                                        }
                                    }
                                }
                            }) 
                        }
                        if(result.error){
                            alert({ content: result.msg });
                        }
                        if(result.success){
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
                    } else {
                        if (result.error) {
                            alert({ content: result.msg });
                        } else {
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
                    }                    
                },
                error: function() {
                    alert({ content: 'Something went wrong.' });
                }
            });
        },

        reallotForceFully: function(postData, ajaxUrl)
        {
            $.ajax({
                url: ajaxUrl,
                type: "POST",
                data: postData,
                dataType: 'json',
                showLoader: true,
                success: function(result) {
                    if(result.success){
                        alert({
                            title: 'Success!',
                            content: result.msg,
                            actions: {
                                always: function(){
                                    location.reload();
                                }
                            }
                        }); 
                    } else {
                        alert({ content: result.msg });
                    }
                },
                error: function() {
                    alert({ content: 'Something went wrong.' });
                }
            })
        },

        getScannedColl: function()
        {
            let self = this;
            let postData = {
                'vendor_id': self.options.vendor_id,
            }
            $.ajax({
                url: self.options.get_scanned_item,
                type: "POST",
                data: postData,
                dataType: 'json',
                // showLoader: true,
                success: function(result) {
                    let rowId = result.id;
                    $.each(rowId, function(v){
                        $('#grid-row-id-'+ rowId).addClass('mark-scan-for-return')
                    })
                },
                error: function() {
                    alert({ content: 'Something went wrong.' });
                }
            });
        }
    });
    return $.mage.stocksheet;
});