<?php
global $isTestEnvironment;
// $lyceymURL = $isTestEnvironment
//     ? "https://ambiente-hep3.lyceum.com.br/processo-seletivo/cadastro"
//     : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
$pathToSrc = get_template_directory_uri() . '/dist/';
// $aislanURL = "https://sis.lyceum.com.br/processo-seletivo/cadastro";
?>

<style>
    .admission__area div {
        width: 60%;
    }
    .admission__video {
        width: 360px;
        min-width: 378px;
        margin: 0px 60px 0 54px;
        position: absolute;
        right: 0;
        bottom: 15%;
    }
    .botao-conteudo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #004c76;
        color: white;
        font-size: 16px;
        padding: 12px 20px;
        border: none;
        text-decoration: none;
        font-family: futura-pt, sans-serif !important;
        transition: background-color 0.3s ease;
        margin-top: 32px;
    }

    .botao-conteudo:hover {
        background-color: #003f63;
    }

    .botao-conteudo .seta {
        margin-left: 10px;
        font-size: 18px;
    }

    .custom-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #ff0080;
        color: #ffffff;
        font-size: 16px;
        font-weight: bold;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: background-color 0.3s, transform 0.2s;
        margin-top: 30px;
    }

    .custom-button:hover {
        background-color: #e00073;
        transform: translateY(-2px);
    }

    .custom-button .arrow {
        margin-left: 10px;
        font-size: 18px;
    }

    .admission__reopening .admission__button,
    .admission__button {
        display: none;
    }

    .admission__requirements .requirements__subtitle {
        font-weight: normal;
    }

    .admission__video {
        width: 360px;
        min-width: 378px;
        margin: -40px 60px 0 54px;
    }

    .admission__content {
        font-family: futura-pt, sans-serif !important;
        font-size: 17px;
    }

    .admission__area {
        width: 100% !important;
    }
</style>

<section class="admission">
    <div class="desktop-only">
        <?php include 'admission-banner.php'; ?>
    </div>

    <?php include 'admission-intro.php'; ?>

    <div class="admission__tabs" data-active-tab="admission-online">
        <input type="radio" name="admission-tab" id="admission-online" checked />
        <label class="admission__tab" for="admission-online">Vestibular<br /> Online</label>

        <!--
        <input type="radio" name="admission-tab" id="admission-traditional" />
        <label class="admission__tab" for="admission-traditional">Vestibular<br /> Tradicional</label>

        <input type="radio" name="admission-tab" id="admission-scheduled" />
        <label class="admission__tab" for="admission-scheduled">Vestibular<br /> Agendado</label>
        -->

        <input type="radio" name="admission-tab" id="admission-enem" />
        <label class="admission__tab" for="admission-enem">ENEM</label>

        <input type="radio" name="admission-tab" id="admission-transfer" />
        <label class="admission__tab" for="admission-transfer">Transferência</label>

        <input type="radio" name="admission-tab" id="admission-graduate" />
        <label class="admission__tab" for="admission-graduate">Portador de Diploma</label>

        <input type="radio" name="admission-tab" id="admission-reopening" />
        <label class="admission__tab" for="admission-reopening">Reingresso</label>

        <input type="radio" name="admission-tab" id="admission-pos" />
        <label class="admission__tab" for="admission-pos" data-tab="admission-pos">Pós-Graduação</label>
    </div>

    <div class="admission__body" data-tab-content="admission-online">
        <?php
        $groupVesibularOnline = get_field("vestibular_online");
        $onlineBoxesGroup = $groupVesibularOnline["graduacao_ofertas"] ?? [];
        $onlineBoxes = $onlineBoxesGroup['lista_graduacao_ofertas'] ?? [];
        $onlineNextSteps = $groupVesibularOnline['proximos_passos_conteudo'] ?? [];
        ?>
        <div class="admission__subtabs" data-active-tab="admission-online-1">
            <input type="radio" name="admission-online-tab" id="admission-online-1" checked />
            <label class="admission__subtab" for="admission-online-1">Inscreva-se</label>

            <!--
            <input type="radio" name="admission-online-tab" id="admission-online-3" />
            <label class="admission__subtab" for="admission-online-3">Resultado</label>
            -->

            <input type="radio" name="admission-online-tab" id="admission-online-2" />
            <label class="admission__subtab" for="admission-online-2">Matrícula</label>

            <?php if (!empty($onlineNextSteps)) : ?>
                <input type="radio" name="admission-online-tab" id="admission-online-3" />
                <label class="admission__subtab" for="admission-online-3">Próximos Passos</label>
            <?php endif; ?>
        </div>

        <div class="admission__content" data-tab-content="admission-online-1">
            <form style="display:none" id="admission_vestibular_tradicional_aislan" class="admission__form admission__form--small" name="admission_vestibular_online" method="POST" action="<?php echo $aislanURL; ?>">
                <p class="form__title">Faça aqui sua inscrição</p>
                <input type="hidden" name="et" value="5">
                <input type="hidden" name="codOferta" value="">
                <input type="hidden" name="ingresso" value="Vestibular">

                <div class="form__input">
                    <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
                    <input required type="text" name="NOME" placeholder="Nome">
                </div>

                <div class="form__input">
                    <input required type="text" name="SOBRENOME" placeholder="Sobrenome">
                </div>

                <div class="form__input">
                    <input required type="email" name="E_MAIL" placeholder="E-mail">
                </div>

                <div class="form__input">
                    <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
                </div>

                <div class="form__input">
                    <input required type="hidden" name="DDD_FONE_CELULAR">
                    <input required type="hidden" name="FONE_CELULAR">
                    <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
                </div>

                <div class="form__input">
                    <select required name="modalidade" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="campus" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="curso" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="turno" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <button id="submitUOV_O" style="display: block; width: 100%;" name="inscri-submit" class="admission__button btn btn--pink">Continuar</button>

                <script>
                    function logValue() {
                        const selectElement = document.getElementById('mySelect');
                        console.log(selectElement.value);
                    }
                </script>
            </form>

            <div class="admission__boxes">
                <?php foreach ($onlineBoxes as $boxe) : ?>
                    <?php
                    $titleBoxes = $boxe['titulo'];
                    $textBoxes = $boxe['texto'];
                    ?>
                    <div class="admission__box">
                        <p class="box__title"><?php echo $titleBoxes; ?></p>
                        <p class="box__text"><?php echo $textBoxes; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php
            $onlineDescription = $groupVesibularOnline['texto_sobre_uva'] ?? '';
            $onlineListBtn = $groupVesibularOnline['lista_botoes'] ?? [];
            ?>
            <div class="admission__area">
                <div>
                    <p class="admission__text">
                        <?php echo $onlineDescription; ?>
                        <br /><br />
                    </p>
                </div>

                <a id="btn_inscreva-se_formas-de-ingresso_vestibular_online" href="https://www7.uva.br/inscricao/Home/IndexLab" class="botao-conteudo" target="_blank" rel="noopener noreferrer">
                    Inscreva-se<span class="seta">></span>
                </a>

                <?php if (is_array($onlineListBtn)) : ?>
                    <?php foreach ($onlineListBtn as $btn) : ?>
                        <?php
                        $btnUrl = $btn['url_do_botao'];
                        $btnText = $btn['texto_do_botao'];
                        $blank = "";

                        if ($btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/") {
                            $blank = '_blank';
                        }
                        ?>
                        <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank; ?>" class="admission__button btn btn--pink">
                            <?php echo $btnText; ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php
            $onlineNewsText = $groupVesibularOnline['texto_nova_forma_ingresso'] ?? '';
            $onlineProcessTitle = $groupVesibularOnline['titulo_processo_seletivo'] ?? '';
            $onlineCartaText = $groupVesibularOnline['texto_carta_apresentacao'] ?? '';
            ?>
            <div class="admission__area">
                <div>
                    <p class="admission__text">
                        <?php echo $onlineNewsText; ?>
                        <br /><br />
                    </p>

                    <p class="admission__title"><?php echo $onlineProcessTitle; ?></p>
                    <div class="admission__text template-wisiwig">
                        <?php echo apply_filters('the_content', $onlineCartaText); ?>
                    </div>
                </div>
            </div>

            <?php
            $onlineEssayTitle = $groupVesibularOnline['titulo_tema_redacao'] ?? '';
            $onlineEssayDescription = $groupVesibularOnline['descricao_redacao'] ?? '';
            $onlineVideoText = $groupVesibularOnline['texto_video'] ?? '';
            $onlineVideoUrl = $groupVesibularOnline['url_video'] ?? '';
            $onlineVideoImageUrl = $groupVesibularOnline['imagem_video']['url'] ?? '';
            $onlineVideoImageAlt = $groupVesibularOnline['imagem_video']['alt'] ?? '';
            ?>
            <div class="admission__area admission__area--flex">
                <div>
                    <p class="admission__title"><?php echo $onlineEssayTitle; ?></p>
                    <p class="admission__text"><?php echo $onlineEssayDescription; ?></p>
                </div>

                <div class="admission__video" overlay>
                    <img src="<?php echo $onlineVideoImageUrl; ?>" alt="<?php echo $onlineVideoImageAlt; ?>">
                    <a href="#video-reitora" rel="modal:open" class="admission__play"><?php echo $onlineVideoText; ?></a>
                </div>
            </div>

            <?php
            $onlineCentralText = $groupVesibularOnline['texto_central_admissao'] ?? '';
            $onlineBtnConferirUrl = $groupVesibularOnline['url_do_botao'] ?? '';
            $onlineBtnConferirText = $groupVesibularOnline['texto_do_botao'] ?? '';
            ?>
            <div class="admission__area">
                <p class="admission__text"><?php echo $onlineCentralText; ?></p>
                <?php if (strlen($onlineBtnConferirUrl) > 0) : ?>
                    <a href="<?php echo $onlineBtnConferirUrl; ?>" class="admission__link"><?php echo $onlineBtnConferirText; ?></a>
                <?php else : ?>
                    <br />
                <?php endif; ?>
            </div>
        </div>

        <?php
        $onlineInstructionText = $groupVesibularOnline['texto_instrucoes'] ?? '';
        $onlineNextSummary = $groupVesibularOnline['proximos_passos_resumo'] ?? '';
        ?>
        <div class="admission__content" data-tab-content="admission-online-2">
            <p class="admission__text admission__text--top">
                <?php echo $onlineInstructionText; ?>
                <br /><br />
            </p>
        </div>

        <?php if (!empty($onlineNextSteps)) : ?>
            <div class="admission__content" data-tab-content="admission-online-next">
                <?php echo $onlineNextSummary; ?>

                <?php foreach ($onlineNextSteps as $step) : ?>
                    <div class="admission__requirements template-wisiwig">
                        <?php echo $step["texto"] ?? ""; ?>

                        <?php if (!empty($step["texto_botao"]) && !empty($step["url_botao"])) : ?>
                            <a href="<?php echo esc_url($step["url_botao"]); ?>" target="_blank" class="admission__button btn btn--pink">
                                <?php echo esc_html($step["texto_botao"]); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admission__body" data-tab-content="admission-traditional">
        <?php
        $groupVesibularTradicional = get_field("vestibular_tradicional");
        $traditionalBoxesGroup = $groupVesibularTradicional["graduacao_ofertas"] ?? [];
        $traditionalBoxes = $traditionalBoxesGroup['lista_graduacao_ofertas'] ?? [];
        $traditionalNextSteps = $groupVesibularTradicional['proximos_passos_conteudo'] ?? [];
        ?>
        <div class="admission__subtabs" data-active-tab="admission-traditional-1">
            <input type="radio" name="admission-traditional-tab" id="admission-traditional-1" checked />
            <label class="admission__subtab" for="admission-traditional-1">Inscreva-se</label>

            <input type="radio" name="admission-traditional-tab" id="admission-traditional-3" />
            <label class="admission__subtab" for="admission-traditional-3">Resultado</label>

            <input type="radio" name="admission-traditional-tab" id="admission-traditional-2" />
            <label class="admission__subtab" for="admission-traditional-2">Matrícula</label>

            <?php if (!empty($traditionalNextSteps)) : ?>
                <input type="radio" name="admission-traditional-tab" id="admission-traditional-next" />
                <label class="admission__subtab" for="admission-traditional-next">Próximos Passos</label>
            <?php endif; ?>
        </div>

        <div class="admission__content" data-tab-content="admission-traditional-1">
            <form style="display:none" class="admission__form admission__form--small" name="admission_vestibular_tradicional" method="POST" action="<?php echo $lyceymURL; ?>">
                <p class="form__title">Faça aqui sua inscrição</p>

                <input type="hidden" name="et" value="5">
                <input type="hidden" name="codOferta" value="">
                <input type="hidden" name="ingresso" value="Vestibular">

                <div class="form__input">
                    <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
                    <input required type="text" name="NOME" placeholder="Nome">
                </div>

                <div class="form__input">
                    <input required type="text" name="SOBRENOME" placeholder="Sobrenome">
                </div>

                <div class="form__input">
                    <input required type="email" name="E_MAIL" placeholder="E-mail">
                </div>

                <div class="form__input">
                    <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
                </div>

                <div class="form__input">
                    <input required type="hidden" name="DDD_FONE_CELULAR">
                    <input required type="hidden" name="FONE_CELULAR">
                    <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
                </div>

                <div class="form__input">
                    <select required name="modalidade" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="campus" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="curso" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="turno" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <button id="submitVestTrad" style="display: block; width: 100%;" name="inscri-submit" disabled class="admission__button btn btn--pink">Continuar</button>
            </form>

            <div class="admission__boxes">
                <?php foreach ($traditionalBoxes as $boxe) : ?>
                    <?php
                    $titleBoxes = $boxe['titulo'];
                    $textBoxes = $boxe['texto'];
                    ?>
                    <div class="admission__box">
                        <p class="box__title"><?php echo $titleBoxes; ?></p>
                        <p class="box__text"><?php echo $textBoxes; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php
            $traditionalDescription = $groupVesibularTradicional['texto_sobre_vestibular_tradicional'] ?? '';
            $traditionalBtnConferirUrl = $groupVesibularTradicional['url_do_botao'] ?? '';
            $traditionalBtnConferirText = $groupVesibularTradicional['texto_do_botao'] ?? '';
            $traditionalDescriptionUva = $groupVesibularTradicional['texto_sobre_uva'] ?? '';
            $traditionalListBtn = $groupVesibularTradicional['lista_botoes'] ?? [];
            $traditionalFormsTitle = $groupVesibularTradicional['titulo_formas_vestibular_tradicional'] ?? '';
            $traditionalFormsDescription = $groupVesibularTradicional['descricao_formas_vestibular_tradicional'] ?? '';
            ?>
            <div class="admission__area">
                <p class="admission__text"><?php echo $traditionalDescription; ?></p>

                <?php if (strlen($traditionalBtnConferirUrl) > 0) : ?>
                    <a href="<?php echo $traditionalBtnConferirUrl; ?>" class="admission__link">
                        <?php echo $traditionalBtnConferirText; ?>
                    </a>
                <?php else : ?>
                    <br />
                <?php endif; ?>

                <p class="admission__text"><?php echo $traditionalDescriptionUva; ?></p>

                <?php foreach ($traditionalListBtn as $btn) : ?>
                    <?php
                    $btnUrl = $btn['url_do_botao'];
                    $btnText = $btn['texto_do_botao'];
                    $blank = "";

                    if ($btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/") {
                        $blank = '_blank';
                    }
                    ?>
                    <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank; ?>" class="admission__button btn btn--pink">
                        <?php echo $btnText; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="admission__area">
                <div>
                    <p class="admission__title"><?php echo $traditionalFormsTitle; ?></p>
                    <p class="admission__text"><?php echo $traditionalFormsDescription; ?></p>
                </div>

                <?php
                $traditionalVideoText = $groupVesibularTradicional['texto_video'] ?? '';
                $traditionalVideoUrl = $groupVesibularTradicional['url_video'] ?? '';
                $traditionalVideoImageUrl = $groupVesibularTradicional['imagem_video']['url'] ?? '';
                $traditionalVideoImageAlt = $groupVesibularTradicional['imagem_video']['alt'] ?? '';
                ?>
                <div class="admission__video" overlay>
                    <img src="<?php echo $traditionalVideoImageUrl; ?>" alt="<?php echo $traditionalVideoImageAlt; ?>">
                    <a href="#video-reitora" rel="modal:open" class="admission__play"><?php echo $traditionalVideoText; ?></a>
                </div>
            </div>
        </div>

        <?php
        $traditionalInstructionText = $groupVesibularTradicional['texto_instrucoes'] ?? '';
        $traditionalReqTitle = $groupVesibularTradicional['titulo_requisitos'] ?? '';
        $traditionalReqSubtitle = $groupVesibularTradicional['subtitulo'] ?? '';
        $traditionalReqInfo = $groupVesibularTradicional['texto_informacoes'] ?? '';
        $traditionalReqDocs = $groupVesibularTradicional['texto_documentos'] ?? '';
        ?>
        <div class="admission__content" data-tab-content="admission-traditional-2">
            <p class="admission__text"><?php echo $traditionalInstructionText; ?></p>

            <form class="admission__form" action="/matricula-online/">
                <p class="form__title">Conclua o seu cadastro</p>

                <div class="form__input">
                    <input type="text" placeholder="CPF" name="cpfSearch" />
                </div>

                <div class="form__input">
                    <input type="text" placeholder="Data de Nascimento (dd/mm/aaaa)" name="nascimentoSearch" />
                </div>

                <p class="form__help">Digite somente os números do seu CPF</p>
                <div class="admission__buttons">
                    <button type="submit" class="admission__button btn btn--pink">Continuar</button>
                    <a href="/matricula-online/" class="admission__online btn btn--pink">Matrícula Online</a>
                </div>
            </form>

            <div class="admission__requirements">
                <p class="requirements__title"><?php echo $traditionalReqTitle; ?></p>
                <p class="requirements__subtitle"><?php echo $traditionalReqSubtitle; ?></p>
                <p class="requirements__text"><?php echo $traditionalReqInfo; ?></p><br>
                <p class="requirements__text"><?php echo $traditionalReqDocs; ?></p>
            </div>
        </div>

        <div class="admission__content" data-tab-content="admission-traditional-3">
            <form class="admission__form" onsubmit="return false;">
                <p class="form__title">Confira o resultado do seu processo seletivo</p>

                <div class="form__input">
                    <input type="text" placeholder="CPF" class="result-tradicional" />
                </div>

                <p class="form__help">Digite somente os números do seu CPF</p>

                <button class="admission__button btn btn--pink btn-result-tradicional">Buscar</button>

                <div class="area-result area-result--tradicional"></div>
            </form>
        </div>

        <?php if (!empty($traditionalNextSteps)) : ?>
            <div class="admission__content" data-tab-content="admission-traditional-next">
                <?php echo $groupVesibularTradicional['proximos_passos_resumo']; ?>

                <?php foreach ($traditionalNextSteps as $step) : ?>
                    <div class="admission__requirements">
                        <?php echo $step["texto"]; ?>

                        <?php if (!empty($step["texto_botao"])) : ?>
                            <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admission__body" data-tab-content="admission-scheduled">
        <?php
        $groupVestibularAgendado = get_field("vestibular_agendado");
        $scheduledBoxesGroup = $groupVestibularAgendado["graduacao_ofertas"] ?? [];
        $scheduledBoxes = $scheduledBoxesGroup['lista_graduacao_ofertas'] ?? [];
        $scheduledNextSteps = $groupVestibularAgendado['proximos_passos_conteudo'] ?? [];
        ?>
        <div class="admission__subtabs" data-active-tab="admission-scheduled-1">
            <input type="radio" name="admission-scheduled-tab" id="admission-scheduled-1" checked />
            <label class="admission__subtab" for="admission-scheduled-1">Inscreva-se</label>

            <input type="radio" name="admission-scheduled-tab" id="admission-scheduled-3" />
            <label class="admission__subtab" for="admission-scheduled-3">Resultado</label>

            <input type="radio" name="admission-scheduled-tab" id="admission-scheduled-2" />
            <label class="admission__subtab" for="admission-scheduled-2">Matrícula</label>

            <?php if (!empty($scheduledNextSteps)) : ?>
                <input type="radio" name="admission-scheduled-tab" id="admission-scheduled-next" />
                <label class="admission__subtab" for="admission-scheduled-next">Próximos Passos</label>
            <?php endif; ?>
        </div>

        <div class="admission__content" data-tab-content="admission-scheduled-1">
            <form style="display:none" class="admission__form admission__form--small" name="admission_vestibular_agendado" method="POST" action="<?php echo $lyceymURL; ?>">
                <p class="form__title">Faça aqui sua inscrição</p>

                <input type="hidden" name="et" value="5">
                <input type="hidden" name="codOferta" value="">
                <input type="hidden" name="ingresso" value="Vestibular">

                <div class="form__input">
                    <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
                    <input required type="text" name="NOME" placeholder="Nome">
                </div>

                <div class="form__input">
                    <input required type="text" name="SOBRENOME" placeholder="Sobrenome">
                </div>

                <div class="form__input">
                    <input required type="email" name="E_MAIL" placeholder="E-mail">
                </div>

                <div class="form__input">
                    <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
                </div>

                <div class="form__input">
                    <input required type="hidden" name="DDD_FONE_CELULAR">
                    <input required type="hidden" name="FONE_CELULAR">
                    <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
                </div>

                <div class="form__input">
                    <select required name="modalidade" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="campus" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="curso" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="turno" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <button id="submitVest" style="display: block; width: 100%;" name="inscri-submit" disabled class="admission__button btn btn--pink">Continuar</button>
            </form>

            <div class="admission__boxes">
                <?php foreach ($scheduledBoxes as $boxe) : ?>
                    <?php
                    $titleBoxes = $boxe['titulo'];
                    $textBoxes = $boxe['texto'];
                    ?>
                    <div class="admission__box">
                        <p class="box__title"><?php echo $titleBoxes; ?></p>
                        <p class="box__text"><?php echo $textBoxes; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php
            $scheduledDescription = $groupVestibularAgendado['texto_sobre_vestibular_agendado'] ?? '';
            $scheduledBtnConferirUrl = $groupVestibularAgendado['url_do_botao'] ?? '';
            $scheduledBtnConferirText = $groupVestibularAgendado['texto_do_botao'] ?? '';
            $scheduledDescriptionUva = $groupVestibularAgendado['texto_sobre_uva'] ?? '';
            $scheduledListBtn = $groupVestibularAgendado['lista_botoes'] ?? [];
            $scheduledTitleForms = $groupVestibularAgendado['titulo_processo_seletivo'] ?? '';
            $scheduledDescriptionForms = $groupVestibularAgendado['descricao_processo_seletivo'] ?? '';
            ?>
            <div class="admission__area">
                <p class="admission__text"><?php echo $scheduledDescription; ?></p>

                <?php if (strlen($scheduledBtnConferirUrl) > 0) : ?>
                    <a href="<?php echo $scheduledBtnConferirUrl; ?>" class="admission__link"><?php echo $scheduledBtnConferirText; ?></a>
                <?php else : ?>
                    <br />
                <?php endif; ?>

                <p class="admission__text"><?php echo $scheduledDescriptionUva; ?></p>

                <?php foreach ($scheduledListBtn as $btn) : ?>
                    <?php
                    $btnUrl = $btn['url_do_botao'];
                    $btnText = $btn['texto_do_botao'];
                    $blank = "";

                    if ($btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/") {
                        $blank = '_blank';
                    }
                    ?>
                    <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank; ?>" class="admission__button btn btn--pink"><?php echo $btnText; ?></a>
                <?php endforeach; ?>
            </div>

            <div class="admission__area">
                <div>
                    <p class="admission__title"><?php echo $scheduledTitleForms; ?></p>
                    <p class="admission__text"><?php echo $scheduledDescriptionForms; ?></p>
                </div>

                <?php
                $scheduledVideoText = $groupVestibularAgendado['texto_video'] ?? '';
                $scheduledVideoUrl = $groupVestibularAgendado['url_video'] ?? '';
                $scheduledVideoImageUrl = $groupVestibularAgendado['imagem_video']['url'] ?? '';
                $scheduledVideoImageAlt = $groupVestibularAgendado['imagem_video']['alt'] ?? '';
                ?>
                <div class="admission__video" overlay>
                    <img src="<?php echo $scheduledVideoImageUrl; ?>" alt="<?php echo $scheduledVideoImageAlt; ?>">
                    <a href="#video-reitora" rel="modal:open" class="admission__play"><?php echo $scheduledVideoText; ?></a>
                </div>
            </div>
        </div>

        <?php
        $scheduledInstructionText = $groupVestibularAgendado['texto_instrucoes'] ?? '';
        $scheduledReqTitle = $groupVestibularAgendado['titulo_requisitos'] ?? '';
        $scheduledReqSubtitle = $groupVestibularAgendado['subtitulo'] ?? '';
        $scheduledReqInfo = $groupVestibularAgendado['texto_informacoes'] ?? '';
        $scheduledReqDocs = $groupVestibularAgendado['texto_documentos'] ?? '';
        ?>
        <div class="admission__content" data-tab-content="admission-scheduled-2">
            <p class="admission__text"><?php echo $scheduledInstructionText; ?></p>

            <form class="admission__form" action="/matricula-online/">
                <p class="form__title">Conclua o seu cadastro</p>

                <div class="form__input">
                    <input type="text" placeholder="CPF" name="cpfSearch" />
                </div>

                <div class="form__input">
                    <input type="text" placeholder="Data de Nascimento (dd/mm/aaaa)" name="nascimentoSearch" />
                </div>

                <p class="form__help">Digite somente os números do seu CPF</p>
                <div class="admission__buttons">
                    <button id="submitFinish" type="submit" class="admission__button btn btn--pink">Continuar</button>
                    <a href="/matricula-online/" class="admission__online btn btn--pink">Matrícula Online</a>
                </div>
            </form>

            <div class="admission__requirements">
                <p class="requirements__title"><?php echo $scheduledReqTitle; ?></p>
                <p class="requirements__subtitle"><?php echo $scheduledReqSubtitle; ?></p>
                <p class="requirements__text"><?php echo $scheduledReqInfo; ?></p><br>
                <p class="requirements__text"><?php echo $scheduledReqDocs; ?></p>
            </div>
        </div>

        <div class="admission__content" data-tab-content="admission-scheduled-3">
            <form class="admission__form" onsubmit="return false;">
                <p class="form__title">Confira o resultado do seu processo seletivo</p>

                <div class="form__input">
                    <input type="text" placeholder="CPF" class="result-agendado" />
                </div>

                <p class="form__help">Digite somente os números do seu CPF</p>

                <button class="admission__button btn btn--pink btn-result-agendado">Buscar</button>

                <div class="area-result area-result--agendado"></div>
            </form>
        </div>

        <?php if (!empty($scheduledNextSteps)) : ?>
            <div class="admission__content" data-tab-content="admission-scheduled-next">
                <?php echo $groupVestibularAgendado['proximos_passos_resumo']; ?>

                <?php foreach ($scheduledNextSteps as $step) : ?>
                    <div class="admission__requirements">
                        <?php echo $step["texto"]; ?>

                        <?php if (!empty($step["texto_botao"])) : ?>
                            <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admission__body" data-tab-content="admission-enem">
        <?php
        $groupEnem = get_field("enem");
        $enemBoxesGroup = $groupEnem["graduacao_ofertas"] ?? [];
        $enemBoxes = $enemBoxesGroup['lista_graduacao_ofertas'] ?? [];
        $enemNextSteps = $groupEnem['proximos_passos_conteudo'] ?? [];
        ?>
        <div class="admission__subtabs" data-active-tab="admission-enem-1">
            <input type="radio" name="admission-enem-tab" id="admission-enem-1" checked />
            <label class="admission__subtab" for="admission-enem-1">Inscreva-se</label>

            <input type="radio" name="admission-enem-tab" id="admission-enem-2" />
            <label class="admission__subtab" for="admission-enem-2">Matrícula</label>

            <?php if (!empty($enemNextSteps)) : ?>
                <input type="radio" name="admission-enem-tab" id="admission-enem-next" />
                <label class="admission__subtab" for="admission-enem-next">Próximos Passos</label>
            <?php endif; ?>
        </div>

        <div class="admission__content" data-tab-content="admission-enem-1">
            <form style="display:none" id="admission_enem" class="admission__form admission__form--small" name="admission_enem" method="POST" action="<?php echo $lyceymURL; ?>">
                <p class="form__title">Faça aqui sua inscrição</p>
                <input type="hidden" name="et" value="5">
                <input type="hidden" name="codOferta" value="">
                <input type="hidden" name="ingresso" value="ENEM">

                <div class="form__input">
                    <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
                    <input required type="text" name="NOME" placeholder="Nome">
                </div>

                <div class="form__input">
                    <input required type="text" name="SOBRENOME" placeholder="Sobrenome">
                </div>

                <div class="form__input">
                    <input required type="email" name="E_MAIL" placeholder="E-mail">
                </div>

                <div class="form__input">
                    <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
                </div>

                <div class="form__input">
                    <input required type="hidden" name="DDD_FONE_CELULAR">
                    <input required type="hidden" name="FONE_CELULAR">
                    <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
                </div>

                <div class="form__input">
                    <select required name="modalidade" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="campus" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="curso" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="turno" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <button id="submitEn" style="display: block; width: 100%;" name="inscri-submit" disabled class="admission__button btn btn--pink">Continuar</button>
            </form>

            <div class="admission__boxes">
                <?php foreach ($enemBoxes as $boxe) : ?>
                    <?php
                    $titleBoxes = $boxe['titulo'];
                    $textBoxes = $boxe['texto'];
                    ?>
                    <div class="admission__box">
                        <p class="box__title"><?php echo $titleBoxes; ?></p>
                        <p class="box__text"><?php echo $textBoxes; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php
            $enemDescription = $groupEnem['texto_sobre_enem'] ?? '';
            $enemBtnConferirUrl = $groupEnem['url_do_botao'] ?? '';
            $enemBtnConferirText = $groupEnem['texto_do_botao'] ?? '';
            $enemDescriptionUva = $groupEnem['texto_sobre_uva'] ?? '';
            $enemListBtn = $groupEnem['lista_botoes'] ?? [];
            $enemTitle = $groupEnem['titulo_nota_enem'] ?? '';
            $enemDescriptionNote = $groupEnem['descricao_enem'] ?? '';
            $enemRecado = $groupEnem['texto_recado'] ?? '';
            $enemDiscountBtnUrl = $groupEnem['url_desconto'] ?? '';
            $enemDiscountBtnText = $groupEnem['texto_desconto'] ?? '';
            ?>
            <div class="admission__area">
                <p class="admission__text"><?php echo $enemDescription; ?></p>

                <?php if (strlen($enemBtnConferirUrl) > 0) : ?>
                    <a href="<?php echo $enemBtnConferirUrl; ?>" class="admission__link"><?php echo $enemBtnConferirText; ?></a>
                <?php else : ?>
                    <br />
                <?php endif; ?>

                <a id="btn_inscreva-se_formas-de-ingresso_enem" href="https://www7.uva.br/inscricao/Home/IndexLab" class="botao-conteudo" target="_blank" rel="noopener noreferrer">
                    Inscreva-se<span class="seta">➔</span>
                </a>

                <p class="admission__text"><?php echo $enemDescriptionUva; ?></p>

                <?php foreach ($enemListBtn as $btn) : ?>
                    <?php
                    $btnUrl = $btn['url_do_botao'];
                    $btnText = $btn['texto_do_botao'];
                    $blank = "";

                    if ($btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/") {
                        $blank = '_blank';
                    }
                    ?>
                    <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank; ?>" class="admission__button btn btn--pink"><?php echo $btnText; ?></a>
                <?php endforeach; ?>
            </div>

            <?php
            $enemVideoText = $groupEnem['texto_video'] ?? '';
            $enemVideoUrl = $groupEnem['url_video'] ?? '';
            $enemVideoImageUrl = $groupEnem['imagem_video']['url'] ?? '';
            $enemVideoImageAlt = $groupEnem['imagem_video']['alt'] ?? '';
            ?>
            <div class="admission__area admission__area--flex template-wisiwig">
                <div>
                    <p class="admission__title"><?php echo $enemTitle; ?></p>

                    <?php echo $enemDescriptionNote; ?>

                    <a href="<?php echo $enemDiscountBtnUrl; ?>" class="admission__button btn btn--pink">
                        <?php echo $enemDiscountBtnText; ?>
                    </a>
                    <br />

                    <p class="admission__text"><?php echo $enemRecado; ?></p>
                </div>

                <div class="admission__video" overlay>
                    <img src="<?php echo $enemVideoImageUrl; ?>" alt="<?php echo $enemVideoImageAlt; ?>">
                    <a href="#video-reitora" rel="modal:open" class="admission__play"><?php echo $enemVideoText; ?></a>
                </div>
            </div>
        </div>

        <?php
        $enemInstructionText = $groupEnem['texto_instrucoes'] ?? '';
        $enemReqTitle = $groupEnem['titulo_requisitos'] ?? '';
        $enemReqSubtitle = $groupEnem['subtitulo'] ?? '';
        $enemReqDocs = $groupEnem['texto_documentos'] ?? '';
        ?>
        <div class="admission__content" data-tab-content="admission-enem-2">
            <p class="admission__text admission__text--top"><?php echo $enemInstructionText; ?></p>

            <a href="https://sis.lyceum.com.br/processo-seletivo/r/historico" target="_blank" class="admission__button btn btn--pink">
                Conclua sua Matrícula
            </a>

            <div class="admission__requirements">
                <p class="requirements__title"><?php echo $enemReqTitle; ?></p>
                <p class="requirements__subtitle"><?php echo $enemReqSubtitle; ?></p>
                <p class="requirements__text"><?php echo $enemReqDocs; ?></p>
            </div>
        </div>

        <?php if (!empty($enemNextSteps)) : ?>
            <div class="admission__content" data-tab-content="admission-enem-next">
                <?php echo $groupEnem['proximos_passos_resumo']; ?>

                <?php foreach ($enemNextSteps as $step) : ?>
                    <div class="admission__requirements">
                        <?php echo $step["texto"]; ?>

                        <?php if (!empty($step["texto_botao"])) : ?>
                            <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admission__body" data-tab-content="admission-transfer">
        <?php
        $groupTrasnfer = get_field("transferencia");
        $transferBoxesGroup = $groupTrasnfer["graduacao_ofertas"] ?? [];
        $transferBoxes = $transferBoxesGroup['lista_graduacao_ofertas'] ?? [];
        $transferNextSteps = $groupTrasnfer['proximos_passos_conteudo'] ?? [];
        ?>
        <div class="admission__subtabs" data-active-tab="admission-transfer-1">
            <input type="radio" name="admission-transfer-tab" id="admission-transfer-1" checked />
            <label class="admission__subtab" for="admission-transfer-1">Inscreva-se</label>

            <input type="radio" name="admission-transfer-tab" id="admission-transfer-2" />
            <label class="admission__subtab" for="admission-transfer-2">Matrícula</label>

            <?php if (!empty($transferNextSteps)) : ?>
                <input type="radio" name="admission-transfer-tab" id="admission-transfer-next" />
                <label class="admission__subtab" for="admission-transfer-next">Próximos Passos</label>
            <?php endif; ?>
        </div>

        <div class="admission__content" data-tab-content="admission-transfer-1">
            <form style="display:none" id="admission_transferencia" class="admission__form admission__form--small" name="admission_transferencia" method="POST" action="<?php echo $lyceymURL; ?>">
                <p class="form__title">Faça aqui sua inscrição</p>
                <input type="hidden" name="et" value="5">
                <input type="hidden" name="codOferta" value="">
                <input type="hidden" name="ingresso" value="Transferencia">

                <div class="form__input">
                    <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
                    <input required type="text" name="NOME" placeholder="Nome">
                </div>

                <div class="form__input">
                    <input required type="text" name="SOBRENOME" placeholder="Sobrenome">
                </div>

                <div class="form__input">
                    <input required type="email" name="E_MAIL" placeholder="E-mail">
                </div>

                <div class="form__input">
                    <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
                </div>

                <div class="form__input">
                    <input required type="hidden" name="DDD_FONE_CELULAR">
                    <input required type="hidden" name="FONE_CELULAR">
                    <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
                </div>

                <div class="form__input">
                    <select required name="modalidade" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="campus" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="curso" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="turno" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <button id="submitTE" style="display: block; width: 100%;" name="inscri-submit" disabled class="admission__button btn btn--pink">Continuar</button>
            </form>

            <div class="admission__boxes">
                <?php foreach ($transferBoxes as $boxe) : ?>
                    <?php
                    $titleBoxes = $boxe['titulo'];
                    $textBoxes = $boxe['texto'];
                    ?>
                    <div class="admission__box">
                        <p class="box__title"><?php echo $titleBoxes; ?></p>
                        <p class="box__text"><?php echo $textBoxes; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php
            $transferDescription = $groupTrasnfer['texto_sobre_transferencia'] ?? '';
            $transferBtnConferirUrl = $groupTrasnfer['url_do_botao'] ?? '';
            $transferBtnConferirText = $groupTrasnfer['texto_do_botao'] ?? '';
            $transferDescriptionUva = $groupTrasnfer['texto_sobre_uva'] ?? '';
            $transferListBtn = $groupTrasnfer['lista_botoes'] ?? [];
            $transferText = $groupTrasnfer['descricao_transferencia'] ?? '';
            ?>
            <div class="admission__area">
                <p class="admission__text"><?php echo $transferDescription; ?></p>

                <?php if (strlen($transferBtnConferirUrl) > 0) : ?>
                    <a href="<?php echo $transferBtnConferirUrl; ?>" class="admission__link"><?php echo $transferBtnConferirText; ?></a>
                <?php else : ?>
                    <br />
                <?php endif; ?>

                <p class="admission__text"><?php echo $transferDescriptionUva; ?></p>

                <?php foreach ($transferListBtn as $btn) : ?>
                    <?php
                    $btnUrl = $btn['url_do_botao'];
                    $btnText = $btn['texto_do_botao'];
                    $blank = "";

                    if ($btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/") {
                        $blank = '_blank';
                    }
                    ?>
                    <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank; ?>" class="admission__button btn btn--pink"><?php echo $btnText; ?></a>
                <?php endforeach; ?>

                <a id="btn_inscreva-se_formas-de-ingresso_te" href="https://www7.uva.br/inscricao/Home/IndexLab" class="botao-conteudo" target="_blank" rel="noopener noreferrer">
                    Inscreva-se<span class="seta">➔</span>
                </a>
            </div>

            <?php
            $transferVideoText = $groupTrasnfer['texto_video'] ?? '';
            $transferVideoUrl = $groupTrasnfer['url_video'] ?? '';
            $transferVideoImageUrl = $groupTrasnfer['imagem_video']['url'] ?? '';
            $transferVideoImageAlt = $groupTrasnfer['imagem_video']['alt'] ?? '';
            ?>
            <div class="admission__area admission__area--flex">
                <div>
                    <p class="admission__text"><?php echo $transferText; ?></p>
                </div>

                <div class="admission__video" overlay>
                    <img src="<?php echo $transferVideoImageUrl; ?>" alt="<?php echo $transferVideoImageAlt; ?>">
                    <a href="#video-reitora" rel="modal:open" class="admission__play"><?php echo $transferVideoText; ?></a>
                </div>
            </div>
        </div>

        <?php
        $transferInstructionText = $groupTrasnfer['texto_instrucoes'] ?? '';
        $transferBtnPortalUrl = $groupTrasnfer['url_do_botao_portal'] ?? '';
        $transferBtnPortalText = $groupTrasnfer['texto_do_botao_portal'] ?? '';
        $transferReqTitle = $groupTrasnfer['titulo_requisitos'] ?? '';
        $transferReqSubtitle = $groupTrasnfer['subtitulo'] ?? '';
        $transferReqDocs = $groupTrasnfer['texto_documentos'] ?? '';
        $transferReqSubtitleDispense = $groupTrasnfer['subtitulo_dispensa'] ?? '';
        $transferReqDocsDispense = $groupTrasnfer['texto_documentos_dispensa'] ?? '';
        ?>
        <div class="admission__content" data-tab-content="admission-transfer-2">
            <p class="admission__text admission__text--top"><?php echo $transferInstructionText; ?></p>

            <a href="<?php echo $transferBtnPortalUrl; ?>" target="_blank" class="admission__button btn btn--pink">
                <?php echo $transferBtnPortalText; ?>
            </a>

            <div class="admission__requirements">
                <p class="requirements__title"><?php echo $transferReqTitle; ?></p>

                <p class="requirements__subtitle"><?php echo $transferReqSubtitle; ?></p>
                <p class="requirements__text"><?php echo $transferReqDocs; ?></p>

                <br /><br />

                <p class="requirements__subtitle"><?php echo $transferReqSubtitleDispense; ?></p>
                <p class="requirements__text"><?php echo $transferReqDocsDispense; ?></p>
            </div>
        </div>

        <?php if (!empty($transferNextSteps)) : ?>
            <div class="admission__content" data-tab-content="admission-transfer-next">
                <?php echo $groupTrasnfer['proximos_passos_resumo']; ?>

                <?php foreach ($transferNextSteps as $step) : ?>
                    <div class="admission__requirements">
                        <?php echo $step["texto"]; ?>

                        <?php if (!empty($step["texto_botao"])) : ?>
                            <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admission__body" data-tab-content="admission-graduate">
        <?php
        $groupDiplomado = get_field("portador_de_diploma");
        $graduateBoxesGroup = $groupDiplomado["graduacao_ofertas"] ?? [];
        $graduateBoxes = $graduateBoxesGroup['lista_graduacao_ofertas'] ?? [];
        $graduateNextSteps = $groupDiplomado['proximos_passos_conteudo'] ?? [];
        ?>
        <div class="admission__subtabs" data-active-tab="admission-graduate-1">
            <input type="radio" name="admission-graduate-tab" id="admission-graduate-1" checked />
            <label class="admission__subtab" for="admission-graduate-1">Inscreva-se</label>

            <input type="radio" name="admission-graduate-tab" id="admission-graduate-2" />
            <label class="admission__subtab" for="admission-graduate-2">Matrícula</label>

            <?php if (!empty($graduateNextSteps)) : ?>
                <input type="radio" name="admission-graduate-tab" id="admission-graduate-next" />
                <label class="admission__subtab" for="admission-graduate-next">Próximos Passos</label>
            <?php endif; ?>
        </div>

        <div class="admission__content" data-tab-content="admission-graduate-1">
            <form style="display:none;" id="admission_diplomado" class="admission__form admission__form--small" name="admission_diplomado" method="POST" action="<?php echo $lyceymURL; ?>">
                <p class="form__title">Faça aqui sua inscrição</p>
                <input type="hidden" name="et" value="5">
                <input type="hidden" name="codOferta" value="">

                <div class="form__input">
                    <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
                    <input required type="text" name="NOME" placeholder="Nome">
                </div>

                <div class="form__input">
                    <input required type="text" name="SOBRENOME" placeholder="Sobrenome">
                </div>

                <div class="form__input">
                    <input required type="email" name="E_MAIL" placeholder="E-mail">
                </div>

                <div class="form__input">
                    <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
                </div>

                <div class="form__input">
                    <input required type="hidden" name="DDD_FONE_CELULAR">
                    <input required type="hidden" name="FONE_CELULAR">
                    <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
                </div>

                <div class="form__input">
                    <select required id="inscri-entrance" name="ingresso">
                        <option></option>
                        <option value="Portador Diploma">Portador de Diploma</option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="modalidade" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="campus" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="curso" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="turno" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <button id="submitPD" style="display: block; width: 100%;" name="inscri-submit" disabled class="admission__button btn btn--pink">Continuar</button>
            </form>

            <div class="admission__boxes">
                <?php foreach ($graduateBoxes as $boxe) : ?>
                    <?php
                    $titleBoxes = $boxe['titulo'];
                    $textBoxes = $boxe['texto'];
                    ?>
                    <div class="admission__box">
                        <p class="box__title"><?php echo $titleBoxes; ?></p>
                        <p class="box__text"><?php echo $textBoxes; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php
            $graduateDescription = $groupDiplomado['texto_sobre_diplomado'] ?? '';
            $graduateBtnConferirUrl = $groupDiplomado['url_do_botao'] ?? '';
            $graduateBtnConferirText = $groupDiplomado['texto_do_botao'] ?? '';
            $graduateDescriptionUva = $groupDiplomado['texto_sobre_uva'] ?? '';
            $graduateListBtn = $groupDiplomado['lista_botoes'] ?? [];
            $graduateText = $groupDiplomado['descricao_diplomado'] ?? '';
            ?>
            <div class="admission__area">
                <p class="admission__text"><?php echo $graduateDescription; ?></p>

                <?php if (strlen($graduateBtnConferirUrl) > 0) : ?>
                    <a href="<?php echo $graduateBtnConferirUrl; ?>" class="admission__link"><?php echo $graduateBtnConferirText; ?></a>
                <?php else : ?>
                    <br />
                <?php endif; ?>

                <p class="admission__text"><?php echo $graduateDescriptionUva; ?></p>

                <a id="btn_inscreva-se_formas-de-ingresso_pd" href="https://www7.uva.br/inscricao/Home/IndexLab" class="botao-conteudo" target="_blank" rel="noopener noreferrer">
                    Inscreva-se<span class="seta">➔</span>
                </a>

                <?php foreach ($graduateListBtn as $btn) : ?>
                    <?php
                    $btnUrl = $btn['url_do_botao'];
                    $btnText = $btn['texto_do_botao'];
                    $blank = "";

                    if ($btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/") {
                        $blank = '_blank';
                    }
                    ?>
                    <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank; ?>" class="admission__button btn btn--pink"><?php echo $btnText; ?></a>
                <?php endforeach; ?>
            </div>

            <?php
            $graduateVideoText = $groupDiplomado['texto_video'] ?? '';
            $graduateVideoUrl = $groupDiplomado['url_video'] ?? '';
            $graduateVideoImageUrl = $groupDiplomado['imagem_video']['url'] ?? '';
            $graduateVideoImageAlt = $groupDiplomado['imagem_video']['alt'] ?? '';
            ?>
            <div class="admission__area">
                <div>
                    <p class="admission__text"><?php echo $graduateText; ?></p>
                </div>

                <div class="admission__video" overlay>
                    <img src="<?php echo $graduateVideoImageUrl; ?>" alt="<?php echo $graduateVideoImageAlt; ?>">
                    <a href="#video-reitora" rel="modal:open" class="admission__play"><?php echo $graduateVideoText; ?></a>
                </div>
            </div>
        </div>

        <?php
        $graduateInstructionText = $groupDiplomado['texto_instrucoes'] ?? '';
        $graduateBtnPortalUrl = $groupDiplomado['url_do_botao_portal'] ?? '';
        $graduateBtnPortalText = $groupDiplomado['texto_do_botao_portal'] ?? '';
        $graduateReqTitle = $groupDiplomado['titulo_requisitos'] ?? '';
        $graduateReqSubtitle = $groupDiplomado['subtitulo'] ?? '';
        $graduateReqDocs = $groupDiplomado['texto_documentos'] ?? '';
        $graduateReqSubtitleDispense = $groupDiplomado['subtitulo_dispensa'] ?? '';
        $graduateReqDocsDispense = $groupDiplomado['texto_documentos_dispensa'] ?? '';
        ?>
        <div class="admission__content" data-tab-content="admission-graduate-2">
            <p class="admission__text admission__text--top"><?php echo $graduateInstructionText; ?></p>

            <a href="<?php echo $graduateBtnPortalUrl; ?>" target="_blank" class="admission__button btn btn--pink">
                <?php echo $graduateBtnPortalText; ?>
            </a>

            <div class="admission__requirements">
                <p class="requirements__title"><?php echo $graduateReqTitle; ?></p>
                <p class="requirements__subtitle"><?php echo $graduateReqSubtitle; ?></p>
                <p class="requirements__text"><?php echo $graduateReqDocs; ?></p>

                <br /><br />

                <p class="requirements__subtitle"><?php echo $graduateReqSubtitleDispense; ?></p>
                <p class="requirements__text"><?php echo $graduateReqDocsDispense; ?></p>
            </div>
        </div>

        <?php if (!empty($graduateNextSteps)) : ?>
            <div class="admission__content" data-tab-content="admission-graduate-next">
                <?php echo $groupDiplomado['proximos_passos_resumo']; ?>

                <?php foreach ($graduateNextSteps as $step) : ?>
                    <div class="admission__requirements">
                        <?php echo $step["texto"]; ?>

                        <?php if (!empty($step["texto_botao"])) : ?>
                            <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admission__body" data-tab-content="admission-reopening">
        <?php
        $groupReopening = get_field("reingresso");
        $reopeningBoxes = $groupReopening['graduacao_ofertas']['lista_graduacao_ofertas'] ?? [];
        $reopeningNextSteps = $groupReopening['proximos_passos_conteudo'] ?? [];
        $reopeningBtnUrlProtocolo = $groupReopening["url_do_botao_protocolo"] ?? '';
        $reopeningBtnTextProtocolo = $groupReopening["texto_do_botao_protocolo"] ?? '';
        $reopeningTitleInformacoes = $groupReopening['titulo_informacoes_centrais'] ?? '';
        $reopeningMatricula = $groupReopening['texto_instrucoes_reingresso'] ?? '';
        $reopeningTextoInscreva = $groupReopening['texto_sobre_diplomado_reingresso'] ?? '';
        $reopeningResumoPassos = $groupReopening['proximos_passos_resumo_reingresso'] ?? '';
        $reopeningTextoSobreUva = $groupReopening['texto_sobre_uva'] ?? '';
        $reopeningListBtn = $groupReopening['lista_botoes'] ?? [];
        $reopeningTextoVideo = $groupReopening['texto_video_reingresso'] ?? '';
        $reopeningUrlVideo = $groupReopening['url_video_reingresso'] ?? '';
        $reopeningImagemVideo = $groupReopening['imagem_video_reingresso'] ?? [];
        $reopeningImagemVideoUrl = is_array($reopeningImagemVideo)
            ? ($reopeningImagemVideo['url'] ?? '')
            : '';
        $reopeningImagemVideoAlt = is_array($reopeningImagemVideo)
            ? ($reopeningImagemVideo['alt'] ?? '')
            : '';
        ?>

        <div class="admission__subtabs" data-active-tab="admission-reopening-1">
            <input type="radio" name="admission-reopening-tab" id="admission-reopening-1" checked />
            <label class="admission__subtab" for="admission-reopening-1">Inscreva-se</label>

            <input type="radio" name="admission-reopening-tab" id="admission-reopening-2" />
            <label class="admission__subtab" for="admission-reopening-2">Matrícula</label>

            <a class="admission__subtab" onclick="window.location.href = 'https://www.uva.br/simulador-de-desconto/?admission=reingresso'">Próximos passos</a>

            <?php if (!empty($reopeningNextSteps)) : ?>
                <input type="radio" name="admission-reopening-tab" id="admission-reopening-next" />
                <label class="admission__subtab" for="admission-reopening-next">Próximos Passos</label>
            <?php endif; ?>
        </div>

        <div class="admission__content" data-tab-content="admission-reopening-1">
            <form id="admission_reopening" class="admission__form admission__form--small" name="admission_reopening" method="POST" action="<?php echo $lyceymURL; ?>">
                <p class="form__title">Faça aqui sua inscrição</p>
                <input type="hidden" name="et" value="5">
                <input type="hidden" name="codOferta" value="">

                <div class="form__input">
                    <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
                    <input required type="text" name="NOME" placeholder="Nome">
                </div>

                <div class="form__input">
                    <input required type="text" name="SOBRENOME" placeholder="Sobrenome">
                </div>

                <div class="form__input">
                    <input required type="email" name="E_MAIL" placeholder="E-mail">
                </div>

                <div class="form__input">
                    <input required type="text" name="CPF" placeholder="CPF" />
                </div>

                <div class="form__input">
                    <input required type="hidden" name="DDD_FONE_CELULAR">
                    <input required type="hidden" name="FONE_CELULAR">
                    <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
                </div>

                <div class="form__input">
                    <select required id="inscri-entrance" name="ingresso">
                        <option></option>
                        <option value="Reingresso">Reingresso</option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="modalidade" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="campus" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="curso" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <div class="form__input">
                    <select required name="turno" disabled="disabled">
                        <option></option>
                    </select>
                </div>

                <button id="submitRI" name="inscri-submit" type="button" style="display: block; width: 100%;" class="admission__button btn btn--pink">Continuar</button>
            </form>
            <script>
                //27-04
                document.addEventListener('DOMContentLoaded', function() {
                    const btn = document.getElementById('submitRI');

                    // 2. Seu evento de clique original
                    if (btn) {
                        btn.addEventListener('click', function(event) {
                            event.preventDefault();
                            event.stopPropagation();

                            if (typeof disparo_ri2 === "function") {
                                disparo_ri2();
                            }
                        });
                    }
                });
            </script>

            <p class="admission__text" style="margin-left: 23px;">
                <?php echo $reopeningTextoInscreva; ?>
                <br /><br />
            </p>

            <div class="admission__area"></div>

            <div class="admission__boxes">
                <?php foreach ($reopeningBoxes as $boxe) : ?>
                    <?php
                    $titleBoxes = $boxe['titulo'] ?? '';
                    $textBoxes = $boxe['texto'] ?? '';
                    ?>
                    <div class="admission__box">
                        <p class="box__title"><?php echo $titleBoxes; ?></p>
                        <p class="box__text"><?php echo $textBoxes; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="admission__area" style="margin-top: -260px; margin-left: 589px;">
                <p class="admission__text"><?php echo $reopeningTextoSobreUva; ?></p>

                <?php foreach ($reopeningListBtn as $btn) : ?>
                    <?php
                    $btnUrl = $btn['url_do_botao'] ?? '';
                    $btnText = $btn['texto_do_botao'] ?? '';
                    $blank = "";

                    if ($btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/") {
                        $blank = '_blank';
                    }
                    ?>
                    <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank; ?>" class="admission__button btn btn--pink"><?php echo $btnText; ?></a>
                <?php endforeach; ?>
            </div>

            <div class="admission__area">
                <div>
                    <p class="admission__text">
                        Esse processo é destinado para alunos cancelados com status de matrícula diferente de ativo.
                        Se você decidir ingressar em um outro curso, você não deverá optar pela forma de ingresso “Reingresso” e sim escolher alguma outra opção: vestibular, ENEM, transferência (caso venha de outra universidade) ou portador de diploma (se já tiver concluído outra graduação).
                        O concurso de reingresso é destinado aos candidatos que desejam reingressar no mesmo curso de onde saíram.<br>
                        Não se preocupe: caso opte por outro curso você poderá solicitar dispensa de disciplinas via abertura de um serviço (protocolo). Já no reingresso para o mesmo curso, a dispensa será analisada pela equipe acadêmica sem a necessidade de você abrir esse serviço.
                        <br><br><br>
                        Importante: Caso você possua débitos anteriores, para solicitar sua reabertura, primeiro será necessário regularizar a situação financeira ligando para nossa central de cobrança (21) 3737-2010 ou através da Plataforma de Pagamento no link que consta dentro no Portal do Aluno. Se preferir, pode comparecer presencialmente em uma de nossas centrais de atendimento, onde teremos consultores prontos para dar todo suporte que precisar.
                        <a href="https://www.uva.br/atendimento/">Confira os horários de atendimento dos campi</a>
                    </p>
                </div>

                <?php if (!empty($reopeningUrlVideo) && !empty($reopeningImagemVideoUrl)) : ?>
                <div class="admission__video" overlay>
                    <img
                        src="<?php echo esc_url($reopeningImagemVideoUrl); ?>"
                        alt="<?php echo esc_attr(
                            $reopeningImagemVideoAlt ?: 'Vídeo sobre reingresso'
                        ); ?>"
                    >

                    <a
                        href="#video-reitora"
                        rel="modal:open"
                        class="admission__play"
                        aria-label="Assistir ao vídeo sobre reingresso"
                    >
                        <?php echo esc_html($reopeningTextoVideo); ?>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="admission__content" data-tab-content="admission-reopening-2">


            <?php if (strlen($reopeningBtnUrlProtocolo) > 0) : ?>
                <a href="<?php echo $reopeningBtnUrlProtocolo; ?>" target="_blank" class="admission__button btn btn--pink">
                    <?php echo $reopeningBtnTextProtocolo; ?>
                </a>
            <?php endif; ?>

            <div class="admission__requirements">
                <p class="requirements__title"><?php echo $reopeningMatricula; ?></p>
                <p class="requirements__subtitle"><br /><br /></p>
            </div>
        </div>

        <?php if (!empty($reopeningNextSteps)) : ?>
            <div class="admission__content" data-tab-content="admission-reopening-next">
                <?php echo $reopeningResumoPassos; ?>

                <?php foreach ($reopeningNextSteps as $step) : ?>
                    <div class="admission__requirements">
                        <?php echo $step["texto"]; ?>

                        <?php if (!empty($step["texto_botao"])) : ?>
                            <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
$modalVideoUrl = $reopeningUrlVideo
    ?: $graduateVideoUrl
    ?: $transferVideoUrl
    ?: $enemVideoUrl
    ?: $scheduledVideoUrl
    ?: $traditionalVideoUrl
    ?: $onlineVideoUrl;
?>

<div class="modal-video" id="video-reitora">
    <div class="modal-video__header">
        &nbsp;
        <a href="#video-reitora" rel="modal:close" class="modal-video__header__close">
            <span aria-hidden="true">&times;</span>
        </a>
    </div>
    <div class="modal-video__body">
        <iframe class="modal-video__body__video" src="<?php echo $modalVideoUrl; ?>"
            title="YouTube video player" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen></iframe>
    </div>
</div>

<div class="admission__body" data-tab-content="admission-pos" data-tab="admission-pos">
    <?php
    $groupPos = get_field("pos-graduacao");
    $posPassos = $groupPos['proximos_passos'] ?? '';
    $posMatricula = $groupPos['matricula_pos'] ?? '';
    $posInscricao = $groupPos['inscricao_pos'] ?? '';
    $posNextSteps = $groupPos['proximos_passos_conteudo'] ?? [];
    $posListBtn = $groupPos['lista_botoes'] ?? [];
    $posBtnPortalUrl = $groupPos['url_do_botao_portal'] ?? '';
    $posBtnPortalText = $groupPos['texto_do_botao_portal'] ?? '';
    ?>

    <div class="admission__subtabs" data-active-tab="admission-pos-1">
        <input type="radio" name="admission-pos-tab" id="admission-pos-1" checked />
        <label class="admission__subtab" for="admission-pos-1">Inscreva-se</label>

        <input type="radio" name="admission-pos-tab" id="admission-pos-2" />
        <label class="admission__subtab" for="admission-pos-2">Matrícula</label>

        <?php if (!empty($posNextSteps)) : ?>
            <input type="radio" name="admission-pos-tab" id="admission-pos-next" />
            <label class="admission__subtab" for="admission-pos-next">Próximos Passos</label>
        <?php endif; ?>
    </div>

    <div class="admission__content" data-tab-content="admission-pos-1">
        <?php echo $posInscricao; ?>

        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <div class="admission__area">
            <a href="https://www6.uva.br/inscricao-pos?_gl=1*1q8ke3o*_gcl_au*MTYwNTYwMTk2My4xNzMxMDAyMzU4" target="_blank" class="custom-button">
                Inscreva-se
            </a>
        </div>

        <div class="admission__boxes"></div>

        <div class="admission__area" style="margin-top: -260px; margin-left: 589px;">
            <?php foreach ($posListBtn as $btn) : ?>
                <?php
                $btnUrl = $btn['url_do_botao'] ?? '';
                $btnText = $btn['texto_do_botao'] ?? '';
                $blank = "";

                if ($btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/") {
                    $blank = '_blank';
                }
                ?>
                <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank; ?>" class="admission__button btn btn--pink"><?php echo $btnText; ?></a>
            <?php endforeach; ?>
        </div>

        <div class="admission__area">
            <div></div>
        </div>
    </div>

    <div class="admission__content" data-tab-content="admission-pos-2">
        <p class="admission__text admission__text--top"><?php echo $posMatricula; ?></p>

        <?php if (strlen($posBtnPortalUrl) > 0) : ?>
            <a href="<?php echo $posBtnPortalUrl; ?>" target="_blank" class="admission__button btn btn--pink">
                <?php echo $posBtnPortalText; ?>
            </a>
        <?php endif; ?>

        <div class="admission__requirements">
            <p class="requirements__subtitle">
                <?php echo $posMatricula; ?>
                <br /><br />
            </p>
        </div>
    </div>

    <?php if (!empty($posNextSteps)) : ?>
        <div class="admission__content" data-tab-content="admission-pos-next">
            <div class="admission__requirements">
                <?php echo $posPassos; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<div class="lycMaintOverlay" id="lycMaintModal" style="display: none;">
    <div class="lycMaintCard" role="dialog" aria-modal="true" aria-labelledby="lycMaintTitle">
        <h3 class="lycMaintTitle" id="lycMaintTitle">Pré-Inscrição realizada com Sucesso! ✅</h3>
        <p class="lycMaintMsg" id="lycMaintMsg">Em até 48 horas nossa equipe entrará em contato.</p>
        <div class="lycMaintActions">
            <button onclick="$('#lycMaintModal').hide();" type="button" class="lycMaintBtn lycMaintBtnPrimary" id="lycMaintOk">Ok</button>
        </div>
    </div>
</div>
<style>
    /* ===== Lyceum Maintenance Modal ===== */

    .lycMaintOverlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 999999;
    }

    .lycMaintCard {
        width: min(520px, calc(100% - 32px));
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
        padding: 20px 18px;
        font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        margin: auto;
        margin-top: 20%;
    }

    .lycMaintTitle {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 8px;
        color: #0b1f33;
    }

    .lycMaintMsg {
        white-space: pre-line;
        font-size: 14px;
        line-height: 1.45;
        color: #314659;
        margin: 0 0 16px;
    }

    .lycMaintActions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .lycMaintBtn {
        border: 0;
        border-radius: 12px;
        padding: 10px 14px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
    }

    .lycMaintBtnPrimary {
        background: #0b5cff;
        color: #fff;
    }

    .lycMaintBtnPrimary:hover {
        filter: brightness(0.95);
    }
</style>
<script>
    window.LYCEUM_MAINTENANCE_CONFIG = {
        enabled: false,
        // quais forms entram no modo "sem redirect"
        targetForms: ["admission__previous", "admission__reopenning"],
        // texto editável
        modal: {
            title: "Pré-Inscrição realizada com Sucesso! ✅",
            message: "Em até 48 horas nossa equipe entrará em contato.",
            buttonText: "Ok"
        },
        // opcional: mudar origem/landing por form
        formMeta: {
            admission__previous: {
                landing: "UVA | Site | Formas de Ingresso | Vest Anterior",
                forma: "Vestibular_Anterior",
                tipo: "grad"
            },
            admission__reopenning: {
                landing: "UVA | Site | Formas de Ingresso | Reingresso",
                forma: "Reingresso",
                tipo: "grad"
            }
        }
    };


    function validarCamposRI() {
      var nomePai = $('#admission_reopening > div:nth-child(4) > input[type=text]:nth-child(2)').val().trim();
      var sobrenomeVal = $('#admission_reopening > div:nth-child(5) > input[type=text]').val().trim();
      var cpf = $('#admission_reopening > div:nth-child(7) > input[type=text]').val().trim();
      var email = $('#admission_reopening > div:nth-child(6) > input[type=email]').val().trim();
      var cel = $('#admission_reopening > div:nth-child(8) > input.info-phone-full').val().trim();

      // Validações básicas
      var nomeValido = nomePai.length > 0;
      var sobrenomeValido = sobrenomeVal.length > 0;
      var cpfValido = cpf.length > 0;
      var emailValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      var celValido = cel.length > 0;

      var tudoValido =
          nomeValido &&
          sobrenomeValido &&
          cpfValido &&
          emailValido &&
          celValido;

      $('#submitRI').prop('disabled', !tudoValido);
    }

    // Valida inicialmente
    validarCamposRI();

    // Revalida enquanto o usuário preenche
    $('#admission_reopening input').on('input change', function () {
        validarCamposRI();
    });



    function disparo_ri2() {

    // REUNE DADOS DA URL E FORMULÁRIO
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('#admission_reopening > div:nth-child(10) > select option:selected').text();
    var tipo = 'grad';

    var campus =
        $('#admission_reopening > div:nth-child(11) > select option:selected').val() +
        '#' +
        $('#admission_reopening > div:nth-child(11) > select option:selected').text();

    var curso =
        $('#admission_reopening > div:nth-child(12) > select option:selected').val() +
        '#' +
        $('#admission_reopening > div:nth-child(12) > select option:selected').text();

    var turno = $('#admission_reopening > div:nth-child(13) > select option:selected').text();
    var forma = 'Reingresso';

    // PEGA OS VALORES DOS CAMPOS PESSOAIS
    var nomePai = $('#admission_reopening > div:nth-child(4) > input[type=text]:nth-child(2)').val().trim();
    var sobrenomeVal = $('#admission_reopening > div:nth-child(5) > input[type=text]').val().trim();
    var cpf = $('#admission_reopening > div:nth-child(7) > input[type=text]').val().trim();
    var email = $('#admission_reopening > div:nth-child(6) > input[type=email]').val().trim();
    var cel = $('#admission_reopening > div:nth-child(8) > input.info-phone-full').val().trim();

    var nome = nomePai + ' ' + sobrenomeVal;

    // VERIFICAÇÃO: Se algum campo pessoal estiver vazio
    if (!nomePai || !sobrenomeVal || !cpf || !email || !cel) {
        alert("verifique todos os campos");
        return; // Interrompe a execução da função
    }

    // CONTINUA A EXECUÇÃO CASO TODOS OS CAMPOS ESTEJAM PREENCHIDOS
    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");

    var hutk = '';
    var cookies = document.cookie.split(';');
    var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
    if (hutkStr) {
        hutk = hutkStr.split('=')[1];
    }

    // GA
    dataLayer.push({
        "event": "DATA_SEND",
        "modalidad": modal,
        "programa": curso,
        "type": tipo,
        "ingresso": "Site_FormadeIngresso_Reingresso"
    });

    var dadosHub = '999=' + "999" +
        '&landing=' + "UVA | Site | Formas de Ingresso | Reingresso" +
        '&ies=' + "UVA" +
        '&utmSource=' + landingSource +
        '&utmMedium=' + landingMedium +
        '&utmTerm=' + landingTerm +
        '&utmContent=' + landingContent +
        '&utmIP=' + landingIP +
        '&tipo=' + tipo +
        '&modal=' + modal +
        '&turno=' + turno +
        '&campus=' + campus +
        '&curso=' + curso +
        '&forma=' + forma +
        '&nome=' + nomePai +
        '&sobrenome=' + sobrenomeVal +
        '&email=' + email +
        '&cpf=' + cpf +
        '&celular=' + cel +
        '&empresa=' + "." +
        '&hutk=' + hutk +
        '&url_request=' + encodeURIComponent(window.location.href);

    // SALVANDO DADOS HUBSPOT
    $.ajax({
        type: "POST",
        async: false,
        url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
        data: dadosHub
    });

    // BANCO INTERNO
    var dadosInternos = '999=' + "999" +
        '&landing=' + "UVA | Site | Formas de Ingresso | Reingresso" +
        '&ies=' + "UVA" +
        '&utmSource=' + landingSource +
        '&utmMedium=' + landingMedium +
        '&utmTerm=' + landingTerm +
        '&utmContent=' + landingContent +
        '&utmIP=' + landingIP +
        '&tipo=' + tipo +
        '&modal=' + modal +
        '&turno=' + turno +
        '&campus=' + campus +
        '&curso=' + curso +
        '&forma=' + forma +
        '&nome=' + nome +
        '&email=' + email +
        '&cpf=' + cpf +
        '&celular=' + cel +
        '&hutk=' + hutk +
        '&url=' + encodeURIComponent(window.location.href);

    $.ajax({
        type: "POST",
        async: false,
        url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
        data: dadosInternos,
        success: function(data) {
            console.log(data);
        }
    });

    console.log(dadosHub);
}
</script>