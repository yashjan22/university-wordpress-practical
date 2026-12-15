<?php
/** All programmes listing page. */
get_header();

$undergraduate_programs = array();
$postgraduate_programs  = array();

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		$terms = wp_get_post_terms( get_the_ID(), 'program-type' );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) && 'undergraduate' === $terms[0]->slug ) {
			$undergraduate_programs[] = get_the_ID();
		} elseif ( ! empty( $terms ) && ! is_wp_error( $terms ) && 'postgraduate' === $terms[0]->slug ) {
			$postgraduate_programs[] = get_the_ID();
		}
	}
	wp_reset_postdata();
}
?>
<main id="primary" class="programme-landing">
	<section class="page-title"><h1>Our Programmes</h1></section>
	<section class="programme-section"><div class="programme-inner">
		<p class="intro">Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!</p>
		<nav class="programme-filters" aria-label="Programme filters">
			<a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>" class="active" <?php echo program_track_attr( 'link', 'filter-all', 'programme-listing', 'componentFilterButton' ); ?>>All</a>
			<a href="<?php echo esc_url( home_url( '/programmes/undergraduate/' ) ); ?>" <?php echo program_track_attr( 'link', 'filter-undergraduate', 'programme-listing', 'componentFilterButton' ); ?>>Undergraduate</a>
			<a href="<?php echo esc_url( home_url( '/programmes/postgraduate/' ) ); ?>" <?php echo program_track_attr( 'link', 'filter-postgraduate', 'programme-listing', 'componentFilterButton' ); ?>>Postgraduate</a>
		</nav>
		<?php $all_program_ids = array_merge( $undergraduate_programs, $postgraduate_programs ); ?>
		<?php if ( ! empty( $all_program_ids ) ) : ?><div class="cards programme-all-cards">
			<?php foreach ( $all_program_ids as $program_id ) : ?>
				<?php get_template_part( 'template-parts/program-card', null, array( 'post_id' => $program_id ) ); ?>
			<?php endforeach; ?>
		</div><?php endif; ?>
		<?php if ( empty( $undergraduate_programs ) && empty( $postgraduate_programs ) ) : ?><p class="intro">No programmes found.</p><?php endif; ?>
	</div></section>
</main>
<?php get_footer();
