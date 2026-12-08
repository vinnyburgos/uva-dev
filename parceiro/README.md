# Parceiro — Template WordPress

Página de captação de parceiros EAD da Unijorge. Todas as áreas são
populadas via ACF e o conteúdo já vem preenchido por padrão.

## Onde fica

Esta pasta `parceiro/` deve ficar na **raiz do tema** do WordPress, ao lado de
`header.php`, `footer.php` e `functions.php`:

```
SEU-TEMA/
├── header.php
├── footer.php
├── functions.php
└── parceiro/              ← esta pasta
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

## Instalação

1. Copie a pasta `parceiro/` para dentro do diretório do tema ativo.

2. Abra o `functions.php` do tema ativo e cole o bloco entre **INÍCIO** e **FIM**
   de `parceiro/functions.php` (sem a tag `<?php` desse arquivo). O bloco
   procura a pasta no tema filho e, se não achar, no tema pai:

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

3. Crie uma página no WordPress e selecione o template **"Parceiros Nova"**.

## Como funciona

- `inc/bootstrap.php` é o **ponto único de entrada**. Ele registra:
  - os campos ACF (`acf/init`);
  - o enfileiramento de CSS/JS (somente quando a página usa o template);
  - o handler AJAX do formulário (`wp_ajax_*`).
- O template `template-parceiros-nova.php` usa `get_header()` e `get_footer()`
  do tema ativo, então o cabeçalho/rodapé reais são gerados pelo WordPress.
- Todos os `require`s usam `require_once`, e as funções têm guardas
  `if ( ! function_exists(...) )`, então o carregamento é idempotente e não
  quebra mesmo se o include rodar mais de uma vez.

## Observações

- E-mail de destino dos leads: campo ACF `ujpn_form_email_destino`
  (fallback para `admin_email`).
- As imagens (logo, hero, perfis, depoimentos) são campos ACF do tipo `image`
  e precisam ser enviadas pelo WordPress (não vêm embutidas).
