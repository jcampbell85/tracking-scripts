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
  <h1><?php echo esc_html__('Childress Agency SEO Tools - Tracking Scripts', 'cai-seo-tools'); ?></h1>
  <h3><?php echo esc_html__('Google Tag Manager ID', 'cai-seo-tools'); ?></h3>
  <p>
    <?php
      printf(
        'Enter the Google Tag Manager container ID ("GTM-XXXX"). The rest of the code will be entered automatically, if supported. <a href="%s">Check support</a>', 
        esc_url(get_admin_url(null, 'admin.php?page=cai-seo-tools-menu&test-body-open=1'))
      );
    ?>
  </p>
  <form method="post" action="options.php" class="caiseot-tracking-script-form">
    <?php
      settings_fields('caiseot_gtm_settings_section');

      if(get_option('caiseot_body_open_support') == 'yes'){
        echo '<label>' . esc_html__('Google Tag Manager ID', 'cai-seo-tools') . '</label>';
        printf(
          '<input type="text" id="caiseot_gtm_id" name="caiseot_gtm_id" value="%s" />',
          isset($this->gtm_id) ? esc_attr($this->gtm_id) : ''
        );
        submit_button();
      }
      else{
        echo '<p>' . esc_html__('The wp_body_open() function is not supported on this website. The code for the Google Tag Manager will need to be added manually. To enable wp_body_open() support the site must be running WordPress version 5.2 or later and call wp_body_open() directly after the opening <body> tag.', 'cai-seo-tools') . '</p>';
        printf(
          '<p><a href="%s" class="button button-primary">Re-Test</a></p>',
          esc_url(get_admin_url(null, 'admin.php?page="cai-seo-tools-menu&test-body-open=1'))
        );
      }
    ?>
  </form>
  <hr />
  <h3><?php echo esc_html__('Tracking Scripts', 'cai-seo-tools'); ?></h3>
  <p><?php echo esc_html__('Use these fields to add additional tracking scripts (ex: HotJar, SharpSpring, chat bots, etc.) to the head or footer sections or immediately after the opening body tag.', 'cai-seo-tools'); ?></p>
  <form method="post" action="options.php" class="caiseot-tracking-script-form">
    <?php
      settings_fields('caiseot_tracking_scripts_settings_section');
      echo '<label>' . esc_html__('Code to be included in the head section', 'cai-seo-tools') . '</label>';
      printf(
        '<textarea rows="8" id="caiseot_head_insert" name="caiseot_head_insert" class="large-text">%s</textarea>',
        esc_html(get_option('caiseot_head_insert'))
      );

      echo '<label>' . esc_html__('Code to be included immediately after the opening body tag', 'cai-seo-tools') . '</label>';
      printf(
        '<textarea rows="8" id="caiseot_body_open_insert" name="caiseot_body_open_insert" class="large-text">%s</textarea>',
        esc_html(get_option('caiseot_body_open_insert'))
      );

      echo '<label>' . esc_html__('Code to be included in the footer section', 'cai-seo-tools') . '</label>';
      printf(
        '<textarea rows="8" id="caiseot_footer_insert" name="caiseot_footer_insert" class="large-text">%s</textarea>',
        esc_html(get_option('caiseot_footer_insert'))
      );

      submit_button();
    ?>
  </form>
</div>