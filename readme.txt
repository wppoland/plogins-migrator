=== Migrator - Site Migration and Backup ===
Contributors: motylanogha
Tags: backup, migration, migrate, site migration, wordpress backup
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

WordPress backup and migration in one file. Free scheduled backups, FTP off-site copies, safe URL rewrite and DB rollback. No account, no size cap.

== Description ==

Migrator packs your database and everything in `wp-content` into a single file you can download, keep as a backup, and restore, on the same site or on a brand-new install somewhere else. When you restore onto a different address, Migrator rewrites the old URLs and file paths to the new ones for you, so the site just works.

Everything happens on your own server. There is no account to create and no file size sold back to you, and nothing leaves your server unless you add an off-site destination you own or switch on Pull and Push.

**How it works**

1. On the site you want to copy, create a backup. Migrator writes your database to a portable SQL dump and streams every file in `wp-content` into one archive next to it.
2. Download that archive (or, on a big site, build it from the command line, see below).
3. On the destination, the same site to roll back, or a fresh WordPress install to move to, restore the archive. Migrator imports the database, puts the files back, and rewrites the source site's web address and paths to this one.

The address rewrite is **safe for serialized data**: Migrator walks the actual data structures rather than doing a blind text replace, so the byte-length counts PHP stores inside serialized options and meta stay correct and nothing breaks.

**Scheduled backups and off-site copies**

Back up every 2, 4 or 12 hours, daily or weekly, and keep as many copies as you choose. A second, database-only schedule can run more often than the full backup, with its own count of copies to keep, so a store can back up its orders every few hours and its files once a week. Each scheduled backup can also be copied off the server, to an FTP or FTPS server or to a local or mounted folder outside the web root. Older scheduled copies are deleted automatically, on the server and at the destination, once they fall outside your retention setting.

Switch on "Back up the site before plugin, theme and WordPress updates" and Migrator takes a backup, with the same settings as your scheduled ones, right before WordPress replaces any files, for manual and automatic updates alike. Several updates within ten minutes share one backup. Tick "Email me when an automatic backup fails" to hear when a scheduled or before-update backup fails.

To go back to an earlier release of a plugin from WordPress.org, click "Roll back" under it on the Plugins screen and pick the version. Migrator saves a full backup first and changes nothing if that backup fails.

**Pull and push between live sites**

Copy a whole site to another server over HTTP, with no archive to download or upload and no SSH or FTP. On the site you are copying, switch on Migrator > Pull and Push. On the destination, run `wp migrator pull https://your-old-site.example`: the first run prints a key, which you paste on the source's Pull and Push screen, then you run the same command again (a source without the OpenSSL extension takes a connection token instead). The files and the database travel in small pieces, an interrupted pull carries on where it stopped when you run it again, and the next run fetches only what changed. Addresses are rewritten while the database streams in, the database keeps its exact bytes so accented text survives, and the old host's own platform plugins and server-bound drop-ins are left behind. `wp migrator push` sends the destination's file changes back.

**A few things worth knowing**

Backups are written to `wp-content/migrator-backups`. On Apache and IIS that folder denies direct web access. nginx ignores those rules, so every backup file name also carries a random token and is never at a guessable URL. The in-browser download is served only to logged-in administrators through an authenticated handler. Each item inside an archive carries a checksum, and a finished archive ends with an end marker, so a truncated or corrupted backup is caught before it is restored over a live site.

Restoring **overwrites** the parts you choose (the database, plugins, themes, uploads, other `wp-content` files), that is the point of a restore. Untick the database to roll back a plugin or theme without losing the orders and posts made since the backup, or restore only the database and leave the files alone. A restore asks for confirmation and is limited to administrators. Migrator never overwrites its own plugin folder during a restore, so it cannot pull the rug out from under itself mid-import.

For large sites where a browser request would time out, every job also runs from WP-CLI, which has no timeout:

`wp migrator export`
`wp migrator import path/to/backup.migrator`

**What's included**

* One-click backup of your database and all of `wp-content` into a single archive
* Restore to the same site, or migrate to a new host with automatic, serialization-safe URL and path rewriting
* Choose what to leave out: media, themes, plugins, cache, spam comments, post revisions, transients, WooCommerce sessions or Action Scheduler tables
* Leave out files by name pattern (`*.log`, `*.zip`) and files over a size you choose, in the browser, on a schedule and with `wp migrator export --exclude-pattern --max-file-size`
* In-browser export in short resumable steps with a progress bar and a direct download, plus drag-and-drop restore that uploads in 4 MB pieces
* Scheduled backups every 2, 4 or 12 hours, daily or weekly, with a retention rule, plus an optional database-only schedule with its own interval and retention
* Restore only what you need: the database, plugins, themes, uploads or other files, in the browser and with `wp migrator import --only`
* A backup before every plugin, theme and WordPress update, and an email when an automatic backup fails
* Roll back a WordPress.org plugin to an earlier release from the Plugins screen, after a full backup
* Pull a live site to another server over HTTP with `wp migrator pull`: resumable, and the next run fetches only the changes
* Push file changes back with `wp migrator push`, and run the low-level transfer commands through `wp migrator remote`
* Off-site copies to an FTP or FTPS server, or to a local or mounted folder
* Download any stored backup as a standard .tar.gz that opens without Migrator
* WP-CLI `export`, `import` and `replace` commands for sites too large for the browser
* A snapshot of your database before every restore. If the database import or the URL rewrite fails, the previous database is put back automatically. If a later step fails, such as extracting files, the site is left partly restored and the message gives the path of the previous database dump to restore by hand
* Per-item checksums and an archive check before the database is touched, so a corrupt or unfinished archive is refused, not restored
* Serialization-safe search and replace across the database, with a dry-run preview and a `wp migrator replace` command, to change a domain, URL or path safely
* Inspect any stored backup before you restore it: source URL, WordPress and PHP versions, table count, plus pre-restore checks for table prefix, disk space and writability
* Move to an empty server with the standalone installer from Migrator > Deploy: upload installer.php next to a backup, open it with its access key, and it restores in short steps that pick up again after a timeout. It can reuse an existing wp-config.php, change the table prefix, set a new admin password, start with plugins switched off, and deletes itself when done
* Restore or pull into a site with a different table prefix: tables and the prefixed user keys are renamed to this site's prefix
* Safe mode restore: every plugin except Migrator stays off after the restore, and one click switches the previous ones back on
* Set a new admin password as part of a restore
* Warnings before a backup: files such as .env, private keys and SQL dumps inside wp-content, files over 100 MB, very long paths and file names that are not UTF-8. Cache folders, other backup plugins' folders, node_modules, .git and large log files are left out by default

**Documentation and links**

* **Documentation**: [plogins.com/plogins-migrator/docs/](https://plogins.com/plogins-migrator/docs/)
* **Plugin page**: [plogins.com/plogins-migrator/](https://plogins.com/plogins-migrator/)
* **Source code**: [github.com/wppoland/plogins-migrator](https://github.com/wppoland/plogins-migrator)
* **Bug reports and feature requests**: [github.com/wppoland/plogins-migrator/issues](https://github.com/wppoland/plogins-migrator/issues)

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== How Migrator compares ==

All six plugins named here back up and migrate WordPress. What separates them is what you get without paying, so the grid reads the free edition of each. Every entry was checked against vendor pricing pages and vendor documentation on 29 July 2026; the All-in-One WP Migration and Duplicator columns were checked again on 27 October 2026.

The columns, left to right: **Migrator**, **AIO** is All-in-One WP Migration, **Dupl** is Duplicator, **WPvivid**, **Updraft** is UpdraftPlus, **WPMigr** is WP Migrate. A cell reads **yes** if the free edition does it, **paid** if that vendor sells it in a paid tier or add-on, **no** if the vendor does not offer it at any price, **part** if only partly, and **?** if the vendor does not say. A row of **paid** is a paywall, not a missing feature; **no** is the one that means the thing does not exist.

                               Migrator   AIO   Dupl  WPvivid  Updraft  WPMigr
    --------------------------------------------------------------------------
    Full backup + migration         yes   yes    yes      yes      yes    part
    No size cap, free tier          yes    no    yes      yes      yes       ?
    Scheduled backups               yes  paid   paid      yes      yes      no
    Cloud or FTP destination        yes  paid   part      yes      yes      no
    Incremental backups            paid  paid     no     paid     paid      no
    Encrypted archives             paid   yes    yes     part     part       ?
    Server to server transfer       yes  paid   paid      yes     paid    paid
    Multisite net. restore         paid  paid   paid     part     paid    paid
    Imports chosen tables          paid     ?     no     paid     paid    paid
    Paid plan, from               EUR49   $69    $79      $49      $70     $49

**Where Migrator is ahead in free.** Scheduled backups with a retention rule, an off-site copy over FTP/FTPS or to a folder outside the web root, no size limit beyond what your own server allows, and a database snapshot taken before every import and put back automatically if the database import fails. No other free tier here documents that rollback.

**What PRO adds.** Cloud destinations (S3-compatible storage set by its endpoint URL, SFTP, WebDAV), incremental backups, encrypted archives, recovery points, Table Sync, multisite restore, resetting a staging site to a clean install, and a white-label mode that puts an agency's own name on the plugin. From 49 EUR per year.

= All-in-One WP Migration =

Exports to a single `.wpress` file, and its AES-256 password-protected export is in the free plugin, which is one thing Migrator keeps in PRO. The free export is bounded by your host's PHP limits; lifting them is the Unlimited extension at $69/yr. Multisite is a separate add-on at $319/yr.

= Duplicator =

Builds a package plus an installer. The vendor's readme states that the free plugin makes backups of any size, encrypts archives with AES-256 and a password, and stores backups locally or on its own Duplicator Cloud. Scheduling, other cloud destinations, recovery points, multisite and server-to-server import are in the paid plans, from a $79 list price.

= WPvivid =

Scheduled backups with one retention rule, Dropbox, Google Drive, S3, OneDrive, DO Spaces, FTP and SFTP as destinations, and server-to-server transfer with a migration key. Archives split at 200 MB. The vendor states databases cannot be backed up incrementally, encryption in Pro covers the database only, and table-level merging is sold as a separate product.

= UpdraftPlus =

Free scheduling from every 2 hours up to monthly, with Google Drive, Dropbox, S3, Rackspace, FTP, Swift and email as destinations. Archives split at 400 MB. Multisite, incremental file backups and database encryption are Premium, $70 to $399/yr excluding VAT.

= WP Migrate =

Lite exports a ZIP and does not import at all. Moving files between live sites, and push and pull, are paid, $49 to $219 for the first year. No tier offers a cloud or FTP destination.

Competitor prices are in USD, Migrator PRO is priced in EUR, and no conversion is implied. List prices and tier limits change without notice, so confirm on the vendor's own page before you buy.

== Migrator Pro ==

Migrator Pro is a separate paid plugin that extends Migrator.

Included in Migrator:

* Single-file backup
* In-place restore
* Move to a new host
* Exclusions
* Deploy to an empty server

Migrator Pro adds:

* Incremental backups
* Recovery points
* Cloud destinations
* Server-to-server transfer from wp-admin
* Table sync

The free edition is not a trial and its features stay available without a time limit.

* **Migrator Pro** - [plogins.com/plogins-migrator-pro/](https://plogins.com/plogins-migrator-pro/)
* **Compare editions and pricing** - [plogins.com/plogins-migrator-pro/pricing/](https://plogins.com/plogins-migrator-pro/pricing/)
* **PRO documentation** - [plogins.com/plogins-migrator-pro/docs/](https://plogins.com/plogins-migrator-pro/docs/)

== Installation ==

1. Upload the plugin to `/wp-content/plugins/plogins-migrator`, or install it from Plugins > Add New.
2. Activate it. There are no required dependencies.
3. Open **Migrator** in the admin menu to create a backup, or use `wp migrator export` from the command line.

== Frequently Asked Questions ==

= Does restoring delete what is already on the destination? =

Yes for the parts you restore. A restore replaces the destination's database and files with the contents of the archive, that is what restoring a backup means. Untick a part (the database, plugins, themes, uploads or other files) to keep this site's copy of it. It is limited to administrators and asks for confirmation first. Always keep a separate backup of anything on the destination you want to keep.

= Will my links break when I move to a new domain? =

No. When you restore onto a different address, Migrator rewrites the old site URL and file paths to the new ones, including inside serialized data, so internal links and settings keep working.

= How large a site can I move? =

Migrator sets no size limit. A browser export runs in short steps, so PHP time limits do not stop it, and uploads go in 4 MB pieces, so your host's upload limit does not apply. A browser restore runs as one long request, and some hosts or proxies (Cloudflare, nginx) cut those off. For a big site, restore with `wp migrator import <file>`, which has no time limit.

= My host times out or shows a 502 during a restore. What now? =

The restore may still be running on the server. Wait a few minutes, then check the site. To avoid it, restore over WP-CLI. If a restore stops after the database was replaced, the error message gives the path of the database dump taken before the restore, so you can put the old database back.

= What happens if a restore fails? =

The archive is checked before the database is touched, so an unfinished or corrupt archive is refused with the site left as it was. If the database import or the URL rewrite fails, the previous database is restored automatically. If a later step fails (for example, the disk fills while files are extracted), the site is left part restored, and the message says what state it is in and where the previous database dump is, so you can restore it by hand.

= Do I need WordPress installed on the new host? =

No. Download the installer from Migrator > Deploy, upload installer.php and a backup to the empty folder, and open installer.php in the browser with the access key shown on the Deploy screen. You can also install WordPress and Migrator there first and restore the archive; a different table prefix is renamed to the new site's prefix during the restore.

= Does it back up WordPress core and wp-config.php? =

No. An archive holds the database and everything in `wp-content`. WordPress core comes from the fresh install, and wp-config.php stays the destination's own, so its database credentials are never overwritten.

= Can I import a .wpress file from All-in-One WP Migration, or a Duplicator package? =

Not yet. Restore it with the plugin that made it, then create a Migrator backup to use from then on.

= Can I open a .migrator file without the plugin? =

It is Migrator's own streaming format, not a ZIP. For a copy that opens anywhere, use Download .tar.gz in the backups list: the same database dump and `wp-content` files as a standard archive that `tar -xzf`, 7-Zip or your computer's archive tool opens without Migrator. To restore with Migrator, use the .migrator file.

= Does it send my data anywhere? =

Only where you tell it to. Migrator creates no account and calls no service of ours. Backups stay in `wp-content/migrator-backups` unless you add an off-site destination (an FTP or FTPS server, or a folder outside the web root), and then a copy goes there. Scheduled backups older than your retention setting are deleted automatically.

When you delete the plugin it removes its settings, its scheduled events and the `wp-content/migrator-backups` folder with every archive in it. Copies already sent to an FTP server or an outside folder are not touched. The settings and tables of the standalone migration add-on, which Migrator bundles, stay while that add-on's own plugin folder is installed.

If you switch on Pull and Push, a site holding your connection token or an enrolled key can download this site's files and database, user password hashes included. It is off by default, nothing is answered without that credential, and you can switch it off again when the move is done.

= How do I copy a live site to another server without downloading a backup? =

Install Migrator on both sites. On the old one, switch on Migrator > Pull and Push. On the new one, run `wp migrator pull https://old-site.example` with WP-CLI. The first run prints a key: paste it on the old site's Pull and Push screen and run the command again. A server without the OpenSSL extension cannot check keys, so there you set a connection token and add `--secret=<token>`. The new site keeps its own WordPress core, wp-config.php and table prefix (on a single site, a source with another prefix has its tables and prefixed user keys moved to this site's prefix; a multisite needs matching prefixes), its database is dumped before it is replaced and put back if the import fails, and Migrator's own folder is never overwritten. Running the same command again fetches only what changed.

To bring over only new uploads, for example at the switch-over after plugins and themes were updated on the new site, run `wp migrator pull https://old-site.example --skip-database --only=uploads`. `--only` takes any of uploads, plugins, themes, mu-plugins and languages, comma separated, and `--exclude=uploads/cache` leaves a path out. Files outside the chosen folders are neither overwritten nor removed.

= Can I send changes back to the original site? =

Files, yes: `wp migrator push https://old-site.example` sends what changed since the pull. The old site must grant push access to your key on its Pull and Push screen, and its server needs a writable folder beside the web root on the same disk, where the upload is staged before it is swapped in. The database is pushed only to hosts that serve the transfer API on a standalone route; `wp migrator remote db-push --help` explains it. While a push applies its changes the old site shows a maintenance page; if the push stops part way, run it again to finish.

= Where are my backups stored? =

In `wp-content/migrator-backups`. On Apache and IIS the folder denies direct web access; on nginx, which ignores those rules, each file name carries a random token so it cannot be guessed. Removing the plugin deletes that folder and its contents. Copies on an off-site destination stay there.

= Does it work with WooCommerce? =

Yes. Orders (including HPOS tables), products and settings move with the database. You can leave out WooCommerce sessions and Action Scheduler tables to make the archive smaller.

= Does this plugin work on WordPress Multisite? =

It runs on Multisite: network activate it or activate it on individual sites, and each site keeps its own settings and data. Restoring a network is a different matter. The free edition refuses an import when either the archive or the target site is a network, so network migration needs the Migrator Pro add-on.

= How does Migrator compare to Duplicator and All-in-One WP Migration? =

Comparing free editions:

* **Size**: Migrator sets no cap. All-in-One WP Migration is bounded by your host's PHP upload limits, and lifting them is a paid extension. Duplicator publishes 4 GB (500 MB on DupArchive).
* **Scheduling and off-site copies**: free in Migrator (every 2 hours up to weekly, a separate database schedule, FTP/FTPS or a folder). Paid in both others.
* **WP-CLI**: `wp migrator export`, `import` and `replace` are in the free plugin.
* **Rollback**: Migrator snapshots the database before every import and puts it back if the database import fails.
* **Encryption**: All-in-One WP Migration encrypts exports in its free plugin. Migrator keeps encryption in PRO.

See the grid above for all five competitors. Vendor details as of July 2026.

== Screenshots ==

1. The Migrator screen: create a backup with presets and exclusion options, alongside restore and your saved backups.
2. The file-size explorer: scan wp-content and see each folder's size so you can leave out what you do not need.

== Translations ==

Plogins Migrator is fully translatable and ships the `plogins-migrator.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Migrator writes backup archives (the whole database and files of your site) to a private folder under wp-content and, only if you configure it, copies them to an FTP server you name; it also stores its settings in your WordPress database, sets no cookies and sends no data to plogins.com. Deleting the plugin removes the settings and the backup folder, but not copies already sent to an FTP server or an outside folder.

Full details: [plogins.com/plogins-migrator/privacy/](https://plogins.com/plogins-migrator/privacy/)

== Changelog ==

= 1.13.7 =
* Fixed: the readme now says what uninstall keeps: copies already sent to an FTP server or an outside folder, and the settings and tables of the standalone migration add-on while its plugin is installed.


= 1.13.6 =
* Removed an unused field from the PRO notice config that still carried old release wording.

= 1.13.5 =
* PRO notice on the settings screen: plainer wording and plain quotes in the feature cards.

= 1.13.4 =
* The PRO notice on the settings screen describes each PRO feature the way the PRO plugin ships it.
* Readme description shortened to stay within the WordPress.org length limit.

= 1.13.3 =
* Readme: the PRO cloud destinations are named as the code has them (S3-compatible storage set by its endpoint URL, SFTP, WebDAV). No code change.

= 1.13.2 =
* Tested with WordPress 7.2.
* The plugin rollback screen no longer logs a PHP deprecation notice for its missing page title.

= 1.13.1 =
* Plugins list shows shortcuts to the settings screens.

= 1.13.0 =
* New: `wp migrator pull` works into a single site with another table prefix. The pulled database goes through the same importer as a restore: tables and the prefixed user keys move to this site's prefix, then the old addresses are rewritten. A multisite still needs matching prefixes.
* Fix: a restore or pull now also rewrites old addresses stored with JSON-escaped slashes, as in block attributes. The standalone installer does the same.
* New: the Deploy screen has a hook for add-ons to add their own card.

= 1.12.2 =
* Uninstall no longer loads a WordPress core file itself; WordPress has already loaded it when it runs the uninstall.

= 1.12.1 =
* Readme: the editions list names Deploy to an empty server under the free plugin.

= 1.12.0 =
* New: the Deploy screen and the standalone installer are now in the free plugin. The installer works in short steps and resumes after a timeout or a reload, needs an access key, runs in one browser at a time, can reuse an existing wp-config.php, change the table prefix, set a new admin password, start with plugins off, and deletes itself and the backup when it finishes.
* New: a restore into a site with a different table prefix renames the tables and the prefixed user keys instead of stopping.
* New: safe mode restore leaves every plugin except Migrator off, with a notice that switches the previous ones back on.
* New: an optional new admin password at restore (wp-admin, or `wp migrator import --admin-user=<login>` with the password from a prompt or the MIGRATOR_ADMIN_PASSWORD variable).
* New: before a backup, Migrator lists sensitive files (.env, keys, SQL dumps), files over 100 MB, long paths and non UTF-8 names, and can leave the sensitive files out.
* Changed: cache folders, other backup plugins' folders, node_modules, .git and log files over 10 MB are left out of backups by default (filter `migrator/default_excludes` to bring them back).

= 1.11.7 =
* The backup and restore progress bars now use the browser's native progress element. They look the same as before.

= 1.11.6 =
* Added: `wp migrator pull` takes `--only` (uploads, plugins, themes, mu-plugins, languages) and `--exclude` (paths under wp-content). With `--skip-database --only=uploads` only new uploads come over, and plugins and themes updated on this site keep their versions.

= 1.11.5 =
* Fixed: the Pull and Push keys table showed a long dash when a key had no added date; it now shows a plain hyphen, and the bundled server carries no long dashes.

= 1.11.4 =
* Fixed: two files of the Pull and Push server did not refuse a direct request. The shared one now runs only inside WordPress, and the standalone transfer route answers "not configured" before doing anything else unless the host set it up.

= 1.11.3 =
* Fixed: the Pull and Push access screen and its messages could not be translated. Their strings sat in a folder translate.wordpress.org does not read, so they never reached the translators; they now do, and translated sites will show them in their language once the translations land.

= 1.11.2 =
* Added: on a LiteSpeed server, the email about a scheduled backup that never finished now includes LiteSpeed's documented wp-cron rule. LiteSpeed stops PHP as soon as the request that started it disconnects, which WordPress's own cron request does at once; the email gives the .htaccess lines that exempt wp-cron.php.

= 1.11.1 =
* Fixed: a database read that failed during a backup (a query timeout, a lock wait) was taken as the end of the table, so the backup could restore that table empty. The backup now stops with the error instead.
* Fixed: a folder deleted or unreadable during a backup (a cache being purged), or a table deleted during it, no longer ends the backup; it is skipped.
* Fixed: when a restore fails and Migrator names the file holding the previous database, that file is now kept until you delete it. Before, the daily workspace cleanup removed it after a day.
* Fixed: restoring a backup onto a different address (a staging copy, a clone) kept the source's backup schedule and off-site storage, so the copy uploaded into the source's folder and its retention could delete the source's backups. The copy now keeps its own settings. Its own scheduled backups keep running too. Restores onto the same address are unchanged.
* Fixed: links stored URL-encoded (page builders such as WPBakery) are now rewritten to the new address.
* Fixed: a scheduled backup the server killed (time or memory limit) is now reported by email on the next run, when failure emails are on.

= 1.11.0 =
* Changed: on a site that sets DISALLOW_FILE_MODS, a restore from wp-admin brings back only the database and uploads. Plugins, themes and other code files are left as they are, the same lock WordPress applies to installing and updating them, and the restore screen says so. WP-CLI restores everything as before.

= 1.10.0 =
* Added: "Roll back" on the Plugins screen for plugins from WordPress.org. Pick an earlier release and Migrator saves a full backup of the site, then installs that release and reactivates the plugin if it was active. If the backup fails, the plugin is not changed. Plugins only, not themes.

= 1.9.1 =
* Fixed: a backup before updates that failed or was stopped part way no longer counts as taken. An update retried within 10 minutes used to go ahead with no backup; now it takes one again.
* Fixed: a backup keeps running when the browser gives up waiting, for example on a proxy timeout.

= 1.9.0 =
* Added: Download .tar.gz in the backups list. Any stored backup comes out as a standard archive (database.sql, the manifest and `wp-content`) that opens with tar, 7-Zip or a desktop archive tool, no Migrator needed.

= 1.8.0 =
* Added: choose what a restore brings back: the database, plugins, themes, uploads or other `wp-content` files, for an uploaded archive and for a backup stored on the site. A files-only restore leaves the database untouched. On the command line: `wp migrator import <file> --only=plugins,themes`.
* Added: scheduled backups every 2, 4 or 12 hours, alongside daily and weekly.
* Added: an optional database-only schedule with its own interval and its own number of copies to keep, so frequent database backups never push out the full ones.

= 1.7.0 =
* Added: an optional backup right before plugin, theme and WordPress core updates, manual or automatic. Turn it on under Migrator > Scheduled Backups.
* Added: an optional email when a scheduled or before-update backup fails, sent to the site admin email or an address you choose.
* Added: leave out files by name pattern (for example `*.log, *.zip`) and files larger than a size you set, on the export screen, in scheduled backups and in `wp migrator export` (`--exclude-pattern`, `--max-file-size`).

= 1.6.6 =
* Fixed: deleting the plugin keeps the progress tables of an unfinished pull while another plugin that runs pulls is still installed, so that plugin can finish it.

= 1.6.5 =
* Fixed: uninstalling now removes the working tables left by an interrupted pull or push, and keeps the old schedule settings while another installed plugin still reads them.

= 1.6.4 =
* Changed: links point at the current plogins.com address.

= 1.6.3 =
* The Upgrade to PRO links open the pricing page in the admin's language where plogins.com has one, and tell plogins.com which plugin the visit came from (utm_source, utm_medium and utm_campaign in the link). Nothing is sent from your site.
* Readme: the PRO section lists what the free plugin includes and what the paid edition adds as two lists, which WordPress.org can display (it does not display tables).

= 1.6.2 =
* Readme only: a PRO section with links to the paid edition.

= 1.6.1 =
* Readme only: the comparison with Duplicator now matches what the vendor states today: encrypted archives, backups of any size and its own Duplicator Cloud are in its free plugin, and its paid plans start at a $79 list price.

= 1.6.0 =
* Changed: a backup from wp-admin now exports the database in steps, a slice of rows per request, so a large database no longer runs into a 504 Gateway Timeout on shared hosting. An interrupted step resumes where the last one stopped, and the progress bar moves while the database is exported.
* Added: the `migrator_step_seconds` filter sets how long one export step may work, for hosts whose proxy cuts requests short.

= 1.5.1 =
* Fixed: the PRO card on the settings screen no longer presents moving a site between servers as PRO-only; the free plugin does it with `wp migrator pull`, PRO adds the wp-admin screen.

= 1.5.0 =
* Added: Pull and Push. Copy a live site to another server over HTTP with `wp migrator pull`, resume an interrupted pull, fetch only the changes on the next run, and send file changes back with `wp migrator push`. Off until you switch it on.
* Added: `wp migrator remote` runs the low-level transfer commands, such as keygen, files-stats or db-push.
* Added: a pull checks the disk space it needs before it starts, leaves the old host's platform plugins and server-bound drop-ins (object cache, page cache, database driver) behind, and keeps the database password out of the process list.
* Changed: server-to-server transfer is now part of the free edition.


= 1.4.0 =
* Fixed: backups no longer alter `%` characters in the database. In 1.3.8, permalink structures, text such as "50%" and serialized values containing `%` were damaged on restore.
* Fixed: scheduled backups, retention, and the FTP and folder copies now run in the free edition. They were not wired up from 1.3.0 to 1.3.8.
* Fixed: database dumps are charset-safe on latin1 and utf8mb3 databases.
* Fixed: collations from MySQL 8 and MariaDB 11 sources are normalised.
* Fixed: a file that changes during a backup no longer corrupts the archive, and the archive is verified before a restore touches the database.
* Fixed: off-site retention deletes only this site's backups.
* Fixed: home and siteurl are correct after a restore of WordPress installed in a subdirectory.
* Fixed: JSON values are preserved during the URL rewrite.
* Fixed: the object cache is flushed after every kind of restore.
* Fixed: unreadable files are skipped.
* Fixed: interrupted scheduled backups are now visible.
* Fixed: downloading a large archive no longer runs out of memory.
* Fixed: the Download buttons in the stored backups list no longer return an error.
* Changed: wp-content/debug.log is left out of backups, and an uploads folder outside wp-content is reported before export.
* Fixed: import error messages are readable and translatable.
* Fixed: `wp migrator import` reports errors cleanly.
* Fixed: the encryption password is passed to Migrator PRO intact.
* Changed: on Multisite, Migrator is limited to super admins.
* Changed: uninstalling removes all of Migrator's settings and its scheduled event.
* Readme: corrected the rollback, nginx and off-site wording and the competitor comparison, and added FAQ entries.

= 1.3.8 =
* The sidebar upgrade promo now follows the same dismissal as the banner. Dismissing the banner used to leave a full-height advert on the settings screen for good, which is not what the WordPress.org guideline on upgrade prompts means by used with moderation.

= 1.3.7 =
* Fixed: a restore only found out that an archive had been cut short part way through reading it, by which time the database had already been replaced. An archive is now checked for the end marker a finished backup carries before the restore touches anything, so an unfinished one is refused with the site left as it was.
* Fixed: the copy of the database taken before a restore was deleted the moment the import of the database finished, so anything that failed after that point left the site part restored with nothing to go back to. That copy is now kept until the whole restore is through, and if a restore does stop after the database was replaced the error says what state the site is in, where the copy of the previous database is, and what to do with it.

= 1.3.6 =
* Fixed: a backup could quietly leave rows out of the database dump. Every table was read in pages counted from the start of the table, so when anything deleted a row behind the reader (an expiring transient, a WooCommerce session, an abandoned cart), every later row moved up one place and the row sitting on the next page boundary was never read. It was missing from the backup and nothing reported it. Tables are now read in primary key order, each page starting after the last key already read, which no concurrent delete can move.
* Fixed: a table with no primary key cannot be read that way, so it is still paged by position. Its row count is now taken before and after the read: if the table shrank while it was being dumped, the backup stops with an error naming the table instead of finishing and handing you an archive that quietly lacks rows.
* Fixed: a backup that was killed part way through (execution time, memory, closing the browser tab on Run now) left half an archive behind under the final backup name. The backups screen listed it, the retention rule counted it as one of the copies to keep, and the good backup it pushed off the end was the one deleted. A run now builds under a temporary name and takes the real one only once the archive is finished, and the leavings of runs that died are cleared out.
* Fixed: an archive that had been cut short was read as if it were simply a smaller archive. A complete archive ends with an end marker, but running out of file instead was treated as the same thing, so a backup killed while it was being written could be restored with everything after the cut silently absent. Reading one now stops and says the archive is incomplete.
* Changed: a scheduled backup no longer runs under the host's default execution time limit. Building a whole site archive and copying it off-site takes longer than that on any site large enough to need backups.

= 1.3.5 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.3.4 =
* Fixed: a restore could stop part way through and still report success. When the disk filled up while the backup was being unpacked, the write stopped where it ran out of room and nothing said so, so the database was restored up to that point and the rest was silently missing. The same applied to every file taken out of the archive, and to the list of files written into a new backup. All three now stop and tell you the disk is full instead of finishing quietly.
* Fixed: when an import failed and the attempt to put the previous database back ALSO failed, the message still said the database had been rolled back. It now says the site is in a partly imported state and gives the path of the dump that has to be restored by hand.

= 1.3.3 =
* Fixed: deleting the plugin left the per-user "dismiss" flag from the PRO notice in the database. Uninstall now removes it for every user, not just the one who dismissed it.

= 1.3.2 =
* Changed: the message shown when a restore crosses a multisite boundary now states the limitation instead of naming the paid add-on. The restore is still refused, because rewriting the network tables to the destination domain is genuinely not part of this plugin, but a free plugin's own error text should not read as an upsell.
* "Tested up to" was declared in the plugin header as well as in this readme. WordPress.org reads the readme; declaring it in two places is how a listing ends up advertising a compatibility claim nobody wrote. The header line is gone, the readme is unchanged.

= 1.3.1 =
* The translation template was regenerated. 57 strings added to the plugin since the template was last built were missing from it, so no translator could reach them in any language, and 2 strings the plugin no longer uses have been dropped. Nothing you see changes; what a translator can see does.

= 1.3.0 =
* Added: **scheduled backups are now free.** Daily or weekly, with a retention rule, running unattended through WordPress cron and using the same engine as a manual backup.
* Added: **off-site copies are now free.** Every backup can be copied to an FTP or FTPS server, or to a folder outside the web root such as a mounted drive or NAS. A backup that lives only on the machine it protects is not a backup.
* Added: a destination registry, so an add-on contributes further destinations through the `migrator/backup_destinations` filter instead of the free plugin knowing about them.
* Changed: the free plugin no longer stores settings it cannot act on. A backup strategy or an encryption passphrase belongs to whatever implements them.
* Fixed: deactivating the paid add-on used to clear the backup cron event, which stopped the site's backups. Scheduling belongs to this plugin now, so it keeps running.
* Note for existing Migrator PRO users: your schedule, retention, exclusions and off-site credentials carry over automatically, including the passwords. Nothing needs re-entering.

= 1.2.18 =
* Fixed: the package no longer ships its own translation files. WordPress.org builds language packs from translate.wordpress.org, and a bundled catalogue shadows that pack, so a translation corrected upstream could not reach you until the next release. Your language now comes from the language pack, which is the copy that stays current.

= 1.2.17 =
* Fixed: the safeguard that is supposed to stop a restore writing over Migrator's own plugin folder had never worked. It compared against the folder name the plugin used before it was renamed, so on every current installation nothing matched, and restoring an older backup could extract an older copy of the plugin over the code that was running the restore. The folder names are now taken from the installation itself, so a future rename cannot break it again.
* Fixed: the same stale names were used to decide which plugin folders an export must never prune.

= 1.2.16 =
* Fixed: the plugin recorded 1.2.13 as its own version inside every archive it wrote, because the version constant had been left behind when the header was bumped. The number is stamped into the manifest of each backup and also busts the admin asset cache, so an archive said it came from an older plugin than the one that made it. The constant is now checked against the header when the package is built, so it cannot drift again.

= 1.2.15 =
* Fixed: the backup directory's .htaccess carried only the Apache 2.2 form of the deny rule. Apache 2.4 does not understand it without mod_access_compat, so on those servers the directory holding full database dumps had no server-level protection, leaving only the random token in the filename, which is a backstop for hosts that ignore .htaccess and not a replacement for the rule. Both forms are now written, each behind its own IfModule. An existing installation is corrected the next time the workspace is prepared.
* Fixed: addresses stored without a scheme, in the "//host/wp-content/..." form, matched none of the replacement pairs and survived a restore still pointing at the site the backup came from. They are now rewritten with the rest.

= 1.2.14 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.2.13 =
* Fixed: the PRO pricing line claimed a PLN price would appear during purchase. Purchases settle in EUR, so the line now says the price is billed in EUR.

= 1.2.12 =
* Fixed: ticking a database view under "Exclude specific database tables" now leaves it out of the backup. The list offers views alongside tables, but only tables were being skipped, so a ticked view still ended up in the archive.

= 1.2.11 =
* The PRO notice in the admin, and the PRO section of this readme, now list what Migrator Pro actually ships, including table sync, and say plainly that incremental backups cover files while every archive still carries the whole database. Multisite is described as network to network, which is what the admin does.

= 1.2.10 =
* Docs: the Multisite answer said the plugin is Multisite compatible without saying that a network restore is refused in the free edition. It now says so, and points at the Pro add-on for network migration.


= 1.2.9 =
* Fixed: restoring into a subdirectory doubled the new address (https://site.com/shop/shop). A site's home and site address are normally the same string, and it was rewritten twice.

= 1.2.7 =
* Translations: completed Polish, German and Spanish for the PRO upgrade panel.

= 1.2.6 =
* Readme: added a factual comparison with Duplicator and All-in-One WP Migration.

= 1.2.5 =
* Security: hardened backup workspace path handling against traversal (defense in depth).

= 1.2.4 =
* Translation quality pass: corrected Polish, German and Spanish (product names kept in English, legal withdrawal terminology, WooCommerce glossary and grammar fixes).

= 1.2.3 =
* Documentation: readme links are now labelled links.

= 1.2.2 =
* Shortened display name (dropped the Plogins prefix; slug unchanged).

= 1.2.1 =
* Added a contextual written migration-help link after a successful backup.
* Fixed disk-space preflight formatting type handling.

= 1.2.0 =
* New: standalone serialization-safe search and replace (admin tool + dry run + `wp migrator replace`) to change a domain, URL or path without corrupting serialized data.
* New: inspect a stored backup before restoring: it shows the source URL, WordPress and PHP versions and table count, and runs pre-restore checks (table prefix, disk space, writable files).

= 1.1.1 =
* Added a Free vs PRO overview to the readme.

= 1.1.0 =
* New: in-plugin overview of Plogins Migrator PRO (incremental + scheduled backups, off-site storage, one-click cloud restore) on the admin screen.

= 1.0.3 =
* Clearer name: Plogins Migrator - Site Migration and Backup (it backs up and migrates the whole site, not only WooCommerce).
* Hardened the export AJAX handler: the request payload is fully sanitized before any filter callback runs.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.3.3 =
* Renamed to Plogins Migrator for a more distinctive plugin name.

= 0.3.2 =
* Tidier saved-backup rows: the date and size lead, the long file name is a muted single line that no longer wraps, and the row reflows neatly on narrow screens.

= 0.3.1 =
* Your saved backups now appear inside the "Restore a backup" card, so you can restore one in place without scrolling past it.

= 0.3.0 =
* New "Your backups" section: every backup stored on the site is listed with its date and size, so you can download, restore or delete it in one click without leaving the screen.
* Restore straight from a stored backup (gzip backups are unpacked automatically). The backup file is kept, not consumed.
* Added one-click presets to the backup screen: Full site, Database only and Media only set the right exclusions for you.

= 0.2.0 =
* Added a file-size explorer to the backup screen: scan wp-content, see each folder's size and file count, and tick folders or large files to leave out of the backup. Builds on the existing path exclusions.

= 0.1.0 =
* First release.
* One-file backup of the database (tables, views, triggers and stored routines) and all of `wp-content`.
* Restore to the same site, or migrate to a new host with serialization-safe URL and path rewriting.
* Selective backup: leave out media, themes, plugins, cache, spam comments, post revisions, transients, WooCommerce sessions or Action Scheduler tables.
* In-browser resumable export with a progress bar and a direct download, plus drag-and-drop restore.
* WP-CLI `export` and `import` for sites too large for the browser.
* Safety first: a pre-import database snapshot with automatic rollback if a restore fails, per-item checksums, and a refusal to import across a mismatched table prefix.

== Upgrade Notice ==

= 1.13.0 =
Pull into a site with another table prefix, and old addresses in block attributes are rewritten on restore.

= 1.12.0 =
Standalone installer in the free plugin, restore across table prefixes, safe mode and backup warnings.

= 1.11.5 =
Plain hyphen in the Pull and Push keys table.

= 1.11.4 =
Pull and Push files refuse direct requests.

= 1.11.3 =
The Pull and Push access screen can now be translated.

= 1.11.2 =
LiteSpeed servers: the failed-backup email now includes the .htaccess lines that let scheduled backups finish.

= 1.11.1 =
Backup and restore fixes: failed table reads stop the backup, clones keep their own schedule and off-site storage, URL-encoded links are rewritten.

= 1.11.0 =
Sites that set DISALLOW_FILE_MODS: restores from wp-admin now skip plugins, themes and other code files. Use WP-CLI to restore those.

= 1.10.0 =
Adds "Roll back" on the Plugins screen: reinstall an earlier WordPress.org release of a plugin, after a full backup.

= 1.5.0 =
Adds Pull and Push: copy a live site to another server over HTTP, with resume and changes-only updates. Off until you switch it on.

= 1.4.0 =
Recommended for everyone. Backups made with 1.3.x may contain damaged percent signs and non-ASCII text. After updating, make a fresh backup.
