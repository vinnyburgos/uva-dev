<?php
   $groupBanner = get_field('banner');
   $titleBanner = $groupBanner['titulo_banner'];
   $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
   $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
   $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<div class="admission-banner">
  <picture overlay>
    <source media="(min-width:900px)" srcset="<?php echo $imagemDesktopUrl; ?>">
    <img src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>">
  </picture>

  <h3>
    <?php echo $titleBanner; ?>
  </h3>
</div>
