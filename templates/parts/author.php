<?php
/**
 * Author box: photo, name, job title, credentials, bio, expertise and profile links.
 *
 * Override: copy to <theme>/eeat-post-template/parts/author.php.
 *
 * @package HelloSatya\EEATPostTemplate
 *
 * @var array $args { @type array $data Data::for_post(). }
 */

use HelloSatya\EEATPostTemplate\Data;

defined( 'ABSPATH' ) || exit;

$eeat_pt_author     = $args['data']['author'];
$eeat_pt_heading_id = 'eeat-pt-author-' . (int) $args['data']['post_id'];
?>
<section class="eeat-pt-author" aria-labelledby="<?php echo esc_attr( $eeat_pt_heading_id ); ?>">
	<?php if ( '' !== $eeat_pt_author['avatar'] ) : ?>
		<img class="eeat-pt-author__avatar" src="<?php echo esc_url( $eeat_pt_author['avatar'] ); ?>" alt="" width="96" height="96" loading="lazy" decoding="async">
	<?php endif; ?>
	<div class="eeat-pt-author__body">
		<p class="eeat-pt-author__eyebrow"><?php esc_html_e( 'About the author', 'eeat-post-template' ); ?></p>
		<h2 class="eeat-pt-author__name" id="<?php echo esc_attr( $eeat_pt_heading_id ); ?>">
			<a href="<?php echo esc_url( '' !== $eeat_pt_author['website'] ? $eeat_pt_author['website'] : $eeat_pt_author['archive_url'] ); ?>"><?php echo esc_html( $eeat_pt_author['name'] ); ?></a>
		</h2>
		<?php if ( '' !== $eeat_pt_author['job_title'] ) : ?>
			<p class="eeat-pt-author__role"><?php echo esc_html( $eeat_pt_author['job_title'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $eeat_pt_author['credentials'] ) : ?>
			<p class="eeat-pt-author__credentials"><?php echo esc_html( $eeat_pt_author['credentials'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $eeat_pt_author['bio'] ) : ?>
			<div class="eeat-pt-author__bio"><?php echo wp_kses_post( wpautop( $eeat_pt_author['bio'] ) ); ?></div>
		<?php endif; ?>
		<?php if ( $eeat_pt_author['expertise'] ) : ?>
			<p class="eeat-pt-author__expertise">
				<span class="screen-reader-text"><?php esc_html_e( 'Expertise:', 'eeat-post-template' ); ?></span>
				<?php foreach ( $eeat_pt_author['expertise'] as $eeat_pt_topic ) : ?>
					<span class="eeat-pt-author__topic"><?php echo esc_html( $eeat_pt_topic ); ?></span>
				<?php endforeach; ?>
			</p>
		<?php endif; ?>
		<ul class="eeat-pt-author__links">
			<?php foreach ( $eeat_pt_author['profiles'] as $eeat_pt_profile ) : ?>
				<li><a href="<?php echo esc_url( $eeat_pt_profile ); ?>" rel="me"><?php echo esc_html( Data::url_label( $eeat_pt_profile ) ); ?></a></li>
			<?php endforeach; ?>
			<li>
				<a href="<?php echo esc_url( $eeat_pt_author['archive_url'] ); ?>">
					<?php
					/* translators: %s: author name. */
					echo esc_html( sprintf( __( 'More posts by %s', 'eeat-post-template' ), $eeat_pt_author['name'] ) );
					?>
				</a>
			</li>
		</ul>
	</div>
</section>
