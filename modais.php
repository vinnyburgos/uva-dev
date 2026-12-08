<style>
    div.modal--blue .modal__checkbox .text-checkbox:before {
        display: none !important;
    }

    div.modal--blue .modal__checkbox input[type=checkbox]:checked+label:after {
        display: none !important;
    }

    div.modal--blue .modal__checkbox input[type=checkbox],
    div.modal--pink .modal__close {
        display: inline-block !important;
    }
</style>


<script>
    window.soliciteLeadOrigin = window.soliciteLeadOrigin || '';

    $(document).ready(function() {
        $('body > div.jquery-modal > a').remove();

        $(document).on('click', 'a[href="#informacoes"][rel="modal:open"]', function() {
            window.soliciteLeadOrigin = $(this).data('lead-origin') || '';
        });

        $(document).on($.modal.CLOSE, '#informacoes', function() {
            window.soliciteLeadOrigin = '';
        });

        $("body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > button").click(function() {
            disparo_vest_o();
        });
        $("body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > button").click(function() {
            disparo_enem();
        });
        $("body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > button").click(function() {
            disparo_transf();
        });
        $("body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > button").click(function() {
            disparo_pd();
        });
        $("#informacoes > div > button").click(function() {
            disparo_sol();
        });
        $("#inscri-header > div.modal__buttons > button").click(function() {
            disparo_inscr();
        });
        $(".newsletter.news--newsletter > div > div.area-2 > div > button").click(function() {
            disparo_news();
        });
        $("#event-form-submit").click(function() {
            disparo_evento();
        });

    });

    function disparo_news() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        //REUNE DADOS
        url_string = window.location.href;
        url = new URL(url_string);

        var modal = '';
        var tipo = '';

        var nomeCursoV = '';
        var curso = '';

        var campusV = '';
        var campus = '';

        var turno = '';

        var nome = $('.newsletter.news--newsletter > div > div.area-2 > div > input:nth-child(1)').val();

        var cpf = '';
        var email = $('.newsletter.news--newsletter > div > div.area-2 > div > input:nth-child(2)').val();
        var cel = '';

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //NAO UTILIZADAS
        var turno = '';
        var forma = '';
        var campanha = '';
        var origem = '';

        //DISPAROS

        if (nome != '' && email != '') {

            var cookies = document.cookie.split(';');
            var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
            hutk = hutkStr.split('=')[1];


            //GA
            dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": curso,
                "type": tipo,
                "ingresso": "Site_News"
            });

            var dadosHub = +'999=' + "999" +
                '&landing=' + "Site - Newsletter - UVA" +
                '&ies=' + "UVA" +
                '&campanha=' + campanha +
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
                '&origem=' + origem +
                '&forma=' + forma +
                '&nome=' + nome +
                '&email=' + email +
                '&cpf=' + cpf +
                '&celular=' + cel +
                '&empresa=' + "." +
                '&hutk=' + hutk +
                '&url_request=' + encodeURIComponent(window.location.href) +
                '';

            // SALVANDO DADOS HUBSPOT
            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                data: dadosHub
            });


            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
                '&landing=' + "Site - Newsletter - UVA" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                data: dadosInternos,
                success: function(data) {
                    console.log(data);
                    //alert(data);

                }
            });
        }

    }

    function disparo_evento() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        //REUNE DADOS
        url_string = window.location.href;
        url = new URL(url_string);

        var modal = '';
        var tipo = '';

        var nomeCursoV = '';
        var curso = '';

        var campusV = '';
        var campus = '';

        var turno = '';

        var nome = $('#event-form-name').val();

        var cpf = '';
        var email = $('#event-form-email').val();
        var cel = $('#event-form-phone').val();

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //NAO UTILIZADAS
        var turno = '';
        var forma = '';
        var campanha = '';
        var origem = '';

        //DISPAROS

        if (nome != '' && cel != '' && email != '') {


            var cookies = document.cookie.split(';');
            var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
            hutk = hutkStr.split('=')[1];

            var dadosHub = +'999=' + "999" +
                '&landing=' + "Site - Evento - UVA" +
                '&ies=' + "UVA" +
                '&campanha=' + campanha +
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
                '&origem=' + origem +
                '&forma=' + forma +
                '&nome=' + nome +
                '&email=' + email +
                '&cpf=' + cpf +
                '&celular=' + cel +
                '&empresa=' + "." +
                '&hutk=' + hutk +
                '&url_request=' + encodeURIComponent(window.location.href) +
                '';

            // SALVANDO DADOS HUBSPOT
            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                data: dadosHub
            });


            //GA
            dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": curso,
                "type": tipo,
                "ingresso": "Site_Eventos"
            });


            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
                '&landing=' + "Site - Evento - UVA" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                data: dadosInternos,
                success: function(data) {
                    console.log(data);
                    //alert(data);

                }
            });
        }

    }

    function disparo_doubts() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        if ($('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(3) > select option:selected').val() == 'Campus' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(3) > select option:selected').val() == '' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(3) > select option:selected').val() == 'undefined' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(4) > select option:selected').val() == 'Curso' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(4) > select option:selected').val() == '' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(4) > select option:selected').val() == 'undefined' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(2) > select option:selected').val() == '' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(2) > select option:selected').val() == 'undefined' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(1) > select option:selected').val() == '' || $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(1) > select option:selected').val() == 'undefined') {
            alert("Favor preencher todos os dados corretamente.");
        } else {

            //REUNE DADOS
            url_string = window.location.href;
            url = new URL(url_string);

            var modal = $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(2) > span > span.selection > span > span.select2-selection__rendered').html();
            var tipo = $(' body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(1) > span > span.selection > span > span.select2-selection__rendered').html();

            var nomeCursoV = $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(4) > span > span.selection > span > span.select2-selection__rendered').html();
            var curso =
                $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(4) > select option').filter(function() {
                    return $(this).html() == nomeCursoV;
                }).val() +
                '#' +
                nomeCursoV;

            var campusV = $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(3) > span > span.selection > span > span.select2-selection__rendered').html();
            var campus =
                $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > div:nth-child(3) > select option').filter(function() {
                    return $(this).html() == campusV;
                }).val() +
                '#' +
                campusV;

            var turno = '';

            var nome = $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > input[type=text]:nth-child(5)').val();
            var sobrenome = $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > input[type=text]:nth-child(6)').val();

            var cpf = $('#doubt-cpf').val();
            var email = $('body > section.section-duvidas.mt-0 > div > div.section-duvidas__form > form > input[type=email]:nth-child(8)').val();
            var cel = $('#doubt-phone').val();

            var landingSource = url.searchParams.get("utm_source");
            var landingMedium = url.searchParams.get("utm_medium");
            var landingTerm = url.searchParams.get("utm_term");
            var landingContent = url.searchParams.get("utm_content");
            var landingIP = url.searchParams.get("utm_campaign");

            //NAO UTILIZADAS
            var turno = '';
            if (tipo === 'Pós Graduação') {
                forma = 'PD';
            } else {
                forma = 'EN';
            }
            var campanha = '';
            var origem = '';

            //DISPAROS

            if (modal != '' && modal != 'Modalidade' && cel != '') {
                //META
                var userIP = $('#userIP').val();
                var sha256 = function sha256(ascii) {
                    function rightRotate(value, amount) {
                        return (value >>> amount) | (value << (32 - amount));
                    };

                    var mathPow = Math.pow;
                    var maxWord = mathPow(2, 32);
                    var lengthProperty = 'length'
                    var i, j; // Used as a counter across the whole file
                    var result = ''

                    var words = [];
                    var asciiBitLength = ascii[lengthProperty] * 8;

                    //* caching results is optional - remove/add slash from front of this line to toggle
                    // Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
                    // (we actually calculate the first 64, but extra values are just ignored)
                    var hash = sha256.h = sha256.h || [];
                    // Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
                    var k = sha256.k = sha256.k || [];
                    var primeCounter = k[lengthProperty];
                    /*/
                    var hash = [], k = [];
                    var primeCounter = 0;
                    //*/

                    var isComposite = {};
                    for (var candidate = 2; primeCounter < 64; candidate++) {
                        if (!isComposite[candidate]) {
                            for (i = 0; i < 313; i += candidate) {
                                isComposite[i] = candidate;
                            }
                            hash[primeCounter] = (mathPow(candidate, .5) * maxWord) | 0;
                            k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0;
                        }
                    }

                    ascii += '\x80' // Append Ƈ' bit (plus zero padding)
                    while (ascii[lengthProperty] % 64 - 56) ascii += '\x00' // More zero padding
                    for (i = 0; i < ascii[lengthProperty]; i++) {
                        j = ascii.charCodeAt(i);
                        if (j >> 8) return; // ASCII check: only accept characters in range 0-255
                        words[i >> 2] |= j << ((3 - i) % 4) * 8;
                    }
                    words[words[lengthProperty]] = ((asciiBitLength / maxWord) | 0);
                    words[words[lengthProperty]] = (asciiBitLength)

                    // process each chunk
                    for (j = 0; j < words[lengthProperty];) {
                        var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
                        var oldHash = hash;
                        // This is now the undefinedworking hash", often labelled as variables a...g
                        // (we have to truncate as well, otherwise extra entries at the end accumulate
                        hash = hash.slice(0, 8);

                        for (i = 0; i < 64; i++) {
                            var i2 = i + j;
                            // Expand the message into 64 words
                            // Used below if 
                            var w15 = w[i - 15],
                                w2 = w[i - 2];

                            // Iterate
                            var a = hash[0],
                                e = hash[4];
                            var temp1 = hash[7] +
                                (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
                                +
                                ((e & hash[5]) ^ ((~e) & hash[6])) // ch
                                +
                                k[i]
                                // Expand the message schedule if needed
                                +
                                (w[i] = (i < 16) ? w[i] : (
                                    w[i - 16] +
                                    (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3)) // s0
                                    +
                                    w[i - 7] +
                                    (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10)) // s1
                                ) | 0);
                            // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
                            var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
                                +
                                ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2])); // maj

                            hash = [(temp1 + temp2) | 0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
                            hash[4] = (hash[4] + temp1) | 0;
                        }

                        for (i = 0; i < 8; i++) {
                            hash[i] = (hash[i] + oldHash[i]) | 0;
                        }
                    }

                    for (i = 0; i < 8; i++) {
                        for (j = 3; j + 1; j--) {
                            var b = (hash[i] >> (j * 8)) & 255;
                            result += ((b < 16) ? 0 : '') + b.toString(16);
                        }
                    }
                    return result;
                };

                email_hash = sha256(email);
                ph_hash = sha256(cel);
                name_hash = sha256(nome);
                lastname_hash = sha256(sobrenome);

                var utcTimestamp = new Date().getTime();
                var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

                clientUserAgent = navigator.userAgent;

                var data_json_meta = '';
                data_json_meta += '{';
                data_json_meta += '    "data": [{';
                data_json_meta += '        "event_name": "Lead",';
                data_json_meta += '        "event_id": "lead_01",';
                data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
                data_json_meta += '        "action_source": "website",';
                data_json_meta += '        "user_data": {';
                data_json_meta += '            "em": "' + email_hash + '",';
                data_json_meta += '            "ph": "' + ph_hash + '",';
                data_json_meta += '            "fn": "' + name_hash + '",';
                data_json_meta += '            "ln": "' + lastname_hash + '",';
                data_json_meta += '            "client_ip_address": "' + userIP + '",';
                data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"';
                data_json_meta += '        }';
                data_json_meta += '    }]';
                data_json_meta += '}';


                fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: data_json_meta
                    })
                    .then(response => response.json())
                    .then(response => console.log(JSON.stringify(response)))
                console.log(data_json_meta);

                $('#message-doubts-success').show();
                var cookies = document.cookie.split(';');
                var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
                hutk = hutkStr.split('=')[1];


                //GA
                dataLayer.push({
                    "event": "DATA_SEND",
                    "modalidad": modal,
                    "programa": curso,
                    "type": tipo,
                    "ingresso": "Site_Doubts"
                });

                var dadosHub = +'999=' + "999" +
                    '&landing=' + "UVA | Site | Rodape" +
                    '&ies=' + "UVA" +
                    '&campanha=' + campanha +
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
                    '&origem=' + origem +
                    '&forma=' + forma +
                    '&nome=' + nome +
                    '&sobrenome=' + sobrenome +
                    '&email=' + email +
                    '&cpf=' + cpf +
                    '&celular=' + cel +
                    '&empresa=' + "." +
                    '&hutk=' + hutk +
                    '&url_request=' + encodeURIComponent(window.location.href) +
                    '';

                // SALVANDO DADOS HUBSPOT
                $.ajax({
                    type: "POST",
                    async: false,
                    url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                    data: dadosHub
                });


                // BANCO INTERNO
                var dadosInternos = +'999=' + "999" +
                    '&landing=' + "UVA | Site | Rodape" +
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
                    '&nome=' + nome + ' ' + sobrenome +
                    '&email=' + email +
                    '&cpf=' + cpf +
                    '&celular=' + cel +
                    '&hutk=' + hutk +
                    '&url=' + encodeURIComponent(window.location.href) +
                    '';

                $.ajax({
                    type: "POST",
                    async: false,
                    url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                    data: dadosInternos,
                    success: function(data) {
                        console.log(data);
                        //alert(data);

                    }
                });
            }
        }
    }

    function disparo_vest_o() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        //REUNE DADOS
        var url_string = window.location.href;
        var url = new URL(url_string);

        var modal = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
        var tipo = 'grad';

        var campusV = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
        var campus =
            $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
                return $(this).html() == campusV;
            }).val() +
            '#' +
            campusV;

        var nomeCursoV = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
        var curso =
            $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
                return $(this).html() == nomeCursoV;
            }).val() +
            '#' +
            nomeCursoV;

        var turno = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();
        var forma = 'Vestibular_Online';

        var sobrenome = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
        var nome =
            $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
            ' ' +
            $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
        var cpf = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
        var email = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
        var cel = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //NAO UTILIZADAS
        //var turno = '';
        //var forma = '';

        //DISPAROS

        if (modal != '' && modal != 'Modalidade' && cel != '') {
            var cookies = document.cookie.split(';');
            var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
            hutk = hutkStr.split('=')[1];

            //GA
            dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": curso,
                "type": tipo,
                "ingresso": "Site_FormadeIngresso_Vestibular"
            });

            var dadosHub = +'999=' + "999" +
                '&landing=' + "UVA | Site | Formas de Ingresso | Vest Online" +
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
                '&nome=' + $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
                '&sobrenome=' + $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
                '&email=' + email +
                '&cpf=' + cpf +
                '&celular=' + cel +
                '&empresa=' + "." +
                '&hutk=' + hutk +
                '&url_request=' + encodeURIComponent(window.location.href) +
                '';

            // SALVANDO DADOS HUBSPOT
            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                data: dadosHub
            });

            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
                '&landing=' + "UVA | Site | Formas de Ingresso | Vest Online" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                data: dadosInternos,
                success: function(data) {
                    console.log(data);

                }
            });




        }
    }

    function disparo_enem() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        //REUNE DADOS
        var url_string = window.location.href;
        var url = new URL(url_string);

        var modal = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
        var tipo = 'grad';

        var campusV = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
        var campus =
            $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
                return $(this).html() == campusV;
            }).val() +
            '#' +
            campusV;

        var nomeCursoV = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
        var curso =
            $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
                return $(this).html() == nomeCursoV;
            }).val() +
            '#' +
            nomeCursoV;

        var turno = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();
        var forma = 'ENEM';

        var sobrenome = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
        var nome =
            $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
            ' ' +
            $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
        var cpf = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
        var email = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
        var cel = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //NAO UTILIZADAS
        //var forma = '';

        //DISPAROS

        if (modal != '' && modal != 'Modalidade' && cel != '') {
            //META
            var userIP = $('#userIP').val();
            var sha256 = function sha256(ascii) {
                function rightRotate(value, amount) {
                    return (value >>> amount) | (value << (32 - amount));
                };

                var mathPow = Math.pow;
                var maxWord = mathPow(2, 32);
                var lengthProperty = 'length'
                var i, j; // Used as a counter across the whole file
                var result = ''

                var words = [];
                var asciiBitLength = ascii[lengthProperty] * 8;

                //* caching results is optional - remove/add slash from front of this line to toggle
                // Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
                // (we actually calculate the first 64, but extra values are just ignored)
                var hash = sha256.h = sha256.h || [];
                // Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
                var k = sha256.k = sha256.k || [];
                var primeCounter = k[lengthProperty];
                /*/
                var hash = [], k = [];
                var primeCounter = 0;
                //*/

                var isComposite = {};
                for (var candidate = 2; primeCounter < 64; candidate++) {
                    if (!isComposite[candidate]) {
                        for (i = 0; i < 313; i += candidate) {
                            isComposite[i] = candidate;
                        }
                        hash[primeCounter] = (mathPow(candidate, .5) * maxWord) | 0;
                        k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0;
                    }
                }

                ascii += '\x80' // Append Ƈ' bit (plus zero padding)
                while (ascii[lengthProperty] % 64 - 56) ascii += '\x00' // More zero padding
                for (i = 0; i < ascii[lengthProperty]; i++) {
                    j = ascii.charCodeAt(i);
                    if (j >> 8) return; // ASCII check: only accept characters in range 0-255
                    words[i >> 2] |= j << ((3 - i) % 4) * 8;
                }
                words[words[lengthProperty]] = ((asciiBitLength / maxWord) | 0);
                words[words[lengthProperty]] = (asciiBitLength)

                // process each chunk
                for (j = 0; j < words[lengthProperty];) {
                    var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
                    var oldHash = hash;
                    // This is now the undefinedworking hash", often labelled as variables a...g
                    // (we have to truncate as well, otherwise extra entries at the end accumulate
                    hash = hash.slice(0, 8);

                    for (i = 0; i < 64; i++) {
                        var i2 = i + j;
                        // Expand the message into 64 words
                        // Used below if 
                        var w15 = w[i - 15],
                            w2 = w[i - 2];

                        // Iterate
                        var a = hash[0],
                            e = hash[4];
                        var temp1 = hash[7] +
                            (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
                            +
                            ((e & hash[5]) ^ ((~e) & hash[6])) // ch
                            +
                            k[i]
                            // Expand the message schedule if needed
                            +
                            (w[i] = (i < 16) ? w[i] : (
                                w[i - 16] +
                                (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3)) // s0
                                +
                                w[i - 7] +
                                (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10)) // s1
                            ) | 0);
                        // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
                        var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
                            +
                            ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2])); // maj

                        hash = [(temp1 + temp2) | 0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
                        hash[4] = (hash[4] + temp1) | 0;
                    }

                    for (i = 0; i < 8; i++) {
                        hash[i] = (hash[i] + oldHash[i]) | 0;
                    }
                }

                for (i = 0; i < 8; i++) {
                    for (j = 3; j + 1; j--) {
                        var b = (hash[i] >> (j * 8)) & 255;
                        result += ((b < 16) ? 0 : '') + b.toString(16);
                    }
                }
                return result;
            };

            email_hash = sha256(email);
            ph_hash = sha256(cel);
            name_hash = sha256(nome);
            lastname_hash = sha256(sobrenome);

            var utcTimestamp = new Date().getTime();
            var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

            clientUserAgent = navigator.userAgent;

            var data_json_meta = '';
            data_json_meta += '{';
            data_json_meta += '    "data": [{';
            data_json_meta += '        "event_name": "Lead",';
            data_json_meta += '        "event_id": "lead_01",';
            data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
            data_json_meta += '        "action_source": "website",';
            data_json_meta += '        "user_data": {';
            data_json_meta += '            "em": "' + email_hash + '",';
            data_json_meta += '            "ph": "' + ph_hash + '",';
            data_json_meta += '            "fn": "' + name_hash + '",';
            data_json_meta += '            "ln": "' + lastname_hash + '",';
            data_json_meta += '            "client_ip_address": "' + userIP + '",';
            data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"';
            data_json_meta += '        }';
            data_json_meta += '    }]';
            data_json_meta += '}';


            fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: data_json_meta
                })
                .then(response => response.json())
                .then(response => console.log(JSON.stringify(response)))
            console.log(data_json_meta);

            var cookies = document.cookie.split(';');
            var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
            hutk = hutkStr.split('=')[1];

            //GA
            dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": curso,
                "type": tipo,
                "ingresso": "Site_FormadeIngresso_ENEM"
            });

            var dadosHub = +'999=' + "999" +
                '&landing=' + "UVA | Site | Formas de Ingresso | Enem" +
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
                '&nome=' + $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
                '&sobrenome=' + $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
                '&email=' + email +
                '&cpf=' + cpf +
                '&celular=' + cel +
                '&empresa=' + "." +
                '&hutk=' + hutk +
                '&url_request=' + encodeURIComponent(window.location.href) +
                '';

            // SALVANDO DADOS HUBSPOT
            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                data: dadosHub
            });

            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
                '&landing=' + "UVA | Site | Formas de Ingresso | Enem" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                data: dadosInternos,
                success: function(data) {
                    console.log(data);
                    //alert(data);

                }
            });


        }
    }

    function disparo_transf() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        //REUNE DADOS
        var url_string = window.location.href;
        var url = new URL(url_string);

        var modal = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
        var tipo = 'grad';

        var campusV = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
        var campus =
            $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
                return $(this).html() == campusV;
            }).val() +
            '#' +
            campusV;

        //var curso = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
        var nomeCursoV = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
        var curso =
            $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
                return $(this).html() == nomeCursoV;
            }).val() +
            '#' +
            nomeCursoV;

        var turno = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();;
        var forma = 'Trasferencia';

        var sobrenome = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
        var nome =
            $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
            ' ' +
            $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val();
        var cpf = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
        var email = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
        var cel = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //NAO UTILIZADAS
        //var forma = '';

        //DISPAROS

        if (modal != '' && modal != 'Modalidade' && cel != '') {
            //META
            var userIP = $('#userIP').val();
            var sha256 = function sha256(ascii) {
                function rightRotate(value, amount) {
                    return (value >>> amount) | (value << (32 - amount));
                };

                var mathPow = Math.pow;
                var maxWord = mathPow(2, 32);
                var lengthProperty = 'length'
                var i, j; // Used as a counter across the whole file
                var result = ''

                var words = [];
                var asciiBitLength = ascii[lengthProperty] * 8;

                //* caching results is optional - remove/add slash from front of this line to toggle
                // Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
                // (we actually calculate the first 64, but extra values are just ignored)
                var hash = sha256.h = sha256.h || [];
                // Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
                var k = sha256.k = sha256.k || [];
                var primeCounter = k[lengthProperty];
                /*/
                var hash = [], k = [];
                var primeCounter = 0;
                //*/

                var isComposite = {};
                for (var candidate = 2; primeCounter < 64; candidate++) {
                    if (!isComposite[candidate]) {
                        for (i = 0; i < 313; i += candidate) {
                            isComposite[i] = candidate;
                        }
                        hash[primeCounter] = (mathPow(candidate, .5) * maxWord) | 0;
                        k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0;
                    }
                }

                ascii += '\x80' // Append Ƈ' bit (plus zero padding)
                while (ascii[lengthProperty] % 64 - 56) ascii += '\x00' // More zero padding
                for (i = 0; i < ascii[lengthProperty]; i++) {
                    j = ascii.charCodeAt(i);
                    if (j >> 8) return; // ASCII check: only accept characters in range 0-255
                    words[i >> 2] |= j << ((3 - i) % 4) * 8;
                }
                words[words[lengthProperty]] = ((asciiBitLength / maxWord) | 0);
                words[words[lengthProperty]] = (asciiBitLength)

                // process each chunk
                for (j = 0; j < words[lengthProperty];) {
                    var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
                    var oldHash = hash;
                    // This is now the undefinedworking hash", often labelled as variables a...g
                    // (we have to truncate as well, otherwise extra entries at the end accumulate
                    hash = hash.slice(0, 8);

                    for (i = 0; i < 64; i++) {
                        var i2 = i + j;
                        // Expand the message into 64 words
                        // Used below if 
                        var w15 = w[i - 15],
                            w2 = w[i - 2];

                        // Iterate
                        var a = hash[0],
                            e = hash[4];
                        var temp1 = hash[7] +
                            (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
                            +
                            ((e & hash[5]) ^ ((~e) & hash[6])) // ch
                            +
                            k[i]
                            // Expand the message schedule if needed
                            +
                            (w[i] = (i < 16) ? w[i] : (
                                w[i - 16] +
                                (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3)) // s0
                                +
                                w[i - 7] +
                                (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10)) // s1
                            ) | 0);
                        // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
                        var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
                            +
                            ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2])); // maj

                        hash = [(temp1 + temp2) | 0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
                        hash[4] = (hash[4] + temp1) | 0;
                    }

                    for (i = 0; i < 8; i++) {
                        hash[i] = (hash[i] + oldHash[i]) | 0;
                    }
                }

                for (i = 0; i < 8; i++) {
                    for (j = 3; j + 1; j--) {
                        var b = (hash[i] >> (j * 8)) & 255;
                        result += ((b < 16) ? 0 : '') + b.toString(16);
                    }
                }
                return result;
            };

            email_hash = sha256(email);
            ph_hash = sha256(cel);
            name_hash = sha256(nome);
            lastname_hash = sha256(sobrenome);

            var utcTimestamp = new Date().getTime();
            var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

            clientUserAgent = navigator.userAgent;

            var data_json_meta = '';
            data_json_meta += '{';
            data_json_meta += '    "data": [{';
            data_json_meta += '        "event_name": "Lead",';
            data_json_meta += '        "event_id": "lead_01",';
            data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
            data_json_meta += '        "action_source": "website",';
            data_json_meta += '        "user_data": {';
            data_json_meta += '            "em": "' + email_hash + '",';
            data_json_meta += '            "ph": "' + ph_hash + '",';
            data_json_meta += '            "fn": "' + name_hash + '",';
            data_json_meta += '            "ln": "' + lastname_hash + '",';
            data_json_meta += '            "client_ip_address": "' + userIP + '",';
            data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"';
            data_json_meta += '        }';
            data_json_meta += '    }]';
            data_json_meta += '}';


            fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: data_json_meta
                })
                .then(response => response.json())
                .then(response => console.log(JSON.stringify(response)))
            console.log(data_json_meta);

            var cookies = document.cookie.split(';');
            var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
            hutk = hutkStr.split('=')[1];


            //GA
            dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": curso,
                "type": tipo,
                "ingresso": "Site_FormadeIngresso_TE"
            });

            var dadosHub = +'999=' + "999" +
                '&landing=' + "UVA | Site | Formas de Ingresso | TE" +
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
                '&nome=' + $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
                '&sobrenome=' + $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
                '&email=' + email +
                '&cpf=' + cpf +
                '&celular=' + cel +
                '&empresa=' + "." +
                '&hutk=' + hutk +
                '&url_request=' + encodeURIComponent(window.location.href) +
                '';

            // SALVANDO DADOS HUBSPOT
            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                data: dadosHub
            });

            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
                '&landing=' + "UVA | Site | Formas de Ingresso | TE" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                data: dadosInternos,
                success: function(data) {
                    console.log(data);
                    //alert(data);

                }
            });


        }
    }

    function disparo_pd() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        //REUNE DADOS
        var url_string = window.location.href;
        var url = new URL(url_string);

        var modal = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
        var tipo = 'grad';

        var campusV = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
        var campus =
            $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(11) > select option').filter(function() {
                return $(this).html() == campusV;
            }).val() +
            '#' +
            campusV;

        //var curso = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
        var nomeCursoV = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
        var curso =
            $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(12) > select option').filter(function() {
                return $(this).html() == nomeCursoV;
            }).val() +
            '#' +
            nomeCursoV;

        var turno = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();;
        var forma = 'Portador Diploma';

        var sobrenome = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]').val();
        var nome =
            $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(4) > input[type=text]:nth-child(2)').val() +
            ' ' +
            $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]').val();
        var cpf = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(7) > input[type=text]').val();
        var email = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(6) > input[type=email]').val();
        var cel = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //NAO UTILIZADAS
        //var forma = '';

        //DISPAROS

        if (modal != '' && modal != 'Modalidade' && cel != '') {
            //META
            var userIP = $('#userIP').val();
            var sha256 = function sha256(ascii) {
                function rightRotate(value, amount) {
                    return (value >>> amount) | (value << (32 - amount));
                };

                var mathPow = Math.pow;
                var maxWord = mathPow(2, 32);
                var lengthProperty = 'length'
                var i, j; // Used as a counter across the whole file
                var result = ''

                var words = [];
                var asciiBitLength = ascii[lengthProperty] * 8;

                //* caching results is optional - remove/add slash from front of this line to toggle
                // Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
                // (we actually calculate the first 64, but extra values are just ignored)
                var hash = sha256.h = sha256.h || [];
                // Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
                var k = sha256.k = sha256.k || [];
                var primeCounter = k[lengthProperty];
                /*/
                var hash = [], k = [];
                var primeCounter = 0;
                //*/

                var isComposite = {};
                for (var candidate = 2; primeCounter < 64; candidate++) {
                    if (!isComposite[candidate]) {
                        for (i = 0; i < 313; i += candidate) {
                            isComposite[i] = candidate;
                        }
                        hash[primeCounter] = (mathPow(candidate, .5) * maxWord) | 0;
                        k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0;
                    }
                }

                ascii += '\x80' // Append Ƈ' bit (plus zero padding)
                while (ascii[lengthProperty] % 64 - 56) ascii += '\x00' // More zero padding
                for (i = 0; i < ascii[lengthProperty]; i++) {
                    j = ascii.charCodeAt(i);
                    if (j >> 8) return; // ASCII check: only accept characters in range 0-255
                    words[i >> 2] |= j << ((3 - i) % 4) * 8;
                }
                words[words[lengthProperty]] = ((asciiBitLength / maxWord) | 0);
                words[words[lengthProperty]] = (asciiBitLength)

                // process each chunk
                for (j = 0; j < words[lengthProperty];) {
                    var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
                    var oldHash = hash;
                    // This is now the undefinedworking hash", often labelled as variables a...g
                    // (we have to truncate as well, otherwise extra entries at the end accumulate
                    hash = hash.slice(0, 8);

                    for (i = 0; i < 64; i++) {
                        var i2 = i + j;
                        // Expand the message into 64 words
                        // Used below if 
                        var w15 = w[i - 15],
                            w2 = w[i - 2];

                        // Iterate
                        var a = hash[0],
                            e = hash[4];
                        var temp1 = hash[7] +
                            (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
                            +
                            ((e & hash[5]) ^ ((~e) & hash[6])) // ch
                            +
                            k[i]
                            // Expand the message schedule if needed
                            +
                            (w[i] = (i < 16) ? w[i] : (
                                w[i - 16] +
                                (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3)) // s0
                                +
                                w[i - 7] +
                                (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10)) // s1
                            ) | 0);
                        // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
                        var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
                            +
                            ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2])); // maj

                        hash = [(temp1 + temp2) | 0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
                        hash[4] = (hash[4] + temp1) | 0;
                    }

                    for (i = 0; i < 8; i++) {
                        hash[i] = (hash[i] + oldHash[i]) | 0;
                    }
                }

                for (i = 0; i < 8; i++) {
                    for (j = 3; j + 1; j--) {
                        var b = (hash[i] >> (j * 8)) & 255;
                        result += ((b < 16) ? 0 : '') + b.toString(16);
                    }
                }
                return result;
            };

            email_hash = sha256(email);
            ph_hash = sha256(cel);
            name_hash = sha256(nome);
            lastname_hash = sha256(sobrenome);

            var utcTimestamp = new Date().getTime();
            var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

            clientUserAgent = navigator.userAgent;

            var data_json_meta = '';
            data_json_meta += '{';
            data_json_meta += '    "data": [{';
            data_json_meta += '        "event_name": "Lead",';
            data_json_meta += '        "event_id": "lead_01",';
            data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
            data_json_meta += '        "action_source": "website",';
            data_json_meta += '        "user_data": {';
            data_json_meta += '            "em": "' + email_hash + '",';
            data_json_meta += '            "ph": "' + ph_hash + '",';
            data_json_meta += '            "fn": "' + name_hash + '",';
            data_json_meta += '            "ln": "' + lastname_hash + '",';
            data_json_meta += '            "client_ip_address": "' + userIP + '",';
            data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"';
            data_json_meta += '        }';
            data_json_meta += '    }]';
            data_json_meta += '}';


            fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: data_json_meta
                })
                .then(response => response.json())
                .then(response => console.log(JSON.stringify(response)))
            console.log(data_json_meta);

            var cookies = document.cookie.split(';');
            var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
            hutk = hutkStr.split('=')[1];


            //GA
            dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": curso,
                "type": tipo,
                "ingresso": "Site_FormadeIngresso_PD"
            });

            var dadosHub = +'999=' + "999" +
                '&landing=' + "UVA | Site | Formas de Ingresso | PD" +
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
                '&nome=' + $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(4) > input[type=text]:nth-child(2)').val() +
                '&sobrenome=' + $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]').val() +
                '&email=' + email +
                '&cpf=' + cpf +
                '&celular=' + cel +
                '&empresa=' + "." +
                '&hutk=' + hutk +
                '&url_request=' + encodeURIComponent(window.location.href) +
                '';

            // SALVANDO DADOS HUBSPOT
            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                data: dadosHub
            });

            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
                '&landing=' + "UVA | Site | Formas de Ingresso | PD" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                data: dadosInternos,
                success: function(data) {
                    console.log(data);
                    //alert(data);

                }
            });


        }
    }

    var disparoSolFeedback = false;

    function disparo_sol_feedback() {

        if (!disparo_sol_feedback.executed) {
            disparo_sol_feedback.executed = true;
            if (disparoSolFeedback == true) {
                alert('Algo de errado aconteceu :(. Revise os campos');

            } else {
                alert('Perfeito! Em breve entraremos em contato com você!');
                document.getElementById('solicite-voltar').click();
                var disparoSolFeedback = false;

            }
        }

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;
    }

    function disparo_sol() {

        var $formSolicite = $('#informacoes form[data-form="info-crm-modal"]').first();
        var $preferenciaContato = $formSolicite.find('select[name="info-contact-crm-sol"]');
        var forma_contato = $preferenciaContato.val();

        if (['whatsapp', 'telefone', 'email', 'qualquer'].indexOf(forma_contato) === -1) {
            alert('Selecione sua preferência de contato.');
            $preferenciaContato.trigger('focus');
            return;
        }

        if ($('#informacoes > form > div:nth-child(3) > select option:selected').val() == 'Campus' || $('#informacoes > form > div:nth-child(3) > select option:selected').val() == '' || $('#informacoes > form > div:nth-child(3) > select option:selected').val() == 'undefined' || $('#informacoes > form > div:nth-child(4) > select option:selected').val() == 'Curso' || $('#informacoes > form > div:nth-child(4) > select option:selected').val() == '' || $('#informacoes > form > div:nth-child(4) > select option:selected').val() == 'undefined' || $('#informacoes > form > div:nth-child(2) > select option:selected').val() == '' || $('#informacoes > form > div:nth-child(2) > select option:selected').val() == 'undefined' || $('#forma option:selected').val() == '' || $('#forma option:selected').val() == 'undefined' || $('#informacoes > form > div:nth-child(1) > select option:selected').val() == '' || $('#informacoes > form > div:nth-child(1) > select option:selected').val() == 'undefined' || $('#turno option:selected').val() == '' || $('#turno option:selected').val() == 'undefined') {
            alert("Por favor preencha os dados corretamente!");
        } else {


            console.log('roda duas vezes?');
            //REUNE DADOS
            var url_string = window.location.href;
            var url = new URL(url_string);

            var modal = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(2) > span > span.selection > span > span.select2-selection__rendered').html();
            var tipo = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(1) > span > span.selection > span > span.select2-selection__rendered').html();
            if (tipo === "Pós Graduação") {
                forma = "POSEAD_PD";
                console.log(forma)
            }
            var campusV = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(3) > span > span.selection > span > span.select2-selection__rendered').html();
            var campus =
                $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(3) > select option').filter(function() {
                    return $(this).html() == campusV;
                }).val() +
                '#' +
                campusV;

            var nomeCursoV = $('#informacoes > form > div:nth-child(4) > span > span.selection > span > span.select2-selection__rendered').html();
            var curso =
                $('#informacoes > form > div:nth-child(4) > select option').filter(function() {
                    return $(this).html() == nomeCursoV;
                }).val() +
                '#' +
                nomeCursoV;

            var sobrenome = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(6) > input[type=text]').val();
            var nome =
                $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(5) > input[type=text]').val() +
                ' ' +
                $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(6) > input[type=text]').val();
            var cpf = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(7) > input[type=text]').val();
            var email = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(8) > input[type=email]').val();
            var cel = $('body > div.jquery-modal.blocker.current > div > form > div.modal__input.modal__input--tel > input[type=text]').val();

            var landingSource = url.searchParams.get("utm_source");
            var landingMedium = url.searchParams.get("utm_medium");
            var landingTerm = url.searchParams.get("utm_term");
            var landingContent = url.searchParams.get("utm_content");
            var landingIP = url.searchParams.get("utm_campaign");
            var forma_contato = $('#info-contact-crm-sol').val();

            //NAO UTILIZADAS
            var turno = '';
            var origemPadrao = "UVA | Site | Botao Solicite Informacoes";
            var origem = window.soliciteLeadOrigin || '';
            var lpNome = origem || origemPadrao;

            //DISPAROS

            if (modal != '' && modal != 'Modalidade' && cel != '') {
                //META
                var userIP = $('#userIP').val();
                var sha256 = function sha256(ascii) {
                    function rightRotate(value, amount) {
                        return (value >>> amount) | (value << (32 - amount));
                    };

                    var mathPow = Math.pow;
                    var maxWord = mathPow(2, 32);
                    var lengthProperty = 'length'
                    var i, j; // Used as a counter across the whole file
                    var result = ''

                    var words = [];
                    var asciiBitLength = ascii[lengthProperty] * 8;

                    //* caching results is optional - remove/add slash from front of this line to toggle
                    // Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
                    // (we actually calculate the first 64, but extra values are just ignored)
                    var hash = sha256.h = sha256.h || [];
                    // Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
                    var k = sha256.k = sha256.k || [];
                    var primeCounter = k[lengthProperty];
                    /*/
                    var hash = [], k = [];
                    var primeCounter = 0;
                    //*/

                    var isComposite = {};
                    for (var candidate = 2; primeCounter < 64; candidate++) {
                        if (!isComposite[candidate]) {
                            for (i = 0; i < 313; i += candidate) {
                                isComposite[i] = candidate;
                            }
                            hash[primeCounter] = (mathPow(candidate, .5) * maxWord) | 0;
                            k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0;
                        }
                    }

                    ascii += '\x80' // Append Ƈ' bit (plus zero padding)
                    while (ascii[lengthProperty] % 64 - 56) ascii += '\x00' // More zero padding
                    for (i = 0; i < ascii[lengthProperty]; i++) {
                        j = ascii.charCodeAt(i);
                        if (j >> 8) return; // ASCII check: only accept characters in range 0-255
                        words[i >> 2] |= j << ((3 - i) % 4) * 8;
                    }
                    words[words[lengthProperty]] = ((asciiBitLength / maxWord) | 0);
                    words[words[lengthProperty]] = (asciiBitLength)

                    // process each chunk
                    for (j = 0; j < words[lengthProperty];) {
                        var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
                        var oldHash = hash;
                        // This is now the undefinedworking hash", often labelled as variables a...g
                        // (we have to truncate as well, otherwise extra entries at the end accumulate
                        hash = hash.slice(0, 8);

                        for (i = 0; i < 64; i++) {
                            var i2 = i + j;
                            // Expand the message into 64 words
                            // Used below if 
                            var w15 = w[i - 15],
                                w2 = w[i - 2];

                            // Iterate
                            var a = hash[0],
                                e = hash[4];
                            var temp1 = hash[7] +
                                (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
                                +
                                ((e & hash[5]) ^ ((~e) & hash[6])) // ch
                                +
                                k[i]
                                // Expand the message schedule if needed
                                +
                                (w[i] = (i < 16) ? w[i] : (
                                    w[i - 16] +
                                    (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3)) // s0
                                    +
                                    w[i - 7] +
                                    (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10)) // s1
                                ) | 0);
                            // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
                            var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
                                +
                                ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2])); // maj

                            hash = [(temp1 + temp2) | 0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
                            hash[4] = (hash[4] + temp1) | 0;
                        }

                        for (i = 0; i < 8; i++) {
                            hash[i] = (hash[i] + oldHash[i]) | 0;
                        }
                    }

                    for (i = 0; i < 8; i++) {
                        for (j = 3; j + 1; j--) {
                            var b = (hash[i] >> (j * 8)) & 255;
                            result += ((b < 16) ? 0 : '') + b.toString(16);
                        }
                    }
                    return result;
                };

                email_hash = sha256(email);
                ph_hash = sha256(cel);
                name_hash = sha256(nome);
                lastname_hash = sha256(sobrenome);

                var utcTimestamp = new Date().getTime();
                var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

                clientUserAgent = navigator.userAgent;

                var data_json_meta = '';
                data_json_meta += '{';
                data_json_meta += '    "data": [{';
                data_json_meta += '        "event_name": "Lead",';
                data_json_meta += '        "event_id": "lead_01",';
                data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
                data_json_meta += '        "action_source": "website",';
                data_json_meta += '        "user_data": {';
                data_json_meta += '            "em": "' + email_hash + '",';
                data_json_meta += '            "ph": "' + ph_hash + '",';
                data_json_meta += '            "fn": "' + name_hash + '",';
                data_json_meta += '            "ln": "' + lastname_hash + '",';
                data_json_meta += '            "client_ip_address": "' + userIP + '",';
                data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"';
                data_json_meta += '        }';
                data_json_meta += '    }]';
                data_json_meta += '}';


                fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: data_json_meta
                    })
                    .then(response => response.json())
                    .then(response => console.log(JSON.stringify(response)))
                console.log(data_json_meta);


                var cookies = document.cookie.split(';');
                var hutkStr = cookies.find((cookie) => cookie.includes('hubspotutk'));
                var hutk = hutkStr ? hutkStr.split('=')[1] : '';


                //GA
                if (window.dataLayer && typeof window.dataLayer.push === 'function') {
                    window.dataLayer.push({
                        "event": "DATA_SEND",
                        "modalidad": modal,
                        "programa": curso,
                        "type": tipo,
                        "ingresso": lpNome
                    });
                }

                // Atribuir a forma de ingresso com base no tipo de curso selecionado
                if (tipo === 'Graduação') {
                    forma = 'ENEM';
                } else if (tipo === 'Pós Graduação EAD') {
                    forma = 'PD'; // Portador de Diploma
                }

                var payloadBase = {
                    999: "999",
                    landing: lpNome,
                    ies: "UVA",
                    utmSource: landingSource || '',
                    utmMedium: landingMedium || '',
                    utmTerm: landingTerm || '',
                    utmContent: landingContent || '',
                    utmIP: landingIP || '',
                    tipo: tipo || '',
                    modal: modal || '',
                    turno: turno || '',
                    campus: campus || '',
                    curso: curso || '',
                    forma: forma || '',
                    origem: origem || '',
                    nome: $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(5) > input[type=text]').val() || '',
                    sobrenome: $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(6) > input[type=text]').val() || '',
                    email: email || '',
                    cpf: cpf || '',
                    celular: cel || '',
                    forma_contato: forma_contato,
                    empresa: ".",
                    hutk: hutk || '',
                    forma_contato: forma_contato || ''
                };

                var dadosHub = $.extend({}, payloadBase, {
                    url_request: window.location.href
                });

                var dadosInternos = $.extend({}, payloadBase, {
                    nome: nome || '',
                    url: window.location.href
                });

                var $submitSolicite = $('#solInfo');
                $submitSolicite.prop('disabled', true).css('opacity', '0.6');
                $('#message-solicite-success').hide();
                $('#informacoes .section-duvidas__message--error').hide();

                $.ajax({
                    type: "POST",
                    url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                    data: dadosHub
                })
                .then(function() {
                    // O banco interno alimenta a criação/atualização do negócio e sua preferência.
                    return $.ajax({
                        type: "POST",
                        url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                        data: dadosInternos
                    });
                })
                .done(function() {
                    $('#message-solicite-success')
                        .text('Perfeito! Em breve entraremos em contato com você!')
                        .show();

                    window.soliciteLeadOrigin = '';
                    setTimeout(function() {
                        $('#solicite-voltar').trigger('click');
                        $('#message-solicite-success').hide();
                    }, 1200);
                })
                .fail(function(xhr, status, error) {
                    console.error('Falha ao registrar solicitação UVA:', status, error, xhr.responseText);
                    $('#informacoes .section-duvidas__message--error')
                        .text('Não foi possível concluir sua solicitação. Tente novamente em instantes.')
                        .show();
                    $submitSolicite.prop('disabled', false).css('opacity', '1');
                });
            }
        }
    }

    function disparo_inscr() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        //DISPAROS//
        var url_string = window.location.href;
        var url = new URL(url_string);


        var modal = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(9) > span > span.selection > span > span.select2-selection__rendered').html();
        var tipo = 'grad';
        var forma = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(8) > span > span.selection > span > span.select2-selection__rendered').html();

        var nomeCursoV = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
        var curso =
            $('#inscri-header > div:nth-child(11) > select option').filter(function() {
                return $(this).html() == nomeCursoV;
            }).val() +
            '#' +
            nomeCursoV;

        var campusV = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
        var campus =
            $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(10) > select option').filter(function() {
                return $(this).html() == campusV;
            }).val() +
            '#' +
            campusV;

        var turno = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();

        var sobrenome = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(4) > input[type=text]').val();
        var nome =
            $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(3) > input[type=text]').val() +
            ' ' +
            $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(4) > input[type=text]').val();
        var cpf = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(7) > input[type=text]').val();
        var email = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(5) > input[type=email]').val();
        var cel = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(6) > input.info-phone-full').val();

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //DISPAROS

        if (modal != '') {
            //META
            var userIP = $('#userIP').val();
            var sha256 = function sha256(ascii) {
                function rightRotate(value, amount) {
                    return (value >>> amount) | (value << (32 - amount));
                };

                var mathPow = Math.pow;
                var maxWord = mathPow(2, 32);
                var lengthProperty = 'length'
                var i, j; // Used as a counter across the whole file
                var result = ''

                var words = [];
                var asciiBitLength = ascii[lengthProperty] * 8;

                //* caching results is optional - remove/add slash from front of this line to toggle
                // Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
                // (we actually calculate the first 64, but extra values are just ignored)
                var hash = sha256.h = sha256.h || [];
                // Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
                var k = sha256.k = sha256.k || [];
                var primeCounter = k[lengthProperty];
                /*/
                var hash = [], k = [];
                var primeCounter = 0;
                //*/

                var isComposite = {};
                for (var candidate = 2; primeCounter < 64; candidate++) {
                    if (!isComposite[candidate]) {
                        for (i = 0; i < 313; i += candidate) {
                            isComposite[i] = candidate;
                        }
                        hash[primeCounter] = (mathPow(candidate, .5) * maxWord) | 0;
                        k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0;
                    }
                }

                ascii += '\x80' // Append Ƈ' bit (plus zero padding)
                while (ascii[lengthProperty] % 64 - 56) ascii += '\x00' // More zero padding
                for (i = 0; i < ascii[lengthProperty]; i++) {
                    j = ascii.charCodeAt(i);
                    if (j >> 8) return; // ASCII check: only accept characters in range 0-255
                    words[i >> 2] |= j << ((3 - i) % 4) * 8;
                }
                words[words[lengthProperty]] = ((asciiBitLength / maxWord) | 0);
                words[words[lengthProperty]] = (asciiBitLength)

                // process each chunk
                for (j = 0; j < words[lengthProperty];) {
                    var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
                    var oldHash = hash;
                    // This is now the undefinedworking hash", often labelled as variables a...g
                    // (we have to truncate as well, otherwise extra entries at the end accumulate
                    hash = hash.slice(0, 8);

                    for (i = 0; i < 64; i++) {
                        var i2 = i + j;
                        // Expand the message into 64 words
                        // Used below if 
                        var w15 = w[i - 15],
                            w2 = w[i - 2];

                        // Iterate
                        var a = hash[0],
                            e = hash[4];
                        var temp1 = hash[7] +
                            (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
                            +
                            ((e & hash[5]) ^ ((~e) & hash[6])) // ch
                            +
                            k[i]
                            // Expand the message schedule if needed
                            +
                            (w[i] = (i < 16) ? w[i] : (
                                w[i - 16] +
                                (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3)) // s0
                                +
                                w[i - 7] +
                                (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10)) // s1
                            ) | 0);
                        // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
                        var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
                            +
                            ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2])); // maj

                        hash = [(temp1 + temp2) | 0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
                        hash[4] = (hash[4] + temp1) | 0;
                    }

                    for (i = 0; i < 8; i++) {
                        hash[i] = (hash[i] + oldHash[i]) | 0;
                    }
                }

                for (i = 0; i < 8; i++) {
                    for (j = 3; j + 1; j--) {
                        var b = (hash[i] >> (j * 8)) & 255;
                        result += ((b < 16) ? 0 : '') + b.toString(16);
                    }
                }
                return result;
            };

            email_hash = sha256(email);
            ph_hash = sha256(cel);
            name_hash = sha256(nome);
            lastname_hash = sha256(sobrenome);

            var utcTimestamp = new Date().getTime();
            var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

            clientUserAgent = navigator.userAgent;

            var data_json_meta = '';
            data_json_meta += '{';
            data_json_meta += '    "data": [{';
            data_json_meta += '        "event_name": "Lead",';
            data_json_meta += '        "event_id": "lead_01",';
            data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
            data_json_meta += '        "action_source": "website",';
            data_json_meta += '        "user_data": {';
            data_json_meta += '            "em": "' + email_hash + '",';
            data_json_meta += '            "ph": "' + ph_hash + '",';
            data_json_meta += '            "fn": "' + name_hash + '",';
            data_json_meta += '            "ln": "' + lastname_hash + '",';
            data_json_meta += '            "client_ip_address": "' + userIP + '",';
            data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"';
            data_json_meta += '        }';
            data_json_meta += '    }]';
            data_json_meta += '}';


            fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: data_json_meta
                })
                .then(response => response.json())
                .then(response => console.log(JSON.stringify(response)))
            console.log(data_json_meta);

            //GA
            dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": curso,
                "type": tipo,
                "ingresso": "form_inscr_site"
            });

            // HUBSPOT

            var cookies = document.cookie.split(';');
            var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
            hutk = hutkStr.split('=')[1];

            var dadosHub = +'999=' + "999" +
                '&landing=' + "UVA | Site | Botao Inscreva-se" +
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
                '&nome=' + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(3) > input[type=text]').val() +
                '&sobrenome=' + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(4) > input[type=text]').val() +
                '&email=' + email +
                '&cpf=' + cpf +
                '&celular=' + cel +
                '&empresa=' + "." +
                '&hutk=' + hutk +
                '&url_request=' + encodeURIComponent(window.location.href) +
                '';


            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                data: dadosHub
            });



            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
                '&landing=' + "UVA | Site | Botao Inscreva-se" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                data: dadosInternos,
                success: function(data) {
                    console.log(data);
                    //alert(data);

                }
            });

            // BANCO Backup
            var dadosBackups = +'999=' + "999" +
                '&landing=' + "UVA | Site | Botao Inscreva-se" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsBackup/UVA/control/cadLead.php",
                data: dadosBackups,
                success: function(data) {
                    console.log(data);
                    //alert(data);

                }
            });

        }
        //FIM DISPAROS//


    }

    /*function disparo_ri() {

        if (disparo_inscr.running) return;
        disparo_inscr.running = true;

        //REUNE DADOS
        var url_string = window.location.href;
        var url = new URL(url_string);

        var modal = $('#inscri-modal-ri option:selected').text();
        var tipo = 'grad';

        //var campusV = $('#inscri-campus-ri option:selected').val();
        var campus =
            $('#inscri-campus-ri option:selected').val() +
            '#' +
            $('#inscri-campus-ri option:selected').text();

        //var nomeCursoV = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
        var curso =
            $('#inscri-course-ri option:selected').val() +
            '#' +
            $('#inscri-course-ri option:selected').text();

        var turno = $('#inscri-turn-ri option:selected').text();
        var forma = 'Reingresso';

        var sobrenome = $('#lastname-ri').val();
        var nome =
            $('#fullname-ri').val() +
            ' ' +
            $('#lastname-ri').val();
        var cpf = $('#cpf-ri').val();
        var email = $('#email-ri').val();
        var cel = $('#phone-ri').val();

        var landingSource = url.searchParams.get("utm_source");
        var landingMedium = url.searchParams.get("utm_medium");
        var landingTerm = url.searchParams.get("utm_term");
        var landingContent = url.searchParams.get("utm_content");
        var landingIP = url.searchParams.get("utm_campaign");

        //NAO UTILIZADAS
        //var turno = '';
        //var forma = '';

        //DISPAROS

        if (modal != '' && modal != 'Modalidade' && cel != '') {
            var cookies = document.cookie.split(';');
            var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
            hutk = hutkStr.split('=')[1];

            //GA
            dataLayer.push({
                "event": "DATA_SEND",
                "modalidad": modal,
                "programa": curso,
                "type": tipo,
                "ingresso": "Site_FormadeIngresso_Reingresso"
            });

            var dadosHub = +'999=' + "999" +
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
                '&nome=' + $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() +
                '&sobrenome=' + $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val() +
                '&email=' + email +
                '&cpf=' + cpf +
                '&celular=' + cel +
                '&empresa=' + "." +
                '&hutk=' + hutk +
                '&url_request=' + encodeURIComponent(window.location.href) +
                '';

            // SALVANDO DADOS HUBSPOT
            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                data: dadosHub
            });

            // BANCO INTERNO
            var dadosInternos = +'999=' + "999" +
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
                '&url=' + encodeURIComponent(window.location.href) +
                '';

            $.ajax({
                type: "POST",
                async: false,
                url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                data: dadosInternos,
                success: function(data) {
                    console.log(data);

                }
            });




        }
    }*/
</script>

<div id="inscricao" class="modal modal--pink">
    <a href="#informacoes" rel="modal:close" class="modal__close desktop-only">&times;</a>
    <p class="modal__subtitle">Faça<br class="mobile-only" /> aqui sua<br class="mobile-only" /> inscrição</p>

    <form class="modal__form" name="inscri" id="inscri-header" method="POST" action="<?php echo $lyceymURL; ?>">
        <input type="hidden" id="et" name="et" value="5">
        <input type="hidden" id="codOferta" name="codOferta" value="">

        <div class="modal__input">
            <input required type="hidden" name="NOME_COMPLETO" placeholder="Primeiro Nome" />
            <input required type="text" name="NOME" placeholder="Primeiro Nome" />
        </div>

        <div class="modal__input">
            <input required type="text" name="SOBRENOME" placeholder="Sobrenome Completo" />
        </div>

        <div class="modal__input">
            <input required type="email" name="E_MAIL" placeholder="E-mail" />
        </div>

        <div class="modal__input">
            <input required type="hidden" name="DDD_FONE_CELULAR" />
            <input required type="hidden" name="FONE_CELULAR" />
            <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" />
        </div>

        <div class="modal__input">
            <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="modal__input">
            <select required id="inscri-entrance" name="ingresso">
                <?php include 'get-entrance.php'; ?>
            </select>
        </div>

        <div class="modal__input">
            <select required id="inscri-modality" name="modalidade" disabled="disabled">
                <option></option>
            </select>
        </div>

        <div class="modal__input">
            <select required id="inscri-campus" name="campus" disabled="disabled">
                <option></option>
            </select>
        </div>

        <div class="modal__input">
            <select required id="inscri-course" name="curso" disabled="disabled">
                <option></option>
            </select>
        </div>

        <div class="modal__input">
            <select onchange="getuserIP()" required id="inscri-turn" name="turno" disabled="disabled">
                <option></option>
            </select>
        </div>
        <style>
            .icon-container {
                position: relative;
                display: inline-block;
                margin: -2px 0 0 10px;
            }

            .icon-inscricao {
                border: 1px solid #ffffff;
                padding: 0 8px;
                border-radius: 50px;
                font-size: 11pt;
                scale: 0.9;
                cursor: pointer;
                color: #ffff;
                margin-top: 5px;
                margin-bottom: 15px;
            }

            .icon-container:hover .text,
            .icon-container:focus .text {
                display: block;
            }

            .text {
                display: none;
                position: absolute;
                background-color: white;
                /* fundo branco */
                border: 1px solid #004b78;
                padding: 10px;
                border-radius: 5px;
                top: 100%;
                left: 0;
                z-index: 1000;
                height: 165px;
                width: 302px;
            }
        </style>

        <!--div class="icon-container">
  <div class="icon-inscricao">i</div>
  <div class="text">Lembre-se: o curso de Reingresso é destinado a quem deseja reingressar no mesmo curso que saiu. Para ingressar em um novo curso, opte por uma das outras opções: vestibular, ENEM, transferência ou portador de diploma. </div>
</div-->


        <div class="modal__checkbox" id="modal_checkbox_out_f" style="display: inline-flex;">
            <input class="termos-checkbox" name="terms" required="" type="checkbox" id="termos-checkbox-footer" onchange="checkboxFormInscricaoF()" style="margin-right:5px;height: auto;width: 14px;" checked="">
            <label style="color:#fff;" for="termos-checkbox-footer" class="text-checkbox">
                Li e aceito os <a class="text-checkbox__link" href="/politica-de-privacidade/" target="_blank">termos de uso e política de dados</a> da UVA.
            </label>
        </div>

        <div class="modal__buttons">
            <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
            <button class="btn btn--blue" type="button" name="inscri-submit-before" id="inscri-submit-before" disabled>Continuar Inscrição</button>
            <button class="btn btn--blue" type="button" name="inscri-submit" id="inscri-submit" style="display: none;">Continuar Inscrição</button>
        </div>
    </form>
    <script>
        var buttonBefore = document.querySelector('#inscri-submit-before');
        buttonBefore.addEventListener('click', function(e) {
            var form = document.querySelector('#inscri-header');
            var entrance = form['10'].value;
            var modality = form['11'].value;
            var campus = form['12'].value;
            var course = form['13'].value;
            var turn = form['14'].value;
            if (entrance === '' || entrance === ' ' || entrance === 'undefined' || modality === '' || modality === ' ' || modality === 'undefined' || campus === '' || campus === ' ' || campus === 'undefined' || course === '' || course === ' ' || course === 'undefined' || turn === '' || turn === ' ' || turn === 'undefined') {
                alert('Favor preencher todos os dados corretamente.');
            } else {
                checkFields();
            }
        });

        function checkFields() {
            document.getElementById("inscri-submit").click();
        }
    </script>
</div>


<div id="informacoes" class="modal modal--blue">
    <a href="#informacoes" rel="modal:close" class="modal__close desktop-only">&times;</a>
    <p class="modal__subtitle">Tem dúvidas ou precisa de ajuda?</p>

    <form class="modal__form" data-form="info-crm-modal" method="POST">
        <div class="modal__input">
            <select required name="info-type-course-crm">
                <option selected="true" value="" disabled="disabled">Tipo de Curso</option>
            </select>
        </div>

        <div class="modal__input">
            <select required name="info-modality-crm">
                <option selected="true" value="" disabled="disabled">Modalidade</option>
            </select>
        </div>

        <div class="modal__input">
            <select required name="info-campus-crm">
                <option selected="true" value="" disabled="disabled">Campus</option>
            </select>
        </div>

        <div class="modal__input">
            <select required name="info-courses-crm">
                <option onchange="getuserIP()" disabled="true" value="" selected="true">Curso</option>
            </select>
        </div>

        <div class="modal__input">
            <input required type="text" name="name" placeholder="Nome" />
        </div>

        <div class="modal__input">
            <input required type="text" name="surname" placeholder="Sobrenome" />
        </div>

        <div class="modal__input">
            <input required id="info-cpf" type="text" name="cpf" placeholder="CPF" />
        </div>

        <div class="modal__input">
            <input required type="email" name="email" placeholder="E-mail" />
        </div>

        <div class="modal__input modal__input--tel">
            <input required id="info-phone-full" type="text" name="phone" placeholder="Telefone Celular" />
        </div>

        <div class="modal__input modal__input--contact" style="display: flex;flex-direction: column;height: 61px;">
            <label for="info-contact-crm-sol" style="display:block; color:#fff; font-weight:700;">Como você prefere ser contatado?</label>
            <select required id="info-contact-crm-sol" name="info-contact-crm-sol" aria-label="Como você prefere ser contatado?">
                <option value="whatsapp" selected>WhatsApp</option>
                <option value="email">E-mail</option>
                <option value="telefone">Telefone</option>
                <option value="qualquer">Qualquer</option>
          </select>
        </div>

        <div class="modal__checkbox" style="margin-top: 25px;">
            <input name="terms" required type="checkbox" id="termos-checkbox" checked />
            <label for="termos-checkbox" class="text-checkbox">Li e aceito os <a class="text-checkbox__link"
                    href="/politica-de-privacidade/" target="_blank">termos de uso e política de dados</a> da UVA.</label>
        </div>
    </form>

    <div class="modal__buttons">
        <a id="solicite-voltar" href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
        <button id="solInfo" class="btn btn--pink">Solicitar informação</button>
    </div>
    <style>
        #message-solicite-success {
            display: none;
        }

        .section-duvidas__message-2 {
            padding: 0.5rem;
            background: #fff;
            color: #e60073;
            border-radius: 5px;
            margin-top: 1rem;
            width: 100%;
            text-align: center;
            font-weight: 600;
        }
    </style>
    <p id="message-solicite-success" class="section-duvidas__message-2">Perfeito! Em breve entraremos em contato com você!</p>
    <p class="section-duvidas__message section-duvidas__message--error">Algo de errado aconteceu :(. Revise os campos</p>
</div>
<div id="programa" class="modal modal--programa">
    <div class="modal__wrapper">

        <form class="modal__form">
            <div class="modal__input">
                <input required type="text" name="nome" placeholder="Nome" />
            </div>

            <div class="modal__input">
                <input required type="text" name="email" placeholder="E-mail" />
            </div>

            <div class="modal__input">
                <select required>
                    <option value="">Área de interesse</option>
                </select>
            </div>
        </form>

        <div class="modal__buttons">
            <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
            <a href="#" class="btn btn--pink">Receber programa</a>
        </div>
    </div>
</div>

<div id="documentos" class="modal modal--documentos">
    <div class="modal__wrapper">
        <p class="modal__subtitle">documentos necessários</p>

        <?php include 'course-documents.php'; ?>
    </div>
</div>