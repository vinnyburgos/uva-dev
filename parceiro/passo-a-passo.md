# Passo a passo — Instalação da nova página

Guia completo para colocar a página de captação de parceiros (Parceiros Nova)
funcionando no WordPress.

---

## Pré-requisitos

1. **Tema ativo** — a pasta `parceiro/` precisa ficar dentro da pasta do seu tema.
2. **Plugin ACF** (Advanced Custom Fields, versão gratuita ou PRO) instalado e ativado.

---

## Passo 1 — Mover a pasta para dentro do tema

Copie a pasta `parceiro/` para dentro do diretório do tema ativo:

```
wp-content/themes/SEU-TEMA/parceiro/
```

O resultado deve ficar assim:

```
wp-content/themes/SEU-TEMA/
├── header.php
├── footer.php
├── functions.php
└── parceiro/
    ├── template-parceiros-nova.php
    ├── functions.php
    ├── inc/
    │   ├── bootstrap.php
    │   ├── helpers.php
    │   ├── acf-parceiros-nova.php
    │   └── form-handler.php
    └── assets/
        ├── css/parceiros-nova.css
        └── js/parceiros-nova.js
```

---

## Passo 2 — Colar o bloco no `functions.php` do tema

Abra `wp-content/themes/SEU-TEMA/functions.php` e cole, logo depois do `<?php`
inicial, o trecho entre **INÍCIO** e **FIM** de `parceiro/functions.php`.
Não copie a tag `<?php` desse arquivo.

```php
if ( ! function_exists( 'ujpn_load_template' ) ) {
    function ujpn_load_template() {
        $candidates = array(
            get_stylesheet_directory() . '/parceiro/inc/bootstrap.php',
            get_template_directory() . '/parceiro/inc/bootstrap.php',
        );

        foreach ( $candidates as $bootstrap ) {
            if ( is_readable( $bootstrap ) ) {
                require_once $bootstrap;
                return;
            }
        }
    }
}

ujpn_load_template();
```

O bloco serve para tema filho e tema pai. Ele carrega `parceiro/inc/bootstrap.php`,
que registra os campos ACF, o CSS/JS e o envio do formulário. Sem esse bloco
no `functions.php` do tema, o WordPress até pode listar o modelo, mas o
formulário não envia: o AJAX não passa pelo arquivo do template.

---

## Passo 3 — Criar a página e selecionar o template

1. No admin: **Páginas → Adicionar nova**.
2. Dê um título (ex.: "Seja um Parceiro").
3. No painel lateral direito, em **"Atributos da página" → "Modelo" (Template)**,
   selecione **"Parceiros Nova"**.
4. Publique a página.

---

## Passo 4 — Verificar os campos ACF

Ao abrir a página no editor, o WordPress troca para o editor clássico e mostra
os grupos **"Parceiros Nova — …"** logo abaixo do título. Todos já vêm
preenchidos com o conteúdo do design. Aqui é onde você:

- Troca textos, títulos, depoimentos etc.
- Faz **upload das imagens** (logo, hero, perfis, fotos dos depoimentos) — estas
  vêm **vazias**, pois os assets do Figma não foram extraídos automaticamente.
- Define o **e-mail que recebe os leads** no campo `ujpn_form_email_destino`
  (se deixar vazio, cai no e-mail do admin).

---

## Passo 5 — Testar

- Abra a URL da página no navegador e confira se o layout renderizou.
- Envie o formulário de teste para confirmar que o e-mail chega.

---

## Diagnóstico rápido (se algo não funcionar)

| Sintoma | Causa provável | Solução |
|---|---|---|
| Tela branca / erro fatal | Pasta fora do tema, ou o bloco foi colado com um `<?php` a mais | Confirme `wp-content/themes/SEU-TEMA/parceiro/` e que o bloco no `functions.php` não reabre `<?php` |
| CSS/JS não carrega | O bloco do `functions.php` não foi colado | O enfileiramento só acontece via `bootstrap.php` carregado por `ujpn_load_template()` |
| Template "Parceiros Nova" não aparece no seletor | Template em subpasta pode não ser listado por alguns temas antigos | Mova `template-parceiros-nova.php` para a raiz do tema (o `ujpn_is_template()` já cobre os dois caminhos) |
| Campos ACF não aparecem | O `functions.php` do tema não carrega o `bootstrap.php`, ou o editor de blocos esconde os metaboxes | Confirme o bloco do Passo 2 (ou o `require` do bootstrap no tema). Abra a página de novo: ela usa o editor clássico e os grupos ficam abaixo do título. O plugin ACF precisa estar ativo |
| Formulário não envia e-mail | `wp_mail()` sem SMTP configurado | Instale um plugin de SMTP (ex.: WP Mail SMTP) |
