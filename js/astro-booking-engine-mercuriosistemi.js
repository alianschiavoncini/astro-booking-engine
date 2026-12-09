jQuery( document ).ready(function( $ ) {

    /**
     * Mercurio Sistemi
     */
    $(".astro_be_form_mercuriosistemi").on( 'submit', function(){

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
        var adults = parseInt(adultsField.length ? adultsField.val() : form.find('#astro_be_form_mercuriosistemi_adults').val(), 10) || 1;
        var childrenField = form.find('.astro_be_select-children');
        var children = parseInt(childrenField.length ? childrenField.val() : form.find('#astro_be_form_mercuriosistemi_children').val(), 10) || 0;
        var ages = [];
        form.find('.astro_be_select-children_age').slice(0, children).each(function() {
            ages.push($(this).val());
        });

        //the date format follows the language of the address
        var format = function(date) {
            var p = ymd(date);
            switch (form.data('language')) {
                case 'en': return p.m + '/' + p.d + '/' + p.y;
                case 'de':
                case 'ru': return p.d + '.' + p.m + '.' + p.y;
                default:   return p.d + '/' + p.m + '/' + p.y;
            }
        };
        form.find('#astro_be_form_mercuriosistemi_arrivo').val(format(arrival));
        form.find('#astro_be_form_mercuriosistemi_partenza').val(format(departure));

        //the ages of the children: camere[0][ridotti][0], [1]...; one hidden field each, added at every
        //submit in place of the previous ones
        form.find('input.astro_be_mercuriosistemi_childage').remove();
        $.each(ages, function(i, age) {
            $('<input type="hidden" class="astro_be_mercuriosistemi_childage" />').attr('name', 'camere[0][ridotti][' + i + ']').val(age).appendTo(form);
        });

    });

});
