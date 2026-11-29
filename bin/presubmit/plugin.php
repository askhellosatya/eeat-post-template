<?php
/**
 * What the pre-submission runtime check exercises in THIS plugin. The only
 * file in bin/presubmit/ to edit for your plugin; runtime.php does the rest.
 *
 * Every key is optional. Callbacks run on a clean site with WP_DEBUG, as the
 * administrator, after activation. Callbacks that return text add it to the
 * results line as "key=value" pairs.
 *
 * The check runs as a script, not an admin page request, so is_admin() is
 * false while the plugin loads. If the plugin starts its admin parts only under
 * is_admin() (most do), start them in 'setup', or the Dashboard and own-screen
 * checks see no admin hooks and pass without checking anything.
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the plugin.
 */

return array(
	// Start of the plugin's option, transient, cron hook and table names (after
	// the table prefix). Default: the Text Domain with "-" replaced by "_".
	'prefix'            => 'eeat_pt',

	// Runs first: start the admin parts (see above) and create a post with
	// E-E-A-T details for the block to show.
	'setup'             => static function () {
		new HelloSatya\EEATPostTemplate\Admin\Admin(); // Plugin.php starts it only in wp-admin.
		new HelloSatya\EEATPostTemplate\Admin\PostFields();
		new HelloSatya\EEATPostTemplate\Admin\AuthorFields();

		$post_id = wp_insert_post(
			array(
				'post_status'  => 'publish',
				'post_title'   => 'A post with E-E-A-T details & more',
				// Headings for the table of contents, and the section block inside the
				// post itself: rendering it must not render the post again (recursion).
				'post_content' => '<!-- wp:heading --><h2 class="wp-block-heading">First part</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Body.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">Second part</h2><!-- /wp:heading --><!-- wp:hs-eeat-single-post-template/section {"part":"toc"} /--><!-- wp:hs-eeat-single-post-template/section {"part":"all"} /-->',
				'post_author'  => get_current_user_id(),
			)
		);
		update_post_meta( $post_id, '_eeat_pt_quick_answer', 'Short summary.' );
		update_post_meta( $post_id, '_eeat_pt_faq', array( array( 'q' => 'Question?', 'a' => 'Answer.' ) ) );
		update_post_meta( $post_id, '_eeat_pt_sources', 'Docs | https://developer.wordpress.org/' );
		$GLOBALS['post'] = get_post( $post_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- The block reads the current post.
	},

	// Rendered on the front end: block markup and/or shortcodes.
	'render'            => array(
		'<!-- wp:hs-eeat-single-post-template/section {"part":"header"} /-->',
		'<!-- wp:hs-eeat-single-post-template/section {"part":"all"} /-->',
		'<!-- wp:hs-eeat-single-post-template/section {"part":"sidebar"} /-->',
		'<!-- wp:post-content /-->',
	),

	// Extra checks on the rendered HTML.
	'check_render'      => static function ( $html ) {
		return 'header=' . substr_count( $html, 'class="eeat-pt-header ' )
			. ' summary=' . substr_count( $html, 'class="eeat-pt-summary"' )
			. ' faq=' . substr_count( $html, 'class="eeat-pt-faq"' )
			. ' share=' . substr_count( $html, 'eeat-pt-share__list' )
			. ' svg=' . substr_count( $html, '<svg' )
			. ' toc_links=' . substr_count( $html, 'href="#first-part"' );
	},

	// Prints the settings page (remove the key if the plugin has none).
	'settings_page'     => static function () {
		$GLOBALS['plugin_page'] = HelloSatya\EEATPostTemplate\Admin\Settings::PAGE;
		$settings               = new HelloSatya\EEATPostTemplate\Admin\Settings();
		$settings->register_settings();
		$settings->render_page();
	},

	// The plugin's own admin screen, where its assets must load: a screen id
	// (for a settings page the id is also the admin_enqueue_scripts hook
	// suffix), or array( 'id' => 'edit-my_post_type', 'hook' => 'edit.php' ).
	'own_screen'        => 'settings_page_eeat_pt_settings',

	// Before uninstall: tick "Delete data on uninstall".
	'before_uninstall'  => static function () {
		$options                = (array) get_option( 'eeat_pt_settings', array() );
		$options['delete_data'] = 1;
		update_option( 'eeat_pt_settings', $options );
	},

	// After uninstall: leftovers the prefix scan can't see (post and user meta).
	'after_uninstall'   => static function () {
		global $wpdb;
		$left = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key LIKE '\\_eeat\\_pt\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- One-off check.
		return 'post_meta_left=' . $left;
	},
);
