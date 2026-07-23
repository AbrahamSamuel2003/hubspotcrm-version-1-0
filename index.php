<?php
/**
 * WP HubSpot CRM.
 *
 * WP HubSpot CRM plugin file.
 *
 * @package   Smackcoders\HSCRM
 * @copyright Copyright (C) 2010-2020, Smackcoders Inc - info@smackcoders.com
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU General Public License, version 3 or higher
 *
 * @wordpress-plugin
 * Plugin Name: WP HubSpot CRM
 * Version:     1.0
 * Plugin URI:  https://www.smackcoders.com/wp-leads-builder-any-crm-pro.html
 * Description: Sync data from Webforms (contact 7 , Ninja & Gravity ) and WP User data to HubSpot CRM. Embed forms as Posts, Pages & Widgets.
 * Author:      Smackcoders
 * Author URI:  https://www.smackcoders.com/wordpress.html
 * Text Domain: wp-hubspot
 * Domain Path: /languages
 * License:     GPL v3
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

if ( ! defined( 'ABSPATH' ) )
exit; // Exit if accessed directly

class HubSpotSmLBHandler {

	public $version = '1.0';

	protected static $_instance = null;

	/**
	 * Main HubSpotSmLBHandler Instance.
	 *
	 * Ensures only one instance of HubSpotSmLBHandler is loaded or can be loaded.
	 *
	 * @since 1.0
	 * @static
	 * @return HubSpotSmLBHandler - Main instance.
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	public function __construct() {
		$this->define_constants();
		$this->includes();

		add_action( 'init', array( $this, 'frontend_init_pro') );
		$this->init();
		$this->init_hooks();

	}

	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'init' ), 0 );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ),  array($this, 'lb_plugin_row_meta'), 10, 2 );

		register_activation_hook(__FILE__, array($this, 'activate'));

		if(!function_exists('admin_notice_hubspot_addon')){
			function admin_notice_hubspot_addon() {
				global $pagenow;
				$active_plugins = get_option( "active_plugins" );
				if ( $pagenow == 'plugins.php' && !in_array('wp-leads-builder-any-crm/index.php', $active_plugins) ) {
					?>
						<div class="notice notice-warning is-dismissible" >
						<p> WP HubSpot CRM is an addon of <a href="https://wordpress.org/plugins/wp-leads-builder-any-crm/?utm_source=web&utm_medium=wp_org&utm_campaign=readme" target="blank" style="cursor: pointer;text-decoration:none">WP Leads Builder for CRM</a> plugin, kindly install it to continue using WP Form to CRM integration. </p>

						</div>
						<?php 
				}
			}
		}

		add_action( 'admin_notices', 'admin_notice_hubspot_addon' );
	}

	public function activate()
	{
		
	}

	public function define_constants() {
		$this->define( 'SM_LB_HUBSPOT_PLUGIN_FILE', __FILE__ );
		$this->define( 'SM_LB_HUBSPOT_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
		$this->define( 'SM_LB_HUBSPOT_DIR', plugin_dir_path(__FILE__));
		$this->define( 'SM_LB_HUBSPOT_SLUG', 'wp-hubspot' );
		$this->define( 'SM_LB_HUBSPOT_URL_DIR',plugins_url(SM_LB_HUBSPOT_SLUG.'/',dirname(__FILE__,1)));
		$this->define( 'SM_LB_HUBSPOT_SETTINGS', 'WP HubSpot Crm' );
		$this->define( 'SM_LB_HUBSPOT_VERSION', '1.0');
		$this->define( 'SM_LB_HUBSPOT_NAME', 'WP HubSpot Crm' );
		$this->define( 'SM_LB_HUBSPOT_URL',site_url().'/wp-admin/admin.php?page='.SM_LB_HUBSPOT_SLUG.'/index.php');
	}

	public function define( $name, $value ) {
		if ( ! defined( $name ) ) {
			define( $name, $value );
		}
	}

	public function init() {
		if(is_admin()) :
			do_action( 'uci_init' );
		endif;
	}

	public function includes() {
		include_once ( 'admin/lb-admin.php' );
	}

	public static function lb_plugin_row_meta( $links, $file ) {
		if ( $file == SM_LB_HUBSPOT_PLUGIN_BASENAME ) {
			$row_meta = array(
					'support'  => '<a href="' . esc_url( apply_filters( 'SM_LB_HUBSPOT_support_url', 'https://www.smackcoders.com/support.html?utm_source=lead_builder_free&utm_campaign=plugin_menu&utm_medium=plugin' ) ) . '" title="' . esc_attr( __( 'Contact Support', 'wp-hubspot' ) ) . '" target="_blank">' . __( 'Support', 'wp-hubspot' ) . '</a>',
					);
			unset( $links['edit'] );
			return array_merge( $row_meta, $links );
		}
	}

	public static function frontend_init_pro()
	{
		if(!is_admin())
		{
			wp_enqueue_script('jquery-ui-datepicker');
			wp_enqueue_style('jquery-ui' , plugins_url('assets/css/jquery-ui.css', __FILE__) );
			wp_enqueue_style('front-end-styles' , plugins_url('assets/css/frontendstyles.css', __FILE__) );
			wp_enqueue_style('datepicker' , plugins_url('assets/css/datepicker.css', __FILE__) );
		}
	}

	public function includeFunction()
	{
		require_once("includes/hubspotFunctions.php");
	}
}
function HubSpotCRMSmackLB() {
	return HubSpotSmLBHandler::instance();
}
$GLOBALS['wp_leads_builder_for_any_crm'] = HubSpotCRMSmackLB();
