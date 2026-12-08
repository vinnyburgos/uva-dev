<?php
  $groupBanner       = get_field('banner');
  $titleBanner       = $groupBanner['titulo_banner'] ?? '';
  $imagemDesktopUrl  = $groupBanner['banner_desktop']['url'] ?? '';
  $imagemDesktopAlt  = $groupBanner['banner_desktop']['alt'] ?? '';
  $imagemMobileUrl   = $groupBanner['banner_mobile']['url'] ?? '';
  $imagemMobileAlt   = $groupBanner['banner_mobile']['alt'] ?? '';
?>
<div class="admission-banner">
  <picture>
    <source media="(min-width:900px)" srcset="<?php echo esc_url($imagemDesktopUrl); ?>">
    <img 
      src="<?php echo esc_url($imagemMobileUrl); ?>" 
      alt="<?php echo !empty($imagemMobileAlt) ? esc_attr($imagemMobileAlt) : esc_attr($imagemDesktopAlt); ?>">
  </picture>

  <?php if ( !empty($titleBanner) ) : ?>
    <h3><?php echo esc_html($titleBanner); ?></h3>
  <?php endif; ?>
</div>