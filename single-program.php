<?php
/**
 * Single program template.
 *
 * @package Education_Resource_Hub
 */
get_header();
?>
<main id="main-content" class="page-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="page-hero">
			<div class="container narrow-container">
				<p class="eyebrow"><?php esc_html_e( 'Program overview', 'education-resource-hub' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
		</section>
		<article <?php post_class( 'container content-container single-content' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-featured-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<a class="text-link back-link" href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>">← <?php esc_html_e( 'Back to all programs', 'education-resource-hub' ); ?></a>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
