function openStickyChat() {
    $('#sticky-chat-box-content').show();
    $('#sticky-chat-box-close').show();
    $('#sticky-chat-box-open').hide();
    $('body > div:nth-child(105)').show();
    if (!document.getElementById("botmaker-script")) {
      let js = document.createElement('script');
      js.type = 'text/javascript';
      js.async = true;
      js.src = 'https://go.botmaker.com/rest/webchat/p/H3L2KZ61AW/init.js';
      js.id = "botmaker-script";
      document.body.appendChild(js);

      // Observa o DOM até achar a div do Botmaker
      const observer = new MutationObserver(() => {
        // procura a div que o Botmaker injeta (sem id, mas com style inline)
        let targetDiv = document.querySelector('body > div[style]:not([id])');
        if (targetDiv) {
          targetDiv.id = "meuChatWrapper"; // define o id
          observer.disconnect(); // para de observar
        }
      });

      observer.observe(document.body, {
        childList: true,
        subtree: true
      });
    }
    let intervalId = setInterval(function() {
      $('#wc-button').hide();
      $('body > div:nth-child(66)').show();
    }, 100);

    setTimeout(function() {
      clearInterval(intervalId);
    }, 500);
  }

  function closeStickyChat() {
    $('#sticky-chat-box-content').hide();
    $('#sticky-chat-box-close').hide();
    $('#sticky-chat-box-open').show();
    $('body > div:nth-child(105)').hide();
  }

  setInterval(function() {
    document.querySelector('#wc-button').style.display = 'none';
  }, 100);


  function abrechat() {

    //find iframe
    var iframe = $('iframe[name="Botmaker"]');

    //find button inside iframe
    var button = iframe.contents().find('#wc-button');

    //trigger button click
    button.trigger("click");

    $('body > div:nth-child(66)').show();
    $('#wc-button').hide();
    $('#sticky-chat-box-stick-close').show();
    $('body > div.sticky-chat-box.stick-close').hide();
    $('body > b > b > div.sticky-chat-box.stick-close').hide();
  };

  function fechachat() {
    //find iframe
    var iframe = $('iframe[name="Botmaker"]');

    //find button inside iframe
    var button = iframe.contents().find('#wc-button');

    //trigger button click
    button.trigger("click");

    $('#sticky-chat-box-stick-close').hide();
  }