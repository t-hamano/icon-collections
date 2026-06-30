<?php
/**
 * Plugin Name:       Icon Collections
 * Description:       Registers third-party icon libraries as icon collections using the WordPress Icons API. This plugin is intended for testing the new WordPress Icons API.
 * Version:           0.1.0
 * Requires at least: 7.1
 * Requires PHP:      7.4
 * Author:            Aki Hamano
 * License:           GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function icon_collections_register() {
	if (
		! function_exists( 'wp_register_icon_collection' ) ||
		! function_exists( 'wp_register_icon' )
	) {
		return;
	}

	$collections = array(
		'font-awesome-brands'  => array(
			'label'       => 'Font Awesome Brands',
			'description' => 'Brand and company logo icons from the free Font Awesome library.',
		),
		'font-awesome-regular' => array(
			'label'       => 'Font Awesome Regular',
			'description' => 'Outline-style icons from the free Font Awesome library.',
		),
		'font-awesome-solid'   => array(
			'label'       => 'Font Awesome Solid',
			'description' => 'Filled, solid-style icons from the free Font Awesome library.',
		),
		'material-symbols-outlined' => array(
			'label'       => 'Material Symbols Outlined',
			'description' => "Google's Material Symbols in the outlined style.",
		),
		'bootstrap-icons'  => array(
			'label'       => 'Bootstrap Icons',
			'description' => 'The official open-source SVG icon set from the Bootstrap team.',
		),
		'empty-collection' => array(
			'label'       => 'Empty Collection',
			'description' => 'A collection with no icons, used for testing how an empty icon collection is handled.',
		),
	);

	$icons_base_dir = plugin_dir_path( __FILE__ ) . 'icons/';

	foreach ( $collections as $slug => $args ) {
		wp_register_icon_collection( $slug, $args );

		$collection_dir = $icons_base_dir . $slug;
		if ( ! is_dir( $collection_dir ) ) {
			continue;
		}

		$svg_files = glob( $collection_dir . '/*.svg' );
		if ( empty( $svg_files ) ) {
			continue;
		}

		foreach ( $svg_files as $file_path ) {
			$icon_slug = basename( $file_path, '.svg' );
			wp_register_icon(
				$slug . '/' . $icon_slug,
				array(
					// Build a human-readable label from the slug, e.g. "arrow-left" => "Arrow Left".
					'label'     => ucwords( str_replace( array( '-', '_' ), ' ', $icon_slug ) ),
					'file_path' => $file_path,
				)
			);
		}
	}
}

add_action( 'init', 'icon_collections_register' );
