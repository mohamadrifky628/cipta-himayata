<?php
/**
 * PT. Cipta Himayata Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CH_THEME_VERSION', '1.0.0' );

function ch_asset_url( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

function ch_cta_url() {
	$url = get_theme_mod( 'ch_cta_url', '' );
	if ( ! empty( $url ) ) {
		return esc_url( $url );
	}
	$wa = preg_replace( '/[^0-9]/', '', get_theme_mod( 'ch_whatsapp_number', '6281234567890' ) );
	if ( ! empty( $wa ) ) {
		$msg = rawurlencode( 'Halo PT. Cipta Himayata, saya ingin berkonsultasi mengenai layanan perizinan/kajian lingkungan.' );
		return 'https://wa.me/' . $wa . '?text=' . $msg;
	}
	return home_url( '/#kontak' );
}

function ch_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 44,
			'width'       => 280,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary'         => __( 'Menu Utama (Header)', 'cipta-himayata' ),
			'footer_services' => __( 'Menu Footer — Layanan', 'cipta-himayata' ),
			'footer_company'  => __( 'Menu Footer — Perusahaan', 'cipta-himayata' ),
		)
	);
}
add_action( 'after_setup_theme', 'ch_theme_setup' );

function ch_enqueue_assets() {
	// Google Fonts (Inter, Onest, Playfair Display)
	wp_enqueue_style(
		'ch-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Onest:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&display=swap',
		array(),
		null
	);

	// Tailwind Play CDN + custom font config
	wp_enqueue_script( 'ch-tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );
	wp_add_inline_script(
		'ch-tailwind-cdn',
		"tailwind.config = { theme: { extend: { fontFamily: { inter: ['Inter','sans-serif'], sans: ['Inter','sans-serif'], onest: ['Onest','sans-serif'], heading: ['Onest','sans-serif'], playfair: ['\"Playfair Display\"','serif'] } } } };"
	);

	// Theme custom animations & typography
	wp_enqueue_style( 'ch-theme-style', get_stylesheet_uri(), array(), CH_THEME_VERSION );
	wp_enqueue_style( 'ch-theme-custom', ch_asset_url( 'css/theme.css' ), array( 'ch-theme-style' ), CH_THEME_VERSION );

	// Theme vanilla JS interactivity
	wp_enqueue_script( 'ch-theme-js', ch_asset_url( 'js/main.js' ), array(), CH_THEME_VERSION, true );
	wp_localize_script(
		'ch-theme-js',
		'CH_THEME',
		array(
			'assetsUrl' => get_template_directory_uri() . '/assets',
			'homeUrl'   => home_url( '/' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ch_enqueue_assets' );

function ch_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'ch_panel',
		array(
			'title'       => __( 'Pengaturan PT. Cipta Himayata', 'cipta-himayata' ),
			'description' => __( 'Ubah teks utama, tombol WhatsApp/konsultasi, metrik, dan info footer langsung dari sini.', 'cipta-himayata' ),
			'priority'    => 30,
		)
	);

	// --- Section: Kontak & CTA ---
	$wp_customize->add_section(
		'ch_contact_section',
		array(
			'title' => __( 'Kontak & Tombol CTA', 'cipta-himayata' ),
			'panel' => 'ch_panel',
		)
	);
	$wp_customize->add_setting( 'ch_whatsapp_number', array( 'default' => '6281234567890', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ch_whatsapp_number', array( 'label' => __( 'Nomor WhatsApp (Format 628...)', 'cipta-himayata' ), 'section' => 'ch_contact_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'ch_cta_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'ch_cta_url', array( 'label' => __( 'URL CTA Kustom (Opsional, menimpa WA)', 'cipta-himayata' ), 'section' => 'ch_contact_section', 'type' => 'url' ) );

	$wp_customize->add_setting( 'ch_email', array( 'default' => 'halo@ciptahimayata.co.id', 'sanitize_callback' => 'sanitize_email' ) );
	$wp_customize->add_control( 'ch_email', array( 'label' => __( 'Email Perusahaan', 'cipta-himayata' ), 'section' => 'ch_contact_section', 'type' => 'email' ) );

	// --- Section: Hero ---
	$wp_customize->add_section(
		'ch_hero_section',
		array(
			'title' => __( 'Hero / Bagian Atas', 'cipta-himayata' ),
			'panel' => 'ch_panel',
		)
	);
	$wp_customize->add_setting( 'ch_hero_badge_bold', array( 'default' => '99.4% kelulusan', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ch_hero_badge_bold', array( 'label' => __( 'Badge Teks Tebal', 'cipta-himayata' ), 'section' => 'ch_hero_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'ch_hero_badge_sub', array( 'default' => 'dari 350+ dokumen lingkungan', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ch_hero_badge_sub', array( 'label' => __( 'Badge Teks Pendamping', 'cipta-himayata' ), 'section' => 'ch_hero_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'ch_hero_subtitle', array( 'default' => 'Pendampingan profesional penyusunan AMDAL, UKL-UPL, Persetujuan Teknis (Pertek), pemantauan RKL-RPL, hingga strategi PROPER & ESG untuk kepastian operasional bisnis Anda.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'ch_hero_subtitle', array( 'label' => __( 'Subjudul Hero', 'cipta-himayata' ), 'section' => 'ch_hero_section', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'ch_hero_cta_text', array( 'default' => 'Ajukan Konsultasi Gratis', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ch_hero_cta_text', array( 'label' => __( 'Label Tombol Hero', 'cipta-himayata' ), 'section' => 'ch_hero_section', 'type' => 'text' ) );

	// --- Section: Metrik ---
	$wp_customize->add_section(
		'ch_metrics_section',
		array(
			'title' => __( 'Rekam Jejak / Metrik', 'cipta-himayata' ),
			'panel' => 'ch_panel',
		)
	);
	$wp_customize->add_setting( 'ch_metric_1_num', array( 'default' => '350', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'ch_metric_1_num', array( 'label' => __( 'Angka Metrik 1 (Dokumen)', 'cipta-himayata' ), 'section' => 'ch_metrics_section', 'type' => 'number' ) );
	$wp_customize->add_setting( 'ch_metric_2_num', array( 'default' => '99', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'ch_metric_2_num', array( 'label' => __( 'Angka Metrik 2 (% Kelulusan)', 'cipta-himayata' ), 'section' => 'ch_metrics_section', 'type' => 'number' ) );
	$wp_customize->add_setting( 'ch_metric_3_num', array( 'default' => '120', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'ch_metric_3_num', array( 'label' => __( 'Angka Metrik 3 (Klien Korporasi)', 'cipta-himayata' ), 'section' => 'ch_metrics_section', 'type' => 'number' ) );

	// --- Section: Footer ---
	$wp_customize->add_section(
		'ch_footer_section',
		array(
			'title' => __( 'Footer & Sosial Media', 'cipta-himayata' ),
			'panel' => 'ch_panel',
		)
	);
	$wp_customize->add_setting( 'ch_social_linkedin', array( 'default' => '#', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'ch_social_linkedin', array( 'label' => __( 'URL LinkedIn', 'cipta-himayata' ), 'section' => 'ch_footer_section', 'type' => 'url' ) );
	$wp_customize->add_setting( 'ch_social_instagram', array( 'default' => '#', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'ch_social_instagram', array( 'label' => __( 'URL Instagram', 'cipta-himayata' ), 'section' => 'ch_footer_section', 'type' => 'url' ) );
	$wp_customize->add_setting( 'ch_social_facebook', array( 'default' => '#', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'ch_social_facebook', array( 'label' => __( 'URL Facebook', 'cipta-himayata' ), 'section' => 'ch_footer_section', 'type' => 'url' ) );
	$wp_customize->add_setting( 'ch_copyright', array( 'default' => '© 2026 PT. Cipta Himayata. Hak cipta dilindungi.', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ch_copyright', array( 'label' => __( 'Teks Hak Cipta', 'cipta-himayata' ), 'section' => 'ch_footer_section', 'type' => 'text' ) );
}
add_action( 'customize_register', 'ch_customize_register' );

function ch_tag_style_class( $tag ) {
	$t = strtolower( trim( $tag ) );
	if ( in_array( $t, array( 'regulasi', 'ai', 'pertek', 'hukum' ), true ) ) {
		return 'bg-[#E0F2FF] text-[#0268A0]';
	}
	if ( in_array( $t, array( 'amdal', 'esg', 'proper', 'innovation', 'lingkungan' ), true ) ) {
		return 'bg-[#DCFDE6] text-[#15813C]';
	}
	return 'bg-[#FEF2C7] text-[#B45208]';
}
