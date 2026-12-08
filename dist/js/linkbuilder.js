document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = 'https://www7.uva.br/inscricao/Home/IndexLab';
    const currentParams = new URLSearchParams(window.location.search);
    const gradType = currentParams.get('gradType');

    const linkMap = [
        { id: 'btn_inscreva-se_header', decodedOrigem: 'UVA | Site | Botao Inscreva-se | Header' },
        { id: 'btn_inscreva-se_header_cursos', decodedOrigem: 'UVA | Site | Botao Inscreva-se | Cursos | Header' },
        { id: 'btn_inscreva-se_header_fdi', decodedOrigem: 'UVA | Site | Botao Inscreva-se | FDI | Header' },
        { id: 'btn_inscreva-se_header_financiamento', decodedOrigem: 'UVA | Site | Botao Inscreva-se | Financiamento | Header' },
        { id: 'btn_inscreva-se_header_conclua-sua-matricula', decodedOrigem: 'UVA | Site | Botao Conclua Matrícula | Header' },
        { id: 'btn-inscreva-se_home_registration', decodedOrigem: 'UVA | Site | Inscreva-se | Home' },
        { id: 'btn_inscreva-se_formas-de-ingresso_enem', decodedOrigem: 'UVA | Site | Formas de Ingresso | Enem' },
        { id: 'btn_inscreva-se_formas-de-ingresso_vestibular_online', decodedOrigem: 'UVA | Site | Formas de Ingresso | Vest Online' },
        { id: 'btn_inscreva-se_formas-de-ingresso_te', decodedOrigem: 'UVA | Site | Formas de Ingresso | TE' },
        { id: 'btn_inscreva-se_formas-de-ingresso_pd', decodedOrigem: 'UVA | Site | Formas de Ingresso | PD' },
        { id: 'btn_inscreva-se_sobre-o-curso', decodedOrigem: 'UVA | Site | Curso | Sobre' },
        { id: 'btn_inscreva-se_registro-de-curso_ead', decodedOrigem: 'UVA | Site | Curso | EAD' },
        { id: 'btn_inscreva-se_registro-de-curso_semipresencial', decodedOrigem: 'UVA | Site | Curso | GSP' },
        { id: 'btn_inscreva-se_registro-de-curso_presencial', decodedOrigem: 'UVA | Site | Curso | GP' },
        { id: 'btn_inscreva-se_laboratorio', decodedOrigem: 'UVA | Site | Laboratórios' },
        { id: 'btn_inscreva-se_centro_saude', decodedOrigem: 'UVA | Site | Centro de Saúde' }
    ];

    linkMap.forEach(function(link) {
        const el = document.getElementById(link.id);
        if (el) {
            const rawHref = (el.getAttribute('href') || '').trim();

            // ✅ Se já existe link "real" (ACF / forms / landing), não sobrescreve
            const isPlaceholder = (rawHref === '' || rawHref === '#');
            const isIndexLab    = rawHref.startsWith(baseUrl);

            if (!isPlaceholder && !isIndexLab) {
                return;
            }

            // Special override for EAD + gradType=pos-graduacao
            if (link.id === 'btn_inscreva-se_registro-de-curso_ead' && gradType === 'pos-graduacao') {
                // Só aplica se for placeholder ou já IndexLab (para não matar ACF)
                el.setAttribute('href', 'https://www6.uva.br/inscricao-pos?button_id=pagina_de_cursos_site');
                return;
            }

            if (link.id === 'btn_inscreva-se_header_conclua-sua-matricula') {
                el.setAttribute('href', 'https://www7.uva.br/inscricao/MinhasInscricoes/buscar?btn_inscreva-se_header_conclua-sua-matricula');
                return;
            }

            const params = new URLSearchParams(currentParams.toString());
            params.set('origem', link.decodedOrigem);
            const finalUrl = `${baseUrl}?${params.toString()}`;
            el.setAttribute('href', finalUrl);
            }
    });
});