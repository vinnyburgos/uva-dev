<?php
  $groupBanner = get_field('banner');
  $imgBannerDesktopUrl = $groupBanner['banner_desktop']['url'];
  $imgBannerMobileUrl = $groupBanner['banner_mobile']['url'];
  $imgBannerAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="about-banner">
  <picture>
    <source media="(min-width:900px)" srcset="<?php echo $imgBannerDesktopUrl; ?>">
    <img src="<?php echo $imgBannerMobileUrl?>" alt="<?php echo $imgBannerMobileAlt; ?>">
  </picture>
</section>
