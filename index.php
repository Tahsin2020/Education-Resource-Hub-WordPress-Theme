<?php
/**
 * Main fallback template and posts index.
 *
 * @package Education_Resource_Hub
 */
get_header();
?>
<main id="main-content" class="page-main">
	<section class="page-hero"><div class="container"><p class="eyebrow"><?php esc_html_e( 'Stories and updates', 'education-resource-hub' ); ?></p><h1><?php echo is_home() ? esc_html__( 'News and perspectives', 'education-resource-hub' ) : esc_html__( 'Explore', 'education-resource-hub' ); ?></h1></div></section>
	<section class="section-pad"><div class="container news-grid">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'news-card' ); ?>>
				<a class="news-card-link" href="<?php the_permalink(); ?>">
					<div class="news-image"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); } else { echo '<div class="news-placeholder" aria-hidden="true">✳</div>'; } ?></div>
					<div class="news-meta"><?php echo esc_html( get_the_date() ); ?></div>
					<h2><?php the_title(); ?></h2><p><?php echo esc_html( get_the_excerpt() ); ?></p>
					<span class="text-link"><?php esc_html_e( 'Read more', 'education-resource-hub' ); ?> →</span>
				</a>
			</article>
		<?php endwhile; the_posts_pagination(); else : ?><p><?php esc_html_e( 'No content found.', 'education-resource-hub' ); ?></p><?php endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
