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

    function __construct($settings){
      $this->settings = $settings;
    }

    function create_menu_item(){
      add_submenu_page(
        'cai-seo-tools-menu',
        esc_html__('Tracking Scripts', 'cai-seo-tools'),
        esc_html__('Tracking Scripts', 'cai-seo-tools'),
        'manage_options',
        'cai-seo-tools-menu',
        array($this, 'page_display')
      );
    }

    function page_display(){
      require_once $this->settings['dir'] . '/tracking-scripts/admin/caiseot-tracking-scripts-settings-form.php';
    }

    function create_settings_page(){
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
        array(
          'type' => 'string',
          'sanitize_callback' => 'sanitize_text_field'
        )
      );
    }

    function register_tracking_scripts_settings_fields(){
      register_setting(
        'caiseot_tracking_scripts_settings_section',
        'caiseot_head_insert',
        array(
          'type' => 'string',
          'sanitize_callback' => 'trim'
        )
      );

      register_setting(
        'caiseot_tracking_scripts_settings_section',
        'caiseot_body_open_insert',
        array(
          'type' => 'string',
          'sanitize_callback' => 'trim'
        )
      );

      register_setting(
        'caiseot_tracking_scripts_settings_section',
        'caiseot_footer_insert',
        array(
          'type' => 'string',
          'sanitize_callback' => 'trim'
        )
      );
    }
  }
}