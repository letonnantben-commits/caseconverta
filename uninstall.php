<?php
/**
 * Removes plugin data on uninstall.
 *
 * @package CaseConverta
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'caseconverta_settings' );
delete_post_meta_by_key( '_caseconverta_hidden_tools' );
