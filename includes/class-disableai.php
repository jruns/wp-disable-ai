<?php

/**
 * The file that defines the core plugin class
 *
 * This is used to define admin-specific hooks, public-facing site hooks, 
 * and load active utilities.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @link       https://github.com/jruns/wp-disable-ai
 * @since      0.1.0
 *
 * @package    DisableAI
 * @subpackage DisableAI/includes
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

class DisableAI {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    0.1.0
	 * @access   protected
	 * @var      DISAI_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    0.1.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    0.1.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * The current plugin settings.
	 *
	 * @since    0.1.0
	 * @access   protected
	 * @var      array    $settings    The current plugin settings.
	 */
	protected $settings;

	/**
	 * If we should only check wp-config.php constants for active plugins.
	 *
	 * @since    0.4.1
	 * @access   protected
	 * @var      array    $wpconfig_mode    The wp-config mode setting.
	 */
	protected $wpconfig_mode;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    0.1.0
	 */
	public function __construct() {
		if ( defined( 'DISAI_VERSION' ) ) {
			$this->version = DISAI_VERSION;
		} else {
			$this->version = '1.1.0';
		}
		$this->plugin_name = 'disable-ai';

		$this->load_dependencies();
		$this->define_admin_hooks();
		$this->load_utilities();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - DISAI_Loader. Orchestrates the hooks of the plugin.
	 * - DISAI_Admin. Defines all hooks for the admin area.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    0.1.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-loader.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-admin.php';

		$this->loader = new DISAI_Loader();

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    0.1.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new DISAI_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_init', $plugin_admin, 'registersettings' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_options_page' );
		$this->loader->add_action( 'plugin_action_links_' . DISAI_BASE_NAME, $plugin_admin, 'add_plugin_action_links' );
	}

	private function load_settings() {
		$defaults = array(
			'plugin' => array(),
			'theme' => array(),
			'core' => array()
		);
		$this->settings = wp_parse_args( get_option( 'disai_settings' ), $defaults );

		$this->wpconfig_mode = false;
		if( defined( 'DISAI_ENABLE_WPCONFIG_MODE' ) && rest_sanitize_boolean( constant( 'DISAI_ENABLE_WPCONFIG_MODE' ) ) ) {
			$this->wpconfig_mode = true;
		}
	}

	private function utility_is_active( $className ) {
		$className = str_replace( 'DISAI_', '', $className );

		$constant_name = strtoupper( 'disai_' . $className );
		$utility = explode( '_', strtolower( $className ) );

		$utility_type = $utility[0] ?? '';
		$utility_name = $utility[1] ?? '';

		unset( $utility[0] );
		$utility_name = ! empty( $utility ) ? join( '_', $utility ) : '';

		if( defined( $constant_name ) ) {
			if ( rest_sanitize_boolean( constant( $constant_name ) ) ) {
				return true;
			}
		} else if ( ! $this->wpconfig_mode ) {
			if ( array_key_exists( $utility_name, $this->settings[$utility_type] ) && $this->settings[$utility_type][$utility_name] ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Load enabled utilities
	 */
	private function load_utilities() {
		$avail_utilities = array(
			'Core_Disable_Ai',
			'Core_Hide_Connectors_Page',
			'Plugin_Aioseo',
			'Plugin_Elementor',
			'Plugin_Enable_Media_Replace',
			'Plugin_Jetpack',
			'Plugin_RankMath',
			'Plugin_Wpforms',
			'Plugin_Yoast'
		);

		$utilities_dir = dirname( __FILE__ ) . '/utilities/';
		$this->load_settings();

		foreach( $avail_utilities as $util_class ) {
			$className = 'DISAI_' . $util_class;

			if ( $this->utility_is_active( $className ) ) {
				$file = 'class-' . str_replace( '_', '-', strtolower( $util_class ) ) . '.php';

				if ( file_exists( $utilities_dir . $file ) ) {
					include_once( $utilities_dir . $file );

					// Activate on after_setup_theme so we can access filters
					add_action( 'after_setup_theme', function() use ( $utilities_dir, $file, $className ) {
						$utility = new $className;
						$utility->run();
					}, 1 );
				}
			}
		}
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    0.1.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     0.1.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     0.1.0
	 * @return    DISAI_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     0.1.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

}