define([
    'jquery',
    'Magento_Ui/js/modal/alert',
    'mage/template',
    'jquery/ui',
    // 'mage/calendar'
], function ($, alert, template) {
    'use strict';

    $.widget('vendor.validate_data', {

        _create: function () {
            let self = this;

            var gstValue = $('select[name="store_general_details[gst_status]"]').val();
            if(gstValue){
                self.gstNumberFiled(gstValue);
            }

            var vendorName = $('input[name="store_general_details[vendor_name]"]');
            if(vendorName.val()){
                vendorName.attr('disabled', true);
                let chkHtml = '<input type="checkbox" data-form-part="vendor_form" title="Update name in Magento" id="update_vendor_name" name="update_vendor_name"/><span> Click here to update Vendor Name </span>';
                vendorName.after(chkHtml);
            }

            $('#update_vendor_name').change(function () {
                if($(this).is(':checked')){
                    vendorName.removeAttr('disabled');
                } else {
                    vendorName.attr('disabled', true);
                }
            })

            var gstValue = $('select[name="store_general_details[gst_status]"]').val();
            if(gstValue){
                self.gstNumberFiled(gstValue);
            }
            
            // manage gst number for gst status
            $('body').on('change', '[name="store_general_details[gst_status]"]', function () {
                let selectedVal = $(this).val();
                self.gstNumberFiled(selectedVal)
            });

            function debounce(func, wait) {            
                let timeout;
                return function(...args) {
                    const context = this;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), wait);
                };           
            }

            // validate vendor name
            $('body').on('keyup change', '[name="store_general_details[vendor_name]"]', debounce(function (event) {
               let name = $(this).val().trim(); // Get updated value
               self.removeError($(this));
               if(name){
                    let url = window.storeData.validate_vendor;            
                    $.ajax({
                        url: url, 
                        type: "POST",
                        data: {vendor_name: name},
                        dataType: 'json',
                        showLoader: true,
                        success: function(result){
                            if(result.error){
                                self.addError('[name="store_general_details[vendor_name]"]', result.msg)
                            }
                        }
                    })
               }
            }, 1000));
            
             // Account Holder Name Validation (Only Alphabets and Spaces)
             $('body').on('input', '[name="account_details_field[account_name]"]', function () {
                let nameRegex = /^[A-Za-z\s]+$/;
                let value = $(this).val();
                self.removeError($(this));
                if (!nameRegex.test(value)) {
                    self.addError('[name="account_details_field[account_name]"]', 'Invalid Acc Name.')
                }
            });

            // Account Number Validation (Only Numbers, 9 to 18 Digits)
            $('body').on('input', '[name="account_details_field[account_number]"]', function () {
                let accRegex = /^[0-9]{9,18}$/;
                let value = $(this).val();
                self.removeError($(this));
                if (!accRegex.test(value)) {
                    self.addError('[name="account_details_field[account_number]"]', 'Invalid Acc Number.')
                } 
            });

            // IFSC Code Validation (Standard Format: 4 Letters + 7 Digits)
            $('body').on('input', '[name="account_details_field[ifsc]"]', function () {
                let value = $(this).val().toUpperCase(); // Convert input to uppercase
                $(this).val(value); // Keep the value uppercase
                self.removeError($(this));
                if (!/^[A-Za-z0-9]{11}$/.test(value)) {
                    self.addError('[name="account_details_field[ifsc]"]', 'IFSC Code must be 11 characters long and alphanumeric.')
                } 
            });

            let phoneIndex = 1;
            $('body').on('click', '#add-phone', function() {
                let phoneContainer = $('#phone-container');
                let newField = $('.new-phone-number').first().clone();
            
                newField.removeClass('display-none');
                newField.find('input[type="text"]').val('');
                newField.find('input[type="checkbox"]').prop('checked', false);
            
                // Update name and id with index
                newField.find('input[type="text"]')
                    .attr('name', `phones[${phoneIndex}][number]`)
                    .attr('id', `phone_number_${phoneIndex}`);
            
                newField.find('label[for]').attr('for', `phone_number_${phoneIndex}`);
            
                newField.find('input[type="checkbox"]')
                    .attr('name', `phones[${phoneIndex}][permission]`);
            
                // Handle remove button
                newField.find('#remove-phone').on('click', function(){
                    newField.remove();
                });
            
                // Append after the last .phone-group (or your main container)
                phoneContainer.after(newField);
            
                phoneIndex++;
            });

           $('body').on('keyup change blur', '.phone-number', debounce(function () {
                let value = $(this).val().trim();
                $(this).next('.error').remove();
                if (!/^\d+$/.test(value)) {
                    $(this).after('<label class="error" style="color:red;">Phone number must contain only numbers.</label>');
                    return;
                }
                if (value.length !== 10) {
                    $(this).after('<label class="error" style="color:red;">Phone number must be exactly 10 digits.</label>');
                    return;
                }
            }, 300));

            $('body').on('input', '[name="store_general_details[phone_number]"]', function () {
                let value = $(this).val().trim();
                self.removeError($(this));
                if (!/^\d+$/.test(value)) {
                    self.addError('[name="store_general_details[phone_number]"]', 'Phone number must contain only numbers.')
                    return;
                }
                if (value.length !== 10) {
                    self.addError('[name="store_general_details[phone_number]"]', 'Phone number must be exactly 10 digits.')
                    return;
                }
            });

            // validate bank details

            $('body').on('click', '.validate-bank-details', function(){
                let accName = $('[name="account_details_field[account_name]"]').val();
                let accNumber = $('[name="account_details_field[account_number]"]').val();
                let ifsc = $('[name="account_details_field[ifsc]"]').val();
                let phoneNumber = $('[name="store_general_details[phone_number]"]').val();
                let email = $('[name="store_general_details[email]"]').val();
                
                if(accName && accNumber && ifsc){
                    let url = window.storeData.valiadte_bank_details;  
                    let urlParams = new URLSearchParams(window.location.search);
                    let vendorId = urlParams.get('id');       
                    let postData = {
                        'account_name': accName,
                        'account_number': accNumber,
                        'ifsc' : ifsc,
                        'phone_number': phoneNumber,
                        'email': email,
                        'id': window.storeData.vendor_id
                    }   
                    $.ajax({
                        url: url, 
                        type: "POST",
                        data: {data: postData},
                        dataType: 'json',
                        showLoader: true,
                        success: function(result){
                            if(result.success){
                                alert({
                                    title: 'Success!!',
                                    content: result.msg,
                                    actions: {
                                        always: function(){
                                            location.reload();
                                        }
                                    }
                                });
                            }
                            if(result.error){
                                alert({
                                    title: 'Error!!',
                                    content: result.msg,
                                });
                            }
                        }
                    })
                } else {

                }
            })
        },

        gstNumberFiled: function(selectedVal)
        {
            let gstNumberDiv = $('body').find('.gst-number');
            gstNumberDiv.removeClass('display-none');
            gstNumberDiv.addClass('_required');
            if(selectedVal == 'unregistered'){
                gstNumberDiv.addClass('display-none');
                gstNumberDiv.removeClass('_required');
            }
        },

        addError: function(element, msg)
        {
            $('body').find(element).after(
                $('<label></label>').addClass('error')
                .text(msg)                                  
            );
            $('#save').attr('disabled', true);
        },

        removeError: function(element)
        {
            element.next('.error').remove();
            // $('.error').text('');
            $('#save').removeAttr('disabled');
        }
    });

    return $.vendor.validate_data;
});
