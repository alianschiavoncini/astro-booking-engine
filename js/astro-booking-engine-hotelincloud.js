jQuery( document ).ready(function( $ ) {

    /**
     * HotelinCloud
     */
    $(".astro_be_form_hotelincloud").on( 'submit', function(){

        var form = $(this);

        //the dates of the hidden fields are in Y-m-d format
        var arrival = form.find('.astro_be_input-checkin-js').val();
        var departure = form.find('.astro_be_input-checkout-js').val();

        //the booking engine takes the dates in Y-m-d format, as they are
        form.find('#astro_be_form_hotelincloud_checkin').val(arrival);
        form.find('#astro_be_form_hotelincloud_checkout').val(departure);

    });

});
