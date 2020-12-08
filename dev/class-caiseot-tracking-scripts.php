<?php
/**
 * CAISEOT_Tracking_Scripts
 * 
 * Initializer for the tracking scripts portion of the plugin
 * 
 * @type class
 * @since 1.0.0
 * 
 * @param $settings (array)
 * @return n/a
 */
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAISEOT_Tracking_Scripts')){
  class CAISEOT_Tracking_Scripts{
    private $settings;
    private $gtm_id = '';

    function __construct($settings){
      $this->settings = $settings;
      $this->gtm_id = get_option('caiseot_gtm_id');

      $this->load_dependencies();
      $this->define_public_hooks();
      $this->define_admin_hooks();
    }

    function load_dependencies(){
      require_once $this->settings['dir'] . '/tracking-scripts/public/class-caiseot-tracking-scripts-public.php';
      require_once $this->settings['dir'] . '/tracking-scripts/admin/class-caiseot-tracking-scripts-admin.php';
    }

    function define_public_hooks(){
      $tracking_scripts_public = new CAISEOT_Tracking_Scripts_Public($this->gtm_id);

      add_action('wp_head', array($tracking_scripts_public, 'head_insert'), 5);
      add_action('wp_footer', array($tracking_scripts_public, 'footer_insert'), 5);

      if($this->settings['body_open_support'] == 'yes'){
        add_action('wp_body_open', array($tracking_scripts_public, 'body_open_insert'), 5);
      }
    }

    function define_admin_hooks(){
      $tracking_scripts_admin = new CAISEOT_Tracking_Scripts_Admin($this->settings, $this->gtm_id);

      add_action('admin_menu', array($tracking_scripts_admin, 'create_tracking_scripts_menu'));
      add_action('admin_init', array($tracking_scripts_admin, 'tracking_scripts_page_init'));
    }
  } //end class
}