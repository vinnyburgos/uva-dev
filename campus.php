<?php
$idPageHome = get_page(18663);
$titleSectionCampus = get_field('titulo_secao_campus', $idPageHome);
$arrTabs = array();
$arrContent = array();
$arrTestimony = array();
$arrMedia = array();
?>
<?php if (have_rows('campus', $idPageHome)): ?>
  <?php while (have_rows('campus', $idPageHome)): the_row();
    $tabItem = get_sub_field('nome_do_campus');
    $titleCampus = get_sub_field('titulo_do_campus');
    $descriptionCampus = get_sub_field('descricao_do_campus');
    $studentDepoiment = get_sub_field('depoimento_do_aluno');
    $studentName = get_sub_field('nome_do_aluno');
    $studentCourse = get_sub_field('curso_do_aluno');
    $mediaType = get_sub_field('midia');
    $mediaObject;
    if ($mediaType === 'Vídeo' && !empty($urlVideo)) {
      $thumbnailVideo = get_sub_field('capa_do_video')['url'];
      $thumbnailVideoMobile = get_sub_field('capa_do_video_mobile')['url'];
      $urlVideo = get_sub_field('url_video') . "?autoplay=1";
      $callToActionVideo = get_sub_field('frase_do_video');

      // Criando o objeto diretamente com a URL já formatada corretamente
      $mediaObject = (object) [
        'mediaType' => 'video',
        'thumbnailVideo' => $thumbnailVideo,
        'thumbnailVideoMobile' => $thumbnailVideoMobile,
        'urlVideo' => $urlVideo, // Mantemos a URL como está
        'callToActionVideo' => $callToActionVideo,
      ];
    }

    if ($mediaType === 'Imagem') {
      $photo = get_sub_field('foto')['url'];
      $photoMobile = get_sub_field('foto_mobile')['url'];
      $mediaObject = (object) [
        'mediaType' => 'image',
        'photo' => $photo,
        'photoMobile' => $photoMobile
      ];
    }
    $testimonyObject = (object) [
      'studentDepoiment' => $studentDepoiment,
      'studentName' => $studentName,
      'studentCourse' => $studentCourse,
    ];
    $arrPhotoDescriptionCampus = array();
    while (have_rows('fotos_campus')): the_row();
      $photoCampus1 = get_sub_field('foto_campus_1')['url'];
      $photoCampus2 = get_sub_field('foto_campus_2')['url'];
      array_push($arrPhotoDescriptionCampus, $photoCampus1);
      array_push($arrPhotoDescriptionCampus, $photoCampus2);
    endwhile;
    $contentObjectItem = (object) [
      'titleCampus' => $titleCampus,
      'descriptionCampus' => $descriptionCampus,
      'photosCampus' => $arrPhotoDescriptionCampus
    ];
    array_push($arrTabs, $tabItem);
    array_push($arrContent, $contentObjectItem);
    array_push($arrTestimony, $testimonyObject);
    array_push($arrMedia, $mediaObject);
  ?>
  <?php endwhile; ?>
<?php endif; ?>
<section class="campus <?php echo $idPageHome !== get_the_ID() ? 'mt-0' : ''; ?>">
  <div class="campus__wrapper">
    <h2 class="campus__title"><?php echo $titleSectionCampus; ?></h2>
    <?php
    $count = 0;
    $countSlide = 0;
    foreach ($arrMedia as &$mediaItem) : ?>
      <a href="#" <?php echo $mediaItem->mediaType === 'video'
                    ? 'data-thumbnail="' . $countSlide++ . '"' : ''; ?>
        class="campus__<?php echo $mediaItem->mediaType === 'video' ? 'video' : 'image'; ?>"
        data-tab-content-video="<?php echo $count; ?>" data-video-url="<?php echo $mediaItem->urlVideo; ?>">
        <?php
        if ($mediaItem->mediaType === 'image'): ?>
          <div class="campus__image__photo desktop-only" overlay-linear>
            <img class="lazyload" loading="lazy" src="<?php echo $mediaItem->photo; ?>" alt="Imagem Video">
          </div>

          <div class="campus__image__photo mobile-only" overlay-linear>
            <img class="lazyload" loading="lazy" src="<?php echo $mediaItem->photoMobile; ?>" alt="Imagem Video">
          </div>
        <?php endif; ?>
        <?php
        if ($mediaItem->mediaType === 'video'): ?>
          <div class="campus__video__thumbnail-video desktop-only" overlay-linear>
            <img class="lazyload" loading="lazy" src="<?php echo $mediaItem->thumbnailVideo; ?>" alt="Imagem Video">
          </div>

          <div class="campus__video__thumbnail-video mobile-only" overlay-linear>
            <img class="lazyload" loading="lazy" src="<?php echo $mediaItem->thumbnailVideoMobile; ?>" alt="Imagem Video">
          </div>
          <div class="campus__video__play"><?php echo $mediaItem->callToActionVideo; ?></div>
        <?php endif; ?>
      </a>
    <?php $count++;
    endforeach; ?>
    <?php
    $count = 0;
    ?>
    <div class="tabs-video" data-active-tab-video="<?php echo $count; ?>">
      <?php
      foreach ($arrTabs as &$nameCampus) : ?>
        <div class="tab">
          <input type="radio" name="campus-tab" id="tab-<?php echo $count; ?>"
            <?php echo $count === 0 ? 'checked' : ''; ?> />
          <label for="tab-<?php echo $count; ?>"><?php echo $nameCampus; ?></label>
        </div>
      <?php $count++;
      endforeach; ?>
    </div>
    <?php
    $count = 0;
    foreach ($arrContent as &$contentItem) : ?>
      <div class="campus__content" data-tab-content-video="<?php echo $count; ?>">
        <div class="campus__banner">
          <img class="lazyload" loading="lazy" src="<?php echo $contentItem->photosCampus['0'] ?>" alt="Imagem Aluno">
          <img class="lazyload" loading="lazy" src="<?php echo $contentItem->photosCampus['1'] ?>" alt="Imagem Aluno">
        </div>
        <div class="campus__infos">
          <p class="campus__name"><?php echo $contentItem->titleCampus; ?></p>
          <p class="campus__description"><?php echo $contentItem->descriptionCampus; ?></p>
        </div>
      </div>
    <?php $count++;
    endforeach; ?>
    <div class="campus__find">
      <p class="text">Encontre o seu campi/unidade</p>

      <select id="campus-find-select">
        <option value="" selected disabled>Selecione um campi/unidade</option>

        <?php
        $argsCampiPolos = array(
          'post_type'      => 'campi-polos',
          'posts_per_page' => -1,
          'orderby'        => 'title',
          'order'          => 'ASC',
        );
        $queryCampiPolos = new WP_Query($argsCampiPolos);
        $campiPolos = $queryCampiPolos->get_posts();

        foreach ($campiPolos as $campiPolo) :
          $wppLinksData = [];
          $acfWhatsapp  = get_field('whatsapp', $campiPolo->ID);

          if (is_array($acfWhatsapp)) {
            foreach ($acfWhatsapp as $row) {
              $numero = isset($row['numero']) ? trim($row['numero']) : '';
              $url    = isset($row['link'])   ? trim($row['link'])   : '';


              if (!$url && $numero) {

                $numDigits = preg_replace('/\D+/', '', $numero);
                if ($numDigits) {
                  $url = 'https://wa.me/55' . $numDigits;
                }
              }

              if (!empty($url) && !empty($numero)) {
                $wppLinksData[] = [
                  'url'    => $url,
                  'label'  => $numero,
                  'target' => '_blank'
                ];
              }
            }
          }

          $wppJson = wp_json_encode($wppLinksData);

          // 
          $campiPoloName     = $campiPolo->post_title;
          $campiPoloAdress   = get_field('endereco',  $campiPolo->ID);
          $campiPoloContact  = get_field('contato',   $campiPolo->ID);
          $linkGoogleMaps    = get_field('link_no_google_maps', $campiPolo->ID) ?: '';
        ?>
          <option
            value="<?php echo (int) $campiPolo->ID; ?>"
            data-option-link-maps-campi-polo="<?php echo esc_url($linkGoogleMaps); ?>"
            data-option-contact-campi-polo="<?php echo esc_attr(is_string($campiPoloContact) ? $campiPoloContact : ''); ?>"
            data-option-address-campi-polo="<?php echo esc_attr($campiPoloAdress); ?>"
            data-option-whatsapp-links="<?php echo esc_attr($wppJson); ?>">
            <?php echo esc_html($campiPoloName); ?>
          </option>
        <?php endforeach; ?>
      </select>


      <p class="address d-none">
        Endereço: <span data-address-option-selected=""></span><br>
        Contato: <span data-contact-option-selected=""></span><br>
        Horário de atendimento: <span><?php the_field('horario_de_atendimento'); ?></span>
        <!-- Linha de WhatsApp que será preenchida pelo JavaScript -->
        <br>
        <span class="whatsapp-line d-none" style="font-weight: normal;">WhatsApp: <span data-whatsapp-links></span></span>
      </p>

      <a target="_blank" class="d-none" data-link-maps-option-selected="" href="#">Ver no mapa</a>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        var select = document.getElementById('campus-find-select');
        if (!select) return;

        var addressEl = document.querySelector('[data-address-option-selected]');
        var contactEl = document.querySelector('[data-contact-option-selected]');
        var wppWrapEl = document.querySelector('.whatsapp-line');
        var wppListEl = document.querySelector('[data-whatsapp-links]');
        var linkEl = document.querySelector('a[data-link-maps-option-selected]');
        var addressBox = document.querySelector('.address');

        function renderWhatsapp(links) {
          if (!wppWrapEl || !wppListEl) return;
          if (Array.isArray(links) && links.length) {
            var html = links.map(function(l) {
              var url = (l && l.url) || '#';
              var label = (l && l.label) || 'WhatsApp';
              var target = (l && l.target) || '_blank';
              return '<a href="' + url + '" target="' + target + '" rel="noopener">' + label + '</a>';
            }).join(' | ');
            wppListEl.innerHTML = html;
            wppWrapEl.classList.remove('d-none');
          } else {
            wppListEl.innerHTML = '';
            wppWrapEl.classList.add('d-none');
          }
        }

        function updateUIFromOption(opt) {
          if (!opt) return;

          var address = opt.getAttribute('data-option-address-campi-polo') || '';
          var contact = opt.getAttribute('data-option-contact-campi-polo') || '';
          var linkMaps = opt.getAttribute('data-option-link-maps-campi-polo') || '';
          var wppJson = opt.getAttribute('data-option-whatsapp-links') || '[]';

          if (addressEl) addressEl.textContent = address;
          if (contactEl) contactEl.textContent = contact;

          var wppLinks = [];
          try {
            wppLinks = JSON.parse(wppJson);
          } catch (e) {}
          renderWhatsapp(wppLinks);

          if (linkEl) {
            if (linkMaps) {
              linkEl.href = linkMaps;
              linkEl.classList.remove('d-none');
            } else {
              linkEl.removeAttribute('href');
              linkEl.classList.add('d-none');
            }
          }

          if (addressBox) addressBox.classList.remove('d-none');
        }

        select.addEventListener('change', function() {
          updateUIFromOption(this.options[this.selectedIndex]);
        });

        // Popular se já tiver uma opção selecionada
        if (select.selectedIndex > 0) {
          updateUIFromOption(select.options[select.selectedIndex]);
        }
      });
    </script>


    <?php $count = 0;
    foreach ($arrTestimony as &$testimonyItem):
    ?>
      <div class="campus__testimony" data-tab-content-video="<?php echo $count; ?>">
        <p id="testimony" class="text"><?php echo $testimonyItem->studentDepoiment; ?></p>
        <h2 class="author">
          <?php echo $testimonyItem->studentName; ?><br />
          <span><?php echo $testimonyItem->studentCourse; ?></span>
        </h2>
      </div>
    <?php $count++;
    endforeach; ?>
    <div class="campus__link">
      <a href="/campus">Ver todas as unidades</a>
    </div>
  </div>

  <?php
  $count = 0;
  foreach ($arrMedia as &$mediaItem) : ?>
    <?php
    if ($mediaItem->mediaType === 'video'): ?>

    <?php endif; ?>
  <?php endforeach; ?>

  <div id="campus-modal-video" class="campus__video__modal modal-video">
    <div class="campus__video__modal__header modal-video__header">
      <p class="campus__video__modal__header__name"></p>
      <button type="button" class="campus__video__modal__header__close modal-video__header__close">
        <span aria-hidden="true">×</span>
      </button>
    </div>

    <div id="modal-iframe-container"></div>

    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const modal = document.querySelector("#campus-modal-video");
        const modalTitle = modal.querySelector(".campus__video__modal__header__name");
        const iframeContainer = document.getElementById("modal-iframe-container");

        document.querySelectorAll(".campus__video").forEach(el => {
          el.addEventListener("click", function(e) {
            e.preventDefault();

            const videoUrl = this.getAttribute("data-video-url");
            const videoTitle = this.getAttribute("data-video-title");

            // Cria o iframe dinamicamente
            const iframe = document.createElement("iframe");
            iframe.className = "campus__video__modal__video modal-video__body__video";
            iframe.setAttribute("src", videoUrl);
            iframe.setAttribute("frameborder", "0");
            iframe.setAttribute("allow", "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture");
            iframe.setAttribute("allowfullscreen", "true");

            // Insere o iframe no container
            iframeContainer.innerHTML = "";
            iframeContainer.appendChild(iframe);

            // Define título
            modalTitle.textContent = videoTitle;

            // Cria e exibe overlay
            const overlay = document.createElement("div");
            overlay.classList.add("modal-overlay");
            overlay.style.display = "block";
            document.body.appendChild(overlay);

            // Exibe modal
            modal.style.display = "block";

            overlay.addEventListener("click", closeModal);
          });
        });

        function closeModal() {
          modal.style.display = "none";

          // Remove o iframe completamente
          iframeContainer.innerHTML = "";

          // Remove TODOS os overlays existentes, por segurança
          document.querySelectorAll(".modal-overlay").forEach(el => el.remove());

          console.log("Modal e overlay fechados");
        }

        modal.querySelector(".modal-video__header__close").addEventListener("click", closeModal);
      });
    </script>

    <style>
      .campus__find .address{
        margin: 5px 0 7px;
      }
      /* Estiliza o overlay escuro */
      .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgb(0 0 0 / 0.75);
        /* Fundo escuro com opacidade */
        z-index: 9998;
        display: none;
      }

      #campus-modal-video {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        padding: 20px;
        z-index: 9999;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
      }

      /* Impede a rolagem do site enquanto o modal estiver aberto */
      body.modal-open {
        overflow: hidden;
        z-index: 2;
      }

      .campus__video__thumbnail-video.desktop-only {
        width: 100%;
        height: auto;
      }
    </style>
  </div>

</section>