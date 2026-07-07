<?php
/**
 * Theme header.
 *
 * @package LastLanding
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="site-header" class="site-header">
	<nav class="ggt-container d-flex align-items-center justify-content-between py-3">
		<a href="<?php echo esc_url(home_url('/')); ?>" class="brand d-flex align-items-center gap-2 text-decoration-none">
			<span class="brand-mark">
				<?php if (file_exists(get_template_directory() . '/assets/logo.png')) : ?>
					<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo.png'); ?>" alt="<?php bloginfo('name'); ?>">
				<?php else : ?>
					<i class="bi bi-grid-3x3-gap-fill"></i>
				<?php endif; ?>
			</span>
			<span class="brand-name">Visual Booker</span>
		</a>

		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-links d-none d-lg-flex align-items-center gap-1 list-unstyled m-0',
				'fallback_cb'    => false,
			)
		);
		?>

		<div class="d-flex align-items-center gap-2">
			<?php if (is_active_sidebar('header-widget')) : ?>
				<?php dynamic_sidebar('header-widget'); ?>
			<?php else : ?>
				<a href="#pricing" class="btn btn-brand d-none d-sm-inline-flex">
					<i class="bi bi-download me-2"></i> <?php esc_html_e('Get the plugin', 'last-landing'); ?>
				</a>
			<?php endif; ?>
			<button class="btn btn-light d-lg-none" id="menuBtn" aria-label="<?php esc_attr_e('Menu', 'last-landing'); ?>"><i class="bi bi-list"></i></button>
		</div>
	</nav>

	<div class="mobile-menu" id="mobileMenu">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'list-unstyled m-0',
				'fallback_cb'    => false,
			)
		);
		?>
	</div>
</header>
