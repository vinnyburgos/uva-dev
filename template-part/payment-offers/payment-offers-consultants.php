<?php

/**
 * Assets do componente de consultores.
 *
 * Os scripts são enfileirados aqui porque este template é renderizado
 * antes de wp_footer(). Assim, o componente continua autocontido e não
 * exige alteração no functions.php nesta etapa.
 */
$consultants_script_relative = '/dist/js/components/payment-offers-consultants.js';
$consultants_script_path     = get_theme_file_path($consultants_script_relative);
$consultants_script_version  = is_file($consultants_script_path)
  ? (string) filemtime($consultants_script_path)
  : (string) wp_get_theme()->get('Version');

wp_enqueue_script(
  'uva-swiper-10',
  'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
  [],
  '10',
  true
);

wp_enqueue_script(
  'uva-payment-offers-consultants',
  get_theme_file_uri($consultants_script_relative),
  ['uva-swiper-10'],
  $consultants_script_version,
  true
);
?>

<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<style>
  div.payment-offers__partners div.consultants {
    margin-top: 40px;
  }

  .swiper {
    width: 100%;
    max-width: 1300px;
    margin: auto;
    padding-bottom: 40px;
  }

  .swiper-slide {
    background-color: #004f94;
    color: white;
    text-align: center;
    padding: 20px;
    border-radius: 10px;
    font-family: Arial, sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: auto;
    max-height: 314px;
  }

  div.image-profile {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    /* centraliza verticalmente */
    justify-content: center;
    /* centraliza horizontalmente */
  }

  .swiper-slide img.profile {
    max-width: none;
    height: auto;
    width: auto;
    min-height: 100%;
    min-width: 100%;
    object-fit: cover;
  }

  .image-profile img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .name {
    margin-top: 12px;
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 6px;
  }

  .phone {
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }

  .phone img {
    width: 16px;
    height: 16px;
  }

  .swiper-pagination {
    display: none !important;
  }
</style>

<div class="swiper mySwiper" data-consultants-slider>
  <div class="swiper-wrapper">
    <?php
    $consultores = function_exists('get_field') ? get_field('consultores_wrap') : [];

    if (is_array($consultores)) :
      foreach ($consultores as $item) :
        if (empty($item['consultor'])) {
          continue;
        }

        $nome = isset($item['nome_consultor']) ? trim((string) $item['nome_consultor']) : '';
        $descricao = isset($item['descricao_consultor']) ? trim((string) $item['descricao_consultor']) : '';
        $telefone = isset($item['telefone_consultor']) ? trim((string) $item['telefone_consultor']) : '';
        $foto = $item['foto_consultor'] ?? '';

        $foto_url = '';
        $foto_alt = $nome !== '' ? $nome : 'Consultor';

        if (is_array($foto)) {
          $foto_url = isset($foto['url']) ? (string) $foto['url'] : '';
          if (!empty($foto['alt'])) {
            $foto_alt = (string) $foto['alt'];
          }
        } elseif (is_numeric($foto)) {
          $foto_url = (string) wp_get_attachment_image_url((int) $foto, 'medium');
          $alt_meta = get_post_meta((int) $foto, '_wp_attachment_image_alt', true);
          if (is_string($alt_meta) && $alt_meta !== '') {
            $foto_alt = $alt_meta;
          }
        } elseif (is_string($foto)) {
          $foto_url = $foto;
        }

        $whatsapp = '';
        if ($telefone !== '') {
          if (preg_match('#^https?://#i', $telefone)) {
            $whatsapp = $telefone;
          } else {
            $digits = preg_replace('/\D+/', '', $telefone);
            if ($digits !== '') {
              if (strpos($digits, '55') !== 0) {
                $digits = '55' . $digits;
              }
              $whatsapp = 'https://wa.me/' . $digits;
            }
          }
        }
    ?>
    <div class="swiper-slide">
      <div class="image-profile">
        <?php if ($foto_url !== '') : ?>
          <img
            class="profile"
            src="<?php echo esc_url($foto_url); ?>"
            alt="<?php echo esc_attr($foto_alt); ?>" />
        <?php endif; ?>
      </div>

      <div class="name">
            <?php echo esc_html($nome); ?>
        </div>
      <div class="description">
        <?php echo esc_html($descricao); ?>
      </div>

      <?php if ($telefone !== '') : ?>
        <div class="phone">
          <span
            class="dashicons dashicons-phone"
            style="transform: scaleX(-1)"
            alt="Telefone"></span>
          <?php if ($whatsapp !== '') : ?>
            <a href="<?php echo esc_url($whatsapp); ?>" style="color: #fff"><?php echo esc_html($telefone); ?></a>
          <?php else : ?>
            <span><?php echo esc_html($telefone); ?></span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php
      endforeach;
    endif;
    ?>
  </div>

  <!-- Navegação -->
  <div class="swiper-button-next" data-consultants-next style="color: #fff;font-weight: 600;"></div>
  <div class="swiper-button-prev" data-consultants-previous style="color: #fff;font-weight: 600;"></div>
  <div class="swiper-pagination" data-consultants-pagination></div>
</div>

<style>
    .description {
        font-size: 12px;
        position: relative;
        top: -5px;
    }  
</style>