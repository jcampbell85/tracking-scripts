<?php
/**
 * Tracking Scripts Options Page
 * 
 * @package Childress Agency SEO Tools
 * @subpackage Tracking Scripts
 * 
 * @since 1.0.0
 */
?>

<div class="wrap">
  <h1><?php echo esc_html__('Childress Agency SEO Tools', 'cai-seo-tools'); ?></h1>
  <h3><?php echo esc_html__('Tracking Scripts', 'cai-seo-tools'); ?></h3>
  <form method="post" action="options.php">
    <?php
      settings_fields('caiseot_gtm_settings_section');

      if($this->settings['body_open_support'] == 'yes'){
        printf(
          '<input type="text" id="caiseot_gtm_id" name="caiseot_gtm_id" value="%s" />',
          isset($this->gtm_id) ? esc_attr($this->gtm_id) : ''
        );
        submit_button();
      }
      else{
        printf(
          '<input type="hidden" id="caiseot_body_open_support" name="caiseot_body_open_support" value="" />%s',
          esc_html__('The wp_body_open() function is not supported on this website. The code for the Google Tag Manager will need to be added manually. To enable wp_body_open() support the site must be running WordPress version 5.2 or later and call wp_body_open() directly after the opening <body> tag.', 'cai-sei-tools')
        );
        submit_button('Re-Test');
      }
    ?>
  </form>
  <hr />
  <form method="post" action="options.php">
    <?php
      settings_fields('caiseot_tracking_scripts_settings_section');
      printf(
        '<textarea rows="8" id="caiseot_head_insert" name="caiseot_head_insert" class="large-text">%s</textarea>',
        esc_html(get_option('caiseot_head_insert'))
      );

      printf(
        '<textarea rows="8" id="caiseot_body_open_insert" name="caiseot_body_open_insert" class="large-text">%s</textarea>',
        esc_html(get_option('caiseot_body_open_insert'))
      );

      printf(
        '<textarea rows="8" id="caiseot_footer_insert" name="caiseot_footer_insert" class="large-text">%s</textarea>',
        esc_html(get_option('caiseot_footer_insert'))
      );

      submit_button();
    ?>
  </form>
</div>