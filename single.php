<?php
/**
 * Single post template.
 *
 * @package Education_Resource_Hub
 */
get_header();
?>
<main id="main-content" class="page-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="page-hero">
			<div class="container narrow-container">
				<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
				<h1><?php the_title(); ?></h1>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			</div>
		</header>
		<article <?php post_class( 'container content-container single-content' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?><div class="single-featured-image"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<div class="post-navigation"><?php the_post_navigation(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
