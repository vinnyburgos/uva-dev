<?php
  $term = $args['term'];
  $numberPosts = $args['numberPosts'];
?>
<?php if($term && $numberPosts <= 0) : ?>
<div class="blog-no-result">
  <p class="blog-no-result__no-found">
    Você buscou por &nbsp;
    <strong class="blog-found__term"> "<?php echo $term;?>" </strong> |
  </p>
  <p class="blog-no-result__message">Desculpe, não encontramos resultados. Por favor, tente uma pesquisa diferente</p>
</div>
<div class="blog-recommendation">
  <p class="blog-recommendation__text">Recomendamos:</p>
  <div class="blog-recommendation__list">
    <p class="blog-recommendation__orthography">
      Confira sua ortografia
    </p>
    <span class="blog-recommendation__separator">|</span>
    <p class="blog-recommendation__other-words">
      Utilize outras palavras
    </p>
  </div>
</div>
<?php endif;?>