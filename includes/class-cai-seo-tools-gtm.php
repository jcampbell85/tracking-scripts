<?php
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAI_SEO_Tools_GTM')){
  class CAI_SEO_Tools_GTM{
    private $gtm_id = '';
    private $body_open_support = false;

    function __construct(){
      $this->gtm_id = get_option('gtm_id');
      $this->body_open_support = $this->is_body_open_supported();
            
      add_action('admin_menu', array($this, 'create_gtm_setting_menu'));
      add_action('admin_init', array($this, 'gtm_page_init'));

      if(!is_admin()){
        add_action('wp_head', array($this, 'head_insert'), 5);
        add_action('wp_body_open', array($this, 'body_open_insert'), 5);
        add_action('wp_footer', array($this, 'footer_insert'), 5);
      }
    }

    function head_insert(){
      if($this->gtm_id != ''){
        printf('<!-- Google Tag Manager -->' . "\n" . 
                '<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({\'gtm.start\':
                  new Date().getTime(),event:\'gtm.js\'});var f=d.getElementsByTagName(s)[0],
                  j=d.createElement(s),dl=l!=\'dataLayer\'?\'&l=\'+l:\'\';j.async=true;j.src=
                  \'https://www.googletagmanager.com/gtm.js?id=\'+i+dl;f.parentNode.insertBefore(j,f);
                  })(window,document,\'script\',\'dataLayer\',\'%s\');</script>' . "\n" . 
                '<!-- End Google Tag Manager -->' . "\n",
                $this->gtm_id
              );
      }

      $head_insert = get_option('cai_seo_tools_head_insert');
      if($head_insert != ''){
        echo $head_insert . "\n";
      }
    }

    function body_open_insert(){
      if($this->gtm_id != ''){
        printf('<!-- Google Tag Manager (noscript) -->' . "\n" .
                '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n" .
                '<!-- End Google Tag Manager (noscript) -->' . "\n",
                $this->gtm_id
              );
      }
    }

    function footer_insert(){
      $footer_insert = get_option('cai_seo_tools_footer_insert');
      if($footer_insert != ''){
        echo $footer_insert . "\n";
      }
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
      if($this->body_open_support){
        printf(
          '<input type="text" id="gtm_id" name="gtm_id" value="%s" />',
          isset($this->gtm_id) ? esc_attr($this->gtm_id) : ''
        );
      }
      else{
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

    function is_body_open_supported(){
      if(!function_exists('wp_body_open')){
        return false;
      }

      $body_open_function = 'wp_body_open\s*\(|do_action\s*\(\s*["\']wp_body_open';
      $header_file = file_get_contents(get_stylesheet_directory() . '/header.php');
      if(preg_match('/' . $body_open_function . '/i', $header_file) > 0){
        return true;
      }

      return false;
    }
  } //end class
}