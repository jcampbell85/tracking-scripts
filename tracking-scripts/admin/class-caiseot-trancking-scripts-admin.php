<?php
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
      require_once $this->settings['dir'] . '/tracking-scripts/admin/options-page.php';
    }
  }
}