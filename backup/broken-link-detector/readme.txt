=== Broken Link Detector ===
Contributors: brainvire
Requires at least: 5.9
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

Scans WordPress and Elementor content for links and images, checks HTTP status codes, exports an Excel report, and supports bulk URL replacement from the uploaded workbook.

== Installation ==

1. Upload the `broken-link-detector` folder to `/wp-content/plugins/`.
2. Run `composer install --no-dev` inside the plugin folder (requires the PHP `zip` extension; PhpSpreadsheet may also need `gd` on some hosts).
3. Activate the plugin through the **Plugins** menu.
4. Open **Broken Link Detector** in the admin menu.

== Usage ==

1. Click **Start Scan** and wait for progress to finish.
2. Download the generated `.xlsx` report from `wp-content/uploads/broken-link-detector/`.
3. Fill the **Replace With** column for rows you want to update.
4. Upload the file under **Bulk URL Replacement** and click **Update URLs**.

== Notes ==

* Reports are downloaded through a nonce-protected admin endpoint (not public URLs).
* A backup of post content and Elementor JSON is stored in post meta before each affected post is modified.
* Large sites use AJAX batching to reduce timeouts.