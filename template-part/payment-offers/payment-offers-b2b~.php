<div class="convenants-find">
  <?php get_header(); ?>
  <?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>


  <div class="payment-offers__body">
    <div>

      <p class="partners__title" style="font-size: 13px; color: #1f1f1f; line-height: 1.2; padding-bottom: 5px">Confira abaixo a lista de empresas conveniadas com a UVA:</p>
    </div>
    <div style="width: 100%;">
      <main class="payment-offers__content">

        <div class="card-container">
          <input class="searchb2b" type="text" id="search" placeholder="Buscar empresa...">
          <div id="results">

          </div>



          <?php
          require_once get_template_directory() . '/simulador/tradicional/persistence/conexao.php';
          ?>


        </div>

        <div id="spinner" style="display:none; text-align:center; margin-top: 10px;">
          <div class="loader"></div>
        </div>


        <script>
          document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('search');
            const results = document.getElementById('results');

            function searchCompanies(query) {
              const spinner = document.getElementById('spinner');
              const results = document.getElementById('results');

              spinner.style.display = 'block';

              const formData = new FormData();
              formData.append('q', query);

              fetch('<?php echo get_template_directory_uri(); ?>/ajax-search-empresas.php', {
                  method: 'POST',
                  body: formData,
                })
                .then(response => response.text())
                .then(html => {
                  results.innerHTML = html;
                  spinner.style.display = 'none';
                })
                .catch(err => {
                  results.innerHTML = '<p>Erro ao buscar resultados.</p>';
                  spinner.style.display = 'none';
                  console.error(err);
                });
            }

            document.getElementById('search').addEventListener('input', function() {
              searchCompanies(this.value.trim());
            });

          });
        </script>


      </main>

    </div>
  </div>

  <style>
    .searchb2b {
      width: 300px;
      height: 40px;
      border: none;
      padding: 10px;
    }

    .columns {
      display: flex;
      gap: 20px;
      margin-top: 20px;
      justify-content: space-between;
      flex-direction: column;
    }

    .column {
      flex: 1;
      min-width: 0;
    }

    .card {
      background: #f9f9f9;
      padding: 12px;
      border-radius: 0;
      border: none;
      margin-bottom: 12px;
    }

    .pagination {
      margin-top: 20px;
      text-align: center;
    }

    .page-btn {
      padding: 5px 10px;
      margin: 2px;
      border: none;
      background: #eee;
      border-radius: 4px;
      cursor: pointer;
    }

    .page-btn:hover {
      background: #ddd;
    }

    .loader {
      border: 4px solid #f3f3f3;
      border-top: 4px solid #555;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      animation: spin 0.8s linear infinite;
      display: inline-block;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    .page-btn.active {
      background-color: #0073aa;
      color: white;
      font-weight: bold;
    }

    @media (max-width: 768px) {
      .columns {
        flex-direction: column;
      }

      .column {
        width: 100%;
      }
    }

    .payment-offers__body {
      display: block !important;
    }

    #results {
      gap: 20px;
      max-height: 300px;
      overflow-y: auto;
      padding-right: 10px;
    }

    @media (max-width: 768px) {
      #results {
        grid-template-columns: 1fr;
      }
    }

    #results::-webkit-scrollbar {
      width: 6px;
    }

    #results::-webkit-scrollbar-thumb {
      background-color: #ccc;
      border-radius: 3px;
    }

    #results::-webkit-scrollbar-track {
      background-color: #f0f0f0;
    }

    .payment-offers__content {
      padding: 40px 20px;
    }
  </style>

</div>