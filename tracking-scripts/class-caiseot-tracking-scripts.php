<?php
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAISEOT_Tracking_Scripts')){
  class CAISEOT_Tracking_Scripts{
    private $settings;
    private $gtm_id = '';

    function __construct($settings){
      $this->settings = $settings;
      $this->gtm_id = get_option('gtm_id');

      $this->public_init();
      $this->admin_init();
            
      add_action('admin_menu', array($this, 'create_gtm_setting_menu'));
      add_action('admin_init', array($this, 'gtm_page_init'));
    }

    function public_init(){
      require_once $this->settings['dir'] . '/tracking-scripts/public/class-caiseot-tracking-scripts-public.php';
      $tacking_scripts_public = new CAISEOT_Tracking_Scripts_Public($this->settings, $this->gtm_id);
    }

    function admin_init(){
      require_once $this->settings['dir'] . '/tracking-scripts/admin/class-caiseot-tracking-scripts-admin.php';
      $tracking_scripts_admin = new CAISEOT_Tracking_Scripts_Admin($this->settings, $this->gtm_id);
    }

    function create_gtm_setting_menu(){
      add_submenu_page(
        'cai-seo-tools-menu',
        esc_html__('Google Tag Manager Setting', 'cai-seo-tools'),
        esc_html__('Google Tag Manager Setting', 'cai-seo-tools'),
        'manage_options',
        //'gtm-id-setting',
        'cai-seo-tools-menu',
        array($this, 'gtm_page_display')
      );
    }

    function gtm_page_display(){ ?>
      <div class="wrap">
        <h1><?php echo esc_html__('Childress Agency SEO Tools', 'cai-seo-tools'); ?></h1>
        <form method="post" action="options.php" class="cai-seo-tools-gtm">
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

      register_setting(
        'cai_seo_tools_gtm_settings_section',
        'cai_seo_tools_head_insert',
        array($this, 'sanitize')
      );
      add_settings_field(
        'cai_seo_tools_head_insert',
        esc_html__('Enter scripts for the <head> section.', 'cai-seo-tools'),
        array($this, 'head_scripts_callback'),
        'cai-seo-tools-menu',
        'cai_seo_tools_gtm_settings_section'
      );

      register_setting(
        'cai_seo_tools_gtm_settings_section',
        'cai_seo_tools_footer_insert',
        array($this, 'sanitize')
      );
      add_settings_field(
        'cai_seo_tools_footer_insert',
        esc_html__('Enter scripts for the <footer> section.', 'cao-seo-tools'),
        array($this, 'footer_scripts_callback'),
        'cai-seo-tools-menu',
        'cai_seo_tools_gtm_settings_section'
      );
    }

    function print_section_info(){
      printf(esc_html__('Google Tag Manager Setting', 'cai-seo-tools'));
    }

    function gtm_id_callback(){
      if($this->settings['body_open_support'] == 'yes'){
        $message = 'Only enter the tag manager id - the rest of the code will automatically be entered in the <head> section and after the <body> open section.';
        printf(
          '<input type="text" id="gtm_id" name="gtm_id" value="%s" />%s',
          isset($this->gtm_id) ? esc_attr($this->gtm_id) : '',
          '<br />' . esc_html__($message, 'cai-seo-tools')
        );
      }
      else{
        //add a button to re-check - use update_option to empty the value first
        $message = '<p>This theme does not support wp_body_open. The code for the Google Tag Manager will need to be added manually. To enable wp_body_open support you must be running WordPress version 5.2 or later and call wp_body_open() directly after the opening <body> tag.</p>';
        printf(esc_html__($message, 'cai-seo-tools'));
      }
    }

    function head_scripts_callback(){
      printf(
        '<textarea rows="8" id="cai_seo_tools_head_insert" name="cai_seo_tools_head_insert">%s</textarea>',
        esc_html(get_option('cai_seo_tools_head_insert'))
      );
    }

    function footer_scripts_callback(){
      printf(
        '<textarea rows="8" id="cai_seo_tools_footer_insert" name="cai_seo_tools_footer_insert">%s</textarea>',
        esc_html(get_option('cai_seo_tools_footer_insert'))
      );
    }
  } //end class
}