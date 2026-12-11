<?php
/**
 * Front page template.
 *
 * @package Education_Resource_Hub
 */
get_header();
?>
<main id="main-content">
	<section class="hero">
		<div class="container hero-grid">
			<div class="hero-content">
				<p class="eyebrow"><?php esc_html_e( 'A place to learn and grow', 'education-resource-hub' ); ?></p>
				<h1><?php esc_html_e( 'Education opens doors to a better future.', 'education-resource-hub' ); ?></h1>
				<p class="hero-lede"><?php esc_html_e( 'Discover programs, explore new ideas, and connect with a community committed to making a difference through education.', 'education-resource-hub' ); ?></p>
				<div class="hero-actions">
					<a class="button" href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>"><?php esc_html_e( 'Explore programs', 'education-resource-hub' ); ?></a>
					<a class="text-link" href="#about"><?php esc_html_e( 'Learn about us', 'education-resource-hub' ); ?> <span aria-hidden="true">→</span></a>
				</div>
				<div class="hero-note"><span class="note-dot" aria-hidden="true"></span><?php esc_html_e( 'Curiosity today. Possibility tomorrow.', 'education-resource-hub' ); ?></div>
			</div>
			<div class="hero-visual" aria-label="<?php esc_attr_e( 'Abstract illustration representing learning and collaboration', 'education-resource-hub' ); ?>">
				<div class="visual-orbit orbit-one"></div>
				<div class="visual-orbit orbit-two"></div>
				<div class="visual-card visual-card-main">
					<span class="visual-icon">✳</span>
					<strong><?php esc_html_e( 'Ideas into impact', 'education-resource-hub' ); ?></strong>
					<small><?php esc_html_e( 'Learning without limits', 'education-resource-hub' ); ?></small>
				</div>
				<div class="visual-card visual-card-small">
					<span class="mini-stat">01</span>
					<span><?php esc_html_e( 'Explore a new path', 'education-resource-hub' ); ?></span>
				</div>
				<div class="visual-spark spark-one">✦</div>
				<div class="visual-spark spark-two">✧</div>
			</div>
		</div>
	</section>

	<section id="about" class="intro-section section-pad">
		<div class="container intro-grid">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Our approach', 'education-resource-hub' ); ?></p>
				<h2><?php esc_html_e( 'Learning that makes a difference.', 'education-resource-hub' ); ?></h2>
			</div>
			<div class="intro-copy">
				<p><?php esc_html_e( 'We bring people and ideas together to create meaningful learning experiences. Whether you are beginning your journey or building on years of experience, there is room to discover what comes next.', 'education-resource-hub' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>"><?php esc_html_e( 'Find your program', 'education-resource-hub' ); ?> <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section class="program-section section-pad">
		<div class="container">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'Find your direction', 'education-resource-hub' ); ?></p>
					<h2><?php esc_html_e( 'Explore our programs', 'education-resource-hub' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>"><?php esc_html_e( 'View all programs', 'education-resource-hub' ); ?> <span aria-hidden="true">→</span></a>
			</div>
			<div class="card-grid">
				<?php
				$programs = new WP_Query(
					array(
						'post_type'      => 'program',
						'posts_per_page' => 3,
						'post_status'    => 'publish',
					)
				);
				if ( $programs->have_posts() ) :
					while ( $programs->have_posts() ) :
						$programs->the_post();
						get_template_part( 'template-parts/content', 'program-card' );
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<article class="program-card sample-card">
						<div class="card-topline"><span><?php esc_html_e( 'Featured area', 'education-resource-hub' ); ?></span><span aria-hidden="true">↗</span></div>
						<h3><?php esc_html_e( 'Teaching and Learning', 'education-resource-hub' ); ?></h3>
						<p><?php esc_html_e( 'Explore approaches that support engaging, inclusive, and effective learning.', 'education-resource-hub' ); ?></p>
						<span class="card-link"><?php esc_html_e( 'Add programs in WordPress Admin', 'education-resource-hub' ); ?></span>
					</article>
					<article class="program-card sample-card accent-card">
						<div class="card-topline"><span><?php esc_html_e( 'Featured area', 'education-resource-hub' ); ?></span><span aria-hidden="true">↗</span></div>
						<h3><?php esc_html_e( 'Educational Research', 'education-resource-hub' ); ?></h3>
						<p><?php esc_html_e( 'Connect research, evidence, and practice to address important questions.', 'education-resource-hub' ); ?></p>
						<span class="card-link"><?php esc_html_e( 'Dynamic content appears here', 'education-resource-hub' ); ?></span>
					</article>
					<article class="program-card sample-card">
						<div class="card-topline"><span><?php esc_html_e( 'Featured area', 'education-resource-hub' ); ?></span><span aria-hidden="true">↗</span></div>
						<h3><?php esc_html_e( 'Community Engagement', 'education-resource-hub' ); ?></h3>
						<p><?php esc_html_e( 'Build partnerships and create opportunities for learning beyond the classroom.', 'education-resource-hub' ); ?></p>
						<span class="card-link"><?php esc_html_e( 'Create your first program', 'education-resource-hub' ); ?></span>
					</article>
					<?php
				endif;
				?>
			</div>
		</div>
	</section>

	<section class="feature-band">
		<div class="container feature-band-inner">
			<div>
				<p class="eyebrow eyebrow-light"><?php esc_html_e( 'Ideas worth sharing', 'education-resource-hub' ); ?></p>
				<h2><?php esc_html_e( 'Curiosity grows when we learn together.', 'education-resource-hub' ); ?></h2>
			</div>
			<a class="button button-light" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Read the latest', 'education-resource-hub' ); ?></a>
		</div>
	</section>

	<section class="news-section section-pad">
		<div class="container">
			<div class="section-heading">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'From our community', 'education-resource-hub' ); ?></p>
					<h2><?php esc_html_e( 'News and perspectives', 'education-resource-hub' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'All stories', 'education-resource-hub' ); ?> <span aria-hidden="true">→</span></a>
			</div>
			<div class="news-grid">
				<?php
				$news = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 2,
						'post_status'    => 'publish',
					)
				);
				if ( $news->have_posts() ) :
					while ( $news->have_posts() ) :
						$news->the_post();
						?>
						<article <?php post_class( 'news-card' ); ?>>
							<a class="news-card-link" href="<?php the_permalink(); ?>">
								<div class="news-image">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
									<?php else : ?>
										<div class="news-placeholder" aria-hidden="true">✳</div>
									<?php endif; ?>
								</div>
								<div class="news-meta"><?php echo esc_html( get_the_date() ); ?> <span aria-hidden="true">•</span> <?php the_category( ', ' ); ?></div>
								<h3><?php the_title(); ?></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<span class="text-link"><?php esc_html_e( 'Read story', 'education-resource-hub' ); ?> <span aria-hidden="true">→</span></span>
							</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<article class="news-card news-empty"><div class="news-placeholder" aria-hidden="true">✳</div><div class="news-meta"><?php esc_html_e( 'News and updates', 'education-resource-hub' ); ?></div><h3><?php esc_html_e( 'Share what is happening in your community.', 'education-resource-hub' ); ?></h3><p><?php esc_html_e( 'Publish a WordPress post and it will appear in this section automatically.', 'education-resource-hub' ); ?></p></article>
					<article class="news-card news-empty"><div class="news-placeholder news-placeholder-alt" aria-hidden="true">✦</div><div class="news-meta"><?php esc_html_e( 'Ideas and perspectives', 'education-resource-hub' ); ?></div><h3><?php esc_html_e( 'Make space for new perspectives.', 'education-resource-hub' ); ?></h3><p><?php esc_html_e( 'Use featured images and excerpts to create engaging editorial cards.', 'education-resource-hub' ); ?></p></article>
					<?php
				endif;
				?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
