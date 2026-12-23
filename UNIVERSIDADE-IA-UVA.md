# Universidade IA UVA — página, ACF e manutenção

Esta página foi feita em template PHP + ACF. Não usa Elementor.

O grupo de campos fica no **plugin ACF**, no banco do WordPress. Assim um usuário administrador consegue abrir o grupo em **ACF > Grupos de campos** e editar a estrutura pelo plugin. Os textos, imagens e links da página são editados na própria página.

---

## 1. Onde o include entra no `functions.php`

O include **já está inserido** no `functions.php` do tema, logo abaixo do bloco da página Financiamento e Bolsa.

Procure este trecho (por volta da linha 1095):

```php
add_action( 'acf/init', 'uj_load_financiamento_bolsa_acf' );

/**
 * Universidade IA UVA
 * Importa o grupo de campos para o plugin ACF (banco do WordPress),
 * para o grupo aparecer em ACF > Grupos de campos e poder ser editado
 * pelos usuários no painel.
 *
 * Inclua este arquivo AQUI, logo abaixo do bloco da página Financiamento e Bolsa.
 */
$uia_acf_loader = get_template_directory() . '/inc/universidade-ia-acf.php';
if ( is_readable( $uia_acf_loader ) ) {
  require_once $uia_acf_loader;
}
```

Se esse bloco for removido, o grupo deixa de ser importado automaticamente. O arquivo incluído é:

`wp-content/themes/uva-theme/inc/universidade-ia-acf.php`

---

## 2. Arquivos da página

| Arquivo | Função |
|---|---|
| `page-universidade-ia.php` | Template da página. Lê os campos ACF e monta o HTML. |
| `inc/universidade-ia-acf.php` | Importa o grupo para o plugin ACF, só se ele ainda não existir no banco. Também acrescenta o seletor de cursos se o grupo já existir. |
| `acf-json/group_universidade_ia_uva.json` | Definição do grupo para o ACF sincronizar. |
| `acf-export-universidade-ia.json` | Mesmo grupo, no formato de importação manual do plugin. |
| `template-part/universidade-ia/css/universidade-ia.css` | Visual da página, menu interno e cards no padrão da listagem. |
| `template-part/universidade-ia/js/universidade-ia.js` | Menu interno, âncoras das seções, FAQ, carrossel dos cards e eventos de CTA. |
| `template-part/universidade-ia/img/hero-fallback.jpg` | Imagem provisória do hero, usada enquanto o Marketing não enviar a foto oficial. |

---

## 3. Como o grupo entra no painel do ACF

Na primeira vez que o WordPress carregar o tema com o ACF ativo, o arquivo `inc/universidade-ia-acf.php` importa o grupo para o banco.

Depois disso:

1. Entre no WP Admin.
2. Abra **ACF > Grupos de campos** (em algumas instalações o menu se chama **Campos personalizados**).
3. O grupo **Universidade IA UVA – Conteúdo da página** deve aparecer na lista.
4. Clique no grupo para editar pelo plugin: rótulos, instruções, abas, repetidores, opções de ícone, regras de localização etc.

A importação automática **não sobrescreve** o grupo se ele já existir. Edições feitas depois no plugin são preservadas.

### Se o grupo não aparecer

Faça a importação manual:

1. WP Admin > **ACF > Ferramentas**.
2. Em **Importar grupos de campos**, envie o arquivo `acf-export-universidade-ia.json`.
3. Confirme a importação.
4. Volte em **ACF > Grupos de campos** e confira se o grupo está **Ativo**.

Se o ACF mostrar aviso de sincronização:

1. ACF > Grupos de campos.
2. Aba **Sincronizar**.
3. Marque **Universidade IA UVA – Conteúdo da página**.
4. Clique em **Sincronizar**.

---

## 4. Como criar a página no WordPress

1. WP Admin > **Páginas > Adicionar nova**.
2. Título sugerido: `Universidade IA UVA`.
3. Slug sugerido: `universidade-ia-uva`.
4. No box **Atributos da página** (ou **Modelo**), escolha **Universidade IA UVA**.
5. Publique.

Sem esse modelo, os campos ACF não aparecem na edição da página, porque a regra de localização do grupo é:

`Modelo da página` = `page-universidade-ia.php`

---

## 5. Quem edita o quê

### Marketing / editor de conteúdo

Edita a **página**, não o plugin:

1. WP Admin > **Páginas**.
2. Abra **Universidade IA UVA**.
3. Role até o box **Universidade IA UVA – Conteúdo da página**.
4. Altere textos, imagens, links e listas.
5. Clique em **Atualizar**.

Enquanto um campo estiver vazio, o site mostra o conteúdo padrão do layout. Depois de preencher e salvar, vale o valor do ACF.

### Administrador / quem mexe no plugin

Edita a **estrutura** em **ACF > Grupos de campos**:

- pode mudar o rótulo visível de um campo;
- pode mudar instruções;
- pode reordenar campos;
- pode acrescentar um campo novo.

Atenção: o template lê os campos pelo **Name** interno (`uia_hero_title`, `uia_grad_cards` etc.). Se alguém alterar o Name de um campo existente, a página deixa de ler aquele conteúdo até o PHP ser ajustado.

Se um campo novo for criado no plugin, ele **não aparece sozinho** no site. É preciso incluir a leitura desse campo em `page-universidade-ia.php`.

Permissão: em geral só Administrador vê o menu do ACF. Editor consegue preencher os campos na página, mas não alterar o grupo no plugin. Isso se configura em usuários/capacidades do WordPress e do ACF.

---

## 6. Mapa dos campos

### Aba SEO
- `uia_seo_title` — título da aba do navegador
- `uia_seo_description` — meta description

### Aba Menu interno
- `uia_nav` — repetidor com `rotulo` e `ancora`
- Âncoras atuais: `graduacoes`, `diferenciais`, `cursos-gratuitos`, `beneficios`, `faq`
- O menu interno segue a ordem das seções na página: Graduações, Diferenciais, Cursos gratuitos, Benefícios e Dúvidas. O template reordena os itens do menu por essa sequência, mesmo que o repetidor do ACF esteja em outra ordem.

### Aba Hero
- `uia_hero_kicker`
- `uia_hero_title`
- `uia_hero_title_highlight`
- `uia_hero_text`
- `uia_hero_cta_primary_text` / `uia_hero_cta_primary_url`
- `uia_hero_cta_secondary_text` / `uia_hero_cta_secondary_url`
- `uia_hero_image`
- `uia_hero_badge`

### Aba Graduações
- `uia_grad_kicker`, `uia_grad_title`, `uia_grad_text`
- `uia_grad_pills` (`texto`)
- `uia_grad_courses` — cursos publicados em **Cursos**. Cada curso selecionado vira um card com os dados da listagem.
- `uia_grad_cards`: `selo`, `tipo`, `icone`, `categoria`, `titulo`, `descricao`, `cta_texto`, `cta_url`, `nova_aba`. Usado só se nenhum curso estiver selecionado em `uia_grad_courses`.
- `uia_grad_soon_title`, `uia_grad_soon_hint`
- `uia_grad_soon_cards`: `selo`, `titulo`, `descricao`, `cta_texto`, `cta_url`, `nova_aba`
- `uia_grad_note`

Links padrão atuais:
- Ciências de Dados e IA: `https://www.uva.br/cursos/graduacao-em-ciencias-de-dados-e-inteligencia-artificial/`
- IA Aplicada e Agentes: `https://www.uva.br/cursos/inteligencia-artificial-aplicada-e-agentes/`
- Gestão de IA: `https://www.uva.br/cursos/gestao-de-inteligencia-artificial/`
- Cursos “em breve”: `#informacoes-cursos` (rola até o formulário amarelo acima do rodapé)

Os cards das graduações puxam os dados do post `cursos`, no mesmo padrão da listagem: tipo, descrição, modalidades, duração, próxima turma, diferenciais, **Conhecer curso** e **Inscreva-se**. Se o curso ainda não existir neste WordPress, a página usa o conteúdo de reserva do template.

A origem preferida é o campo **Cursos da listagem** (`uia_grad_courses`). Enquanto esse campo estiver vazio, a página tenta localizar os cursos do repetidor `uia_grad_cards` pelo título ou pelo endereço.

No desktop cabem 3 cards. No celular, 1. Se houver mais cards do que isso, a área vira um carrossel.

### Aba Diferenciais
- `uia_diff_kicker`, `uia_diff_title`, `uia_diff_text`
- `uia_diff_items`: `icone`, `titulo`, `texto`

### Aba Cursos gratuitos
- `uia_free_kicker`, `uia_free_title`, `uia_free_text`
- `uia_free_cards`: `icone`, `selo`, `titulo`, `descricao`, `cta_texto`, `cta_url`, `nova_aba`
- `uia_free_soon_label`
- `uia_free_soon_cards`: `titulo`, `descricao`, `previsao`
- `uia_free_note`

Os links de inscrição dos cursos gratuitos precisam ser preenchidos pelo Marketing quando as URLs oficiais existirem.

### Aba Benefícios
- `uia_benefits_title`, `uia_benefits_text`
- `uia_benefits_items`: `titulo`, `texto`

O benefício “1 ano grátis de Google Gemini AI Plus” saiu da página. Os itens que restam ocupam a faixa de benefícios em colunas iguais. Se esse item ainda estiver salvo no ACF da página, apague a linha em **Benefícios** para o painel ficar igual ao site. O template também deixa de exibir qualquer benefício cujo título contenha “Gemini”.

### Aba FAQ
- `uia_faq_kicker`, `uia_faq_title`
- `uia_faq_items`: `pergunta`, `resposta`

### Aba CTA final
Os campos continuam no ACF, mas a área de fechamento “O conhecimento que transforma o seu futuro” foi retirada da página. O formulário amarelo de `doubts.php` entra logo acima do rodapé.

Ícones disponíveis nos selects: `dados`, `agentes`, `gestao`, `spark`, `diamond`, `arrow`, `check`, `target`, `plus`.

---

## 7. Como incluir um curso novo

1. Publique o curso em **Cursos**, com os campos da listagem preenchidos.
2. Edite a página **Universidade IA UVA**.
3. Na aba **Graduações**, em **Cursos da listagem**, selecione o curso. A ordem da seleção é a ordem dos cards.
4. Para um curso gratuito, abra a aba **Cursos gratuitos**, clique em **Adicionar curso gratuito** e preencha nome, descrição, botão e link.
5. Atualize a página.

Não é necessário acionar o time de Web para trocar texto, imagem, link ou incluir item nas listas já existentes.

---

## 8. SEO e conversão já previstos

- Um único `H1` no hero.
- `H2` nas seções e `H3` nos cards.
- Breadcrumb visível.
- JSON-LD de breadcrumb e FAQ.
- Meta description e Open Graph a partir dos campos de SEO.
- CTAs no hero, nos cards e nos cursos “em breve”.
- Cliques de CTA disparam o evento `uia_cta_click` no `dataLayer`, para uso no GTM.
- Os botões do hero `#graduacoes` e `#cursos-gratuitos` rolam até a seção correspondente na própria página.
- Os botões de interesse e inscrição interna rolam até o formulário `#informacoes-cursos`.
- O menu interno começa abaixo do hero. Ao clicar, o item fica rosa e permanece no item clicado depois da rolagem. Na rolagem, o item da seção visível também fica rosa. A comparação da seção visível arredonda a posição em pixels, para o destaque não voltar ao botão anterior. Quando o menu alcança o cabeçalho principal, ele gruda logo abaixo desse cabeçalho e volta à posição inicial quando a página sobe de novo.
- O CSS e o JS da página usam `nowprocket`. O arquivo `inc/universidade-ia-acf.php` também pede ao WP Rocket para não minificar, atrasar nem remover o CSS desses arquivos. Depois de publicar alteração de CSS, JS ou do template, limpe o cache do WP Rocket, inclusive o CSS usado.
- O texto “A UVA apresenta” não aparece mais no hero.
- O benefício do Google Gemini AI Plus não aparece mais na seção Benefícios.

---

## 9. O que não fazer

- Não montar esta página no Elementor.
- Não apagar o grupo no ACF se a página ainda estiver no ar.
- Não alterar o **Name** dos campos sem atualizar o template.
- Não remover o include do `functions.php` se quiser que o grupo continue sendo importado em um WordPress novo.
- Não esperar que um campo criado só no plugin apareça no layout sem ajuste no PHP.
