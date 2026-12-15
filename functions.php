<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Default clinic details. Change them in Appearance > Customize > Clinic details. */
function neurocare_defaults() {
	return array(
		'doctor_name'  => 'Dr. Arjun Reddy',
		'phone'        => '+91 98765 43210',
		'whatsapp'     => '919876543210',
		'email'        => 'clinic@example.com',
		'address'      => 'Neuro Care Clinic, MG Road, Vijayawada',
		'doctor_photo' => '',
	);
}
function neurocare_opt( $key ) {
	$d = neurocare_defaults();
	return get_theme_mod( $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}
function neurocare_phone_raw() { return preg_replace( '/[^\d+]/', '', neurocare_opt( 'phone' ) ); }
function neurocare_wa() { return preg_replace( '/\D/', '', neurocare_opt( 'whatsapp' ) ); }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$ver = wp_get_theme()->get( 'Version' );
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'neurocare', get_stylesheet_uri(), array(), $ver );
	wp_enqueue_script( 'neurocare-bg', $uri . '/assets/js/neuron-bg.js', array(), $ver, true );
	wp_enqueue_script( 'neurocare-appt', $uri . '/assets/js/appointment.js', array(), $ver, true );
	wp_localize_script( 'neurocare-appt', 'NEUROCARE', array( 'wa' => neurocare_wa() ) );
} );

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'neurocare_clinic', array( 'title' => 'Clinic details', 'priority' => 30 ) );
	$fields = array(
		'doctor_name' => array( 'Doctor name', 'sanitize_text_field' ),
		'phone'       => array( 'Phone number (shown and dialled)', 'sanitize_text_field' ),
		'whatsapp'    => array( 'WhatsApp number with country code, digits only', 'sanitize_text_field' ),
		'email'       => array( 'Clinic email', 'sanitize_email' ),
		'address'     => array( 'Clinic name and address (footer)', 'sanitize_text_field' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => neurocare_opt( $id ), 'sanitize_callback' => $f[1] ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'neurocare_clinic', 'type' => 'text' ) );
	}
	$wp_customize->add_setting( 'doctor_photo', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'doctor_photo', array(
		'label' => 'Doctor photo (replaces the illustration in the hero)', 'section' => 'neurocare_clinic',
	) ) );
} );
