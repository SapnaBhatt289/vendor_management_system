define([
    'jquery',
    'Magento_Ui/js/modal/alert',
    'mage/template',
    'jquery/ui'
], function ($, alert, template) {
    'use strict';

    $.widget('vendor.vendor_login', {

        _create: function () {

            let self = this;
            let error = false;
            
            function debounce(func, wait) {            
                let timeout;
                return function(...args) {
                    const context = this;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), wait);
                };           
            }

            // validate vendor phone number
            $('body').off('keyup change', '#phone-number').on('keyup change', '#phone-number', debounce(function (event) {
                let value = $(this).val().trim();
                self.removeError($(this));
                let wKclass = $('#phone-number')
                let validate = self.validatePhoneNumber(value, wKclass);
                if(validate){
                    // check number registered
                    let url = self.options.validate_number;
                    let postData = {'url': url, 'phone_number': value,'action': 'validateNumber'};
                    self.callAjax(postData);
                }
            }, 500));

            // send otp to vendor
            $('.get-otp').on('click', function (e) {
                e.preventDefault();
                let isError = error;
                error = false;
                let selectVedorDiv = $('.select-vendor').hasClass('display-none');
                let vendorId = 0;
                if(!selectVedorDiv){
                    vendorId = $('#vendor-name').val();
                    if(vendorId == ''){
                        $('#vendor-name').after( $('<label></label>').addClass('error').text('Please select vendor.'));
                        return false;
                    }
                }
                if(!isError){
                    let phonenumber = $('#phone-number').val();
                    $('.error').text('');
                    if(phonenumber){                     
                        let sendOtpUrl = self.options.send_otp
                        let postData = {'url': sendOtpUrl, 'phone_number': phonenumber,'action': 'sendOtp', 'vendor_id': vendorId};
                        self.callAjax(postData);                       
                    }
                }             
            });

            $('.sign-in').on('click', function(e){
                e.preventDefault();
                let otp = $('#opt-txt').val();
                if(otp){
                    let validateOtp = self.options.validate_otp;
                    let vendor_id = $('#vendor-name').val();
                    let phonenumber = $('#phone-number').val();
                    let postData = {'url': validateOtp, 'otp': otp, 'vendor_id': vendor_id, 'phone_number':phonenumber, 'action': 'validateOtp'};
                    self.callAjax(postData);
                }
            })


            // ======================= Admin validation =======================================

             // validate admin number
             $('body').off('keyup change', '#admin-phone-number').on('keyup change', '#admin-phone-number', debounce(function (event) {
                let value = $(this).val().trim();
                self.removeError($(this));
                let wKclass = $('#admin-phone-number')
                self.validatePhoneNumber(value, wKclass);
            }, 500));


            // send otp and valiate number
            $('.get-admin-otp').on('click', function (e) {
                e.preventDefault();
                let isError = error;
                error = false;
                if(!isError){
                    let phonenumber = $('#admin-phone-number').val();
                    $('.error').text('');
                    if(phonenumber){                     
                        let sendOtpUrl = self.options.get_otp
                        let postData = {'url': sendOtpUrl, 'phone_number': phonenumber,'action': 'sendAdminOtp'};
                        self.callAjax(postData);                       
                    }
                }             
            });
            // validate admin otp
            $('.admin-sign-in').on('click', function(e){
                e.preventDefault();
                let otp = $('#admin-opt-txt').val();
                if(otp){
                    let validateOtp = self.options.validate_admin_otp;
                    let phonenumber = $('#admin-phone-number').val();
                    let postData = {'url': validateOtp, 'otp': otp, 'phone_number':phonenumber, 'action': 'validateAdminOtp'};
                    self.callAjax(postData);
                }
            })
        },

        validatePhoneNumber: function(number, element)
        {
            let self = this;
            self.error = false;
            if (!/^\d+$/.test(number)) {
                self.addError(element, 'Phone number must contain only numbers.')
                self.error = true;
                return false;
            }
            if (number.length !== 10) {
                self.addError(element, 'Phone number must be exactly 10 digits.')
                self.error = true;
                return false;
            }
            return true;
        },

        callAjax: function(postData)
        {
            let self = this;
            self.error = false;
            $('.error').text('');
            $.ajax({
                url: postData['url'], 
                type: "POST",
                data: {data: postData},
                dataType: 'json',
                showLoader: true,
                success: function(result){
                    let action = postData['action'];

                    // validate vendor login details
                    if(action == 'sendOtp'){
                        if(result.success){
                            $('.opt-div').removeClass('display-none');
                            $('.sign-in').removeClass('display-none');
                            $('.get-otp').addClass('display-none');
                        }
                        if(result.error){

                        }
                    } 
                    if(action == 'validateNumber') {
                        // if phone number assigned to more than one vendor
                        if(result.length > 0){
                            let vendorSelect = $('#vendor-name');
                            vendorSelect.empty();
                            vendorSelect.append('<option value="">-- Select Vendor --</option>');
                            result.forEach(function (vendor) {
                                vendorSelect.append(
                                    $('<option></option>')
                                        .val(vendor.vendor_id)
                                        .text(vendor.vendor_name)
                                );
                            });
                            $('.select-vendor').removeClass('display-none');
                        }

                        // if number is not registered
                        if(result.error){
                            self.error = true;
                            $('#phone-number').after( $('<label></label>').addClass('error').text(result.msg));
                            return false;
                        }
                    }  
                    if(action == 'validateOtp'){
                        if(result.error){
                            self.error = true;
                            $('#opt-txt').after( $('<label></label>').addClass('error').text(result.msg));
                            return false;
                        } else {
                            // login to the dashboard
                            let dashboardUrl = self.options.dashboad_url;
                            window.location.href = dashboardUrl;
                        }
                    }    
                    
                    // validate admin login details
                    if(action == 'sendAdminOtp'){
                        if(result.error){
                            self.error = true;
                            $('#admin-phone-number').after( $('<label></label>').addClass('error').text(result.msg));
                            return false;
                        }
                        if(result.success){
                            $('.admin-opt-div').removeClass('display-none');
                            $('.admin-sign-in').removeClass('display-none');
                            $('.get-admin-otp').addClass('display-none');
                        }
                    }

                    if(action == 'validateAdminOtp'){
                        if(result.error){
                            self.error = true;
                            $('#admin-opt-txt').after( $('<label></label>').addClass('error').text(result.msg));
                            return false;
                        } else {
                            // login to the admin dashboard
                            let dashboardUrl = self.options.admin_dashboad_url;
                            window.location.href = dashboardUrl;
                        }
                    }
                }
            })
        },

        addError: function(element, msg)
        {
            $('body').find(element).after(
                $('<label></label>').addClass('error')
                .text(msg)                                  
            );
        },

        removeError: function(element)
        {
            element.next('.error').remove();
        }

    });

    return $.vendor.vendor_login;
});
