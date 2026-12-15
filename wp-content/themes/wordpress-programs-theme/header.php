<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'university-programs' ); ?></a>
	<header class="site-header" id="masthead">
		<div class="header-main container">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="University of Aberdeen Mumbai home">
				<img class="brand-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Logo - Primary Stacked.png' ); ?>" alt="University of Aberdeen Mumbai">
			</a>
			<button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"><span></span><span></span><span></span></button>
			<nav class="main-nav" aria-label="Main navigation">
				<a href="#programmes">Study</a>
				<a href="#careers">Admission</a>
				<a href="#careers">About Us</a>
				<a href="#footer">Alumni</a>
				<a href="#footer">Contact Us</a>
				<a class="apply-button" href="#interest-form" data-open-interest-form="true">Apply Now</a>
			</nav>
		</div>
		<div class="header-sub"><div class="container"><a href="https://www.abdn.ac.uk/" target="_blank" rel="noopener">University of Aberdeen UK</a></div></div>
	</header>
