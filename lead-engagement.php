<?php
/**
 * Plugin Name: Lead Engagement
 * Plugin URI: https://simrankoushal.com
 * Description: Lightweight floating contact icon and lead engagement popup powered by ACF.
 * Version: 1.0.0
 * Author: Simran Koushal
 * Author URI: https://simrankoushal.com
 * Text Domain: lead-engagement
 */

defined( 'ABSPATH' ) || exit;

define( 'LEAD_ENGAGEMENT_VERSION', '1.0.0' );
define( 'LEAD_ENGAGEMENT_FILE', __FILE__ );
define( 'LEAD_ENGAGEMENT_DIR', plugin_dir_path( __FILE__ ) );
define( 'LEAD_ENGAGEMENT_URL', plugin_dir_url( __FILE__ ) );
define( 'LEAD_ENGAGEMENT_BASENAME', plugin_basename( __FILE__ ) );

require_once LEAD_ENGAGEMENT_DIR . 'includes/App.php';
require_once LEAD_ENGAGEMENT_DIR . 'includes/ACF.php';
require_once LEAD_ENGAGEMENT_DIR . 'includes/EnqueueAssets.php';

use LeadEngagement\App;

register_activation_hook( LEAD_ENGAGEMENT_FILE, [ App::class, 'activate' ] );
register_deactivation_hook( LEAD_ENGAGEMENT_FILE, [ App::class, 'deactivate' ] );

new App();