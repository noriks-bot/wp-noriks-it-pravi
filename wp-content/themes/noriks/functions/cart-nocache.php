<?php
/**
 * Stran košarice (/xx/cart/) se NIKOLI ne predpomni (4. 12. 2026, enako kot na HR v klaviyo-email-links.php).
 * V WooCommerce ni izbrane strani košarice, zato je LiteSpeed ne prepozna kot košarico in jo je shranjeval
 * javno – obiskovalci so videli tujo (ali prazno) košarico.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_loaded', 'noriks_cart_nocache', 1 );
function noriks_cart_nocache() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}
	$req_path = untrailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) );
	if ( untrailingslashit( (string) wp_parse_url( home_url( '/cart/' ), PHP_URL_PATH ) ) !== $req_path ) {
		return;
	}
	do_action( 'litespeed_control_set_nocache', 'noriks: stran košarice' );
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
}
