<?php
/**
 * CAISEOT_Tracking_Scripts_Admin
 * 
 * The admin functions of the Tracking Scripts portion of the plugin
 * 
 * @type class
 * @since 1.0.0
 * 
 * @param $settings
 * @return n/a
 */
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAISEOT_Tracking_Scripts_Admin')){
  class CAISEOT_Tracking_Scripts_Admin{
    private $settings;
    private $gtm_id;

    function __construct($settings, $gtm_id){
      $this->settings = $settings;
      $this->gtm_id = $gtm_id;

      add_action('admin_menu', array($this, 'create_tracking_scripts_menu'));
      add_action('admin_init', array($this, 'tracking_scripts_page_init'));
    }

    function create_tracking_scripts_menu(){
      add_submenu_page(
        'cai-seo-tools-menu',
        esc_html__('Tracking Scripts', 'cai-seo-tools'),
        esc_html__('Tracking Scripts', 'cai-seo-tools'),
        'manage_options',
        'cai-seo-tools-menu',
        array($this, 'tracking_scripts_page_display')
      );
    }

    function tracking_scripts_page_display(){
      require_once $this->settings['dir'] . '/tracking-scripts/admin/settings-forms.php';
    }

    function tracking_scripts_page_init(){
      add_settings_section(
        'caiseot_gtm_settings_section',
        'Google Tag Manager ID',
        '',
        'caiseot-gtm-settings'
      );
      $this->register_gtm_settings_fields();

      add_settings_section(
        'caiseot_tracking_scripts_settings_section',
        'Tracking Scripts',
        '',
        'cai-seo-tools-menu'
      );
      $this->register_tracking_scripts_settings_fields();
    }

    function register_gtm_settings_fields(){
      register_setting(
        'caiseot_gtm_settings_section',
        'caiseot_gtm_id',
        'trim'
      );
    }

    function register_tracking_scripts_settings_fields(){
      register_setting(
        'caiseot_tracking_scripts_settings_section',
        'caiseot_head_insert',
        'trim'
      );

      register_setting(
        'caiseot_tracking_scripts_settings_section',
        'caiseot_body_open_insert',
        'trim'
      );

      register_setting(
        'caiseot_tracking_scripts_settings_section',
        'caiseot_footer_insert',
        'trim'
      );
    }
  }
}