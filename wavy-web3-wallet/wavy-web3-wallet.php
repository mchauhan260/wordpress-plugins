<?php

/**
 * Plugin Name: Wavy Web3 Wallet
 * Description: Connect MetaMask and show ERC-20 token balance using a shortcode [wavy_web3_wallet].
 * Version: 1.0
 * Author: Wavy Informatics
 */


if ( ! defined( 'ABSPATH' ) ) exit;
// Enqueue Web3 JS frontend script 

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_script(
        'wavy-web3-js',
        plugin_dir_url(__FILE__) . 'assets/web3.js',
        array(),
        '1.0',
        true    );
});
// Register shortcode [wavy_web3_wallet] 
add_shortcode( 'wavy_web3_wallet', 'wavy_render_web3_wallet' );function wavy_render_web3_wallet() {
    ob_start(); ?>    
    <div id="wavy-web3-box" style="padding:20px; border:1px solid #ddd; max-width:400px;">
        <h3>🔗 Connect Your Wallet</h3>

        <button id="connectWalletBtn" style="
            background:#4f46e5; 
            color:#fff; 
            padding:10px 20px;
            border-radius:6px;
            cursor:pointer;">
            Connect MetaMask
        </button>

        <p id="walletAddress" style="margin-top:15px; font-weight:600;"></p>
        <p id="tokenBalance" style="font-size:15px;"></p>
    </div>

    <?php
    return ob_get_clean();
}