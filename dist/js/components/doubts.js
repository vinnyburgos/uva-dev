(() => {
  'use strict';

  const FORM_SELECTOR =
    'form[data-form="info-doubt-crm"][data-doubts-handler="custom"]';

  const ACTIVE_MESSAGE_CLASS =
    'section-duvidas__message--active';

  const REQUEST_TIMEOUT_MS = 15000;

  const CONTACT_PREFERENCES = [
    'whatsapp',
    'telefone',
    'email',
    'qualquer',
  ];

  /**
   * Recupera um cookie pelo nome.
   */
  function getCookie(name) {
    const prefix = `${encodeURIComponent(name)}=`;

    const cookie = document.cookie
      .split(';')
      .map((item) => item.trim())
      .find((item) => item.startsWith(prefix));

    return cookie
      ? decodeURIComponent(cookie.substring(prefix.length))
      : '';
  }

  /**
   * Recupera um select do formulário pelo atributo name.
   */
  function getSelect(form, name) {
    const field = form.elements.namedItem(name);

    return field instanceof HTMLSelectElement
      ? field
      : null;
  }

  /**
   * Recupera o texto da opção selecionada.
   */
  function getSelectedText(select) {
    if (!select || select.selectedIndex < 0) {
      return '';
    }

    return (
      select.options[select.selectedIndex]?.text?.trim() ||
      ''
    );
  }

  /**
   * Mantém o formato utilizado pela integração:
   *
   * codigo#texto
   */
  function getCompositeSelectValue(select) {
    const value = select?.value?.trim() || '';
    const text = getSelectedText(select);

    return value && text
      ? `${value}#${text}`
      : '';
  }

  /**
   * Ativa ou remove o loader do botão.
   */
  function setButtonLoading(button, isLoading) {
    const originalText =
      button.dataset.originalText ||
      button.textContent.trim();

    button.dataset.originalText = originalText;
    button.disabled = isLoading;

    button.setAttribute(
      'aria-busy',
      isLoading ? 'true' : 'false'
    );

    button.classList.toggle(
      'btn--loading',
      isLoading
    );

    button.textContent = isLoading
      ? ''
      : originalText;
  }

  /**
   * Exibe uma mensagem de sucesso ou erro.
   */
  function showMessage(message, text, type) {
    message.textContent = text;

    message.classList.remove(
      'success',
      'error'
    );

    message.classList.add(
      type === 'success'
        ? 'success'
        : 'error'
    );

    message.classList.add(
      ACTIVE_MESSAGE_CLASS
    );
  }

  /**
   * Esconde mensagens anteriores.
   */
  function hideMessage(message) {
    message.classList.remove(
      ACTIVE_MESSAGE_CLASS,
      'success',
      'error'
    );
  }

  /**
   * Realiza um POST utilizando
   * application/x-www-form-urlencoded.
   */
  async function postForm(url, payload) {
    const controller = new AbortController();

    const timeoutId = window.setTimeout(() => {
      controller.abort();
    }, REQUEST_TIMEOUT_MS);

    try {
      const response = await fetch(url, {
        method: 'POST',
        body: new URLSearchParams(payload),
        signal: controller.signal,
        credentials: 'omit',
        cache: 'no-store',
      });

      const responseText =
        await response.text();

      if (!response.ok) {
        throw new Error(
          `HTTP ${response.status}: ${responseText.slice(
            0,
            250
          )}`
        );
      }

      return {
        status: response.status,
        body: responseText,
      };
    } finally {
      window.clearTimeout(timeoutId);
    }
  }


/**
 * Determina a forma de ingresso conforme o tipo de curso.
 */
function getAdmissionMethod(typeText) {
  const normalizedType = String(typeText || '')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .trim()
    .toLowerCase();

  if (
    normalizedType === 'pos-graduacao' ||
    normalizedType === 'pos graduacao' ||
    normalizedType === 'pos-graduacao e mba'
  ) {
    return 'POSEAD_PD';
  }

  // Preserva o comportamento atual dos demais cursos.
  return 'EN';
}

  /**
   * Monta os payloads do HubSpot,
   * banco interno e Analytics.
   */
  function createPayloads(form) {
    const pageUrl = new URL(
      window.location.href
    );

    const typeSelect = getSelect(
      form,
      'info-type-course-crm'
    );

    const modalitySelect = getSelect(
      form,
      'info-modality-crm'
    );

    const campusSelect = getSelect(
      form,
      'info-campus-crm'
    );

    const courseSelect = getSelect(
      form,
      'info-courses-crm'
    );

    const contactSelect = getSelect(
      form,
      'info-contact-crm'
    );

    const firstName = String(
      form.elements.namedItem('name')?.value || ''
    ).trim();

    const lastName = String(
      form.elements.namedItem('surname')?.value || ''
    ).trim();

    const cpf = String(
      form.elements.namedItem('cpf')?.value || ''
    ).trim();

    const email = String(
      form.elements.namedItem('email')?.value || ''
    ).trim();

    const phone = String(
      form.elements.namedItem('phone')?.value || ''
    ).trim();

    const contactPreference = String(
      contactSelect?.value || ''
    ).trim();

    const typeText =
      getSelectedText(typeSelect);

    const modalityText =
      getSelectedText(modalitySelect);

    const campus =
      getCompositeSelectValue(campusSelect);

    const course =
      getCompositeSelectValue(courseSelect);

    const courseText =
      getSelectedText(courseSelect);

    const contact =
      getCompositeSelectValue(contactSelect);

    const common = {
      999: '999',

      landing:
        form.dataset.landing ||
        'UVA | Site | Rodape',

      ies: 'UVA',

      campanha: '',

      utmSource:
        pageUrl.searchParams.get(
          'utm_source'
        ) || '',

      utmMedium:
        pageUrl.searchParams.get(
          'utm_medium'
        ) || '',

      utmTerm:
        pageUrl.searchParams.get(
          'utm_term'
        ) || '',

      utmContent:
        pageUrl.searchParams.get(
          'utm_content'
        ) || '',

      utmIP:
        pageUrl.searchParams.get(
          'utm_campaign'
        ) || '',

      tipo: typeText,
      modal: modalityText,
      turno: '',
      campus,
      curso: course,
      forma: getAdmissionMethod(typeText),
      forma_contato: contactPreference,
      email,
      cpf,
      celular: phone,
      contact: contact,

      hutk:
        getCookie('hubspotutk'),
    };

    return {
      hubspot: {
        ...common,

        origem: '',
        nome: firstName,
        sobrenome: lastName,
        empresa: '.',

        url_request:
          window.location.href,
      },

      internal: {
        ...common,

        nome: `${firstName} ${lastName}`.trim(),

        url:
          window.location.href,
      },

      analytics: {
        event: 'DATA_SEND',
        modalidad: modalityText,
        programa: courseText,
        type: typeText,
        ingresso: 'Site_Doubts',
      },
    };
  }

  /**
   * Inicializa um formulário.
   */
  function initForm(form) {
    if (
      form.dataset.doubtsInitialized ===
      'true'
    ) {
      return;
    }

    const wrapper = form.closest(
      '.section-duvidas__form'
    );

    const button = wrapper?.querySelector(
      '[data-doubts-submit]'
    );

    const message = wrapper?.querySelector(
      '[data-doubts-message]'
    );

    if (
      !(button instanceof HTMLButtonElement) ||
      !(message instanceof HTMLElement)
    ) {
      console.error(
        '[Dúvidas UVA] Botão ou mensagem do formulário não encontrados.'
      );

      return;
    }

    form.dataset.doubtsInitialized =
      'true';

    form.addEventListener(
      'submit',
      async (event) => {
        event.preventDefault();

        /*
         * Impede submissões duplicadas.
         */
        if (
          form.dataset.submitting ===
          'true'
        ) {
          return;
        }

        const contactPreferenceSelect = getSelect(
          form,
          'info-contact-crm'
        );

        if (
          !contactPreferenceSelect ||
          !CONTACT_PREFERENCES.includes(contactPreferenceSelect.value)
        ) {
          showMessage(
            message,
            'Selecione sua preferência de contato para continuar.',
            'error'
          );

          contactPreferenceSelect?.focus();
          return;
        }

        /*
         * Aciona a validação nativa do navegador.
         */
        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        const terms =
          form.elements.namedItem('terms');

        if (
          terms instanceof HTMLInputElement &&
          !terms.checked
        ) {
          terms.reportValidity();
          return;
        }

        const hubspotEndpoint =
          form.dataset.hubspotEndpoint;

        const internalEndpoint =
          form.dataset.internalEndpoint;

        const trackEndpoint =
          form.dataset.trackEndpoint;

        if (!hubspotEndpoint || !internalEndpoint) {
          showMessage(
            message,
            'Não foi possível enviar agora. A configuração do formulário está incompleta.',
            'error'
          );

          console.error(
            '[Dúvidas UVA] Endpoint do HubSpot ou do banco interno não configurado.'
          );

          return;
        }

        form.dataset.submitting = 'true';

        form.setAttribute(
          'aria-busy',
          'true'
        );

        hideMessage(message);
        setButtonLoading(button, true);

        try {
          const payloads =
            createPayloads(form);

          /*
           * Os dois envios são obrigatórios.
           * O banco interno alimenta a fila de negócios
           * e preserva a preferência de contato.
           */
          const hubspotPromise =
            postForm(
              hubspotEndpoint,
              payloads.hubspot
            );

          const internalPromise =
            postForm(
              internalEndpoint,
              payloads.internal
            );

          const [
            hubspotResult,
            internalResult,
          ] = await Promise.allSettled([
            hubspotPromise,
            internalPromise,
          ]);

          /*
           * Se o HubSpot falhar,
           * a submissão é considerada falha.
           */
          if (
            hubspotResult.status ===
            'rejected'
          ) {
            throw hubspotResult.reason;
          }

          /*
           * Registra a resposta no console
           * para facilitar o QA.
           */
          console.info(
            '[Dúvidas UVA] HubSpot respondeu:',
            hubspotResult.value
          );

          if (
            internalResult.status ===
            'rejected'
          ) {
            throw internalResult.reason;
          }

          console.info(
            '[Dúvidas UVA] Banco interno respondeu:',
            internalResult.value
          );

          /*
           * Evento do Google Tag Manager.
           */
          if (
            Array.isArray(
              window.dataLayer
            )
          ) {
            window.dataLayer.push(
              payloads.analytics
            );
          }

          /*
           * Tracking interno.
           *
           * Não bloqueia a confirmação do lead.
           */
          if (trackEndpoint) {
            postForm(trackEndpoint, {
              event_name: 'Lead',
            }).catch((error) => {
              console.warn(
                '[Dúvidas UVA] Falha no tracking interno:',
                error
              );
            });
          }

          showMessage(
            message,
            'Perfeito! Em breve entraremos em contato com você!',
            'success'
          );

          /*
           * Esconde o botão após o sucesso.
           */
          button.style.display = 'none';
        } catch (error) {
          const errorMessage =
            error instanceof DOMException &&
            error.name === 'AbortError'
              ? 'O envio demorou mais que o esperado. Tente novamente.'
              : 'Não foi possível enviar seus dados. Tente novamente em instantes.';

          showMessage(
            message,
            errorMessage,
            'error'
          );

          console.error(
            '[Dúvidas UVA] Erro na submissão:',
            error
          );
        } finally {
          form.dataset.submitting =
            'false';

          form.setAttribute(
            'aria-busy',
            'false'
          );

          /*
           * O botão só é restaurado
           * quando o envio não foi concluído.
           */
          if (
            button.style.display !==
            'none'
          ) {
            setButtonLoading(
              button,
              false
            );
          }
        }
      }
    );
  }

  /**
   * Inicializa todos os formulários compatíveis.
   */
  function boot() {
    document
      .querySelectorAll(FORM_SELECTOR)
      .forEach(initForm);
  }

  if (
    document.readyState === 'loading'
  ) {
    document.addEventListener(
      'DOMContentLoaded',
      boot,
      {
        once: true,
      }
    );
  } else {
    boot();
  }
})();