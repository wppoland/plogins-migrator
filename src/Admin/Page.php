<?php

declare(strict_types=1);

namespace Migrator\Admin;

use Migrator\Support\Access;
use Migrator\Contract\HasHooks;

defined('ABSPATH') || exit;

/**
 * Registers the Migrator admin screen and loads its assets only on that screen.
 */
final class Page implements HasHooks
{
    public const SLUG = 'migrator';

    private string $hookSuffix = '';

    private ?ProUpsell $proUpsell = null;

    private function proUpsell(): ProUpsell
    {
        return $this->proUpsell ??= new ProUpsell();
    }

    public function registerHooks(): void
    {
        add_action('admin_menu', [$this, 'registerMenu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
        add_action('admin_init', [$this, 'addPrivacyPolicyContent']);
        add_filter('plugin_action_links_' . plugin_basename(\Migrator\PLUGIN_FILE), [$this, 'actionLinks']);
        $this->proUpsell()->registerHooks();
    }

    /**
     * Shortcuts to the plugin's screens on the Plugins list.
     *
     * @param array<int|string, string> $links Existing action links.
     * @return array<int|string, string>
     */
    public function actionLinks(array $links): array
    {
        $screens = [
            self::SLUG => __('Settings', 'plogins-migrator'),
            \Migrator\Backup\Scheduler::PAGE_SLUG => __('Scheduled Backups', 'plogins-migrator'),
            \Migrator\Reprint\Source::PAGE_SLUG => __('Pull and Push', 'plogins-migrator'),
            DeployPage::PAGE_SLUG => __('Deploy', 'plogins-migrator'),
        ];

        $ours = [];
        foreach ($screens as $slug => $label) {
            $ours[] = sprintf('<a href="%s">%s</a>', esc_url(admin_url('admin.php?page=' . $slug)), esc_html($label));
        }
        array_unshift($links, ...$ours);

        return $links;
    }

    public function registerMenu(): void
    {
        /**
         * Filters the admin menu label and page title. A companion add-on uses
         * this to white-label the plugin under an agency's own name.
         *
         * @param string $label Default "Migrator".
         */
        $label = (string) apply_filters('migrator/menu_label', __('Migrator', 'plogins-migrator'));

        $hook = add_menu_page(
            $label,
            $label,
            Access::capability(),
            self::SLUG,
            [$this, 'render'],
            'dashicons-migrate',
            81,
        );

        $this->hookSuffix = is_string($hook) ? $hook : '';
    }

    public function render(): void
    {
        $migrator_pro_upsell = $this->proUpsell();
        require \Migrator\PLUGIN_DIR . '/templates/admin-page.php';
    }

    public function enqueue(string $hook): void
    {
        if ($hook !== $this->hookSuffix) {
            return;
        }

        $version = (string) \Migrator\VERSION;
        $file    = \Migrator\PLUGIN_FILE;

        wp_enqueue_style('migrator-admin', plugins_url('assets/admin.css', $file), [], $version);
        wp_enqueue_script('migrator-admin', plugins_url('assets/admin.js', $file), [], $version, true);
        wp_localize_script('migrator-admin', 'migratorData', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('migrator'),
            'i18n'    => [
                'preparing'     => __('Preparing…', 'plogins-migrator'),
                'dumping'       => __('Exporting the database…', 'plogins-migrator'),
                'archiving'     => __('Archiving files…', 'plogins-migrator'),
                'done'          => __('Backup ready.', 'plogins-migrator'),
                'failed'        => __('Export failed.', 'plogins-migrator'),
                'uploading'     => __('Uploading…', 'plogins-migrator'),
                'restoring'     => __('Restoring… do not close this tab.', 'plogins-migrator'),
                'restoreDone'   => __('Restore complete.', 'plogins-migrator'),
                'restoreFailed' => __('Restore failed.', 'plogins-migrator'),
                'confirmRestore' => __('This overwrites the current site with the backup. A safety copy of the database is taken first. Continue?', 'plogins-migrator'),
                'scanning'      => __('Scanning…', 'plogins-migrator'),
                'scanFailed'    => __('Scan failed.', 'plogins-migrator'),
                'filesWord'     => __('files', 'plogins-migrator'),
                'noBackups'     => __('No backups stored on this site yet.', 'plogins-migrator'),
                'download'      => __('Download', 'plogins-migrator'),
                'downloadTar'   => __('Download .tar.gz', 'plogins-migrator'),
                'downloadTarHint' => __('A standard archive that opens without Migrator. To restore with Migrator, use Download.', 'plogins-migrator'),
                'restore'       => __('Restore', 'plogins-migrator'),
                'deleteWord'    => __('Delete', 'plogins-migrator'),
                'confirmDelete' => __('Delete this backup? This cannot be undone.', 'plogins-migrator'),
                'inspect'       => __('Details', 'plogins-migrator'),
                'inspectFailed' => __('Could not read this backup.', 'plogins-migrator'),
                'srNoSearch'    => __('Enter the text to search for.', 'plogins-migrator'),
                'srConfirm'     => __('This changes your database now. Make a backup first. Continue?', 'plogins-migrator'),
                'srRunning'     => __('Working…', 'plogins-migrator'),
                'srFailed'      => __('Search and replace failed.', 'plogins-migrator'),
                'srWould'       => __('Would change', 'plogins-migrator'),
                'srMade'        => __('Changed', 'plogins-migrator'),
                'srSkipped'     => __('Skipped (no primary key):', 'plogins-migrator'),
            ],
        ]);
    }

    /**
     * Adds a pointer to the plugin's privacy notice to the Privacy Policy guide.
     */
    public function addPrivacyPolicyContent(): void
    {
        if (! function_exists('wp_add_privacy_policy_content')) {
            return;
        }

        wp_add_privacy_policy_content(
            'Migrator - Site Migration and Backup',
            wp_kses_post(wpautop(sprintf(
                /* translators: %s: link to the privacy notice */
                __('What this plugin stores and sends is described at %s.', 'plogins-migrator'),
                '<a href="https://plogins.com/plogins-migrator/privacy/">plogins.com/plogins-migrator/privacy/</a>',
            ))),
        );
    }
}
