jQuery( document ).ready(function( $ ) {

    /**
     * Passepartout
     */
    $(".astro_be_form_passepartout").on( 'submit', function(){

        var form = $(this);

        //the dates of the hidden fields are in Y-m-d format
        var arrival = form.find('.astro_be_input-checkin-js').val();
        var departure = form.find('.astro_be_input-checkout-js').val();

        var rooms = form.find('#astro_be_form_passepartout_camere');

        //previous booking engine (webhotels.passepartout.cloud): dates in d/m/Y format, guests in the
        //fields of the first room; the ages are sent by their own menus
        if (!rooms.length) {
            form.find('#astro_be_form_passepartout_checkin').val(arrival.split('-').reverse().join('/'));
            form.find('#astro_be_form_passepartout_checkout').val(departure.split('-').reverse().join('/'));
            form.find('#astro_be_form_passepartout_adults').val(form.find('.astro_be_select-adults').val());
            form.find('#astro_be_form_passepartout_children').val(form.find('.astro_be_select-children').val());
            return;
        }

        //booking.passepartout.cloud: dates in Y-m-d format
        form.find('#astro_be_form_passepartout_checkin').val(arrival);
        form.find('#astro_be_form_passepartout_checkout').val(departure);

        //a field left empty is not sent; it is enabled again once the form is submitted, so it can
        //still be filled when the booking engine opens in a new tab
        var skip = function(field) {
            field.prop('disabled', true);
            setTimeout(function() {
                field.prop('disabled', false);
            }, 0);
        };

        var adultsField = form.find('.astro_be_select-adults');
        var adults = parseInt(adultsField.length ? adultsField.val() : rooms.data('adults'), 10) || 1;
        var children = parseInt(form.find('.astro_be_select-children').val(), 10) || 0;
        var ages = form.find('.astro_be_select-children_age').slice(0, children);

        //the guests travel as JSON, one element for each room:
        //[{"adulti":2,"bambini":[{"quantita":1,"eta":0},{"quantita":1,"eta":8}]}]
        var room = { adulti: adults };
        if (children > 0) {
            if (ages.length) {
                room.bambini = ages.map(function() {
                    return { quantita: 1, eta: parseInt($(this).val(), 10) || 0 };
                }).get();
            } else {
                //the ages are not asked: the booking engine gives every child the lowest age of the hotel
                room.quantitaBambini = children;
            }
        }
        rooms.val(JSON.stringify([room]));

        //no menu of the guests: the booking engine opens with the ones the hotel has set
        if (!adultsField.length && children === 0) {
            skip(rooms);
        }

        //an empty promotional code is not sent
        var coupon = form.find('input[name="codicePromozione"]');
        if (coupon.length && String(coupon.val() || '').trim() === '') {
            skip(coupon);
        }

    });

});
