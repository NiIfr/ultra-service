<?php
/**
 * Single project template.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();

		$url       = get_post_meta( get_the_ID(), '_ultra_project_url', true );
		$year      = get_post_meta( get_the_ID(), '_ultra_project_year', true );
		$client_id = (int) get_post_meta( get_the_ID(), '_ultra_project_client', true );
		$client    = $client_id && 'ultra_client' === get_post_type( $client_id ) ? get_the_title( $client_id ) : '';
		$terms     = get_the_terms( get_the_ID(), 'ultra_project_cat' );
		?>
		<article <?php post_class( 'section' ); ?>>
			<div class="container narrow">
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					<?php if ( has_excerpt() ) : ?>
						<p class="entry-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="entry-thumbnail">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<dl class="project-meta">
					<?php if ( $client ) : ?>
						<div><dt><?php esc_html_e( 'مشتری', 'ultra-service' ); ?></dt><dd><?php echo esc_html( $client ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $year ) : ?>
						<div><dt><?php esc_html_e( 'سال', 'ultra-service' ); ?></dt><dd><?php echo esc_html( $year ); ?></dd></div>
					<?php endif; ?>
					<?php if ( is_array( $terms ) && $terms ) : ?>
						<div><dt><?php esc_html_e( 'دسته‌بندی', 'ultra-service' ); ?></dt><dd><?php echo esc_html( implode( '، ', wp_list_pluck( $terms, 'name' ) ) ); ?></dd></div>
					<?php endif; ?>
				</dl>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<?php if ( $url ) : ?>
					<p>
						<a class="btn" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer nofollow"><?php esc_html_e( 'مشاهده سایت', 'ultra-service' ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		</article>
		<?php
	endwhile;
	?>

	<?php get_template_part( 'template-parts/cta' ); ?>
</main>

<?php
get_footer();
