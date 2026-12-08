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
    <p class="campus__title"><?php echo $titleSectionCampus; ?></p>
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
            <img src="<?php echo $mediaItem->photo; ?>" alt="Imagem Video">
          </div>

          <div class="campus__image__photo mobile-only" overlay-linear>
            <img src="<?php echo $mediaItem->photoMobile; ?>" alt="Imagem Video">
          </div>
        <?php endif; ?>
        <?php
        if ($mediaItem->mediaType === 'video'): ?>
          <div class="campus__video__thumbnail-video desktop-only" overlay-linear>
            <img src="<?php echo $mediaItem->thumbnailVideo; ?>'" alt="Imagem Video">
          </div>

          <div class="campus__video__thumbnail-video mobile-only" overlay-linear>
            <img src="<?php echo $mediaItem->thumbnailVideoMobile; ?>'" alt="Imagem Video">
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
          <img src="<?php echo $contentItem->photosCampus['0'] ?>" alt="Imagem Aluno">
          <img src="<?php echo $contentItem->photosCampus['1'] ?>" alt="Imagem Aluno">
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

      <select name="campus-find" id="campus-find-select">
        <option value="">Selecione um campi/unidade</option>
        <?php
        $argsCampiPolos = array(
          'post_type' => 'campi-polos',
          'posts_per_page' => -1,
          'orderby' => 'title',
          'order' => 'ASC'
        );
        $queryCampiPolos = new WP_Query($argsCampiPolos);
        $campiPolos = $queryCampiPolos->get_posts();
        ?>
        <?php foreach ($campiPolos as &$campiPolo) : ?>
          <?php
          $campiPoloName = $campiPolo->post_title;
          $campiPoloAdress = get_field('endereco', $campiPolo->ID);
          $campiPoloContactArr = get_field('contato', $campiPolo->ID);
          $campiPoloWhatsappArr = get_field('whatsapp', $campiPolo->ID);

           $strContactCampiPolo = '';
			if (is_array($campiPoloContactArr) && !empty($campiPoloContactArr)) {
				$strContactCampiPolo = implode('', array_column($campiPoloContactArr, 'texto'));
			}

          // Montando a string do WhatsApp
          $strWhatsappNumbers = '';
          if (is_array($campiPoloWhatsappArr)) {
            foreach ($campiPoloWhatsappArr as $campiPoloWhatsapp) :
              $strWhatsappNumbers .= $campiPoloWhatsapp['numero'] . ', ';
            endforeach;
            $strWhatsappNumbers = rtrim($strWhatsappNumbers, ', ');
          }

          $linkGoogleMaps = get_field('link_no_google_maps', $campiPolo->ID);
          ?>
          <option value="<?php echo $campiPolo->ID; ?>"
            data-option-link-maps-campi-polo="<?php echo esc_url($linkGoogleMaps); ?>"
            data-option-contact-campi-polo="<?php echo esc_attr($strContactCampiPolo); ?>"
            data-option-address-campi-polo="<?php echo esc_attr($campiPoloAdress); ?>"
            data-option-whatsapp-campi-polo="<?php echo esc_attr($strWhatsappNumbers); ?>">
            <?php echo esc_html($campiPolo->post_title); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <p class="address d-none">
        Endereço: <span data-address-option-selected=""></span><br>
        Contato T: <span data-contact-option-selected=""></span><br>
        Horário de atendimento: <span><?php the_field('horario_de_atendimento');?></span>  
        <!-- Linha de WhatsApp que será preenchida pelo JavaScript -->
        <span class="whatsapp-line d-none" style="font-weight: normal;">WhatsApp: <span data-whatsapp-option-selected=""></span></span>
      </p>

      <a target="_blank" class="d-none" data-link-maps-option-selected="" href="#">Ver no mapa</a>
    </div>

    <script>
      // Script para popular os campos de endereço, contato e WhatsApp
      document.getElementById('campus-find-select').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];

        // Endereço
        var address = selectedOption.getAttribute('data-option-address-campi-polo');
        document.querySelector('span[data-address-option-selected]').textContent = address;

        // Contato
        var contact = selectedOption.getAttribute('data-option-contact-campi-polo');
        document.querySelector('span[data-contact-option-selected]').textContent = contact;

        // WhatsApp
        var whatsapp = selectedOption.getAttribute('data-option-whatsapp-campi-polo');
        if (whatsapp) {
          document.querySelector('span[data-whatsapp-option-selected]').textContent = whatsapp;
          document.querySelector('.whatsapp-line').classList.remove('d-none');
        } else {
          document.querySelector('.whatsapp-line').classList.add('d-none');
        }

        // Link para o Google Maps
        var linkMaps = selectedOption.getAttribute('data-option-link-maps-campi-polo');
        var linkElement = document.querySelector('a[data-link-maps-option-selected]');
        linkElement.setAttribute('href', linkMaps);
        if (linkMaps) {
          linkElement.classList.remove('d-none');
        } else {
          linkElement.classList.add('d-none');
        }

        // Exibir a área de endereço
        document.querySelector('.address').classList.remove('d-none');
      });
    </script>


    <?php $count = 0;
    foreach ($arrTestimony as &$testimonyItem):
    ?>
      <div class="campus__testimony" data-tab-content-video="<?php echo $count; ?>">
        <p id="testimony" class="text"><?php echo $testimonyItem->studentDepoiment; ?></p>
        <p class="author">
          <?php echo $testimonyItem->studentName; ?><br />
          <span><?php echo $testimonyItem->studentCourse; ?></span>
        </p>
      </div>
    <?php $count++;
    endforeach; ?>
    <div class="campus__link">
      <a href="/sedes">Ver todas as unidades</a>
    </div>
  </div>

  <?php
  $count = 0;
  foreach ($arrMedia as &$mediaItem) : ?>
    <?php
    if ($mediaItem->mediaType === 'video'): ?>
      <div id="campus-modal-video" class="campus__video__modal modal-video">
        <div class="campus__video__modal__header modal-video__header">
          <p class="campus__video__modal__header__name"></p>
          <button type="button" class="campus__video__modal__header__close modal-video__header__close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        
        <iframe class="campus__video__modal__video modal-video__body__video"
          src=""
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen>
        </iframe>

        <script>
          document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".campus__video").forEach(videoElement => {
              videoElement.addEventListener("click", function(event) {
                event.preventDefault(); // Impede o comportamento padrão da tag <a>

                let videoUrl = this.getAttribute("data-video-url"); // Captura a URL do vídeo
                let modal = document.querySelector("#campus-modal-video");
                let modalIframe = modal.querySelector("iframe");
                let modalTitle = modal.querySelector(".campus__video__modal__header__name");

                // Remover overlay antiga, se existir
                let existingOverlay = document.querySelector(".modal-overlay");
                if (existingOverlay) existingOverlay.remove();

                // Criar fundo escuro ao abrir o modal
                let modalOverlay = document.createElement("div");
                modalOverlay.classList.add("modal-overlay");
                document.body.appendChild(modalOverlay);

                // Atualiza o título do modal com o texto do botão play
                let playButton = this.querySelector(".campus__video__play");
                modalTitle.textContent = playButton ? playButton.textContent : "Vídeo do Campus";

                if (videoUrl && modalIframe) {
                  modalIframe.src = videoUrl; // Define a URL do vídeo no iframe
                  modal.style.display = "block"; // Exibe o modal
                  modalOverlay.style.display = "block"; // Exibe o fundo escuro
                }

                // Adiciona evento de clique para fechar o modal ao clicar no overlay
                modalOverlay.addEventListener("click", closeModalLab);
              });
            });

            // Função para fechar o modal corretamente
            function closeModalLab() {
              let modal = document.querySelector("#campus-modal-video");
              let modalIframe = modal.querySelector("iframe");
              let modalOverlay = document.querySelector(".modal-overlay");

              modal.style.display = "none"; // Oculta o modal
              modalIframe.src = ""; // Reseta o iframe para interromper o vídeo
              if (modalOverlay) modalOverlay.remove(); // Remove o fundo escuro
            }

            // Evento para fechar ao clicar no botão X (com seleção correta)
            document.querySelector("#campus-modal-video").addEventListener("click", function(event) {
              if (event.target.classList.contains("modal-video__header__close") || event.target.closest(".modal-video__header__close")) {
                closeModalLab();
              }
            });
          });
        </script>
        <style>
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
    <?php endif; ?>
  <?php endforeach; ?>

</section>