<?php

// Display badge on product loop (shop page) 

add_action( 'woocommerce_before_shop_loop_item_title', 'wavy_show_custom_badge', 8 );
function wavy_show_custom_badge() {
    global $product;

    $badge = get_post_meta( $product->get_id(), '_wavy_custom_badge', true );

    if ( ! empty( $badge ) ) {
        echo '<span class="wavy-badge">' . esc_html( $badge ) . '</span>';
    }
}
// Display badge on single product page

add_action( 'woocommerce_single_product_summary', 'wavy_show_single_product_badge', 5 );
function wavy_show_single_product_badge() {
    global $product;

    $badge = get_post_meta( $product->get_id(), '_wavy_custom_badge', true );

    if ( ! empty( $badge ) ) {
        echo '<span class="wavy-badge wavy-single">' . esc_html( $badge ) . '</span>';
    }
}
// CSS for badge 

add_action( 'wp_head', function() {
    ?>   
     <style>
        .wavy-badge {
            background:#ff0066;            color:#fff;            padding:5px 10px;
            font-size:13px;
            border-radius:4px;
            position:absolute;
            top:10px;
            left:10px;
            z-index:99;
        }
        .wavy-single {
            position:relative;
            display:inline-block;
            margin-bottom:10px;
        }
    </style>
    <?php
});