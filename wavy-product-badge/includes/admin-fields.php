<?php

// Add custom badge field in the product edit page 

add_action( 'woocommerce_product_options_general_product_data', 'wavy_add_custom_badge_field' );

function wavy_add_custom_badge_field() {

    woocommerce_wp_text_input( array(
        'id'          => '_wavy_custom_badge',
        'label'       => 'Product Badge',
        'placeholder' => 'e.g. New, Best Seller, Limited Stock',
        'desc_tip'    => true,
        'description' => 'Add a custom badge to display on product.',
    ) );
}
// Save the badge

add_action( 'woocommerce_process_product_meta', 'wavy_save_custom_badge_field' );
function wavy_save_custom_badge_field( $post_id ) {

    $badge = sanitize_text_field( $_POST['_wavy_custom_badge'] ?? '' );
    update_post_meta( $post_id, '_wavy_custom_badge', $badge );
}