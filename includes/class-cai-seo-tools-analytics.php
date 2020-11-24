<?php
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAI_SEO_Tools_Analytics')){
  class CAI_SEO_Tools_Analytics{
    function __construct(){
      add_action('admin_menu', array($this, 'create_analytics_menu'));
    }

    function create_analytics_menu(){
      add_submenu_page(
        'cai-seo-tools-menu',
        esc_html__('Website Analytics', 'cai-seo-tools'),
        esc_html__('Website Analytics', 'cai-seo-tools'),
        'manage_options',
        //'cai-seo-tools-menu', 
        'cai-seo-tools-analytics',
        array($this, 'cai_seo_tools_analytics_page')
      );
    }

    //551eaa0b1363136cad9319b9dfb1b3b0
    function cai_seo_tools_analytics_page(){ ?>
      <div class="wrap">
        <h1><?php echo esc_html__('Childress Agency Analytics Report', 'cai-seo-tools'); ?></h1>
        <iframe src="https://the-childress-agency-inc.agencyanalytics.app/#/Childress1$/:jcampbell@childressagency.com" style="width:100%;height:100vh;" />
      </div>
    <?php }
  }
}