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

      $this->public_init();
      $this->admin_init();
    }

    function public_init(){
      require_once $this->settings['dir'] . '/tracking-scripts/public/class-caiseot-tracking-scripts-public.php';
      $tacking_scripts_public = new CAISEOT_Tracking_Scripts_Public($this->settings, $this->gtm_id);
    }

    function admin_init(){
      require_once $this->settings['dir'] . '/tracking-scripts/admin/class-caiseot-tracking-scripts-admin.php';
      $tracking_scripts_admin = new CAISEOT_Tracking_Scripts_Admin($this->settings, $this->gtm_id);
    }
  } //end class
}