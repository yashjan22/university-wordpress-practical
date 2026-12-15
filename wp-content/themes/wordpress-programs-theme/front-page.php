<?php
/** University of Aberdeen Mumbai homepage. */
get_header();
$programmes_url = get_post_type_archive_link( 'program' ) ?: home_url( '/programmes/' );
?>
<main id="primary">
	<section class="hero" aria-label="University highlights">
		<div class="hero-slides">
			<div class="hero-slide active" style="--hero-image:url('https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=2000&q=85')"></div>
			<div class="hero-slide" style="--hero-image:url('https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=2000&q=85')"></div>
			<div class="hero-slide" style="--hero-image:url('https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?auto=format&fit=crop&w=2000&q=85')"></div>
		</div>
		<button class="hero-arrow prev" type="button" aria-label="Previous slide">‹</button><button class="hero-arrow next" type="button" aria-label="Next slide">›</button>
		<div class="hero-content"><h1>Join the University of Aberdeen in India</h1><p>Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable<br class="desktop-break"> world <a href="#programmes" aria-label="Explore programmes">➜</a></p><div class="slider-dots" aria-label="Choose slide"><button class="dot active" type="button" aria-label="Slide 1"></button><button class="dot" type="button" aria-label="Slide 2"></button><button class="dot" type="button" aria-label="Slide 3"></button></div></div>
	</section>
	<section class="careers-section" id="careers"><div class="container"><h2 class="section-heading dark-heading">Careers and Employability</h2><div class="careers-grid"><img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1100&q=85" alt="University students talking together"><div class="careers-copy"><p>At the University of Aberdeen, we prepare students to make a meaningful impact in the world. Gain the knowledge, confidence and practical experience to take your next step.</p><p>Our supportive community and global perspective help you discover opportunities and build a career with purpose.</p><a class="yellow-button" href="#programmes">See More</a></div></div></div></section>
	<section class="programmes-section" id="programmes"><div class="container"><h2 class="section-heading light-heading">Our Programmes</h2><div class="programme-grid">
		<?php $cards = array( array( 'Undergraduate Programmes', 'Begin your journey with a globally respected degree and a community that supports your ambitions.', 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=1000&q=85', home_url( '/programmes/undergraduate/' ) ), array( 'Postgraduate Programmes', 'Develop specialist knowledge and the confidence to lead in a changing world.', 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1000&q=85', home_url( '/programmes/postgraduate/' ) ) ); foreach ( $cards as $card ) : ?>
		<article class="programme-card"><img src="<?php echo esc_url( $card[2] ); ?>" alt="<?php echo esc_attr( $card[0] ); ?>"><div class="card-content"><h3><?php echo esc_html( $card[0] ); ?></h3><p><?php echo esc_html( $card[1] ); ?></p><a href="<?php echo esc_url( $card[3] ); ?>">See More <span>➜</span></a></div></article>
		<?php endforeach; ?>
	</div></div></section>
</main>
<?php get_template_part( 'template-parts/interest-form' ); ?>
<?php get_footer();
