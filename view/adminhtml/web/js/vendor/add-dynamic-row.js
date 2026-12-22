define([
    'jquery',
    'mage/template',
    'uiRegistry',
    'jquery/ui',
    'prototype',
    'form',
    'validation',
    'mage/translate',
    'mage/calendar'
], function (jQuery, mageTemplate, rg) {
    'use strict';

    return function (config) {
        var optionPanel = jQuery('#manage-options-panel'),
            editForm = jQuery('#edit_form'),

        attributeOption = {
            table: $('attribute-options-table'),
            itemCount: 1,
            totalItems: 0,
            rendered: 0,
            template: mageTemplate('#row-template'),
            updateTemplate: mageTemplate('#row-updated-template'),
            newOptionClass: 'new-option',
            isReadOnly: config.isReadOnly,

            // add new row
            add: function (data, render) {
                var isNewOption = false,
                    element;
                if(jQuery('.error-msg').length){
                    jQuery('.error-msg').text("");
                }
                let maxPrice = '';
                let minPrice = '';
                let points = '';
                let error = false;
                let insertMaxPrice = false;
                let optionContainer = optionPanel.find('table tbody'), optionsValues;
                optionsValues =  optionContainer.find('tr');
                jQuery.each(optionsValues, function(k,v){
                    minPrice = attributeOption.validate(v, "min-price");
                    maxPrice = attributeOption.validate(v, "max-price");
                    points = attributeOption.validate(v, "rewards-point");
                    if(minPrice == '' || maxPrice == '' || points == ''){
                        error = true;
                    }
                    if(points != '' && parseInt(points) < 35){
                        attributeOption.validatePrice(v, 'rewards-point')
                        error = true;
                    }
                    let validDate = attributeOption.validateDates(v, minPrice, maxPrice)
                    if(validDate && !insertMaxPrice){
                        jQuery(v).find(".delete-option").addClass("display-none");          
                    } else {
                        error = true;
                    }
                })
               
                if(minPrice != '' && maxPrice != '' && points != '' && !error){
                    if (typeof data.id == 'undefined') {
                        let nextMinDate = '';
                        let nextMaxDate = '';
                        if (maxPrice) {
                            // Parse the maxPrice date string
                            let maxDate = new Date(maxPrice);
                            if (!isNaN(maxDate)) {
                                // Add one day
                                maxDate.setDate(maxDate.getDate() + 1);
                                // Format date as MM/DD/YYYY
                                const mm = ("0" + (maxDate.getMonth() + 1)).slice(-2);
                                const dd = ("0" + maxDate.getDate()).slice(-2);
                                const yyyy = maxDate.getFullYear();
                                nextMinDate = `${yyyy}-${mm}-${dd}`;

                                 // Clone date and add 5 years to get max_price
                                let maxDateClone = new Date(maxDate);
                                maxDateClone.setFullYear(maxDateClone.getFullYear() + 5);
                                const mm2 = ("0" + (maxDateClone.getMonth() + 1)).slice(-2);
                                const dd2 = ("0" + maxDateClone.getDate()).slice(-2);
                                const yyyy2 = maxDateClone.getFullYear();
                                nextMaxDate = `${yyyy2}-${mm2}-${dd2}`;
                            }
                        }
                        data = {
                            'id': 'option_' + this.itemCount,
                            'row': this.itemCount,
                            'rowClasses': this.newOptionClass,
                            'from_date' : nextMinDate,
                            'to_date' : nextMaxDate,
                            'itemCount': this.itemCount
                        };
                        isNewOption = true;
                    }
                    element = this.template({
                        data: data
                    });
                    this.itemCount++;
                    this.totalItems++;
                    this.elements += element;
                  
                    if (render) {
                        this.render();
                    }
                    initDatePickers();
                }else{
                    return false;
                }
            },

            validateDates: function (element, fromDateStr, toDateStr) {
                // Convert date strings to Date objects (MM/DD/YYYY format)
                let fromDate = new Date(fromDateStr);
                let toDate = new Date(toDateStr);
            
                // Normalize time portion for strict comparison
                fromDate.setHours(0, 0, 0, 0);
                toDate.setHours(0, 0, 0, 0);
            
                // Check if toDate is earlier or equal to fromDate
                if (toDate <= fromDate) {
                    jQuery('.fieldset').after("<span class='error-msg'>From date should be less then To date.</span>");
                    jQuery(element).find(".min-price").css("border", "1px solid #FF0B17");
                    jQuery(element).find(".min-price").addClass("shouldFill");
                    return false;
                }            
                return true;
            },

            validatePrice: function(element, wkclass) {
                jQuery(element).find("." + wkclass).css("border", "1px solid #FF0B17");
                jQuery(element).find("." + wkclass).addClass("shouldFill");                
                jQuery('.fieldset').after("<span class='error-msg'>Commission can not be less then 35.</span>");      
                return "";
            }, 

            validate: function (element, wkclass) {
                if (jQuery(element).find("." + wkclass).val()) {
                    jQuery(element).find("." + wkclass).removeClass("shouldFill");
                    jQuery(element).find("." + wkclass).css("border", "grey 1px solid");
                    return jQuery(element).find("." + wkclass).val();
                } else {
                    jQuery(element).find("." + wkclass).css("border", "1px solid #FF0B17");
                    jQuery(element).find("." + wkclass).addClass("shouldFill");
                    return "";
                }
            },

            updateData: function (data, render) {
                if (!data) return;
            
                // If array, call updateData recursively
                if (Array.isArray(data)) {
                    data.forEach(item => this.updateData(item, false));
                    if (render) {
                        this.render();
                    }
                    return;
                }
            
                // If single object
                if (typeof data !== 'object') return;
            
                if (typeof data.id === 'undefined') {
                    data.id = 'option_' + this.itemCount;
                    data.itemCount = this.itemCount;
                    data.displayNone = 'display-none';
                }
            
                var element = this.updateTemplate({ data: data });
            
                this.itemCount++;
                this.totalItems++;
                this.elements += element;
            
                if (render) {
                    this.render();
                }
            },

            render: function () {
                Element.insert($$('[data-role=options-container]')[0], this.elements);
                this.elements = '';
            },

            renderWithDelay: function (data, from, step, delay) {
                var items = Array.isArray(data)
                    ? data
                    : (data && typeof data === 'object')
                        ? Object.values(data)
                        : [];
            
                var arrayLength = items.length;
                var len;
            
                for (len = from + step; from < len && from < arrayLength; from++) {
                    this.updateData(items[from]);
                }
            
                this.render();
            
                if (from === arrayLength) {
                    this.rendered = 1;
                    jQuery('body').trigger('processStop');
                    return true;
                }
            
                setTimeout(this.renderWithDelay.bind(this, items, from, step, delay), delay);
            },

            updateFromDateOnChangeToDate: function (data, render) {
                if (jQuery('.error-msg').length) {
                    jQuery('.error-msg').remove(); // Clear old errors
                }
            
                let changedRow = parseInt(jQuery(this).attr('row'));
                let changedToDateStr = jQuery(this).val();
                let changedToDate = new Date(changedToDateStr);
            
                if (isNaN(changedToDate)) {
                    jQuery('.fieldset').after("<span class='error-msg'>Invalid date format.</span>");
                    return false;
                }
            
                // Format function
                function formatDate(date) {
                    const mm = ("0" + (date.getMonth() + 1)).slice(-2);
                    const dd = ("0" + date.getDate()).slice(-2);
                    const yyyy = date.getFullYear();
                    return `${yyyy}-${mm}-${dd}`;
                }
            
                // Initialize the starting date for updates (1 day after changed To Date)
                let nextFromDate = new Date(changedToDate);
                nextFromDate.setDate(nextFromDate.getDate() + 1);
            
                // Loop through all rows after changed row
                let nextRowIndex = changedRow + 1;
                let totalRows = jQuery('[id^="option[min][option_"]').length;
            
                for (let i = nextRowIndex; i < totalRows; i++) {
                    let nextMinInput = jQuery(`#option\\[min\\]\\[option_${i}\\]`);
                    let nextMaxInput = jQuery(`#option\\[max\\]\\[option_${i}\\]`);
            
                    if (nextMinInput.length && nextMaxInput.length) {
                        // From Date: current nextFromDate
                        nextMinInput.val(formatDate(nextFromDate));
            
                        // To Date: +5 years
                        let nextToDate = new Date(nextFromDate);
                        nextToDate.setFullYear(nextToDate.getFullYear() + 5);
                        nextMaxInput.val(formatDate(nextToDate));
            
                        // Prepare nextFromDate for next row
                        nextFromDate = new Date(nextToDate);
                        nextFromDate.setDate(nextFromDate.getDate() + 1);
                    }
                }
            
                return true;
            },

            remove: function (event) {
                var element = $(Event.findElement(event, 'tr')),
                    elementFlags; // !!! Button already have table parent in safari

                // Safari workaround
                element.ancestors().each(function (parentItem) {
                    if (parentItem.hasClassName('option-row')) {
                        element = parentItem;
                        throw $break;
                    } else if (parentItem.hasClassName('box')) {
                        throw $break;
                    }
                });

                if (element) {
                    elementFlags = element.getElementsByClassName('delete-flag');

                    if (elementFlags[0]) {
                        elementFlags[0].value = 1;
                    }

                    element.addClassName('no-display');
                    element.addClassName('template');
                    element.hide();
                    this.totalItems--;
                }

                if (element.hasClassName(this.newOptionClass)) {
                    element.remove();
                }
            },
        },

        tableBody = jQuery(),
        activePanelClass = 'selected-type-options';
        attributeOption.renderWithDelay(config.attributesData, 0, 100, 300);

        let optionContainer = optionPanel.find('table tbody'), optionsValues;
        optionsValues =  optionContainer.find('tr').last();
        jQuery(optionsValues).find(".delete-option").removeClass("display-none");

        if ($('add_new_option_button')) {
            Event.observe('add_new_option_button', 'click', attributeOption.add.bind(attributeOption, {}, true));
        }

        $('manage-options-panel').on('click', '.delete-option', function (event) {
            attributeOption.remove(event);
        });
        
        jQuery(document).on('change', '.max-price', function () {
            attributeOption.updateFromDateOnChangeToDate.call(this, {}, true);
        });
        
        
        window.attributeOption = attributeOption;
        rg.set('manage-options-panel', attributeOption);


        function initDatePickers(context = document) {
            jQuery(context).find('.datepicker').each(function () {
                var from = jQuery(this).closest('tr').find('.min-price.datepicker');
                var to = jQuery(this).closest('tr').find('.max-price.datepicker');
    
                from.datepicker({
                    showMonthAfterYear: false,
                    dateFormat: 'yy-mm-dd',
                    changeMonth: true,
                    changeYear: true,
                    yearRange: '2025:2050',
                    onClose: function (selectedDate) {
                        to.datepicker('option', 'minDate', selectedDate);
                    }
                });
    
                to.datepicker({
                    showMonthAfterYear: false,
                    dateFormat: 'yy-mm-dd',
                    changeMonth: true,
                    changeYear: true,
                    yearRange: '2025:2050',
                    onClose: function (selectedDate) {
                        from.datepicker('option', 'maxDate', selectedDate);
                    }
                });
            });
        }
        initDatePickers();

        jQuery('body').on('contentUpdated', function () {
            initDatePickers();
        });

        // jQuery(".datepicker").datepicker({
        //     showMonthAfterYear: false,
        //     dateFormat:'yy-mm-dd',
        //     changeMonth: true,
        //     changeYear: true,
        //     yearRange: '2025:2050',
        // })
    };
});