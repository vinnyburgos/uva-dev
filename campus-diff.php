<?php
$idPageHome = get_option('page_on_front');
if (!$idPageHome) {
  $idPageHome = 18663; // ID da Home (se necessário, ajuste para o ID correto)
}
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
    if ($mediaType === 'Vídeo') {
      $thumbnailVideo = get_sub_field('capa_do_video')['url'];
      $urlVideo = get_sub_field('url_video');
      $callToActionVideo = get_sub_field('frase_do_video');
      $mediaObject = (object) [
        'mediaType' => 'video',
        'thumbnailVideo' => $thumbnailVideo,
        'urlVideo' => $urlVideo,
        'callToActionVideo' => $callToActionVideo,
      ];
    }
    if ($mediaType === 'Imagem') {
      $photo = get_sub_field('foto')['url'];
      $mediaObject = (object) [
        'mediaType' => 'image',
        'photo' => $photo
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
<section class="campus campus--diff">
  <div class="campus__wrapper">
    <?php
    $count = 0;
    $countSlide = 0;
    foreach ($arrMedia as &$mediaItem) : ?>
      <a href="#" <?php echo $mediaItem->mediaType === 'video'
                    ? 'data-thumbnail="' . $countSlide++ . '" data-video-url="' . $mediaItem->urlVideo . '"' : ''; ?>
        class="campus__<?php echo $mediaItem->mediaType === 'video' ? 'video' : 'image'; ?>"
        data-tab-content-video="<?php echo $count; ?>">
        <?php
        if ($mediaItem->mediaType === 'image'): ?>
          <div class="campus__image__photo" overlay-linear>
            <img src="<?php echo $mediaItem->photo; ?>" alt="Imagem Video">
          </div>
        <?php endif; ?>
        <?php
        if ($mediaItem->mediaType === 'video'): ?>
          <div class="campus__video__thumbnail-video" overlay-linear>
            <img src="<?php echo $mediaItem->thumbnailVideo; ?>'" alt="Imagem Video">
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
        <div class="campus__infos">
          <h3 class="campus__name"><?php echo $contentItem->titleCampus; ?></h3>
          <p class="campus__description"><?php echo $contentItem->descriptionCampus; ?></p>
          <!--a href="#" class="campus__button btn btn--blue">Conhecer EAD</a-->
        </div>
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
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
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
	@media screen and (min-width: 768px) {
      .campus--diff .campus__image__photo {
        left: 54px;
        max-width: 640px;
        max-height: 500px;
        height: 100%;
        top: 0;
      }
      .campus--diff .campus__image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
    }
    @media (min-width: 900px) {
        .campus--diff {
            margin-top: 0;
            overflow: clip;
        }
    }
  </style>
</section>