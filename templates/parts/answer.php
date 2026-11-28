<?php
/**
 * Quick answer box.
 *
 * Override: copy to <theme>/eeat-post-template/parts/answer.php.
 *
 * @package HelloSatya\EEATPostTemplate
 *
 * @var array $args { @type array $data Data::for_post(). }
 */

defined( 'ABSPATH' ) || exit;
?>
<aside class="eeat-pt-answer" aria-label="<?php esc_attr_e( 'Quick answer', 'eeat-post-template' ); ?>">
	<p><strong class="eeat-pt-answer__label"><?php esc_html_e( 'Quick answer:', 'eeat-post-template' ); ?></strong> <?php echo esc_html( $args['data']['answer'] ); ?></p>
</aside>
