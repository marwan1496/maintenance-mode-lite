<?php
/**
 * Maintenance page template. Variables: $mmlite (settings array).
 *
 * @package Maintenance_Mode_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title><?php echo esc_html( $mmlite['title'] . ' – ' . get_bloginfo( 'name' ) ); ?></title>
	<style>
		*{box-sizing:border-box}
		body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:<?php echo esc_attr( $mmlite['bg_color'] ); ?>;color:<?php echo esc_attr( $mmlite['text_color'] ); ?>;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Oxygen-Sans,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;line-height:1.6}
		.mmlite{max-width:560px;text-align:center}
		.mmlite-bar{width:48px;height:4px;border-radius:2px;margin:0 auto 28px;background:<?php echo esc_attr( $mmlite['accent'] ); ?>}
		.mmlite-site{margin:0 0 12px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;opacity:.65}
		h1{margin:0 0 16px;font-size:clamp(28px,5vw,40px);line-height:1.2;font-weight:600}
		.mmlite-msg{font-size:18px;opacity:.85}
		.mmlite-msg p{margin:0 0 1em}
		.mmlite-msg a{color:<?php echo esc_attr( $mmlite['accent'] ); ?>}
	</style>
</head>
<body>
	<main class="mmlite">
		<div class="mmlite-bar" aria-hidden="true"></div>
		<p class="mmlite-site"><?php bloginfo( 'name' ); ?></p>
		<h1><?php echo esc_html( $mmlite['title'] ); ?></h1>
		<div class="mmlite-msg"><?php echo wp_kses_post( wpautop( $mmlite['message'] ) ); ?></div>
	</main>
</body>
</html>
