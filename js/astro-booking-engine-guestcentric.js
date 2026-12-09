jQuery( document ).ready(function( $ ) {

    /**
     * GuestCentric
     */
    $(".astro_be_form_guestcentric").on( 'submit', function(){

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
        var adults = parseInt(adultsField.length ? adultsField.val() : form.find('#astro_be_form_guestcentric_adults').val(), 10) || 1;
        var childrenField = form.find('.astro_be_select-children');
        var children = parseInt(childrenField.length ? childrenField.val() : form.find('#astro_be_form_guestcentric_children').val(), 10) || 0;
        var ages = [];
        form.find('.astro_be_select-children_age').slice(0, children).each(function() {
            ages.push($(this).val());
        });

        //a field left empty is not sent; it is enabled again once the form is submitted
        var skip = function(field) {
            field.prop('disabled', true);
            setTimeout(function() {
                field.prop('disabled', false);
            }, 0);
        };

        form.find('#astro_be_form_guestcentric_startday').val(arrival);
        form.find('#astro_be_form_guestcentric_nights').val(nights);

        //the number of the children and their ages, as a list: [7,5]
        form.find('#astro_be_form_guestcentric_nrchildren').val(children);
        var agesField = form.find('#astro_be_form_guestcentric_childrenages');
        agesField.val('[' + ages.join(',') + ']');
        if (children === 0 || ages.length !== children) {
            skip(agesField);
        }

        //an empty promotional code is not sent; the field is enabled again once the form is submitted,
        //so it can still be filled when the booking engine opens in a new tab
        var coupon = form.find('input[name="pc"]');
        if (coupon.length && String(coupon.val() || '').trim() === '') {
            coupon.prop('disabled', true);
            setTimeout(function() {
                coupon.prop('disabled', false);
            }, 0);
        }

    });

});
