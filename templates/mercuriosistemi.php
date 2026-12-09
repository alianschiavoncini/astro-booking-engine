<?php
/**
 * Mercurio Sistemi.
 * Booking engine at https://booking.mercuriosistemi.com/hotel/<hotel id>/<language>/hotel, which opens on the
 * rooms of the search: arrivo and partenza, camere[0][adulti] and camere[0][ridotti][0], [1]… (the ages of the
 * children). The date format follows the language of the address (d/m/Y in Italian and French, m/d/Y in
 * English, d.m.Y in German and Russian): the script composes it on submit, with the ages. No promotional code.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$provider = esc_attr('mercuriosistemi');
$astro_be_prefix = esc_attr(ASTRO_BE_PREFIX);
// L'opzione tiene il solo numero dell'hotel.
$mercuriosistemi_hotel = astro_be_get_sanitized_option($astro_be_prefix.$provider.'_hotel');
$mercuriosistemi_language = astro_return_mercuriosistemi_language();
?>
<div class="astro_be <?php echo esc_attr( $astro_be_prefix . $provider ); ?>">

    <form class="astro_be_form astro_be_form<?php echo esc_attr( '_'. esc_attr($provider) ); ?>"
          data-language="<?php echo esc_attr( $mercuriosistemi_language ); ?>"
          method="get"
          action="<?php echo esc_url( 'https://booking.mercuriosistemi.com/hotel/' . rawurlencode( $mercuriosistemi_hotel ) . '/' . $mercuriosistemi_language . '/hotel' ); ?>"
          target="<?php echo esc_attr( get_option($astro_be_prefix.$provider.'_form_target') ); ?>">

        <input type="hidden" id="astro_be_form<?php echo esc_attr( '_'. esc_attr($provider) ); ?>_arrivo" name="arrivo" value="" />
        <input type="hidden" id="astro_be_form<?php echo esc_attr( '_'. esc_attr($provider) ); ?>_partenza" name="partenza" value="" />
        <?php //le eta' dei bambini (camere[0][ridotti][0], [1]...): le compone il JS ?>

        <!-- <?php echo esc_attr(ASTRO_BE_PREFIX); ?>dates -->
        <div class="<?php echo esc_attr( $astro_be_prefix . 'row' ); ?> <?php echo esc_attr( $astro_be_prefix . 'dates' ); ?>">
            <?php
            $field_class = esc_attr('checkin');
            $field_label = __( 'Check-in', 'astro-booking-engine' );
            $field_date_format = astro_print_checkin_checkout_datepicker_format();
            ?>
            <!-- <?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
            <div class="<?php echo esc_attr( $astro_be_prefix . 'column ' . $astro_be_prefix . 'column-' . $field_class ); ?>">
                <div class="<?php echo esc_attr( $astro_be_prefix . 'column-inner' ); ?>">
                    <label for="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class ); ?>" class="<?php echo esc_attr( $astro_be_prefix . 'label' ); ?> <?php echo esc_attr( $astro_be_prefix . 'label-' . $field_class ); ?>"><?php echo esc_html($field_label); ?></label>
                    <input type="text" id="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class ); ?>" class="datepicker <?php echo esc_attr( $astro_be_prefix . 'input' ); ?> <?php echo esc_attr( $astro_be_prefix . 'input-' . $field_class ); ?>" size="10" data-date-format="<?php echo esc_attr($field_date_format); ?>" readonly data-no-submit />
                    <input type="hidden" class="<?php echo esc_attr( $astro_be_prefix . 'input-' . $field_class ); ?>-js" value="<?php echo esc_attr( date_i18n("Y-m-d") ); ?>" />
                </div>
            </div>
            <!-- /<?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->

            <?php
            $field_class = esc_attr('checkout');
            $field_label = __( 'Check-out', 'astro-booking-engine' );
            $field_date_format = astro_print_checkin_checkout_datepicker_format();
            ?>
            <!-- <?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
            <div class="<?php echo esc_attr( $astro_be_prefix . 'column ' . $astro_be_prefix . 'column-' . $field_class ); ?>">
                <div class="<?php echo esc_attr( $astro_be_prefix . 'column-inner' ); ?>">
                    <label for="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class ); ?>" class="<?php echo esc_attr( $astro_be_prefix . 'label' ); ?> <?php echo esc_attr( $astro_be_prefix . 'label-' . $field_class ); ?>"><?php echo esc_html($field_label); ?></label>
                    <input type="text" id="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class ); ?>" class="datepicker <?php echo esc_attr( $astro_be_prefix . 'input' ); ?> <?php echo esc_attr( $astro_be_prefix . 'input-' . $field_class ); ?>" size="10" data-date-format="<?php echo esc_attr($field_date_format); ?>" readonly data-no-submit />
                    <input type="hidden" class="<?php echo esc_attr( $astro_be_prefix . 'input-' . $field_class ); ?>-js" value="<?php echo esc_attr( date_i18n("Y-m-d", strtotime("+1 day")) ); ?>" />
                </div>
            </div>
            <!-- /<?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
        </div>
        <!-- /<?php echo esc_attr( $astro_be_prefix.'dates' ); ?> -->

        <!-- <?php echo esc_attr( $astro_be_prefix.'occupancy' ); ?> -->
        <div class="<?php echo esc_attr( $astro_be_prefix . 'row' ); ?> <?php echo esc_attr( $astro_be_prefix . 'occupancy' ); ?>">
            <?php
            $adults_enable = get_option($astro_be_prefix.$provider.'_adults_enable');
            $adults_n_default = astro_be_get_count_option($astro_be_prefix.$provider.'_adults_n_default');
            $adults_n_max = astro_be_get_count_option($astro_be_prefix.$provider.'_adults_n_max');

            $field_class = esc_attr('adults');
            $field_label = __( 'Adults', 'astro-booking-engine' );
            if ($adults_enable) {
                ?>
                <!-- <?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
                <div class="<?php echo esc_attr( $astro_be_prefix . 'column ' . $astro_be_prefix . 'column-' . $field_class ); ?>">
                    <div class="<?php echo esc_attr( $astro_be_prefix . 'column-inner' ); ?>">
                        <label for="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class ); ?>" class="<?php echo esc_attr( $astro_be_prefix . 'label' ); ?> <?php echo esc_attr( $astro_be_prefix . 'label-' . $field_class ); ?>"><?php echo esc_html($field_label); ?></label>
                        <select name="camere[0][adulti]" id="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class ); ?>" class="<?php echo esc_attr( $astro_be_prefix . 'select' ); ?> <?php echo esc_attr( $astro_be_prefix . 'select-' . $field_class ); ?>">
                        <?php for ($i = 1; $i <= $adults_n_max; $i++) { ?>
                            <option value="<?php echo esc_attr($i); ?>" <?php if ($adults_n_default == $i) { echo ' selected=selected'; } ?>><?php echo esc_html($i); ?></option>
                        <?php } ?>
                        </select>
                    </div>
                </div>
                <!-- /<?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
                <?php
            }else{
            ?>
                <input type="hidden" id="astro_be_form<?php echo esc_attr( '_'. esc_attr($provider) ); ?>_adults" name="camere[0][adulti]" value="<?php echo esc_attr( max( 1, $adults_n_default ) ); ?>" />
            <?php
            }
            ?>

            <?php
            $children_enable = get_option($astro_be_prefix.$provider.'_children_enable');
            $children_n_default = astro_be_get_count_option($astro_be_prefix.$provider.'_children_n_default');
            $children_n_max = astro_be_get_count_option($astro_be_prefix.$provider.'_children_n_max');

            $field_class = esc_attr('children');
            $field_label = __( 'Children', 'astro-booking-engine' );
            if ($children_enable) {
                ?>
                <!-- <?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
                <div class="<?php echo esc_attr( $astro_be_prefix . 'column ' . $astro_be_prefix . 'column-' . $field_class ); ?>">
                    <div class="<?php echo esc_attr( $astro_be_prefix . 'column-inner' ); ?>">
                        <label for="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class ); ?>" class="<?php echo esc_attr( $astro_be_prefix . 'label' ); ?> <?php echo esc_attr( $astro_be_prefix . 'label-' . $field_class ); ?>"><?php echo esc_html($field_label); ?></label>
                        <select data-no-submit id="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class ); ?>" class="<?php echo esc_attr( $astro_be_prefix . 'select' ); ?> <?php echo esc_attr( $astro_be_prefix . 'select-' . $field_class ); ?>">
                        <?php for ($i = 0; $i <= $children_n_max; $i++) { ?>
                            <option value="<?php echo esc_attr($i); ?>" <?php if (($children_n_default == $i) && ($children_n_default > 0)) { echo ' selected=selected'; } ?>><?php echo esc_html($i); ?></option>
                        <?php } ?>
                        </select>
                    </div>
                </div>
                <!-- /<?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
                <?php
            }else{
                ?>
                <input type="hidden" id="astro_be_form<?php echo esc_attr( '_'. esc_attr($provider) ); ?>_children" value="0" />
            <?php
            }
            ?>

        </div>
        <!-- /<?php echo esc_attr( $astro_be_prefix.'occupancy' ); ?> -->

        <?php
        $childage_enable = get_option($astro_be_prefix.$provider.'_childage_enable');
        $childage_min = astro_be_get_count_option($astro_be_prefix.$provider.'_childage_min');
        $childage_max = astro_be_get_count_option($astro_be_prefix.$provider.'_childage_max');

        $field_class = esc_attr('children_age');
        $field_label = __( 'Child Age', 'astro-booking-engine' );

        if ($childage_enable) {
            ?>
            <!-- <?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
            <div class="<?php echo esc_attr( $astro_be_prefix . 'row' ); ?> <?php echo esc_attr( $astro_be_prefix . $field_class ); ?>">
                <?php
                for ($x = 1; $x <= $children_n_max; $x++) {
                    ?>
                    <div class="<?php echo esc_attr( $astro_be_prefix . 'column ' . $astro_be_prefix . 'column-' . $field_class ); ?> <?php echo esc_attr( $astro_be_prefix . 'column-' . $field_class . '-' . esc_attr($x) ); ?>">
                        <div class="<?php echo esc_attr( $astro_be_prefix . 'column-inner' ); ?>">
                            <label for="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class . '-' . esc_attr($x) ); ?>" class="<?php echo esc_attr( $astro_be_prefix . 'label' ); ?> <?php echo esc_attr( $astro_be_prefix . 'label-' . $field_class ); ?>"><?php echo esc_html($field_label); ?> <?php echo esc_html($x); ?></label>
                            <?php //senza name: le eta' le compone il JS ?>
                            <select data-no-submit id="<?php echo esc_attr( $astro_be_prefix . $provider . '-' . $field_class . '-' . esc_attr($x) ); ?>" class="<?php echo esc_attr( $astro_be_prefix . 'select' ); ?> <?php echo esc_attr( $astro_be_prefix . 'select-' . $field_class ); ?>" size="1">
                                <?php for ($i = $childage_min; $i <= $childage_max; $i++) { ?>
                                    <option value="<?php echo esc_attr($i); ?>"><?php echo esc_html($i); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            <!-- /<?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
            <?php
        }
        ?>


        <?php
        $value = __('Search', 'astro-booking-engine' );
        $submit_label = get_option($astro_be_prefix.$provider.'_submit_label');
        if (!empty($submit_label)) {
            $value = $submit_label;
        }

        $field_class = esc_attr('submit_button');
        $field_label = $value;
        ?>
        <!-- <?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->
        <div class="<?php echo esc_attr( $astro_be_prefix . 'row' ); ?> <?php echo esc_attr( $astro_be_prefix . $field_class ); ?>">
            <div class="<?php echo esc_attr( $astro_be_prefix . 'column ' . $astro_be_prefix . 'column-' . $field_class ); ?>">
                <div class="<?php echo esc_attr( $astro_be_prefix . 'column-inner' ); ?>">
                    <label class="<?php echo esc_attr( $astro_be_prefix . 'label' ); ?> <?php echo esc_attr( $astro_be_prefix . 'label-' . $field_class ); ?>" aria-hidden="true"><?php echo esc_html($field_label); ?></label>
                    <input type="submit" class="<?php echo esc_attr( $astro_be_prefix . 'input' ); ?> <?php echo esc_attr( $astro_be_prefix . 'input-' . $field_class ); ?>" value="<?php echo esc_attr($value); ?>" />
                </div>
            </div>
        </div>
        <!-- /<?php echo esc_attr( $astro_be_prefix.$field_class ); ?> -->

    </form>

</div>
