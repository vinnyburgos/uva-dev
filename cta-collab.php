<!--?php
$customPosts = get_post_custom(776);
$title = $customPosts["banner_collab_titulo"][0];
$desc = $customPosts["banner_collab_texto"][0];
$url = $customPosts["banner_collab_url"][0];
$imagemId = $customPosts["banner_collab_imagem"][0];
if (is_numeric($imagemId)){
  $imageSrc = wp_get_attachment_image_src($imagemId, 'full')[0];
}
if ($isMestrado || $isDoutorado || $ispos) {
  
}
else {
?>
<section data-no-course class="cta-collab">
  <div class="cta-collab__wrapper">
    <div class="cta-collab__image">
      <img src="<-?php echo $imageSrc; ?>" />
    </div>

    <div class="cta-collab__boxes">
      <h2 class="cta-collab__title"><-?php echo $title;?></h2>
      <p class="cta-collab__subtitle"><-?php echo nl2br($desc);?></p>
      <div class="cta-collab__buttons">
        <a href="" class="cta-collab__button btn btn--blue">Saiba mais</a>
      </div>
    </div>
  </div>
</section>
<-?php
}

?-->