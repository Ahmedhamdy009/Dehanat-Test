<?php
/**
 * Dehanat Riyadh Child Theme — Minimal Functions (Zero custom CPTs/templates).
 *
 * 1. Disables Hello Elementor default CSS collisions (per wp-elementor-architect).
 * 2. Enqueues Google Arabic Fonts (Cairo, IBM Plex Sans Arabic, Tajawal) and auto-versioned child style.css.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'hello_elementor_header_footer', '__return_false' );
add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'dhn-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Tajawal:wght@500;700&display=swap',
		array(),
		null
	);
	$css_path = get_stylesheet_directory() . '/style.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.8.0';
	wp_enqueue_style(
		'dhn-child-style',
		get_stylesheet_uri(),
		array( 'dhn-google-fonts' ),
		$css_ver
	);
}, 99 );

/**
 * Brand Favicons & Apple Touch Icon (Auto-versioned to bypass browser favicon cache).
 */
add_filter( 'get_site_icon_url', function ( $url, $size ) {
	$dir = get_stylesheet_directory() . '/assets/img/';
	$uri = get_stylesheet_directory_uri() . '/assets/img/';
	if ( (int) $size >= 150 && file_exists( $dir . 'apple-touch-icon.png' ) ) {
		return $uri . 'apple-touch-icon.png?v=' . filemtime( $dir . 'apple-touch-icon.png' );
	}
	if ( file_exists( $dir . 'favicon-64.png' ) ) {
		return $uri . 'favicon-64.png?v=' . filemtime( $dir . 'favicon-64.png' );
	}
	return $url;
}, 99, 2 );

$dhn_output_favicons = function () {
	$dir = get_stylesheet_directory() . '/assets/img/';
	$uri = get_stylesheet_directory_uri() . '/assets/img/';
	if ( file_exists( $dir . 'favicon-32.png' ) ) {
		$v32 = filemtime( $dir . 'favicon-32.png' );
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $uri . 'favicon-32.png?v=' . $v32 ) . '">' . "\n";
	}
	if ( file_exists( $dir . 'favicon-64.png' ) ) {
		$v64 = filemtime( $dir . 'favicon-64.png' );
		echo '<link rel="icon" type="image/png" sizes="64x64" href="' . esc_url( $uri . 'favicon-64.png?v=' . $v64 ) . '">' . "\n";
	}
	if ( file_exists( $dir . 'favicon.ico' ) ) {
		$vico = filemtime( $dir . 'favicon.ico' );
		echo '<link rel="shortcut icon" href="' . esc_url( $uri . 'favicon.ico?v=' . $vico ) . '">' . "\n";
	}
	if ( file_exists( $dir . 'apple-touch-icon.png' ) ) {
		$vapp = filemtime( $dir . 'apple-touch-icon.png' );
		echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $uri . 'apple-touch-icon.png?v=' . $vapp ) . '">' . "\n";
	}
};
add_action( 'wp_head', $dhn_output_favicons, 1 );
add_action( 'admin_head', $dhn_output_favicons, 1 );

add_action( 'wp_footer', function () {
	?>
	<script>
	(function () {
		document.addEventListener('click', function (e) {
			var pill = e.target.closest('.e-n-tab-title, .dhn-tax-filter .e-filter-item');
			if (pill && window.innerWidth <= 767) {
				pill.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
			}
			var toggle = document.querySelector('.dhn-header-nav .elementor-menu-toggle.elementor-active');
			if (toggle && !e.target.closest('.dhn-header-nav')) {
				toggle.click();
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				var toggle = document.querySelector('.dhn-header-nav .elementor-menu-toggle.elementor-active');
				if (toggle) toggle.click();
			}
		});
	})();
	</script>
	<?php
}, 99 );
