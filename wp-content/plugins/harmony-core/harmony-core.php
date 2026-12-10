<?php
/**
 * Plugin Name: Harmony Core
 * Description: Rozvrh lekcí, otevírací doba (včetně svátků a výjimek) a změny v rozvrhu pro Harmony Sport & Relax Club. Data zůstávají nezávislá na šabloně.
 * Version: 0.5.0
 * Author: Tiptop Studio
 * Author URI: https://tiptop-works.com
 * Requires at least: 6.1
 * Requires PHP: 8.0
 * Text Domain: harmony-core
 */

defined('ABSPATH') || exit;

define('HARMONY_CORE_VERSION', '0.5.0');
define('HARMONY_CORE_DIR', plugin_dir_path(__FILE__));
define('HARMONY_CORE_URL', plugin_dir_url(__FILE__));

/** Kdo smí upravovat rozvrh, otevírací dobu a změny (administrátor + šéfredaktor). */
define('HARMONY_CAP', 'edit_others_posts');

require_once HARMONY_CORE_DIR . 'includes/post-types.php';
require_once HARMONY_CORE_DIR . 'includes/holidays.php';
require_once HARMONY_CORE_DIR . 'includes/data.php';
require_once HARMONY_CORE_DIR . 'includes/prices.php';
require_once HARMONY_CORE_DIR . 'includes/staging.php';
require_once HARMONY_CORE_DIR . 'includes/frontend.php';
require_once HARMONY_CORE_DIR . 'includes/admin-trainers.php'; // obsahuje i harmony_personal_trainers() pro web
require_once HARMONY_CORE_DIR . 'includes/vouchers.php'; // dárkové poukazy (prototyp)

if (is_admin()) {
    require_once HARMONY_CORE_DIR . 'includes/admin-menu.php';
    require_once HARMONY_CORE_DIR . 'includes/admin-schedule.php';
    require_once HARMONY_CORE_DIR . 'includes/admin-hours.php';
    require_once HARMONY_CORE_DIR . 'includes/admin-changes.php';
    require_once HARMONY_CORE_DIR . 'includes/admin-classes.php';
    require_once HARMONY_CORE_DIR . 'includes/admin-prices.php';
}
