jQuery( document ).ready(function( $ ) {

    /**
     * 5Stelle
     */
    $(".astro_be_form_5stelle").on( 'submit', function(){

        var checkin_date = $(this).find('.astro_be_input-checkin-js').val();
        $(this).find('#astro_be_form_5stelle_fromDate').val(checkin_date);

        var checkout_date = $(this).find('.astro_be_input-checkout-js').val();
        $(this).find('#astro_be_form_5stelle_toDate').val(checkout_date);

        //adults
        var adults = $(this).find('.astro_be_select-adults').val();

        //collect occupancy for adults
        var occupancy = [];
        for (let i = 0; i < adults; i++) {
            occupancy.push('A');
        }

        //collect occupancy for children: the age of every child, 0 included. Only the age menus of the
        //children chosen are read, as the page holds one for every possible child; the menus are the
        //ones of this form, as the page may hold more than one form
        var children = parseInt($(this).find('.astro_be_select-children').val(), 10) || 0;
        var ages = $(this).find('.astro_be_select-children_age');
        if (ages.length) {
            ages.slice(0, children).each(function(){
                occupancy.push($(this).val());
            });
        } else {
            //the ages are not asked: every child travels as 0 years old
            for (let i = 0; i < children; i++) {
                occupancy.push(0);
            }
        }

        occupancy.join(","); //occupancy: convert array to string
        $(this).find('#astro_be_form_5stelle_rooms').val(occupancy); //occupancy: set value to input field

    });

});