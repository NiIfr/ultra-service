<?php
/**
 * Single post template.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main">
<?php if ( ! ultra_service_elementor_location( 'single' ) ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'section' ); ?>>
			<div class="container narrow">
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					<div class="entry-meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="entry-thumbnail">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</div>
		</article>
		<?php
	endwhile;
	?>
<?php endif; ?>
</main>

<?php
get_footer();
