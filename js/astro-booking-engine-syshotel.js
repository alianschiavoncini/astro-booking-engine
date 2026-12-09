jQuery( document ).ready(function( $ ) {

    /**
     * SysHotel
     */
    $(".astro_be_form_syshotel").on( 'submit', function(){

        var form = $(this);

        //the dates of the hidden fields are in Y-m-d format
        var arrival = form.find('.astro_be_input-checkin-js').val();
        var departure = form.find('.astro_be_input-checkout-js').val();
        var nights = Math.round((Date.parse(departure) - Date.parse(arrival)) / 86400000);
        if (!(nights > 0)) {
            nights = 1;
        }
        var ymd = function(date) {
            var p = String(date || '').split('-');
            return { y: p[0], m: p[1], d: p[2] };
        };

        //adults and children: the selects when they are shown, the hidden fields otherwise
        var adultsField = form.find('.astro_be_select-adults');
        var adults = parseInt(adultsField.length ? adultsField.val() : form.find('#astro_be_form_syshotel_adults').val(), 10) || 1;
        var childrenField = form.find('.astro_be_select-children');
        var children = parseInt(childrenField.length ? childrenField.val() : form.find('#astro_be_form_syshotel_children').val(), 10) || 0;
        var ages = [];
        form.find('.astro_be_select-children_age').slice(0, children).each(function() {
            ages.push($(this).val());
        });

        //arrival in d/m/Y format and the nights
        var a = ymd(arrival);
        form.find('#astro_be_form_syshotel_data_arrivo').val(a.d + '/' + a.m + '/' + a.y);
        form.find('#astro_be_form_syshotel_n_notti').val(nights);

        //the ages of the children: eta_0, eta_1...; one hidden field each, added at every submit in place
        //of the previous ones
        form.find('input.astro_be_syshotel_childage').remove();
        $.each(ages, function(i, age) {
            $('<input type="hidden" class="astro_be_syshotel_childage" />').attr('name', 'eta_' + i).val(age).appendTo(form);
        });

        //an empty promotional code is not sent; the field is enabled again once the form is submitted,
        //so it can still be filled when the booking engine opens in a new tab
        var coupon = form.find('input[name="codice_promo"]');
        if (coupon.length && String(coupon.val() || '').trim() === '') {
            coupon.prop('disabled', true);
            setTimeout(function() {
                coupon.prop('disabled', false);
            }, 0);
        }

    });

});
