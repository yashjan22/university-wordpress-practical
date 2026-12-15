<?php
/**
 * Template part for displaying program cards
 *
 * @package University_Programs
 */

$post_id = isset( $args['post_id'] ) ? $args['post_id'] : get_the_ID();

if ( ! $post_id ) {
	return;
}

$post = get_post( $post_id );
if ( ! $post || 'program' !== $post->post_type ) {
	return;
}

// Get meta fields
$academic_year = get_post_meta( $post_id, 'academic_year', true );
$duration = get_post_meta( $post_id, 'duration', true );

// Get program type
$terms = wp_get_post_terms( $post_id, 'program-type' );
$program_type_slug = ! empty( $terms ) ? $terms[0]->slug : '';
$program_type_name = ! empty( $terms ) ? $terms[0]->name : '';
?>

<article class="program-card" id="program-<?php echo esc_attr( $post_id ); ?>">
	<a
		href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"
		class="program-card-link"
		<?php echo program_track_attr( 'link', 'program-card-' . $post->post_name, 'programme-listing', 'componentCard' ); ?>
	>
		<?php if ( has_post_thumbnail( $post_id ) ) : ?>
			<div class="program-card-image">
				<?php echo get_the_post_thumbnail( $post_id, 'program-card', array( 'alt' => get_the_title( $post_id ) ) ); ?>
			</div>
		<?php else : ?>
			<div class="program-card-image program-card-image-placeholder">
				<div class="placeholder-content">
					<span class="placeholder-icon">📚</span>
				</div>
			</div>
		<?php endif; ?>

		<div class="program-card-content">
			<h3 class="program-card-title"><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>

			<?php if ( $program_type_name ) : ?>
				<span class="program-card-type"><?php echo esc_html( $program_type_name ); ?></span>
			<?php endif; ?>

			<div class="program-card-meta">
				<?php if ( $academic_year ) : ?>
					<span class="program-card-academic-year">
						<strong>Year:</strong> <?php echo esc_html( $academic_year ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $duration ) : ?>
					<span class="program-card-duration">
						<strong>Duration:</strong> <?php echo esc_html( $duration ); ?>
					</span>
				<?php endif; ?>
			</div>

			<?php if ( has_excerpt( $post_id ) ) : ?>
				<div class="program-card-excerpt">
					<?php echo wp_kses_post( get_the_excerpt( $post_id ) ); ?>
				</div>
			<?php endif; ?>

			<span class="program-card-link-text">Learn More →</span>
		</div>
	</a>
</article>