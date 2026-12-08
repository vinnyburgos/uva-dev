<?php
  $fieldsModality = $args['fieldsModality'];
  $hasDifferentials = $fieldsModality['diferenciais_do_curso'];
?>
<div class="enroll enroll--different <?php echo !$hasDifferentials ? 'mt-1' : '';?>">
  <div class="enroll__wrapper">
    <div class="enroll__item enroll__item--matriculate">
      <h2 class="enroll__title enroll__title--matriculate">Matricule-se agora e venha fazer parte dos diferenciais</h2>
      <a href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA+%7C+Site+%7C+Curso" class="enroll__btn--matriculate btn btn--pink">inscrição</a>
    </div>
    <div class="enroll__item enroll__item--more">
      <h2 class="enroll__title enroll__title--more">Quer saber mais?</h2>
      <a href="#informacoes" rel="modal:open" class="enroll__btn btn btn--blue">Solicitar informações</a>
    </div>
  </div>
</div>