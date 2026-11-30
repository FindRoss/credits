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
		// These defaults are the Counselor Credits wording. Make them neutral when
		// the Counselor child theme takes them over.
		$text = apply_filters( 'credits_text', [
			// Header and footer.
			'header_button'     => __( 'Start free check', 'credits' ),
			'footer_disclaimer' => __( 'CounselorCredits is an independent advisory service. State licensing boards make all licensing decisions. Partner University pays us for marketing and student support services; we are not paid per enrollment.', 'credits' ),

			// Guides listing (home.php).
			'guides_title'      => __( 'Counseling licensure guides', 'credits' ),
			'guides_intro'      => __( 'Plain-language guides to hours, coursework and state rules.', 'credits' ),

			// Banner under each guide (single.php).
			'post_cta_title'    => __( 'Find out what you’re missing', 'credits' ),
			'post_cta_text'     => __( 'Free, no transcript needed for the first check.', 'credits' ),
			'post_cta_button'   => __( 'Start my free check', 'credits' ),

			// /states/ index.
			'states_title'      => __( 'Counseling license rules by state', 'credits' ),
			'states_intro'      => __( 'Choose your state to see its rules.', 'credits' ),

			// 404 cards.
			'404_states_text'   => __( 'Find your state and see its licensing rules.', 'credits' ),
			'404_guides_text'   => __( 'Articles on hours, coursework and state rules.', 'credits' ),
			'404_check_title'   => __( 'Free 2-minute check', 'credits' ),
			'404_check_text'    => __( 'See whether a top-up is likely for you.', 'credits' ),
			'404_check_cta'     => __( 'Start the check', 'credits' ),
		] );
	}

	return $text[ $key ] ?? '';
}
