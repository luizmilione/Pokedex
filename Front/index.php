<!DOCTYPE html>
<html lang="PT-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokedex</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <style>
        .pokemon-sprite {
            max-width: 75px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
    </style>

    <script>
        let pokemons = [] // Array contendo os pokemons carregados
        let exibidos_atual = [0, 10] // Indices do primeiro e "ultimo" pokemon na página
        const MAX_POR_PAGINA = 10;

        // Função responsável por montar o HTML dos pokemons no array 
        // Argumento: Lista com os indices inicial e final
        function modificaTabela(exibidos_list) {
            let startIndex = exibidos_list[0];
            let endIndex = exibidos_list[1];

            let pokemonsParaExibir = pokemons.slice(startIndex, endIndex);
            
            $("#tabela-body").empty(); 
            
            let htmlParaAdicionar = "";

            for (let data of pokemonsParaExibir) {
                let tiposFormatados = Array.isArray(data.tipos) ? data.tipos.join(', ') : data.tipos;

                htmlParaAdicionar += `
                <tr>
                    <td>${data.id}</td>
                    <td>${data.nome}</td>
                    <td><img src="${data.url_imagem}" alt="Imagem do ${data.nome}" class="pokemon-sprite"></td>
                    <td>${tiposFormatados}</td>
                    <td><button class="btn btn-danger btn-sm delete_pokemon">Deletar</button></td>
                </tr>`;
            }

            $("#tabela-body").append(htmlParaAdicionar);
        }

        // Função responsavel por resetar o formulário de IDs
        function limpaFormulário() {
            $("#area-dos-inputs").html(`
            <div class="input-group mb-2">
                <input id='id_input' type="number" name="id_pokemon[]" placeholder="Digite ID" class="form-control">
            </div>`);
        }

        // Função responsável por atualizar o formulário com as páginas e seus números
        function atualizaPaginacao() {
            const $selectPagina = $("#pagina-select");
            let paginaAtual = parseInt($selectPagina.val()) || 1;
            const totalPokemons = pokemons.length;
            const totalPaginas = Math.ceil(totalPokemons / MAX_POR_PAGINA);

            $selectPagina.empty();

            if (totalPaginas === 0) {
                $selectPagina.append('<option value="1">1</option>');
            } else {
                for (let i = 1; i <= totalPaginas; i++) {
                    $selectPagina.append(`<option value="${i}">${i}</option>`);
                }
            }
            if (paginaAtual > totalPaginas && totalPaginas > 0) {
                paginaAtual = totalPaginas;
            }
            $selectPagina.val(paginaAtual);
        }

        // Ao carregar a página
        $(document).ready(function () {

            // Ao clicar no botão "Adicionar Pokemon", acrescenta um input ao formulario
            $("#novo_pokemon").click(function () {
                let novoInputHTML = `
                <div class="input-group mb-2">
                    <input type="number" name="id_pokemon[]" placeholder="Digite ID" class="form-control">
                    <button type="button" class="btn btn-outline-danger remover-input">Remover</button>
                </div>
                `;
                $("#area-dos-inputs").append(novoInputHTML);
            });

            // Remove o input de ID do formulario
            $("#area-dos-inputs").on("click", ".remover-input", function () {
                $(this).closest('.input-group').remove(); 
            });

            // Função responsável pelo AJAX
            $("#form-pokemons").on("submit", function (e) {
                e.preventDefault();

                // Mostra o Loading
                $("#loading").show();
                $("#btn").prop("disabled", true);

                let dadosDoFormulario = $("#form-pokemons").serialize();
                let request = $.post('../Back/server.php', dadosDoFormulario); // Requisição ao BackEnd
                limpaFormulário();

                request.done(function (data, status) {
                    // Adiciona os novos Pokemons ao array
                    data.forEach(element => {
                        pokemons.push(element)
                    });
                    modificaTabela(exibidos_atual);
                    atualizaPaginacao();

                    // Esconde o Loading
                    $("#loading").hide();
                    $("#btn").prop("disabled", false);
                })

                request.fail(function (jqXHR, status, error) {
                    // Mostra a resposta do servidor em caso de erro
                    alert("Falha! Status: " + status + ". Erro: " + error);
                    console.log("Resposta do servidor:", jqXHR.responseText);
                    // Esconde o Loading
                    $("#loading").hide();
                    $("#btn").prop("disabled", false);
                });
            });

            // Deleta o pokemon do array e chama a função modificaTabela para montar a tabela novamente
            $("#tabela-body").on("click", ".delete_pokemon", function () {
                let linha = $(this).closest("tr");
                let idString = linha.find("td:first").text();
                let idParaDeletar = parseInt(idString, 10);
                pokemons = pokemons.filter(pokemon => pokemon.id !== idParaDeletar);
                modificaTabela(exibidos_atual);
                atualizaPaginacao();
            });

            // Em caso de mudança no formulario de páginas, chama a função para montar a tabela novamente
            $("#pagina-select").on("change", function () {
                const paginaSelecionada = parseInt($(this).val());
                if (isNaN(paginaSelecionada)) {
                    return;
                }
                const startIndex = (paginaSelecionada - 1) * MAX_POR_PAGINA;
                const endIndex = startIndex + MAX_POR_PAGINA;
                exibidos_atual = [startIndex, endIndex];
                modificaTabela([startIndex, endIndex]);
            });

            // Calcula o número de páginas pela primeira vez
            atualizaPaginacao();
        });
    </script>
</head>

<body>

    <div class="container mt-4">

        <h1 class="text-center my-4 display-4">Pokedex by Luiz</h1>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <!-- Formulario de inclusão dos pokemons -->
                <form id="form-pokemons">

                    <div id="area-dos-inputs">
                        <div class="input-group mb-2">
                            <input id='id_input' type="number" name="id_pokemon[]" placeholder="Digite ID" class="form-control">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" id="novo_pokemon" class="btn btn-outline-secondary">Adicionar Pokemon</button>
                        <button type="submit" id="btn" class="btn btn-primary">Enviar Todos</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Div Loading -->
        <div id="loading" style="display: none" class="text-center my-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="mt-2">Carregando...</p>
        </div>
        
        <!-- Tabela que mostra os Pokemons -->
        <div class="table-responsive">
            <table id="tabela" class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Pokemon ID</th>
                        <th>Nome</th>
                        <th>Imagem</th>
                        <th>Tipos</th>
                        <th>Deletar</th>
                    </tr>
                </thead>
                <tbody id="tabela-body">
                    </tbody>
            </table>
        </div>

        <!-- Seletor de pagina -->
        <div class="paginacao-container d-flex justify-content-end align-items-center gap-2 mt-3 mb-5">
            <label for="pagina-select" class="form-label mb-0">Página:</label>
            <select id="pagina-select" class="form-select" style="width: auto;"></select>
        </div>

    </div> </body>

</html>