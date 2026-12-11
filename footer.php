<?php
/**
 * Site footer.
 *
 * @package Education_Resource_Hub
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div>
			<a class="site-brand footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand-mark" aria-hidden="true">E</span>
				<span class="brand-copy">
					<strong><?php bloginfo( 'name' ); ?></strong>
					<small><?php esc_html_e( 'Learning • Research • Community', 'education-resource-hub' ); ?></small>
				</span>
			</a>
			<p class="footer-description"><?php esc_html_e( 'Connecting learners, educators, and communities through meaningful education and research.', 'education-resource-hub' ); ?></p>
		</div>
		<div>
			<h2 class="footer-heading"><?php esc_html_e( 'Explore', 'education-resource-hub' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-links',
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
		<div>
			<h2 class="footer-heading"><?php esc_html_e( 'Get in touch', 'education-resource-hub' ); ?></h2>
			<p><?php esc_html_e( 'Have a question about our programs or resources?', 'education-resource-hub' ); ?></p>
			<a class="footer-email" href="mailto:hello@example.edu">hello@example.edu</a>
		</div>
	</div>
	<div class="container footer-bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Portfolio demonstration website.', 'education-resource-hub' ); ?></p>
		<a href="#top"><?php esc_html_e( 'Back to top ↑', 'education-resource-hub' ); ?></a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
