jQuery( document ).ready(function( $ ) {

    /**
     * Obehotel
     */
    $(".astro_be_form_obehotel").on( 'submit', function(){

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
        var adults = parseInt(adultsField.length ? adultsField.val() : form.find('#astro_be_form_obehotel_adults').val(), 10) || 1;
        var childrenField = form.find('.astro_be_select-children');
        var children = parseInt(childrenField.length ? childrenField.val() : form.find('#astro_be_form_obehotel_children').val(), 10) || 0;
        var ages = [];
        form.find('.astro_be_select-children_age').slice(0, children).each(function() {
            ages.push($(this).val());
        });

        var a = ymd(arrival), d = ymd(departure);

        if (form.data('platform') === 'cloud') {
            //Y-m-d dates and the room: adults-children-age1-age2...
            form.find('#astro_be_form_obehotel_from').val(arrival);
            form.find('#astro_be_form_obehotel_to').val(departure);
            form.find('#astro_be_form_obehotel_occupancy').val([adults, children].concat(ages).join('-'));
        } else {
            //d/m/Y dates, adults, children and their ages: child_1_age_1, child_1_age_2...
            form.find('#astro_be_form_obehotel_date_from').val(a.d + '/' + a.m + '/' + a.y);
            form.find('#astro_be_form_obehotel_date_to').val(d.d + '/' + d.m + '/' + d.y);
            form.find('#astro_be_form_obehotel_adults_1').val(adults);
            form.find('#astro_be_form_obehotel_childs_1').val(children);
            form.find('input.astro_be_obehotel_childage').remove();
            $.each(ages, function(i, age) {
                $('<input type="hidden" class="astro_be_obehotel_childage" />').attr('name', 'child_1_age_' + (i + 1)).val(age).appendTo(form);
            });
        }

        //the promotional code: promocode on the cloud platform, promotion on the other
        var promo = form.find('input[name="promocode"], input[name="promotion"]');
        if (promo.length && String(promo.val() || '').trim() === '') {
            promo.prop('disabled', true);
            setTimeout(function() {
                promo.prop('disabled', false);
            }, 0);
        }

    });

});
