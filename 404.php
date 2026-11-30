<?php
/**
 * Page not found.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$links = [
	[
		'url'   => get_post_type_archive_link( 'state' ),
		'title' => __( 'State rules', 'credits' ),
		'text'  => credits_text( '404_states_text' ),
		'cta'   => __( 'Browse all states', 'credits' ),
	],
	[
		'url'   => credits_guides_url(),
		'title' => __( 'Guides', 'credits' ),
		'text'  => credits_text( '404_guides_text' ),
		'cta'   => __( 'Read the guides', 'credits' ),
	],
	[
		'url'   => home_url( '/#check' ),
		'title' => credits_text( '404_check_title' ),
		'text'  => credits_text( '404_check_text' ),
		'cta'   => credits_text( '404_check_cta' ),
	],
];
?>
<main id="main">
	<section class="not-found">
		<h1 class="not-found__title">
			<span class="not-found__code">404</span>
			<span class="not-found__label"><?php esc_html_e( 'Page not found', 'credits' ); ?></span>
		</h1>
		<p class="not-found__text"><?php esc_html_e( 'The page may have been moved or removed, or the address may be mistyped.', 'credits' ); ?></p>
		<a class="btn not-found__button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the homepage', 'credits' ); ?></a>
	</section>

	<section class="not-found-links">
		<div class="container stack-28">
			<h2 class="section-title"><?php esc_html_e( 'Try one of these instead', 'credits' ); ?></h2>
			<div class="card-row">
				<?php foreach ( $links as $link ) : ?>
					<a class="card" href="<?php echo esc_url( $link['url'] ); ?>">
						<span class="card__title"><?php echo esc_html( $link['title'] ); ?></span>
						<span class="card__text"><?php echo esc_html( $link['text'] ); ?></span>
						<span class="card__cta"><?php echo esc_html( $link['cta'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
