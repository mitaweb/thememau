<?php

function show_dia_chi_1($atts) {
    return get_field('dia_chi_1', 'option');
}
add_shortcode('dia_chi_1', 'show_dia_chi_1');

function show_dia_chi_2($atts) {
    return get_field('dia_chi_2', 'option');
}
add_shortcode('dia_chi_2', 'show_dia_chi_2');


function show_dia_chi_3($atts) {
    return get_field('dia_chi_3', 'option');
}
add_shortcode('dia_chi_3', 'show_dia_chi_3');


