<?php
  $fieldsModality = $args['fieldsModality'];
  $hasDifferentials = $fieldsModality['diferenciais_do_curso'];
?>
<div class="enroll <?php echo !$hasDifferentials ? 'mt-1' : '';?>">
  <div class="enroll__wrapper">
    <div class="enroll__item enroll__item--matriculate">
      <h2 class="enroll__title enroll__title--matriculate">Matricule-se agora e venha transformar sua carreira</h2>
      <a class="enroll__btn--matriculate btn btn--pink" href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA+%7C+Site+%7C+Curso">Inscreva-se</a>
    </div>
    <div class="enroll__item enroll__item--more">
      <h2 class="enroll__title enroll__title--more">Fique por dentro</h2>
      <a class="enroll__btn btn btn--blue" href="#informacoes" rel="modal:open">Saiba mais </a>
    </div>
  </div>
</div>