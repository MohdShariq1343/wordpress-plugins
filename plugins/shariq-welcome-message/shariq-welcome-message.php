<?php
/**
 * Plugin Name: Shariq Welcome Message
 * Description: A user-friendly welcome message plugin with an admin settings page, shortcode, CSS, JavaScript, and plugin lifecycle hooks.
 * Version: 1.0.0
 * Author: Mohd Shariq
 * Text Domain: shariq-welcome-message
 */

if(!defined('ABSPATH')){
	exit();
}

define('SWM_VERSION', '1.0.0');
define('SWM_PLUGIN_FILE', __FILE__);
define('SWM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SWM_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Runs once when the plugin is activated.
 */

function swm_activate_plugin(){
	$default_options = array(
     'message_text' => 'Welcome! Thanks for visiting our website.',
     'button_text' => 'Dismiss',
     'background_color' => '#1d4ed8',
	);

	if( false === get_option('swm_options' )){
		add_option('swm_options',$default_options);
	}
}

register_activation_hook(__FILE__ , 'swm_activate_plugin');


/**
 * Runs when the plugin is deactivated.
 * We intentionally keep saved settings so they are available if the plugin
 * is activated again. Deactivation is not the same as uninstalling.
 */
 
 function swm_deactivate_plugin(){

 }

 register_deactivation_hook(__FILE__, 'swm_deactivate_plugin');

// Load the admin and front-end features.
require_once SWM_PLUGIN_DIR . 'includes/admin-menu.php';
require_once SWM_PLUGIN_DIR . 'includes/public-show.php';
