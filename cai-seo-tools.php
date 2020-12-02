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
 * @author Childress Agency
 * @since 1.0.0
 * @package CAI_SEO_Tools
 */

if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAI_SEO_Tools')){
  class CAI_SEO_Tools{
    private $settings;

    function __construct(){
      $this->settings = array(
        'plugin_name' => __('Childress Agency SEO Tools', 'cai-seo-tools'),
        'plugin_slug' => 'caiseot',
        'version' => '1.0.0',
        'dir' => dirname(__FILE__),
        'url' => plugin_dir_url(__FILE__),
        'license_active' => false,
        'tools' => array(
          'tracking_scripts' => false,
          'dynamic_phone_number' => false,
          'agency_analytics_simple' => false,
          'agency_analytics_advanced' => false,
          'schema-markup' => false
        ),
        'capability' => 'manage_options',
        'body_open_support' => get_option('caiseot_body_open_support')
      );

      $this->validate_tools();
      $this->init();
    }

    function validate_tools(){
      // get the license from option field, send that and url to api
      // is license active
      // what tools are enabled for the license
      $this->settings['license_active'] = true;

      if($this->settings['license_active']){
        $this->settings['tracking_scripts'] = true;
      }
    }

    function init(){
      add_action('init', array($this, 'load_textdomain'));

      add_action('admin_init', array($this, 'register_body_open_support_setting'));

      add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_styles'));
      add_action('admin_menu', array($this, 'create_admin_menu'));

      if($this->settings['license_active']){
        if($this->settings['tools']['tracking_scripts']){
          require_once $this->settings['dir'] . '/tracking-scripts/class-caiseot-tracking-scripts.php';
          $caiseot_tracking_scripts = new CAISEOT_Tracking_Scripts($this->settings);
        }

        if($this->settings['tools']['dynamic_phone_number']){
          require_once $this->settings['dir'] . '/dynamic_phone_number/class-caiseot-dynamic-phone-number.php';
        }
      }
    }

    function load_textdomain(){
      load_plugin_textdomain($this->settings['plugin_name'], false, basename(dirname(__FILE__)) . '/languages');
    }

    function register_body_open_support_setting(){
      add_settings_section(
        'misc',
        'caiseot_body_open_support'
      );
      
      if($this->settings['body_open_support'] == '' || $this->settings['body_open_support'] == false){
        $body_open_test = $this->is_body_open_supported();
        if(is_admin() && current_user_can('manage_options')){
          update_option('caiseot_body_open_support', $body_open_test);
        }
      }
    }

    function enqueue_admin_styles(){
      wp_register_style(
        $this->settings['plugin_name'],
        $this->settings['url'] . 'css/cai-seo-tools.css',
        false,
        $this->settings['version']
      );

      wp_enqueue_style($this->settings['plugin-name']);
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

    function is_body_open_supported(){
      //need to use yes/no rather than true/false because get_option
      // will return false if the option doesn't exist or is empty
      if(!function_exists('wp_body_open')){
        //wordpress version probably < 5.2
        return 'no';
      }

      $body_open_function = 'wp_body_open\s*\(|do_action\s*\(\s*["\']wp_body_open';
      $header_file = file_get_contents(get_stylesheet_directory() . '/header.php');
      if(preg_match('/' . $body_open_function . '/i', $header_file) > 0){
        return 'yes';
      }

      return 'no';
    }
  } //end class

  $cai_seo_tools = new CAI_SEO_Tools();
}