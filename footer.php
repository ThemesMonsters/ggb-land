<?php
/**
 * Theme footer.
 *
 * @package LastLanding
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
<footer class="site-footer">
	<div class="container py-5">
		<div class="row g-4">
			<div class="col-lg-4">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="brand d-inline-flex align-items-center gap-2 text-decoration-none">
					<span class="brand-mark">
						<?php if (file_exists(get_template_directory() . '/assets/logo.png')) : ?>
							<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo.png'); ?>" alt="<?php bloginfo('name'); ?>">
						<?php else : ?>
						<?php endif; ?>
					</span>
					<span class="brand-name">Visual Booker</span>
				</a>
				<p class="text-muted mt-3 small" style="max-width:320px">
					The visual booking plugin for WordPress. Built for 50+ industries.
				</p>
			</div>

			<?php for ($i = 1; $i <= 4; $i++) : ?>
				<div class="col-6 col-lg-2">
					<?php if (is_active_sidebar('footer-' . $i)) : ?>
						<?php dynamic_sidebar('footer-' . $i); ?>
					<?php endif; ?>
				</div>
			<?php endfor; ?>
		</div>

		<div class="border-top mt-4 pt-4 d-flex flex-wrap justify-content-between gap-2 small text-muted">
			<span><?php echo esc_html(date_i18n('Y')); ?> &copy; <?php bloginfo('name'); ?></span>
			<span>Crafted by Real People at <a href="https://gogetthemes.com/" title="WordPress Themes and Custom WordPress Plugins">GoGetThemes.com</a></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
