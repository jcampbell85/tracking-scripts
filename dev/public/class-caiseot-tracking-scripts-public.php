<?php
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAISEOT_Tracking_Scripts_Public')){
  class CAISEOT_Tracking_Scripts_Public{
    private $settings;
    private $gtm_id = '';

    function __construct($settings, $gtm_id){
      $this->settings = $settings;
      $this->gtm_id = $gtm_id;

      add_action('wp_head', array($this, 'head_insert'), 5);
      add_action('wp_footer', array($this, 'footer_insert'), 5);
      
      if($this->settings['body_open_support'] == 'yes'){
        add_action('wp_body_open', array($this, 'body_open_insert'), 5);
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

      $head_insert = get_option('caiseot_head_insert');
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

      $body_insert = get_option('caiseot_body_open_insert');
      if($body_insert != ''){
        echo $body_insert . "\n";
      }
    }

    function footer_insert(){
      $footer_insert = get_option('caiseot_footer_insert');
      if($footer_insert != ''){
        echo $footer_insert . "\n";
      }
    }
  }
}