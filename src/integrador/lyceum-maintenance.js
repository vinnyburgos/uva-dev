/**
 * Lyceum Maintenance Mode (Reversível)
 * - Intercepta submit/click em forms alvo
 * - Envia lead (Hub + Interno) sem redirect
 * - Exibe modal amigável (texto editável via config)
 *
 * Desativar: renomear este arquivo ou remover o <script> no template.
 */
(function () {
  function onReady(fn) {
    if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", fn);
    else fn();
  }

  // ===== CONFIG (editável via window.LYCEUM_MAINTENANCE_CONFIG no admission.php) =====
  var CFG = Object.assign(
    {
      enabled: true,
      // Forms que serão interceptados
      targetForms: ["admission__previous", "admission__reopenning"],
      // Mapeia origem por form
      formMeta: {
        admission__previous: {
          landing: "UVA | Site | Formas de Ingresso | Vest Anterior",
          forma: "Vestibular_Anterior",
          tipo: "grad",
        },
        admission__reopenning: {
          landing: "UVA | Site | Formas de Ingresso | Reingresso",
          forma: "Reingresso",
          tipo: "grad",
        },
      },
      // Texto do modal (editável)
      modal: {
        title: "Recebemos seu cadastro ✅",
        message:
          "Obrigado! Em até 48 horas nossa equipe entrará em contato.\n\nSe precisar falar com a gente antes, ligue para (71) 3206-8000.",
        buttonText: "Entendi",
      },
      // Endpoints
      endpoints: {
        hub: "https://recursoslab.com/API/Hubspot/contact.php",
        interno: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
      },
      // Se quiser ser mais “estrito”, troque para true e só mostra sucesso quando fetch retornar 200.
      strictSuccess: false,
    },
    window.LYCEUM_MAINTENANCE_CONFIG || {}
  );

  if (!CFG.enabled) return;

  // ===== Modal UI =====
  function ensureModal() {
    if (document.getElementById("lycMaintModal")) return;

    var style = document.createElement("style");
    style.id = "lycMaintModalStyle";
    style.textContent = `
      .lycMaintOverlay{
        position:fixed; inset:0; background:rgba(0,0,0,.55);
        display:none; align-items:center; justify-content:center;
        z-index:999999;
      }
      .lycMaintCard{
        width:min(520px, calc(100% - 32px));
        background:#fff; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,.25);
        padding:20px 18px; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      }
      .lycMaintTitle{ font-size:18px; font-weight:700; margin:0 0 8px; color:#0b1f33; }
      .lycMaintMsg{ white-space:pre-line; font-size:14px; line-height:1.45; color:#314659; margin:0 0 16px; }
      .lycMaintActions{ display:flex; justify-content:flex-end; gap:10px; }
      .lycMaintBtn{
        border:0; border-radius:12px; padding:10px 14px; cursor:pointer;
        font-weight:600; font-size:14px;
      }
      .lycMaintBtnPrimary{ background:#0b5cff; color:#fff; }
      .lycMaintBtnPrimary:hover{ filter:brightness(0.95); }
    `;
    document.head.appendChild(style);

    var overlay = document.createElement("div");
    overlay.className = "lycMaintOverlay";
    overlay.id = "lycMaintModal";
    overlay.innerHTML = `
      <div class="lycMaintCard" role="dialog" aria-modal="true" aria-labelledby="lycMaintTitle">
        <h3 class="lycMaintTitle" id="lycMaintTitle"></h3>
        <p class="lycMaintMsg" id="lycMaintMsg"></p>
        <div class="lycMaintActions">
          <button type="button" class="lycMaintBtn lycMaintBtnPrimary" id="lycMaintOk"></button>
        </div>
      </div>
    `;
    document.body.appendChild(overlay);

    function close() {
      overlay.style.display = "none";
    }
    overlay.addEventListener("click", function (e) {
      if (e.target === overlay) close();
    });
    document.getElementById("lycMaintOk").addEventListener("click", close);
  }

  function showModal() {
    ensureModal();
    document.getElementById("lycMaintTitle").textContent = CFG.modal.title || "Recebemos seu cadastro";
    document.getElementById("lycMaintMsg").textContent = CFG.modal.message || "";
    document.getElementById("lycMaintOk").textContent = CFG.modal.buttonText || "OK";
    document.getElementById("lycMaintModal").style.display = "flex";
  }

  function showErrorModal() {
    ensureModal();
    document.getElementById("lycMaintTitle").textContent = "Não conseguimos enviar agora";
    document.getElementById("lycMaintMsg").textContent =
      "Tivemos um problema ao registrar seu cadastro. Por favor, tente novamente em alguns minutos.";
    document.getElementById("lycMaintOk").textContent = "Fechar";
    document.getElementById("lycMaintModal").style.display = "flex";
  }

  // ===== Helpers =====
  function getCookie(name) {
    var match = document.cookie.match(new RegExp("(^| )" + name + "=([^;]+)"));
    return match ? decodeURIComponent(match[2]) : "";
  }

  function formDataFromForm(form) {
    var $ = window.jQuery;
    var $form = $ ? $(form) : null;

    var getVal = function (selector) {
      if ($form) return ($form.find(selector).val() || "").toString().trim();
      var el = form.querySelector(selector);
      return el ? (el.value || "").toString().trim() : "";
    };

    var getSelText = function (name) {
      var sel = form.querySelector('select[name="' + name + '"]');
      if (!sel) return "";
      var opt = sel.options[sel.selectedIndex];
      return opt ? (opt.text || "").toString().trim() : "";
    };

    var getSelVal = function (name) {
      var sel = form.querySelector('select[name="' + name + '"]');
      return sel ? (sel.value || "").toString().trim() : "";
    };

    var buildCodeHash = function (name) {
      var v = getSelVal(name);
      var t = getSelText(name);
      if (!v && !t) return "";
      return (v || t) + "#" + t;
    };

    var url = new URL(window.location.href);
    var hutk = getCookie("hubspotutk");

    var formName = form.getAttribute("name") || "";
    var meta = (CFG.formMeta && CFG.formMeta[formName]) || {
      landing: "UVA | Site | Formas de Ingresso | Lead",
      forma: "Lead",
      tipo: "grad",
    };

    return {
      meta: meta,
      utm: {
        utmSource: url.searchParams.get("utm_source") || "",
        utmMedium: url.searchParams.get("utm_medium") || "",
        utmTerm: url.searchParams.get("utm_term") || "",
        utmContent: url.searchParams.get("utm_content") || "",
        utmIP: url.searchParams.get("utm_campaign") || "",
      },
      hutk: hutk,
      primeiroNome: getVal('input[name="NOME"]'),
      sobrenome: getVal('input[name="SOBRENOME"]'),
      email: getVal('input[name="E_MAIL"]'),
      cpf: getVal('input[name="CPF"]'),
      cel: getVal('input[name="phone"]'),
      modal: getSelText("modalidade"),
      campus: buildCodeHash("campus"),
      curso: buildCodeHash("curso"),
      turno: getSelText("turno"),
      pageUrl: window.location.href, // IMPORTANTÍSSIMO: sem encodeURIComponent aqui
    };
  }

  function postFormUrlEncoded(url, paramsObj) {
    var body = new URLSearchParams(paramsObj).toString();

    // Preferência: sendBeacon (ideal para navegação/redirect)
    if (navigator.sendBeacon) {
      try {
        var blob = new Blob([body], { type: "application/x-www-form-urlencoded; charset=UTF-8" });
        var ok = navigator.sendBeacon(url, blob);
        return Promise.resolve({ ok: ok, via: "beacon" });
      } catch (e) {}
    }

    // Fallback: fetch (como estamos bloqueando redirect, deve completar)
    return fetch(url, {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
      body: body,
      keepalive: true,
      credentials: "omit",
    })
      .then(function (res) {
        return { ok: res.ok, status: res.status, via: "fetch" };
      })
      .catch(function () {
        return { ok: false, via: "fetch" };
      });
  }

  function handleSubmit(form, btn) {
    var d = formDataFromForm(form);

    // Validação mínima
    if (!d.cel || !d.modal) {
      showErrorModal();
      if (btn) btn.disabled = false;
      return;
    }

    var hubPayload = {
      "999": "999",
      landing: d.meta.landing,
      ies: "UVA",
      utmSource: d.utm.utmSource,
      utmMedium: d.utm.utmMedium,
      utmTerm: d.utm.utmTerm,
      utmContent: d.utm.utmContent,
      utmIP: d.utm.utmIP,
      tipo: d.meta.tipo,
      modal: d.modal,
      turno: d.turno,
      campus: d.campus,
      curso: d.curso,
      forma: d.meta.forma,
      nome: d.primeiroNome,
      sobrenome: d.sobrenome,
      email: d.email,
      cpf: d.cpf,
      celular: d.cel,
      empresa: ".",
      hutk: d.hutk,
      url_request: d.pageUrl, // sem encode
    };

    var intPayload = {
      "999": "999",
      landing: d.meta.landing,
      ies: "UVA",
      utmSource: d.utm.utmSource,
      utmMedium: d.utm.utmMedium,
      utmTerm: d.utm.utmTerm,
      utmContent: d.utm.utmContent,
      utmIP: d.utm.utmIP,
      tipo: d.meta.tipo,
      modal: d.modal,
      turno: d.turno,
      campus: d.campus,
      curso: d.curso,
      forma: d.meta.forma,
      nome: (d.primeiroNome + " " + d.sobrenome).trim(),
      email: d.email,
      cpf: d.cpf,
      celular: d.cel,
      hutk: d.hutk,
      url: d.pageUrl, // sem encode
    };

    Promise.all([
      postFormUrlEncoded(CFG.endpoints.hub, hubPayload),
      postFormUrlEncoded(CFG.endpoints.interno, intPayload),
    ]).then(function (results) {
      var hub = results[0] || {};
      var ok = hub.ok === true;

      if (CFG.strictSuccess) {
        if (ok) showModal();
        else showErrorModal();
      } else {
        // Em manutenção: UX positiva mesmo se beacon não retorna status
        showModal();
      }

      if (btn) btn.disabled = false;
    });
  }

  onReady(function () {
    var targets = new Set(CFG.targetForms || []);

    // Captura clique antes do script.js (CAPTURE)
    document.addEventListener(
      "click",
      function (e) {
        var btn = e.target && e.target.closest ? e.target.closest("button, a") : null;
        if (!btn) return;

        var form = btn.closest ? btn.closest("form") : null;
        if (!form) return;

        var formName = form.getAttribute("name") || "";
        if (!targets.has(formName)) return;

        // Só intercepta botões de submit/continuar/disparo
        var isSubmitLike =
          btn.getAttribute("name") === "inscri-submit" ||
          (btn.textContent || "").toLowerCase().includes("continuar") ||
          (btn.getAttribute("onclick") || "").includes("disparo_") ||
          btn.getAttribute("type") === "submit";

        if (!isSubmitLike) return;

        e.preventDefault();
        e.stopPropagation();
        if (e.stopImmediatePropagation) e.stopImmediatePropagation();

        btn.disabled = true;
        handleSubmit(form, btn);
      },
      true
    );

    // Enter no teclado (submit nativo)
    document.addEventListener(
      "submit",
      function (e) {
        var form = e.target;
        if (!form) return;

        var formName = form.getAttribute("name") || "";
        if (!targets.has(formName)) return;

        e.preventDefault();
        e.stopPropagation();
        if (e.stopImmediatePropagation) e.stopImmediatePropagation();

        var btn = form.querySelector('button[name="inscri-submit"], button[type="submit"]');
        if (btn) btn.disabled = true;
        handleSubmit(form, btn);
      },
      true
    );
  });
})();