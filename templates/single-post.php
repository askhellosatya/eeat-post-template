<?php
/**
 * Single post template for classic themes (Placement: Replace the single post template).
 *
 * Uses the theme's header and footer; everything between them comes from the
 * plugin. Block themes use the block template from src/Blocks/Blocks.php instead.
 *
 * Override: copy to <theme>/eeat-post-template/single-post.php.
 *
 * @package HelloSatya\EEATPostTemplate
 */

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\Frontend\Frontend;

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="primary" class="eeat-pt-single">
	<?php
	while ( have_posts() ) :
		the_post();
		$eeat_pt_post_id = get_the_ID();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'eeat-pt-article' ); ?>>
			<header class="eeat-pt-article__header">
				<?php
				$eeat_pt_categories = get_the_category_list( ', ' );
				if ( $eeat_pt_categories ) {
					echo '<p class="eeat-pt-article__categories">' . wp_kses_post( $eeat_pt_categories ) . '</p>';
				}
				the_title( '<h1 class="eeat-pt-article__title">', '</h1>' );
				echo wp_kses( Frontend::render_part( 'byline', $eeat_pt_post_id ), Api::allowed_html() );
				?>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="eeat-pt-article__image">
					<?php the_post_thumbnail( 'large' ); ?>
				</figure>
			<?php endif; ?>

			<?php
			echo wp_kses( Frontend::render_part( 'answer', $eeat_pt_post_id ) . Frontend::render_part( 'disclosure', $eeat_pt_post_id ), Api::allowed_html() );
			?>

			<div class="eeat-pt-article__content entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<?php echo wp_kses( Frontend::render_group( 'bottom', $eeat_pt_post_id ), Api::allowed_html() ); ?>

			<?php
			$eeat_pt_tags = get_the_tag_list( '', ', ' );
			if ( $eeat_pt_tags && ! is_wp_error( $eeat_pt_tags ) ) {
				echo '<p class="eeat-pt-article__tags">' . wp_kses_post( $eeat_pt_tags ) . '</p>';
			}
			?>
		</article>

		<?php
		the_post_navigation();

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();
