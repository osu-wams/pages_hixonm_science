<?php
// $Id:

/**
 * @file page.tpl.php
 *
 * Theme implementation to display a single Drupal page.
 *
 * Available variables:
 *
 * General utility variables:
 * - $base_path: The base URL path of the Drupal installation. At the very
 *   least, this will always default to /.
 * - $css: An array of CSS files for the current page.
 * - $directory: The directory the theme is located in, e.g. themes/garland or
 *   themes/garland/minelli.
 * - $is_front: TRUE if the current page is the front page. Used to toggle the mission statement.
 * - $logged_in: TRUE if the user is registered and signed in.
 * - $is_admin: TRUE if the user has permission to access administration pages.
 *
 * Page metadata:
 * - $language: (object) The language the site is being displayed in.
 *   $language->language contains its textual representation.
 *   $language->dir contains the language direction. It will either be 'ltr' or 'rtl'.
 * - $head_title: A modified version of the page title, for use in the TITLE tag.
 * - $head: Markup for the HEAD section (including meta tags, keyword tags, and
 *   so on).
 * - $styles: Style tags necessary to import all CSS files for the page.
 * - $scripts: Script tags necessary to load the JavaScript files and settings
 *   for the page.
 * - $body_classes: A set of CSS classes for the BODY tag. This contains flags
 *   indicating the current layout (multiple columns, single column), the current
 *   path, whether the user is logged in, and so on.
 * - $body_classes_array: An array of the body classes. This is easier to
 *   manipulate then the string in $body_classes.
 * - $node: Full node object. Contains data that may not be safe. This is only
 *   available if the current page is on the node's primary url.
 *
 * Site identity:
 * - $front_page: The URL of the front page. Use this instead of $base_path,
 *   when linking to the front page. This includes the language domain or prefix.
 * - $logo: The path to the logo image, as defined in theme configuration.
 * - $site_name: The name of the site, empty when display has been disabled
 *   in theme settings.
 * - $site_slogan: The slogan of the site, empty when display has been disabled
 *   in theme settings.
 * - $mission: The text of the site mission, empty when display has been disabled
 *   in theme settings.
 *
 * Navigation:
 * - $search_box: HTML to display the search box, empty if search has been disabled.
 * - $primary_links (array): An array containing primary navigation links for the
 *   site, if they have been configured.
 * - $secondary_links (array): An array containing secondary navigation links for
 *   the site, if they have been configured.
 *
 * Page content (in order of occurrance in the default page.tpl.php):
 * - $left: The HTML for the left sidebar.
 *
 * - $breadcrumb: The breadcrumb trail for the current page.
 * - $title: The page title, for use in the actual HTML content.
 * - $help: Dynamic help text, mostly for admin pages.
 * - $messages: HTML for status and error messages. Should be displayed prominently.
 * - $tabs: Tabs linking to any sub-pages beneath the current page (e.g., the view
 *   and edit tabs when displaying a node).
 *
 * - $content: The main content of the current Drupal page.
 *
 * - $right: The HTML for the right sidebar.
 *
 * Footer/closing data:
 * - $feed_icons: A string of all feed icons for the current page.
 * - $footer_message: The footer message as defined in the admin settings.
 * - $footer : The footer region.
 * - $closure: Final closing markup from any modules that have altered the page.
 *   This variable should always be output last, after all other dynamic content.
 *
 * @see template_preprocess()
 * @see template_preprocess_page()
 */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php print $language->language; ?>" lang="<?php print $language->language; ?>" dir="<?php print $language->dir; ?>">
<head>
  <title><?php print $head_title; ?></title>
  <?php print $head; ?>
  <?php print $styles; ?>
  <!--[if IE 7]>
    <style type="text/css" media="all">@import "<?php print base_path() . path_to_theme() ?>/fix-ie7-layout.css";</style>
  <![endif]-->
  <?php print $scripts; ?>
  <meta name="google-site-verification" content="5Tam8OrRgIqpnCYnHCgUx2OLN-bxae0ua5K6jYNKQx0" />
  <script type="text/javascript"><?php /* Needed to avoid Flash of Unstyle Content in IE - http://drupal.org/node/53345*/ ?> </script>
</head>

<?php $color = theme_get_setting('cos_color2'); ?>
<body>
	<img src="<?php print base_path() . path_to_theme() ?>/background.jpg" alt="background image" id="bg" />
	<div id="content">
    <div id="osu-top-hat">
      <div id="osu-top-hat-inner">
        <?php /*ul LINKS come before OSU logo because it uses float:right */?>
        <ul>
          <li><font color= white>OSU Links:</font></li>
          <li><a href="http://catalog.oregonstate.edu/">Catalog</a></li>
          <li><a href="http://calendar.oregonstate.edu/">Calendar</a></li>
          <li><a href="http://directory.oregonstate.edu">Find Someone</a></li>
          <li><a href="http://oregonstate.edu/main/online-services">Online Services</a></li>
          <li><a href="http://oregonstate.edu/campusmap/">Maps</a></li>
          <li class="last"><a href="http://oregonstate.edu/siteindex.php">A-Z Index</a></li>
        </ul>
        <a href="http://oregonstate.edu">
          <!--<img class="tag" src="http://oregonstate.edu/ua/sites/default/themes/osu_confident/images/osu-tag.gif" alt="OSU Logo"/>-->
		  <img alt="OSU Logo" src="http://oregonstate.edu/u_central/images/blackWordmark.gif">
        </a>
      </div>
    </div> 
  
      <? $width = theme_get_setting('cos_width'); ?>
      <div id="page" style="width:<?= $width ?>px;">
        <div id="header">

			<div id="flash-banner">
				<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" width="974" height="200">
				  <param name="movie" value="<?php print base_path() . path_to_theme() ?>/header_flash3.swf" />
				  <param name="quality" value="high" />

				  <embed src="<?php print base_path() . path_to_theme() ?>/header_flash3.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="974" height="200"></embed>
				</object>
			</div>

			<?php $img = file_directory_path().'/ribbon_left.png'; ?>
			<?php $img2 = file_directory_path().'/ribbon_right.png'; ?>
			<div id="ribbon">
			  <a style="float: left;" href="<?= base_path() ?>"><img src="<?php print base_path() . $img; ?>" alt="<?php print $img; ?>" /></a>
			  <a style="float: right;" href="http://zoology.science.oregonstate.edu"><img src="<?php print base_path() . $img2; ?>" alt="<?php print $img2; ?>" /></a>
			</div>
        </div> 
        
        
        <div id="main" <?php if(!$left) { print 'style="background: #fff;background-image:none;"'; } ?>>
          <?php 
            if ($left && $right) { 
              $content_id = 'content-both';
              // width value includes only content area
              // (marginL,borderL,paddingL,content,paddingR,borderR,marginR)
              //               page   - sidebarL         - sidebarR             - contentspacing
              $content_width = intval($width) - (0+0+10+160+10+0+0) - (0+1+10+160+10+1+10) - (0+0+15+0+15+0+0);
              $primary_width = intval($width) - (0+0+10+160+10+0+0) - (0+0+0+0+0+0+0) - (0+0+10+0+10+0+0);
            } else if ($left && !$right) {
              $content_id = 'content-left';
              $content_width = intval($width) - 180 - 0 - 30;
              $primary_width = intval($width) - 180 - 0 - 20;
            } else if ($right && !$left) {
              $content_id = 'content-right';
              $content_width = intval($width) - 0 - 192 - 30;
              $primary_width = intval($width) - 0 - 0 - 20;
            } else if (!$left && !$right) {
              $content_id = 'content-none';
              $content_width = intval($width) - 0 - 0 - 30;
              $primary_width = intval($width) - 0 - 0 - 20;
            }
          ?>
          
          <?php if ($left): ?>
            <div id="sidebar-left"><div id="sidebar-left-inner" class="sidebar region region-left">
              <?php print $left; ?>
              
              <?php if ($search_box): ?>
                <br><br><div id="search-box"><?php print $search_box; ?></div>
              <?php endif; ?> 
            </div></div>
          <?php endif; ?> 
          
          <?php if (empty($primary_links)): ?> 
            <div id="primary" style="height: 0px; padding:0px;"> 
          <?php else : ?>
            <div id="primary" style="width:<?= $primary_width ?>px;"><div id="primary-inner">
              
              <?php if ($suckerfish): ?>
                <!--<div style="clear:both"></div>-->
                <div id="suckerfishmenu" class="clear-block"> 
                  <?php print $suckerfish; ?> 
                </div>
              <?php endif; ?> 
              
              <?php /*<div id="primary-links" class="clear-block">
                <?php print theme('links',$primary_links); ?>
              </div>
              */ ?>
 
            </div>
          <?php endif; ?> 
            </div><?php //primary links ?>
	    <div class="clear-right"></div>
         
          
          <?php if ($right): ?>
            <div id="sidebar-right"><div id="sidebar-right-inner" class="sidebar region region-right">
              <?php print $right; ?>
            </div></div>
          <?php endif; ?>

   
          <div id="<?php print $content_id; ?>" style="width:<?= $content_width ?>px;" class="content">
             
             <?php if ($content): ?>
                             
                  <!--<?php if($splash): ?>-->
                     <div class="splash" style="max-width:<?= $content_width ?>px;">
	               <?php print $splash ?>                      
                     </div>
                     <!--<?php endif; ?>-->
                 <?php if ($breadcrumb || $title || $tabs || $help || $messages): ?>
                   <div id="content-header">
                     <?php print $breadcrumb; ?>
                      
                     <?php if ($title): ?>
                       <h1 class="title"><?php print $title; ?></h1>
                     <?php endif; ?>
                     
                     <?php if ($tabs): ?>
                       <div class="tabs">
                         <?php
				//  tabs have this general format:
				//  <div> <ul> <li><li><li>...</ul></div>
				//  to prevent overflow, tabs have been set to float
				//  this messes up the parent div border
				//  so this implements a clear fix inside of the tabs                           
                           print preg_replace('/<\/ul>/','<div class="clear-both"></div></ul>',$tabs);
                         ?>
                       </div>
                     <?php endif; ?>
                     <?php print $help; ?>
                     <?php print $messages; ?>
                   </div> <!-- /#content-header -->
                 <?php endif; ?>
                
                 <?php print $content; ?>
              
               
             <?php endif; ?>
             <?php if ($feed_icons): ?>
               <div class="feed-icons"><?php print $feed_icons; ?></div>
             <?php endif; ?>
           </div><?php //content ?>
 
           <div class="clear-both"></div>
        </div><?php //main ?>
        
        <?php if ($footer || $footer_message): ?>
          <div id="footer" style="width:<?= ($width-185) ?>px;"><div id="footer-inner" class="region region-footer">
            <?php if ($footer_message): ?>
              <div id="footer-message"><?php print $footer_message; ?></div>
            <?php endif; ?>
            <?php print $footer; ?>

          </div></div> <!-- /#footer-inner, /#footer -->
        <?php endif; ?>
        <?php if ($closure_region): ?>
          <div id="closure-blocks" class="region region-closure"><?php print $closure_region; ?></div>
        <?php endif; ?>
        <?php print $closure; ?>
      </div>  
	</div>
</body>
</html>    

  
    






