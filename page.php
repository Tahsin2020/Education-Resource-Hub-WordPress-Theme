<?php
/**
 * Static page template.
 *
 * @package Education_Resource_Hub
 */
get_header();
?>
<main id="main-content" class="page-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-hero"><div class="container narrow-container"><p class="eyebrow"><?php esc_html_e( 'Education Resource Hub', 'education-resource-hub' ); ?></p><h1><?php the_title(); ?></h1></div></header>
		<article <?php post_class( 'container content-container single-content' ); ?>><div class="entry-content"><?php the_content(); ?></div></article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
