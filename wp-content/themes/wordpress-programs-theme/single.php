<?php
/**
 * The template for displaying single program posts
 *
 * @package University_Programs
 */

get_header();
?>

<main id="primary" class="site-main single-program">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();

			// Breadcrumbs
			echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
			echo '<a href="' . esc_url( home_url( '/' ) ) . '" ' . program_track_attr( 'link', 'home', 'breadcrumb', 'componentLink' ) . '>Home</a>';
			echo ' / ';
			echo '<a href="' . esc_url( home_url( '/programmes/' ) ) . '" ' . program_track_attr( 'link', 'all-programmes', 'breadcrumb', 'componentLink' ) . '>All Programmes</a>';
			echo ' / ';

			// Get program type
			$terms = wp_get_post_terms( get_the_ID(), 'program-type' );
			if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				$term = $terms[0];
				echo '<a href="' . esc_url( get_term_link( $term ) ) . '" ' . program_track_attr( 'link', 'program-type-' . $term->slug, 'breadcrumb', 'componentLink' ) . '>' . esc_html( $term->name ) . '</a>';
				echo ' / ';
			}
			echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
			echo '</nav>';
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<?php
					// Featured image
					if ( has_post_thumbnail() ) :
						?>
						<div class="program-featured-image">
							<?php the_post_thumbnail( 'program-featured', array( 'alt' => get_the_title() ) ); ?>
						</div>
						<?php
					endif;
					?>

					<h1 class="entry-title"><?php the_title(); ?></h1>

					<div class="program-meta">
						<?php
						// Program type with link
						if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
							foreach ( $terms as $term ) :
								?>
								<span class="program-type-badge">
									<a href="<?php echo esc_url( get_term_link( $term ) ); ?>" <?php echo program_track_attr( 'link', 'program-type-badge-' . $term->slug, 'programme-overview', 'componentLink' ); ?>>
										<?php echo esc_html( $term->name ); ?>
									</a>
								</span>
								<?php
							endforeach;
						endif;

						// Academic year
						$academic_year = get_post_meta( get_the_ID(), 'academic_year', true );
						if ( $academic_year ) :
							?>
							<span class="program-academic-year">
								<strong>Academic Year:</strong> <?php echo esc_html( $academic_year ); ?>
							</span>
							<?php
						endif;

						// Duration
						$duration = get_post_meta( get_the_ID(), 'duration', true );
						if ( $duration ) :
							?>
							<span class="program-duration">
								<strong>Duration:</strong> <?php echo esc_html( $duration ); ?>
							</span>
							<?php
						endif;
						?>
					</div>
				</header>

				<div class="entry-content">
					<?php
					the_content();

					// Content sections (repeater)
					$content_sections = get_post_meta( get_the_ID(), 'content_sections', true );
					if ( is_array( $content_sections ) && ! empty( $content_sections ) ) :
						?>
						<div class="content-sections">
							<?php foreach ( $content_sections as $section ) : ?>
								<div class="content-section">
									<?php if ( ! empty( $section['title'] ) ) : ?>
										<h2 class="section-title"><?php echo esc_html( $section['title'] ); ?></h2>
									<?php endif; ?>

									<?php if ( ! empty( $section['image'] ) ) : ?>
										<div class="section-image">
											<?php echo wp_get_attachment_image( $section['image'], 'large' ); ?>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $section['description'] ) ) : ?>
										<div class="section-description">
											<?php echo wp_kses_post( wpautop( $section['description'] ) ); ?>
										</div>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
						<?php
					endif;
					?>
				</div>

				<footer class="entry-footer">
					<div class="program-actions">
						<a
							href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"
							class="btn btn-secondary back-to-programmes"
							<?php echo program_track_attr( 'link', 'back-to-programmes', 'programme-overview', 'componentLink' ); ?>
						>
							← Back to Programmes
						</a>

						<div class="program-cta-buttons">
							<a
								href="#interest-form"
								class="btn btn-primary apply-now"
								data-open-interest-form="true"
								<?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); ?>
							>
								Apply Now
							</a>

							<button
								type="button"
								class="btn btn-outline enquire-now"
								data-open-interest-form="true"
								<?php echo program_track_attr( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' ); ?>
								onclick="alert('Enquiry form would open here')"
							>
								Enquire Now
							</button>
						</div>
					</div>
				</footer>
			</article>

		<?php endwhile; ?>
	</div>
</main>

<?php get_template_part( 'template-parts/interest-form' ); ?>
<?php
get_footer();
