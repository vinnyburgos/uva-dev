<section class="more-events-component">
  <div class="container">
    <h2>Mais Eventos</h2>
    <div class="more-events-component--list">
      <?php for ($i=0; $i < 3; $i++) { ?>
      <div class="more-events-component--list__item">
        <div class="date">
          <p class="day">22</p>
          <p class="month">mar</p>
        </div>
        <div class="details">
          <h3 class="title">Cloud Computing: Por Que Tanta Gente Fala Nisso?</h3>
          <p class="hour">19:30</p>
          <ul class="local">
            <li>Polo Campus UVA Tijuca</li>
          </ul>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
  <a class="news-component--show-all btn--pink" href="#">Ver todos os eventos</a>
</section>