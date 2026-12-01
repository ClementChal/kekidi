<?php
/**
 * Plugin Name: Kekidi — Affiche à télécharger
 * Description: Associe un document de la médiathèque à un article pour proposer son téléchargement.
 * Version: 1.0.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: kekidi-affiche
 *
 * @package Kekidi_Affiche
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function (): void {
		register_post_meta(
			'post',
			'_kekidi_poster_id',
			array(
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => array( 'schema' => array( 'minimum' => 0 ) ),
				'revisions_enabled' => true,
				'auth_callback'     => static function ( $allowed, $key, $post_id ): bool {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
		register_block_type( __DIR__ . '/block' );
	}
);
