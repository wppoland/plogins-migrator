<?php
/**
 * Uninstall cleanup. Removes every option Migrator writes, the working tables
 * of the bundled Reprint code, its cron events and its private working
 * directory (archives and any in-progress job state). Kept on purpose: the
 * shared Reprint options and tables while a standalone Reprint plugin folder
 * exists, and copies already sent to an off-site destination.
 *
 * @package Migrator
 */

declare(strict_types=1);

defined('WP_UNINSTALL_PLUGIN') || exit;

// Migrator streams large backup archives (often gigabytes) in chunks. WP_Filesystem
// reads and writes whole files into memory, which would exhaust it, so this file
// uses direct stream functions by necessity.
// phpcs:disable WordPress.WP.AlternativeFunctions

global $wpdb;

// A bulk delete of both editions uninstalls them in one request, and
// get_plugins() caches its list for the request: the add-on deleted a moment
// ago would still be listed.
wp_cache_delete('plugins', 'plugins');

// Settings from before scheduling moved here from the paid add-on. Both
// editions still read them as a fallback, so while the add-on is on disk,
// active or not, they stay and its own uninstall removes them. Matched on the
// text domain, so a renamed folder still counts.
$migrator_legacy_options = ['migrator_pro_schedule', 'migrator_pro_offsite', 'migrator_pro_last_backup'];
$migrator_paid_installed = in_array('plogins-migrator-pro', array_column(get_plugins(), 'TextDomain'), true);

// The bundled Reprint Server shares its options and its tables with the
// standalone Reprint Server plugin, so they stay while that plugin is on disk.
$migrator_reprint_ours = [] === (glob(rtrim((string) WP_PLUGIN_DIR, '/') . '/reprint-*', GLOB_ONLYDIR) ?: []);

/**
 * Everything stored per site: the options the plugin writes, the three it
 * still reads from before scheduling moved here from the paid add-on, the
 * bundled server's saved user list, and the scheduled backup event under both
 * hook names.
 */
$migrator_clean_site = static function () use ($wpdb, $migrator_legacy_options, $migrator_paid_installed, $migrator_reprint_ours): void {
    foreach ([
        'migrator_export_job',
        'migrator_export_postprocess',
        'migrator_export_compress',
        'migrator_schedule',
        'migrator_offsite',
        'migrator_last_backup',
        'migrator_last_db_backup',
        'migrator_safe_mode_plugins',
    ] as $migrator_option) {
        delete_option($migrator_option);
    }

    if (! $migrator_paid_installed) {
        foreach ($migrator_legacy_options as $migrator_option) {
            delete_option($migrator_option);
        }
    }

    // The user list the bundled server saves per site when another site pulls
    // one site of this network, kept there so the pull can resume.
    if ($migrator_reprint_ours) {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.DirectDatabaseQuery.SchemaChange -- uninstall cleanup of a table the bundled server created, prepared.
        $wpdb->query($wpdb->prepare('DROP TABLE IF EXISTS %i', $wpdb->prefix . 'reprint_users'));
    }

    wp_clear_scheduled_hook('migrator_run_scheduled_backup');
    wp_clear_scheduled_hook('migrator_pro_run_scheduled_backup');
    wp_clear_scheduled_hook('migrator_run_scheduled_db_backup');
    delete_transient('migrator_before_update_backup');
};

if (is_multisite()) {
    foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $migrator_site) {
        switch_to_blog((int) $migrator_site);
        $migrator_clean_site();
        restore_current_blog();
    }
} else {
    $migrator_clean_site();
}

// Pull and Push: the switch, and the bundled Reprint Server's credentials. Those
// options are shared with the standalone Reprint Server plugin, so they stay
// when that plugin is installed and still needs them.
delete_site_option('migrator_reprint_source');
if ($migrator_reprint_ours) {
    $migrator_reprint = static function (): void {
        foreach (['reprint_server_connection_token', 'reprint_server_push_authorized_token_fingerprint', 'reprint_server_public_keys'] as $migrator_option) {
            delete_option($migrator_option);
        }
    };
    if (is_multisite()) {
        foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $migrator_site) {
            switch_to_blog((int) $migrator_site);
            $migrator_reprint();
            restore_current_blog();
        }
        delete_site_option('reprint_server_connection_token');
        delete_site_option('reprint_server_public_keys');
    } else {
        $migrator_reprint();
    }
}

// Reprint keeps its working tables under a fixed name, outside the WordPress
// prefix: the cursor of an interrupted pull, and on the pushed-to side the
// receipts of applied database changes and the staging tables of an unfinished
// push. A standalone Reprint plugin writes the same names, the pull cursors
// included, so all of them stay while one is on disk to resume its own work.
// ponytail: the names carry no site prefix, so a second WordPress sharing this
// database and running its own Reprint would lose these too.
$migrator_drop_like = static function (string $like) use ($wpdb): void {
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- uninstall cleanup, prepared.
    foreach ((array) $wpdb->get_col($wpdb->prepare('SHOW TABLES LIKE %s', $like)) as $migrator_table) {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.DirectDatabaseQuery.SchemaChange -- uninstall cleanup of Reprint's own tables, prepared.
        $wpdb->query($wpdb->prepare('DROP TABLE IF EXISTS %i', (string) $migrator_table));
    }
};
// __reprint_db_% covers the __reprint_db_pull_progress_% cursors too.
if ($migrator_reprint_ours) {
    $migrator_drop_like($wpdb->esc_like('__reprint_db_') . '%');
}

// The PRO banner's dismissal is stored per user, so it belongs to the
// plugin rather than to the site content. User meta is global, not
// per-site, which is why this uses delete_metadata's \$delete_all rather
// than a loop over the users of one blog.
delete_metadata('user', 0, 'migrator_pro_banner_dismissed', '', true);

// The working directory, wherever a host moved it with the migrator/workspace_dir
// filter (the filter's owner is still loaded during uninstall). It is removed
// only when it carries the deny-all guard Migrator writes into it, so a filter
// pointed somewhere unexpected never turns uninstall into rm -rf of that place.
$migrator_default = rtrim((string) WP_CONTENT_DIR, '/') . '/migrator-backups';
$migrator_dir     = rtrim((string) apply_filters('migrator/workspace_dir', $migrator_default), '/');
$migrator_guard   = $migrator_dir . '/.htaccess';
$migrator_ours    = is_file($migrator_guard) && str_contains((string) file_get_contents($migrator_guard), 'Require all denied');
$migrator_root    = rtrim((string) ABSPATH, '/');

if ('' !== $migrator_dir && $migrator_dir !== $migrator_root && is_dir($migrator_dir) && $migrator_ours) {
    $migrator_items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($migrator_dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($migrator_items as $migrator_item) {
        /** @var SplFileInfo $migrator_item */
        if ($migrator_item->isDir()) {
            @rmdir($migrator_item->getPathname());
        } else {
            @unlink($migrator_item->getPathname());
        }
    }

    @rmdir($migrator_dir);
}
