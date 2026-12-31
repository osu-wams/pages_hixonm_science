<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php print $language->language; ?>" lang="<?php print $language->language; ?>" dir="<?php print $language->dir; ?>">

<head>
  <title><?php print $head_title; ?></title>
  <?php print $head; ?>
  <?php print $styles; ?>
  <?php print $scripts; ?>
  <!--<script type="text/javascript"><?php /* Needed to avoid Flash of Unstyle Content in IE */ ?> </script>-->
</head>
<body class="<?php print $body_classes; ?>">
  <div class="black" id="osu_banner">
    <div id="osu_banner_container" style="position: relative">
      <div id="t_wordmark"><a href="#content"><img src="http://oregonstate.edu/u_central/images/blackHeight.gif" alt="skip page navigation" width="13" height="42"/></a><a href="http://oregonstate.edu/"><img src="http://oregonstate.edu/u_central/images/blackWordmark.gif" alt="Oregon State University" width="262" height="42" /></a></div>
      <div style="position: absolute; bottom: 10px; right: 20px; color: #fff; font-size: 10px">
        <a href="http://oregonstate.edu">Oregon State Home</a>&nbsp;&nbsp;|&nbsp;
        <?php $black_bar_links = theme_get_setting('cos_osu_banner_link'); ?>
        <?php if ($black_bar_links == 1): ?>
          <a href="http://www.science.oregonstate.edu">College of Science</a>&nbsp;&nbsp;|&nbsp;
        <?php endif; ?>
        <a href="http://oregonstate.edu/findsomeone/">Find Someone</a>
      </div>
    </div>
  </div>
</body>
</html>
