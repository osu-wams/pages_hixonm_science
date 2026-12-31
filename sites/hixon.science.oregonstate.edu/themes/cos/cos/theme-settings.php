<?php
// $Id:


include_once './' . drupal_get_path('theme', 'cos') . '/template.theme-registry.inc';
/**
 * Implementation of THEMEHOOK_settings() function.
 *
 * @param $saved_settings
 *   An array of saved settings for this theme.
 * @param $subtheme_defaults
 *   Allow a subtheme to override the default values.
 * @return
 *   A form array.
 */
function cos_settings($saved_settings, $subtheme_defaults = array()) {
  // Add the settings form CSS/JS files, get default settings from .info
  drupal_add_css(drupal_get_path('theme', 'cos') . '/theme-settings.css', 'theme');
  drupal_add_js(drupal_get_path('theme', 'cos') . '/theme-settings.js', 'theme');
  $defaults = cos_theme_get_default_settings('cos');

  // Allow a subtheme to override the default values.
  // Then merge the saved variables and their default values.
  $defaults = array_merge($defaults, $subtheme_defaults);
  $settings = array_merge($defaults, $saved_settings);

  // Build Form via Drupal Form API
  $form['cos-div-open'] = array('#value' => '<div id="cos-settings">');
  $form['cos_theme_help'] = array(
    '#type' => 'markup',
    '#value' => '<p><br>Site Name (from theme settings)<br>
                    - Enabled: uses "site_name" as embedded text Univers Condensed Light<br>
                    - Disabled: uses title.png located in the theme directory<br>
                 </p>
                 <p>Banner<br>
                    - Height can be changed in theme settings. Default: 200px;<br>
                    - Grabs a random .jpg from "%drupal_files_directory/webfm/cos_banner/"<br>
                      &nbsp&nbsp&nbsp on the front page<br>
                    - Grabs splash_1.jpg from "%drupal_files_directory/webfm/cos_banner/"<br>
                      &nbsp&nbsp&nbsp on all pages except the front<br>
                    - Dimensions: <br>
                      &nbsp&nbsp&nbsp - images with height larger than banner_Height <br>
                        &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp will keep its dimensions with hidden overflow. <br>
                      &nbsp&nbsp&nbsp - images with height smaller than banner_Height <br>
                        &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp will warp to fit  <br>
                 </p>',
  );
  $form['breadcrumb'] = array(
    '#type'          => 'fieldset',
    '#title'         => t('Breadcrumb settings'),
    '#attributes'    => array('id' => 'cos-breadcrumb'),
  );
  $form['breadcrumb']['cos_breadcrumb'] = array(
    '#type'          => 'select',
    '#title'         => t('Display breadcrumb'),
    '#default_value' => $settings['cos_breadcrumb'],
    '#options'       => array(
                          'yes'   => t('Yes'),
                          'admin' => t('Admin Pages Only'),
                          'no'    => t('No'),
                        ),
  );
  $form['breadcrumb']['cos_breadcrumb_separator'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Breadcrumb separator'),
    '#description'   => t('Text only. Don’t forget to include spaces.'),
    '#default_value' => $settings['cos_breadcrumb_separator'],
    '#size'          => 5,
    '#maxlength'     => 10,
    //'#prefix'        => '<div id="div-cos-breadcrumb-collapse">', // jquery hook to show/hide optional widgets
  );
  $form['cos_layout'] = array(
    '#type'          => 'radios',
    '#title'         => t('Layout method'),
    '#options'       => array(
                          'normal' => t('Default layout') . ' <small>(layout-normal.css)</small>',
                          'wide' => t('Wide layout') . ' <small>(layout-wide.css)</small>',
                        ),
    '#default_value' => $settings['cos_layout'],
  );

  $form['cos_color1'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Site Color'),
    '#description'   => t('Color of the bar at the top of the site content. 7 character hex format: #663366'),
    '#default_value' => (empty($settings['cos_color1']))?'#663366':$settings['cos_color1'],
    '#size'          => 7,
    '#maxlength'     => 7,
  );
   $form['cos_color2'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Right Sidebar Color'),
    '#description'   => t('Color of the right side-bar. 7 character hex format: #f2e9cb'),
    '#default_value' => (empty($settings['cos_color2']))?'#f2e9cb':$settings['cos_color2'],
    '#size'          => 7,
    '#maxlength'     => 7,
  );
  
  $form['cos_width'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Site Width'),
    '#description'   => t('Changes the width of the page'),
    '#default_value' => (empty($settings['cos_width']))?'974':$settings['cos_width'],
    '#size'          => 4,
    '#maxlength'     => 4,
  );
  $form['cos_banner_height_front'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Front Page Banner Height'),
    '#description'   => t('Changes the "front page" height of the banner at the top of the page'),
    '#default_value' => (empty($settings['cos_banner_height_front']))?'200':$settings['cos_banner_height_front'],
    '#size'          => 3,
    '#maxlength'     => 3,
  );
  $form['cos_banner_height'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Banner Height'),
    '#description'   => t('Changes the NON-"front page" height of the banner at the top of the page'),
    '#default_value' => (empty($settings['cos_banner_height']))?'200':$settings['cos_banner_height'],
    '#size'          => 3,
    '#maxlength'     => 3,
  );
  $form['cos_banner_rotate'] = array(
    '#type'          => 'radios',
    '#title'         => t('Rotating Banner Options'),
    '#options'       => array(
                          'front' => t('Rotate Front Page Only'),
                          'all' => t('Rotate All Pages'),
                        ),
    '#description' => '<small>Note: To rotate none, don\'t place any jpg\'s in the Rotating Banner Image Directory</small>',
    '#default_value' => $settings['cos_banner_rotate'],
  );
  $form['cos_banner_dir'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Rotating Banner Image Directory'),
    '#description'   => t('The banner image directory relative to the file_system_path: \'webfm/cos_banner\' [no trailing slash]'),
    '#default_value' => $settings['cos_banner_dir'],
    '#size'          => 40,
  );
global $user;
if ($user->uid == 1){
  $form['cos_css_dir'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Extra CSS Directory'),
    '#description'   => t('The additional css directory relative to the file_system_path: \'webfm/cos_banner\' [no trailing slash]'),
    '#default_value' => $settings['cos_css_dir'],
    '#size'          => 40,
  );
  $form['cos_js_dir'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Extra JS Directory'),
    '#description'   => t('The additional js directory relative to the file_system_path: \'webfm/cos_banner\' [no trailing slash]'),
    '#default_value' => $settings['cos_js_dir'],
    '#size'          => 40,
  );
}
  $form['cos-div-close'] = array(
    '#value'         => '</div>',
  );
  return $form;
}
