<?php
/**
 * Program archive.
 *
 * @package Education_Resource_Hub
 */
get_header();
?>
<main id="main-content" class="page-main">
	<section class="page-hero">
		<div class="container">
			<p class="eyebrow"><?php esc_html_e( 'Discover what is possible', 'education-resource-hub' ); ?></p>
			<h1><?php post_type_archive_title(); ?></h1>
			<p><?php esc_html_e( 'Explore learning opportunities and find a path that fits your interests and goals.', 'education-resource-hub' ); ?></p>
		</div>
	</section>
	<section class="section-pad">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="card-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'program-card' );
					endwhile;
					?>
				</div>
				<div class="pagination"><?php the_posts_pagination(); ?></div>
			<?php else : ?>
				<div class="empty-state"><h2><?php esc_html_e( 'Programs are coming soon.', 'education-resource-hub' ); ?></h2><p><?php esc_html_e( 'Add a Program from the WordPress dashboard to populate this page.', 'education-resource-hub' ); ?></p></div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
