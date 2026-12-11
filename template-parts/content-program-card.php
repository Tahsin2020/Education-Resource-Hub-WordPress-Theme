<?php
/**
 * Program archive card.
 *
 * @package Education_Resource_Hub
 */
?>
<article <?php post_class( 'program-card' ); ?>>
	<div class="card-topline">
		<span><?php echo esc_html( get_the_terms( get_the_ID(), 'program_area' ) ? join( ', ', wp_list_pluck( get_the_terms( get_the_ID(), 'program_area' ), 'name' ) ) : __( 'Program', 'education-resource-hub' ) ); ?></span>
		<span aria-hidden="true">↗</span>
	</div>
	<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Explore program', 'education-resource-hub' ); ?> <span aria-hidden="true">→</span></a>
</article>
