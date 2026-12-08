<?php
  $numberPosts = $args['numberPosts'];
  $term = $args['term'];
?>
<?php if($term && $numberPosts) : ?>
<p class="blog-found">
  Você buscou por &nbsp;
  <strong class="blog-found__term"> "<?php echo $term;?>" </strong> |
  <?php echo $numberPosts;?> resultados
</p>
<?php endif;?>