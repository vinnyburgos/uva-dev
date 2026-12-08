// Exit-Intent: abre 1x por sessão quando o cursor sai pelo topo da janela
// Usa sessionStorage para controlar se já abriu nesta sessão
// Usa variável para controlar se já abriu nesta página (evita múltiplas aberturas na mesma página) 
<script>
(function(){
  var STORAGE_KEY = 'exitPopupShown';
  var hasShownThisPage = false;

  function onReady(fn){
    if(document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  onReady(function(){
    var overlay = document.getElementById('exit-popup');
    if(!overlay) return;

    var closeBtn = overlay.querySelector('.uvapop__close');

    function openPopup(){
      if(hasShownThisPage) return; // evita múltiplas aberturas nesta página
      if(sessionStorage.getItem(STORAGE_KEY) === '1') return; // já mostrou nesta sessão
      overlay.style.display = 'block';
      overlay.setAttribute('aria-hidden','false');
      sessionStorage.setItem(STORAGE_KEY,'1');
      hasShownThisPage = true;
      // remove o listener após abrir
      document.removeEventListener('mouseout', exitIntentHandler);
    }

    function closePopup(){
      overlay.style.display = 'none';
      overlay.setAttribute('aria-hidden','true');
    }

    // Exit intent robusto (topo da janela)
    function exitIntentHandler(e){
      var leavingTop = (e.clientY <= 0) || (!e.relatedTarget && e.clientY < 10);
      if(leavingTop) openPopup();
    }

    // Liga o detector
    document.addEventListener('mouseout', exitIntentHandler);

    // Fechar: botão, clique fora e ESC
    if(closeBtn) closeBtn.addEventListener('click', closePopup);
    overlay.addEventListener('click', function(ev){
      if(ev.target === overlay) closePopup();
    });
    document.addEventListener('keydown', function(ev){
      if(ev.key === 'Escape') closePopup();
    });
  });
})();
</script>