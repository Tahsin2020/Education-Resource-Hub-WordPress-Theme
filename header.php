<?php
/**
 * Site header.
 *
 * @package Education_Resource_Hub
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'education-resource-hub' ); ?></a>

<header class="site-header">
	<div class="container header-inner">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<span class="brand-mark" aria-hidden="true">E</span>
			<span class="brand-copy">
				<strong><?php bloginfo( 'name' ); ?></strong>
				<small><?php esc_html_e( 'Learning • Research • Community', 'education-resource-hub' ); ?></small>
			</span>
		</a>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
			<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'education-resource-hub' ); ?></span>
			<span class="menu-toggle-lines" aria-hidden="true"></span>
		</button>

		<nav id="primary-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'education-resource-hub' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-list',
					'fallback_cb'    => 'wp_page_menu',
				)
			);
			?>
			<a class="button button-small header-cta" href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>">
				<?php esc_html_e( 'Explore programs', 'education-resource-hub' ); ?>
			</a>
		</nav>
	</div>
</header>
