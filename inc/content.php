<?php
/**
 * Site-specific wording used by templates, in one place so a child theme can replace it.
 *
 * In a child theme's functions.php, override only the keys that differ:
 *
 *     add_filter( 'credits_text', function ( $text ) {
 *         return array_merge( $text, [
 *             'footer_disclaimer' => '...',
 *             'guides_title'      => '...',
 *         ] );
 *     } );
 *
 * Other filters: credits_header_button_url, credits_planned_states (status slug =>
 * state names) and credits_state_statuses (see inc/states.php).
 * Navigation links are ordinary WordPress menus (Appearance > Menus).
 */

defined( 'ABSPATH' ) || exit;

/** One piece of wording, as plain text. Escape on output. */
function credits_text( $key ) {
	static $text = null;

	if ( null === $text ) {
		// Neutral defaults only. Each site's wording lives in its child theme.
		$text = apply_filters( 'credits_text', [
			// Header and footer.
			'header_button'     => __( 'Get started', 'credits' ),
			'footer_disclaimer' => '',

			// Guides listing (home.php).
			'guides_title'      => __( 'Guides', 'credits' ),
			'guides_intro'      => __( 'Articles and how-tos.', 'credits' ),

			// Banner under each guide (single.php).
			'post_cta_title'    => __( 'Ready to get started?', 'credits' ),
			'post_cta_text'     => __( 'See where you stand.', 'credits' ),
			'post_cta_button'   => __( 'Get started', 'credits' ),

			// /states/ index.
			'states_title'      => __( 'State by state', 'credits' ),
			'states_intro'      => __( 'Choose your state.', 'credits' ),

			// 404 cards.
			'404_states_text'   => __( 'Find your state.', 'credits' ),
			'404_guides_text'   => __( 'Read our articles.', 'credits' ),
			'404_check_title'   => __( 'Get started', 'credits' ),
			'404_check_text'    => __( 'See where you stand.', 'credits' ),
			'404_check_cta'     => __( 'Start', 'credits' ),
		] );
	}

	return $text[ $key ] ?? '';
}
