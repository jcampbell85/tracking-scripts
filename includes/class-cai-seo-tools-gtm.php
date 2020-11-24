<?php
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAI_SEO_Tools_GTM')){
  class CAI_SEO_Tools_GTM{
    private $gtm_id = '';

    function __construct(){
      $this->gtm_id = get_option('gtm_id');

      add_action('admin_menu', array($this, 'create_gtm_setting_menu'));
      add_action('admin_init', array($this, 'gtm_page_init'));
    }

    function create_gtm_setting_menu(){
      add_submenu_page(
        'cai-seo-tools-menu',
        esc_html__('Google Tag Manager Setting', 'cai-seo-tools'),
        esc_html__('Google Tag Manager Setting', 'cai-seo-tools'),
        'manage_options',
        //'gtm-id-setting',
        'cai-seo-tools-menu',
        array($this, 'cai_seo_tools_gtm_page')
      );
    }

    function cai_seo_tools_gtm_page(){ ?>
      <div class="wrap">
        <h1><?php echo esc_html__('Childress Agency SEO Tools', 'cai-seo-tools'); ?></h1>
        <form method="post" action="options.php">
          <?php
            settings_fields('cai_seo_tools_gtm_settings_section');
            do_settings_sections('cai-seo-tools-menu');
            submit_button();
          ?>
        </form>
      </div>
    <?php }

    function gtm_page_init(){
      add_settings_section(
        'cai_seo_tools_gtm_settings_section',
        '',
        array($this, 'print_section_info'),
        'cai-seo-tools-menu'
      );

      register_setting(
        'cai_seo_tools_gtm_settings_section',
        'gtm_id',
        array($this, 'sanitize')
      );
      add_settings_field(
        'gtm_id',
        esc_html__('Google Tag Manager ID', 'cai-seo-tools'),
        array($this, 'gtm_id_callback'),
        'cai-seo-tools-menu',
        'cai_seo_tools_gtm_settings_section'
      );
    }

    function print_section_info(){
      printf(esc_html__('Google Tag Manager Setting', 'cai-seo-tools'));
    }

    function gtm_id_callback(){
      if(function_exists('wp_body_open')){
        printf(
          '<input type="text" id="gtm_id" name="gtm_id" value="%s" />',
          isset($this->gtm_id) ? esc_attr($this->gtm_id) : ''
        );
      }
      else{
        $message = '<p>This theme does not support wp_body_open.</p>';
        printf(esc_html__($message, 'cai-seo-tools'));
      }
    }
  }
}