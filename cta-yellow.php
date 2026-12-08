<?php
//Banner amarelo

$textoForm = $groupCampus['texto_do_lado_formulario'];
?>
<section class="section-faca-sua-inscricao">
    <div class="wrapper section-faca-sua-inscricao__wrapper">
        <div class="section-faca-sua-inscricao__title">
            <h1 class="title title--duvidas">
                <?php echo $textoForm; ?>
            </h1>
        </div>

        <div class="bloco-inscricao">
            <h3>Faça sua inscrição:</h3>

            <div class="linha-botoes">
                <a id="btn_inscreva-se_centro_saude" href="https://www7.uva.br/inscricao/Home/IndexLab" class="botao">Graduação</a>
                <a href="http://econ.rio.br/uva25-2" class="botao">Medicina</a>
                <a href="https://www6.uva.br/inscricao-pos" class="botao">Pós-graduação</a>
            </div>

            <a href="#informacoes" rel="modal:open" class="botao-info">Mais informações dos programas</a>
        </div>

        <style>
            .bloco-inscricao {
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
                text-align: left;
                background-color: #ffd400;
                padding: 20px;
                border-radius: 4px;
            }

            .bloco-inscricao h3 {
                font-size: 18px;
                color: #000;
                /* Título preto */
                font-weight: bold;
                margin-bottom: 16px;
            }

            .linha-botoes {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                margin-bottom: 20px;
                /* Espaço entre a linha e o botão inferior */
            }

            .botao {
                background-color: #ec008c;
                color: #fff;
                font-size: 14px;
                text-decoration: none;
                padding: 10px 16px;
                border-radius: 6px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                font-weight: 400;
                white-space: nowrap;
            }

            .botao::after {
                content: '›';
                font-size: 16px;
            }

            .botao-info {
                display: inline-block;
                background-color: #ec008c;
                color: #fff;
                font-size: 14px;
                padding: 12px 20px;
                border-radius: 6px;
                text-decoration: none;
            }

            .botao-info::after {
                content: '›';
                font-size: 16px;
                margin-left: 6px;
            }
        </style>
    </div>
</section>