<?php
/**
 * Plugin Name: CAI SEO Tools
 * Description: Childress Agency SEO Tools
 * Author: Childress Agency
 * Author URI: https://childressagency.com
 * Copyright: Childress Agency
 * Version: 1.0.0
 * Text Domain: cai-seo-tools
 * 
 * @author jcampbell
 * @since 1.0.0
 * @package CAI_SEO_Tools
 */

if(!defined('ABSPATH')){ exit; }

define('CAI_SEO_TOOLS_DIR', dirname(__FILE__));
define('CAI_SEO_TOOLS_URL', plugin_dir_url(__FILE__));

if(!class_exists('CAI_SEO_Tools')){
  class CAI_SEO_Tools{
    function __construct(){
      $this->load_dependencies();
      $this->init();
    }

    function load_dependencies(){
      require_once CAI_SEO_TOOLS_DIR . '/includes/class-cai-seo-tools-gtm.php';
      //require_once CAI_SEO_TOOLS_DIR . '/includes/class-cai-seo-tools-analytics.php';
    }

    function init(){
      add_action('init', array($this, 'load_textdomain'));
      add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_styles'));

      add_action('admin_menu', array($this, 'create_admin_menu'));

      $cai_seo_tools_gtm = new CAI_SEO_Tools_GTM();
      //$cai_seo_tools_analytics = new CAI_SEO_Tools_Analytics();
    }

    function load_textdomain(){
      load_plugin_textdomain('cai-seo-tools', false, basename(dirname(__FILE__)) . '/languages');
    }

    function enqueue_admin_styles(){
      wp_register_style(
        'cai_seo_tools_css',
        CAI_SEO_TOOLS_URL . 'css/cai-seo-tools.css',
        false,
        '1.0.0'
      );

      wp_enqueue_style('cai_seo_tools_css');
    }

    function create_admin_menu(){
      add_menu_page(
        esc_html__('Childress Agency SEO Tools', 'cai-seo-tools'),
        esc_html__('Childress Agency SEO Tools', 'cai-seo-tools'),
        'manage_options',
        'cai-seo-tools-menu',
        false,
        plugins_url('cai-seo-tools/images/cai-logo.png'),
        81
      );
    }
  } //end class

  $cai_seo_tools = new CAI_SEO_Tools();
}