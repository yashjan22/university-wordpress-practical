<?php
/** Undergraduate and postgraduate programme type landing pages. */
get_header();
$term = get_queried_object();
$is_undergraduate = 'undergraduate' === $term->slug;
?>
<main id="primary" class="programme-landing">
	<section class="page-title"><h1><?php echo esc_html( $is_undergraduate ? 'Undergraduate Programmes' : $term->name . ' Programmes' ); ?></h1></section>
	<section class="programme-section"><div class="programme-inner">
		<p class="intro"><?php echo esc_html( $is_undergraduate ? 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!' : 'Explore advanced study opportunities designed for your next step.' ); ?></p>
		<div class="cards">
			<?php if ( $is_undergraduate ) : ?>
			<article class="programme-card"><img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=85" alt="University campus framed by a window and green trees"><div class="card-copy"><h2>Bachelor of Computer<br>Applications (BCA)</h2><div class="rule"></div><p>Learn programming, software development, and modern technologies through practical, industry-focused education.</p></div></article>
			<article class="programme-card"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=85" alt="Two students working together at a computer"><div class="card-copy"><h2>Bachelor of Engineering (B.E.)</h2><div class="rule"></div><p>Gain technical knowledge and practical engineering skills to solve real-world challenges.</p></div></article>
			<?php else : ?>
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article class="programme-card"><div class="card-copy"><h2><?php the_title(); ?></h2><div class="rule"></div><p><?php echo esc_html( get_the_excerpt() ); ?></p></div></article>
			<?php endwhile; else : ?><p class="intro">No programmes found.</p><?php endif; ?>
			<?php endif; ?>
		</div>
	</div></section>
</main>
<?php get_footer();
