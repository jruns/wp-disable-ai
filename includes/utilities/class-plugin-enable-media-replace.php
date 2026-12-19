<?php

/**
 * Fired when Enable Media Replace utility is active.
 * 
 * This class defines all code necessary to disable AI features in Enable Media Replace.
 *
 * @link       https://github.com/jruns/wp-disable-ai
 * @since      1.2.0
 *
 * @package    DisableAI
 * @subpackage DisableAI/includes/utilities
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

class DISAI_Plugin_Enable_Media_Replace {

	public function __construct() {
	}

	/**
	 * Execute commands after initialization
	 *
	 * @since    1.2.0
	 */
	public function run() {
		add_filter( 'emr/feature/background', '__return_false' );
		add_filter( 'emr/feature/upscale', '__return_false' );
		add_filter( 'emr/feature/bulk', '__return_false' );
	}
}
