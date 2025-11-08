<?php

//Recebe o id do pokemon, faz a requisição para a API e retorna um array associativo.
function requisicaoAPIPokemon($idPoke) {
    $url_api = "https://pokeapi.co/api/v2/pokemon/$idPoke";

    $json_pokemon = @file_get_contents($url_api);
    if ($json_pokemon === false) {
        throw new Exception("Não encontrado", 1);
    }
    $array_pokemon = json_decode($json_pokemon, true);
    return $array_pokemon;
}

// Recebe um array de pokemon e retorna um array apenas com as informações necessárias
function limpaArray($array_pokemon) {
    $id_pokemon = $array_pokemon['id'];
    $nome_pokemon = $array_pokemon["forms"][0]['name'];
    $url_imagem = $array_pokemon["sprites"]['front_default'];
    $tipos = [];
    foreach ($array_pokemon['types'] as $tipo_iteracao) {
        array_push($tipos, $tipo_iteracao['type']["name"]);
    }
    return array('id' => $id_pokemon, 'nome' => $nome_pokemon, 'url_imagem' => $url_imagem, 'tipos' => $tipos);
}

//Primeiro passo é validar se o método de requisição é POST
if (isset($_POST['id_pokemon'])) {

    // Vamos sanitizar as entradas do usuário
    $lista_de_ids = $_POST['id_pokemon'];

    $ids_sanitizados = [];
    
    // Sanitizando cada ID
    foreach ($lista_de_ids as $id) {
        $id_int = filter_var($id, FILTER_VALIDATE_INT);
        if ($id_int !== false) {
            $ids_sanitizados[] = $id_int;
        }
    }

    // Tenta obter os dados de cada um dos IDs no array
    try {
        $pokemons_para_envio = [];

        foreach ($ids_sanitizados as $id_requerido) {
            $array_pokemon = requisicaoAPIPokemon($id_requerido);
            $dados_limpos = limpaArray($array_pokemon);
            array_push($pokemons_para_envio, $dados_limpos);
        }

        header('Content-Type: application/json');
        echo json_encode($pokemons_para_envio);
        exit();
        
        // Em caso de erro, não achou o ID procurado
    } catch (\Throwable $th) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            "mensagem" => "Pokemon nao encontrado com o ID: " . $id_requerido
        ]);
    }
    
    // Não é uma requisição POST
} else {
    http_response_code(405);
    echo json_encode([
            "mensagem" => "Envie uma requisicao POST"
    ]);
}