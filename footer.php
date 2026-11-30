<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="site-footer">
	<div class="container site-footer__inner">
		<div class="site-footer__top">
			<?php credits_logo(); ?>
			<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer', 'credits' ); ?>">
				<?php
				wp_nav_menu( [
					'theme_location' => 'footer',
					'container'      => false,
					'fallback_cb'    => false, // No menu assigned: show nothing, not a list of all pages.
				] );
				?>
			</nav>
		</div>
		<?php if ( credits_text( 'footer_disclaimer' ) ) : ?>
			<p class="site-footer__legal">
				<?php echo esc_html( credits_text( 'footer_disclaimer' ) ); ?>
			</p>
		<?php endif; ?>
		<?php do_action( 'credits_footer_after_legal' ); // For a child theme, e.g. a sources line. ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
