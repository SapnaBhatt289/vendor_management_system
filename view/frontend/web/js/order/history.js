define([
    "jquery",
    'Magento_Ui/js/modal/modal',
    'Magento_Ui/js/modal/alert',
    'Magento_Ui/js/modal/confirm',
    'mage/template',
    'mage/url',
    'qz-tray',
    "jquery/ui",
    'mage/calendar'
], function ($, modal, alert, confirmation, mageTemplate, urlBuilder, qz) {
// ], function ($, modal, alert, confirmation, mageTemplate) {
    'use strict';
    $.widget('mage.sellerOrderHistory', {
        _create: function () {
            var self = this;
            
            self.initializeQZTray();
            
            // add date picker
            $(".wk-mp-body").dateRange({
                'dateFormat':'yy-mm-dd',
                'from': {
                    'id': 'order-date-from'
                },
                'to': {
                    'id': 'order-date-to'
                }
            });

            $('.wk-body').each(function () {
                const $group = $(this);
                $group.dateRange({
                    'dateFormat': 'yy-mm-dd',
                    'from': {
                        'id': $group.find('.date-range-from').attr('id')
                    },
                    'to': {
                        'id': $group.find('.date-range-to').attr('id')
                    }
                });
            });
            
            //  product preview
            $('.item-img').click(function () {
                let thumbnail = $(this).data('thumbnail');
                let name = $(this).data('name');
                let previewUrl = $(this).data('preview');
                var options = {
                    type: 'popup',
                    responsive: true,
                    innerScroll: true,
                    title: 'Thumbnail',
                    buttons: [{
                        text: $.mage.__('Go to Details'),
                        class: 'save-comment',
                        click: function () {  
                            window.open(previewUrl, '_blank');
                        }
                    }]
                };
                $('.Product-name').text(name);
                $('.thumbnail-preview-image').attr('src', thumbnail);
                $('.thumbnail-preview').removeClass('display-none');
                var popup = modal(options, $('.thumbnail-preview'));
                $('.thumbnail-preview').modal('openModal');
            });

            // add to cart
            $('.move-to-bag-action').click(function () {
                let $this = $(this);
                let action = 'remove-from-cart';
               if($this.hasClass('move_to_bag')){
                    action = 'add-to-cart';
               }              
                let entityId = $this.data('entity');
                let vendorId = $this.data('vendorid');
                let useId = self.options.user_id;
                let postData = {
                    'id': entityId,
                    'vendor_id': vendorId,
                    'use_id' : useId,
                    'action_type': action
                };
                let ajaxUrl = self.options.move_to_bag;
                let actionFrom = self.options.action_from;
                $.ajax({
                    url: ajaxUrl,
                    type: "POST",
                    data: { data: postData },
                    dataType: 'json',
                    showLoader: true,
                    success: function (result) {
                        if (result.error) {
                            alert({
                                title: 'Error!',
                                content: result.msg
                            });
                        }
                        if(actionFrom && actionFrom == 'cart-page'){
                            if (result.success) {
                                location.reload();
                            }
                        }else {
                            if (result.success) {
                                if (action == 'add-to-cart') {
                                    $this
                                        .attr('title', 'Remove Item From Cart')
                                        .removeClass('move_to_bag')
                                        .addClass('remove_from_bag')
                                } else {
                                    $this
                                        .attr('title', 'Add Item To Cart')
                                        .removeClass('remove_from_bag')
                                        .addClass('move_to_bag')
                                }
                                let count = result.count;
                                $('.notification-count').text(count);
                            }                           
                        } 
                    }
                });
            });
            
            // print rough estimate
            $('.rough-eatimate').click(function () {
                let ajaxUrl = self.options.rough_estimate;
                let userId = self.options.user_id;
                let vendorId = self.options.vendor_id;
                let vendorName = self.options.vendor_name;
                let vendorState = self.options.vendor_state;
                let postData = {
                    'vendor_id' : vendorId,
                    'status' : 1,
                    'user_id' : userId,
                    'state' : vendorState,
                    'vendor_name' : vendorName
                }
                $.ajax({
                    url: ajaxUrl,
                    type: "POST",
                    data: postData,
                    dataType: 'json',
                    showLoader: true,
                    success: function (result) {
                        if (result.error) {
                            let itemToRemove = '';
                            if(result.refunded_item){
                                itemToRemove = result.refunded_item;
                            }
                            alert({
                                title: 'Error!',
                                content: result.msg+ '<br>'+itemToRemove
                            });
                        }
                        if(result.success){
                           alert({
                                title: 'Success!',
                                content: result.msg,
                                buttons: [{
                                    text: $.mage.__('OK'),
                                    class: 'action-primary',
                                    click: function () {
                                        this.closeModal(); // Close modal manually
                                        let reId = result.re_id;
                                        let printPageUrl = self.options.print_page+'re_id/'+reId;
                                        window.open(printPageUrl, '_blank');
                                        location.reload();
                                    }
                                }]
                            });
                        }
                    }
                });
            });

            // submit final estimate
            $('.submit-rough-eatimate').click( function() {
                var options = {
                    type: 'popup',
                    responsive: true,
                    innerScroll: true,
                    title: 'Print Final Delivery Challan',
                    buttons: [{
                        text: $.mage.__('Submit'),
                        class: 'save-estimate',
                        click: function () {  
                            self.submitFinalChallan()
                            if ($(".shouldFill").length == 0) { 
                                return false; 
                            }
                        }
                    }]
                };
                $('.submit-estimate').removeClass('display-none');
                var popup = modal(options, $('.submit-estimate'));
                $('.submit-estimate').modal('openModal');
            })

            $('.download-order').click( function (){
                let fromDate = $('#special-from-date').val();
                let toDate = $('#special-to-date').val();
                if(fromDate){
                    if(toDate == ''){
                        const date = new Date();
                        const month = ('0' + (date.getMonth() + 1)).slice(-2);
                        const day = ('0' + date.getDate()).slice(-2);
                        const year = date.getFullYear();
                        toDate = `${month}/${day}/${year}`;
                    }
                    self.downloadOrder(fromDate, toDate);
                } else {
                    alert({
                        title: 'Filter Date',
                        content: 'Please Select order from date.'
                    });
                }
            })

            $('.challan-history-btn').click(function () {
                let itemId = $(this).data('itemid');
                $('.challan-history-body').empty();
                $.ajax({
                    url: self.options.challan_history,
                    type: "POST",
                    data: {item_id : itemId},
                    dataType: 'json',
                    showLoader: true,
                    success: function (result) {
                        if(result.success){
                            // append data in template
                            let history = result.history
                            const progressTmpl = mageTemplate('#challan-history-template');
                            $.each(history, function(k, v) {
                                const tmpl = progressTmpl({
                                    data: { 
                                        dc_number: v.dc_number,
                                        dc_status: v.is_received,
                                        dc_date: v.created_at
                                    }
                                });
                                $('.challan-history-body').append(tmpl);
                            });
                            var options = {
                                type: 'popup',
                                responsive: true,
                                innerScroll: true,
                                title: 'Challan History'
                            };
                            $('.challna-item-id').text(itemId);
                            let challanPopup = $('.challan-history');
                            challanPopup.removeClass('display-none');
                            var popup = modal(options, challanPopup);
                            challanPopup.modal('openModal');
                        }
                    }
                })
              
            })

            // ============== admin side action ====================

            $('.admin-item-img').click(function() {
                let previewUrl = $(this).data('preview');
                window.open(previewUrl, '_blank');
            })

            $('.dd-action').off('change').on('change', function() {
                let val = $(this).val();
                let itemId = $(this).data('itemid');
                let orderId = $(this).data('orderid');
                let vendorId = $(this).data('vendorid');
                let date = self.options.currenct_date;
                let postData = {
                    'vendor_id' : vendorId,
                    'order_id' : orderId,
                    'item_id' : itemId,
                    'product_name' : $(this).data('product'),
                    'sku' : $(this).data('sku'),
                    'size' : $(this).data('size'),
                    'dc_number' : $(this).data('dcnumner'),
                    'dc_date' : $(this).data('dcdate'),
                    'img_url' : $(this).data('imgurl'),
                    'invoice_number' : $(this).data('invoice'),
                    'action_history' : {
                        'action' : val,
                        'action_time' : date
                    }
                } 
                if(val == 'add-remarks'){
                    let thisObj = $(this);
                    var options = {
                        type: 'popup',
                        responsive: true,
                        innerScroll: true,
                        title: 'Remarks',
                        buttons: [{
                            text: $.mage.__('Submit'),
                            class: 'save-comment',
                            click: function () { 
                                let text = $('.remarks-txt-'+itemId).val();        
                                postData['remarks'] = text;
                                postData.action_history.remarks = text;
                                self.saveAction(postData, thisObj)
                                this.closeModal();
                            }
                        }]
                    };
                    $('.reason-txt-'+itemId).removeClass('display-none');
                    var popup = modal(options, $('.reason-txt-'+itemId));
                    $('.reason-txt-'+itemId).modal('openModal');                                   
                }

                postData['item_state_time'] = date

                if(val == 'received-defected'){   
                    confirmation({
                        title: 'Confirmation!',
                        content: 'Are you sure for received defected?',
                        actions: {
                            confirm: function(){       
                                postData['allot'] = 0;
                                postData['urgent'] = 1;
                                postData['urgent_time'] = date;
                                postData['auto_remarks'] = ' Received Defected';
                                postData.action_history.remarks = ' Received Defected';
                                postData['item_state'] = 1;    
                                self.saveAction(postData, $(this), true)
                            }
                        }
                    })                
                }

                if(val == 'wrong-product'){
                    postData['item_state'] = 2;    
                    postData['allot'] = 0;
                    postData['urgent'] = 1;
                    postData['urgent_time'] = date;
                    var options = {
                        type: 'popup',
                        responsive: true,
                        innerScroll: true,
                        title: 'Wrong Product Details',
                        buttons: [{
                            text: $.mage.__('Submit'),
                            class: 'save-wrong-product display-none',
                            click: function () { 
                                // validate details
                                let sku = self.validateDetails($('#wrong-product-sku-'+itemId));
                                let remarks = self.validateDetails($('.wrong-product-remarks-txt-'+itemId));
                                postData['remarks'] = remarks;
                                postData['auto_remarks'] = ' Wrong Product Received';
                                postData['sku'] = sku;
                                postData.action_history.remarks = postData['remarks'] + postData['auto_remarks'];
                                postData['allotable'] = 0;
                                if(sku.toLowerCase() == 'sku'){
                                    self.saveAction(postData, $(this), true)
                                    this.closeModal();
                                } else {
                                    let size = self.validateDetails($('#wrong-product-size-'+itemId));                                    
                                    if(size && sku && remarks){   
                                        postData['size'] = size;
                                        let isChecked = $("#allotable-" + itemId).is(":checked");
                                        let allotable = 0;
                                        if(isChecked){
                                            allotable = 1;
                                        }
                                        postData['allotable'] = allotable;
                                        self.saveAction(postData, $(this), true)
                                        this.closeModal();
                                    } else {
                                        return;
                                    }  
                                }
                                                            
                            }
                        }]
                    };
                    $('.wrong-product-'+itemId).removeClass('display-none');
                    var popup = modal(options, $('.wrong-product-'+itemId));
                    $('.wrong-product-'+itemId).modal('openModal');
                }

                if(val == 'rac'){
                    confirmation({
                        title: 'Confirmation!',
                        content: 'Are you sure for RAC?',
                        actions: {
                            confirm: function(){       
                                postData['item_state'] = 3;    
                                postData['auto_remarks'] = ' RAC';
                                postData.action_history.remarks = ' RAC'
                                self.saveAction(postData, $(this), true)
                            }
                        }
                    })                    
                }

                if(val == 'item-not-rec'){
                    confirmation({
                        title: 'Confirmation!',
                        content: 'Are you sure for Item not Received?',
                        actions: {
                            confirm: function(){       
                                postData['item_state'] = 4; 
                                postData['auto_remarks'] = ' Item not received';
                                postData.action_history.remarks = ' Item not received'
                                self.saveAction(postData, $(this), true)
                            }
                        }
                    })                    
                }

                if(val == 'duplicate-item-rec'){
                    confirmation({
                        title: 'Confirmation!',
                        content: 'Are you sure for Item not Duplicate item?',
                        actions: {
                            confirm: function(){       
                                postData['item_state'] = 5; 
                                postData['auto_remarks'] = ' Duplicate item received';   
                                postData.action_history.remarks = ' Duplicate item received'
                                self.saveAction(postData, $(this), true)
                            }
                        }
                    })                    
                }

                if(val == 'ca-after-shipment'){
                    postData['item_state'] = 6; 
                    postData['allot'] = 0;
                    postData['auto_remarks'] = ' Cancel Allotment After Shipment.';   
                    var options = {
                        type: 'popup',
                        responsive: true,
                        innerScroll: true,
                        title: 'Wrong Product Details',
                        buttons: [{
                            text: $.mage.__('Submit'),
                            class: 'save-wrong-product display-none',
                            click: function () { 
                                // validate details
                                let sku = self.validateDetails($('#wrong-product-sku-'+itemId));
                                let remarks = self.validateDetails($('.wrong-product-remarks-txt-'+itemId));
                                postData['remarks'] = remarks;
                                postData.action_history.remarks = postData['remarks'] + postData['auto_remarks']
                                postData['sku'] = sku;
                                postData['allotable'] = 1;
                                if(sku.toLowerCase() == 'sku'){
                                    self.saveAction(postData, $(this), true)
                                    this.closeModal();
                                } else {
                                    let size = self.validateDetails($('#wrong-product-size-'+itemId));                                    
                                    if(size && sku && remarks){   
                                        postData['size'] = size;
                                        let isChecked = $("#allotable-" + itemId).is(":checked");
                                        let allotable = 0;
                                        if(isChecked){
                                            allotable = 1;
                                        }
                                        postData['allotable'] = allotable;
                                        self.saveAction(postData, $(this), true)
                                        this.closeModal();
                                    } else {
                                        return;
                                    }  
                                }
                                                            
                            }
                        }]
                    };
                    $('.wrong-product-'+itemId).removeClass('display-none');
                    var popup = modal(options, $('.wrong-product-'+itemId));
                    $('.wrong-product-'+itemId).modal('openModal');                 
                }

                if(val == 'allot-to-another'){
                    confirmation({
                        title: 'Confirmation!',
                        content: 'Are you sure for Allot to Another?',
                        actions: {
                            confirm: function(){       
                                postData['item_state'] = 7; 
                                postData['allot'] = 0;
                                postData['auto_remarks'] = ' Allot to Another.';
                                postData.action_history.remarks = ' Allot to Another.'
                                self.saveAction(postData, $(this), true)
                            }
                        }
                    })                    
                }

                if(val == 'cant-fulfill'){
                    confirmation({
                        title: 'Confirmation!',
                        content: 'Are you sure for Can not fulfill?',
                        actions: {
                            confirm: function(){       
                                postData['item_state'] = 8; 
                                postData['auto_remarks'] = ' Can not fulfill.';  
                                postData.action_history.remarks = ' Can not fulfill.' 
                                self.saveAction(postData, $(this), true)
                            }
                        }
                    })                    
                }
            })

            $('.verify-sku').click(async function(){
                let itemId = $(this).data('itemid');
                let sku = $('#wrong-product-sku-'+itemId).val();
                if(sku){
                    if(sku.toLowerCase() == 'sku'){
                        $('.save-wrong-product').removeClass('display-none');
                        $('.size-remark-div-'+itemId).removeClass('display-none');
                        return true;
                    }else {
                        let size = await self.validateSku(sku);
                        if(size){
                            let select = $('#wrong-product-size-'+itemId);
                            $.each(size, function(k,v){
                                let value = v;
                                if(v == 'Select Size'){
                                    value = ''
                                }
                                select.append($("<option></option>").val(value).html(v));  
                            })
                            $('.size-remark-div-'+itemId).removeClass('display-none');
                            $('.save-wrong-product').removeClass('display-none');
                        } else {
                            $('#wrong-product-sku-'+itemId).addClass("shouldFill").css("border", "1px solid #FF0B17");
                            return "";
                        }
                    }                    
                }                
            })

            $(document).on('click', '.allot-btn, .unallot-btn, .urgent-btn, .non-urgent-btn, .view-order', function () {
                let element = $(this);
                let itemId = element.data('itemid');
                let orderId = element.data('orderid');
                let country = element.data('country');
                let date = self.options.currenct_date;
                let postData = {
                    'order_id': orderId,
                    'item_id': itemId,
                    'action_history': {
                        
                    }
                };
    
                // Determine the action
                if (element.hasClass('allot-btn')) {
                    if(country && country != 'India'){
                        postData.mark_hold = 1;
                    }                    
                    postData.allot = 1;
                    postData.allot_time = date;
                    postData.action_history.action = 'allot';
                    postData.action_history.remarks = '';
                    element.closest('tr').find('.urgent-btn').prop('disabled', true);
                   
                } else if (element.hasClass('unallot-btn')) {
                    if(country && country != 'India'){
                        postData.mark_hold = 0;
                    }            
                    postData.allot = 0;
                    postData.allot_time = date;
                    postData.action_history.action = 'unallot';
                    postData.action_history.remarks = '';
                    // stock sheet popup
                    var options = {
                        type: 'popup',
                        responsive: true,
                        innerScroll: true,
                        title: 'Confirmation!',
                        buttons: [{
                            text: $.mage.__('Submit'),
                            class: 'save-comment',
                            click: function () { 
                                let selectedRadio = $(`input[name="stock-sheet-confirm-${itemId}"]:checked`);
                                let selectedValue = selectedRadio.val();

                                if (!selectedValue) {
                                    alert('Please select Yes or No before submitting.');
                                    return;
                                }
                                
                                postData.add_stock_sheet = selectedValue;
                                postData.vendor_id = element.data('vendorid');
                                postData.product_name =  element.data('product');
                                postData.sku = element.data('sku')
                                postData.size = element.data('size')
                                postData.dc_number = element.data('dcnumner')
                                postData.dc_date = element.data('dcdate')
                                postData.invoice_number = element.data('invoice')

                                self.saveAction(postData, element); 
                                element.closest('tr').find('.urgent-btn').prop('disabled', false);
                                this.closeModal();
                            }
                        }]
                    };
                    $('.unallot-stock-sheet-'+itemId).removeClass('display-none');
                    var popup = modal(options, $('.unallot-stock-sheet-'+itemId));
                    $('.unallot-stock-sheet-'+itemId).modal('openModal'); 

                } else if (element.hasClass('urgent-btn')) {
                    postData.remarks = ' Urgent';
                    postData.urgent = 1;
                    postData.urgent_time = date;
                    postData.action_history.action = 'urgent';
                    postData.action_history.remarks = '';
                    
                } else if (element.hasClass('non-urgent-btn')) {
                    postData.urgent = 0;
                    postData.urgent_time = date;
                    postData.action_history.action = 'nonurgent';
                    postData.action_history.remarks = '';
                } else if (element.hasClass('view-order')) {
                    let orderUrl = element.data('url');
                    postData.order_view = 1;
                    postData.order_url = orderUrl;
                    postData.action_history.action = 'order_view';
                    postData.action_history.remarks = '';
                }
                postData.action_history.action_time = date;
                
                if(postData.action_history.action != 'unallot'){
                    self.saveAction(postData, element);
                }
                
            });

             // =========================
            const fixedScroll = document.querySelector('.table-wrapper');
            const bodyScrollbar = document.getElementById('body-scrollbar');
            const scrollbarContent = document.getElementById('scrollbar-content');
     
            if (!fixedScroll || !bodyScrollbar || !scrollbarContent) {
                console.log('One or more elements not found.');
                return;
            }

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
            $('#clearAllBtn').on('click', function (e) {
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
            if ($('#vendor-cart-filter').length) {
                $('#vendor-cart-filter').submit();
            } else if ($('#vendor-order-filter').length) {
                $('#vendor-order-filter').first().submit();
            }
        },

        validateDetails: function(element)
        {
           if(element.val()){                
                element.removeClass("shouldFill").css("border", "1px solid grey");
                return element.val();    
           } else {
                element.addClass("shouldFill").css("border", "1px solid #FF0B17");
                return "";
           }
        },

        submitFinalChallan: function()
        {
            let self = this;
            
            let invoiceNumber = $('#invoice_number').val();           
            let dcNumber = self.options.dc_number;            
            let validTaxableAmt = self.validateAmt('.taxable_amt', self.options.total_taxable_amt);
            let validGstAmt = self.validateAmt('.tax_amt', self.options.total_gst_amt);
            let validInvoiceAmt = self.validateAmt('.total_amt', self.options.total_invoice_amt);
            
            let fileInput = $('#invoice_image')[0];
            let file = fileInput.files[0];
            if (file) {
                let fileType = file.type;
                if (fileType == "image/jpeg" || fileType == "image/png" ||  fileType === "application/pdf") {
                    if (file && file.size > 3 * 1024 * 1024) {
                        $('#invoice_image').addClass("shouldFill").css("border", "1px solid #FF0B17");
                        alert({
                            title: 'Error!',
                            content: 'File size must be less than 3MB'
                        });
                        return false;
                    } else {
                        $('#invoice_image').removeClass("shouldFill").css("border", "1px solid grey");
                    }                    
                } else {
                    $('#invoice_image').addClass("shouldFill").css("border", "1px solid #FF0B17");
                }
            }

            if(validTaxableAmt && validGstAmt && validInvoiceAmt){
                let vendorId = self.options.vendor_id;

                let postParam = new FormData();
                postParam.append('vendor_id', vendorId);
                postParam.append('total_taxable_amt', self.options.total_taxable_amt);
                postParam.append('total_gst_amt', self.options.total_gst_amt);
                postParam.append('total_invoice_amt', self.options.total_invoice_amt);
                postParam.append('invoice_number', invoiceNumber);
                postParam.append('dc_number', dcNumber);
                postParam.append('item_count', self.options.cart_item_count);
                postParam.append('invoice_img', file);
                postParam.append('re_id', self.options.rough_estimate_id);
                postParam.append('user_id', self.options.user_id)

                $.ajax({
                    url: self.options.save_delivery_challan,
                    type: "POST",
                    data: postParam,
                    dataType: 'json',
                    contentType: false,
                    processData: false,
                    success: function (result) {
                        if (result.error) {
                            alert({
                                title: 'Error!',
                                content: result.msg
                            });
                        }
                        if(result.success){
                            let parentId = result.parent_id;
                            let finalSubmit = self.options.print_delivery_challan;
                            let finalUrl = finalSubmit + 'dc_id/' + parentId;
                            alert({
                                title: 'Success!',
                                content: result.msg,
                                buttons: [{
                                text: $.mage.__('OK'),
                                class: 'action-primary',
                                click: function () {
                                    this.closeModal(); // Close modal manually
                                    window.open(finalUrl, '_blank');
                                    location.reload();
                                    }
                                }]
                            });
                            
                        }
                    }
                });
            } else {
                return false;
            }           
        },
   
        validateAmt: function (selector, calculatedAmt) {
            let $field = $(selector);
            if ($field.val()) {
                let amt = parseFloat($field.val());
                if (amt == parseFloat(calculatedAmt)) {
                    $field.removeClass("shouldFill").css("border", "1px solid grey");
                    return $field.val();
                } else {
                    $field.addClass("shouldFill").css("border", "1px solid #FF0B17");
                    return "";
                }
            } else {
                $field.addClass("shouldFill").css("border", "1px solid #FF0B17");
                return "";
            }
        },

        downloadOrder: function (fromDate, toDate)
        {
            let self = this;
            let vendorId = self.options.vendorId;
            $.ajax({
                url: self.options.download_order,
                type: "POST",
                data: {from_date: fromDate, to_date: toDate, vendor_id: vendorId},
                dataType: 'json',
                showLoader: true,
                success: function (result) {
                    if (result.error) {
                        alert({
                            title: 'Error!',
                            content: result.msg
                        });
                    }
                    if(result.success){
                        let orderData = result.data;
                        self.downloadCSV(orderData);
                    }
                }
            });
        },

        downloadCSV: function(data, filename = 'order-data.csv') 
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

        // ==========================admin action ==========================

        saveAction: function(postData, element, reload = false) {
            let self = this;
            let ajaxUrl = self.options.save_action;
        
            $.ajax({
                url: ajaxUrl,
                type: "POST",
                data: postData,
                dataType: 'json',
                showLoader: true,
                success: function (result) {
                    if (result.error) {
                        alert({
                            title: 'Error!',
                            content: result.msg
                        });
                    }
                    if (result.success) {
                        let action = postData.action_history.action;
        
                        if (action === 'order_view') {
                            let orderUrl = postData.order_url;
                            window.open(orderUrl, '_blank');
                            let itemId = postData.item_id;
                            let html = `
                                <button class="allot-btn" type="button" data-itemid="${itemId}" data-orderid="${postData.order_id}">
                                    <span class="spn-txt">Allot</span>
                                </button>`;
                            $('#order-action-' + itemId).html(html);
                        }
        
                        if (action === 'allot') {
                            element.removeClass('allot-btn').addClass('unallot-btn');
                            element.find('span').text('Unallot');
                            $('.allot-time-'+postData.item_id).text(postData.allot_time)

                            self.printStricker(result.item_data)
                        }
                        if (action === 'unallot') {
                            element.removeClass('unallot-btn').addClass('allot-btn');
                            element.find('span').text('Allot');
                            $('.allot-time-'+postData.item_id).text(postData.allot_time)
                        }
                        if (action === 'urgent') {
                            element.removeClass('urgent-btn').addClass('non-urgent-btn');
                            element.find('span').text('NonUrgent');
                            $('.urgent-time-'+postData.item_id).text(postData.urgent_time)
                        }
                        if (action === 'nonurgent') {
                            element.removeClass('non-urgent-btn').addClass('urgent-btn');
                            element.find('span').text('Urgent');
                            $('.urgent-time-'+postData.item_id).text(postData.urgent_time)
                        }
                        if(reload){
                            location.reload();
                        }
                    }
                }
            });
        },
        
        validateSku: function(sku) {
            let self = this;
            let ajaxUrl = self.options.validate_sku;
        
            return $.ajax({
                url: ajaxUrl,
                type: "POST",
                data: { sku: sku },
                dataType: 'json',
                showLoader: true
            }).then(function(result) {
                if(result.success){
                    return result.size;
                } else {
                    return false;
                }
            }).catch(function() {
                return false;
            });
        },

        //Do printing...
        printStricker : async function(item) {
            var labelConfig = qz.configs.create("TE244", { forceRaw: true });
            const labelData = `
                SIZE 101.6 mm, 50.8 mm
                GAP 3 mm, 0 mm
                SPEED 3
                DENSITY 10
                SET RIBBON ON
                DIRECTION 0,0
                REFERENCE 0,0
                OFFSET 0 mm
                SET PEEL OFF
                SET CUTTER OFF
                SET PARTIAL_CUTTER OFF
                SET TEAR ON
                CLS
                CODEPAGE 1252
                TEXT 641,361,"0",180,17,12,"${item.increment_id || ''}"
                TEXT 641,320,"0",180,11,11,"${item.order_date || ''}"
                TEXT 565,49,"0",180,12,10,"${item.last_name || ''}"
                TEXT 770,268,"0",180,6,9,"${item.product_name || ''}"
                TEXT 553,193,"0",180,11,11,"${item.date_time || ''}"
                TEXT 550,235,"0",180,11,11,"Pcs : "
                TEXT 465,237,"0",180,10,11,"${item.qty_ordered || ''}"
                TEXT 770,232,"ROMAN.TTF",180,1,9,"${item.vendorId || ''}"
                TEXT 770,199,"0",180,9,11,"Size : "
                TEXT 699,199,"0",180,11,11,"${item.size || ''}"
                TEXT 770,151,"0",180,11,11,"${item.sku || ''}"
                BARCODE 771,112,"128",52,0,180,3,7,"${item.item_id || ''}"
                TEXT 770,49,"0",180,17,12,"${item.item_id || ''}"
                TEXT 373,369,"ROMAN.TTF",180,1,12,"${item.printDate || ''}"
                TEXT 373,322,"0",180,11,11,"Pcs : "
                TEXT 287,319,"0",180,15,10,"${item.qty_ordered || ''}"
                TEXT 373,277,"0",180,9,11,"Size : "
                TEXT 373,240,"0",180,9,11,"${item.order_date || ''}"
                TEXT 303,275,"ROMAN.TTF",180,1,11,"${item.size || ''}"
                TEXT 373,200,"0",180,11,11,"${item.sku || ''}"
                BARCODE 378,112,"128",52,0,180,3,7,"${item.item_id || ''}"
                TEXT 369,49,"0",180,17,12,"${item.item_id || ''}"
                TEXT 373,160,"0",180,17,12,"${item.increment_id || ''}"
                QRCODE 179,380,L,4,A,180,M2,S7,"${item.produt_preview_url || ''}"
                QRCODE 771,379,L,4,A,180,M2,S7,"${item.increment_id || ''}"
                PRINT 1
            `;

            await qz.print(labelConfig, [{
                type: 'raw',
                format: 'command',
                data: labelData
            }]);
        },

        initializeQZTray: async function() {
            let self = this;
            try {
                if (typeof qz === 'undefined') {
                    console.error('QZ Tray is not loaded');
                    return;
                }
        
                // const certificateUrl = self.options.cert_file_path;
                // const certificateUrl = require.toUrl('Loom_VMS/qztray/digital-certificate.txt');
                const certificateUrl = urlBuilder.build('vms/qztray/certificate');
                const signEndpoint = urlBuilder.build('vms/qztray/signmessage');
        
                // Certificate
                qz.security.setCertificatePromise((resolve, reject) => {
                    fetch(certificateUrl, { cache: 'no-store' })
                        .then(res => res.ok ? res.text() : Promise.reject("Cert not found"))
                        .then(resolve)
                        .catch(reject);
                });
        
                // Signature
                qz.security.setSignatureAlgorithm("SHA512");
        
                qz.security.setSignaturePromise(function(toSign) {
                    return function(resolve, reject) {
                        fetch(signEndpoint + '?request=' + encodeURIComponent(toSign), {
                            cache: 'no-store'
                        })
                        .then(res => res.text())
                        .then(resolve)
                        .catch(reject);
                    };
                });
        
                // Connect
                if (!qz.websocket.isActive()) {
                    await qz.websocket.connect({
                        retries: 3,
                        delay: 1
                    });
                }
        
                console.log('Connected to QZ Tray');
        
                // Printers
                const printers = await qz.printers.find();
                console.log("Available printers:", printers);
        
            } catch (error) {
                console.error('Failed to connect to QZ Tray:', error);
                modalpopupmsg('Failed to connect to QZ Tray. Ensure QZ Tray is running.');
            }
        }
    });
    return $.mage.sellerOrderHistory;
});
