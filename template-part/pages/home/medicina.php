<?php
    $medicinagrande = get_field('medicina_grande');
    $medicinapequeno = get_field('medicina_pequeno');
    $medicinabotao = get_field('botao_medicina');
?>

<section id="medicina">
  <div class="container">
    <div class="texto">
      <h2> <?php echo esc_html($medicinagrande); ?></h2>
      <p class="destaque"><?php echo esc_html($medicinapequeno); ?></p>
      <a href="<?php echo esc_html($medicinabotao); ?>" class="btn3">SAIBA MAIS</a>
    </div>
    <div class="video">
      <iframe width="560" height="315" src="https://www.youtube.com/embed/IHXv4cHprnc?si=08WPJZogXCSOt7kn" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
  </div>
</section>

<style>
  #medicina {
    background-color: #003366;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
  }

  .container {
    display: flex;
    align-items: center;
    max-width: 1200px;
    width: 100%;
  }

  .texto {
    flex: 1;
    color: white;
    text-align: left;
  }

  .texto h2 {
    font-size: 47px;
    font-weight: bold;
    line-height: 1.3;
  }

  .destaque {
    font-weight: bold;
    margin-top: 10px;
    font-size: 24px;
  }

  .btn3 {
    display: inline-block;
    background-color: #A1D4C9;
    color: #003366;
    padding: 10px 20px;
    margin-top: 15px;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
  }

  .video {
    flex: 1;
    position: relative;
    display: flex;
    justify-content: center;
  }

  @media (max-width: 768px) {
    .container {
      flex-direction: column;
      text-align: center;
    }

    .texto h2 {
      font-size: 32px;
    }

    .destaque {
      font-size: 20px;
    }

    .video {
      width: 100%;
    }

    .video iframe {
      width: 100%;
      height: 250px;
    }
  }
</style>