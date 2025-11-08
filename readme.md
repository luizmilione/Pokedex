# Projeto Pokédex (Arquitetura Front-End e Back-End)

## 🏛️ Visão Geral da Arquitetura

O fluxo de dados da aplicação segue um padrão cliente-servidor claro, onde o front-end é responsável pela apresentação e o back-end pela lógica de negócios e comunicação com serviços externos.


1.  **Cliente (Browser):** O usuário insere um ou mais IDs de Pokémon no `index.php`.
2.  **Requisição AJAX:** Ao submeter o formulário, o JavaScript (jQuery) envia uma requisição `POST` assíncrona para o script `server.php`, contendo os IDs.
3.  **Servidor (Back-End):** O `server.php` recebe a requisição.
4.  **Sanitização:** O script sanitiza as entradas (IDs) para garantir que sejam inteiros válidos.
5.  **Comunicação Externa:** O servidor PHP atua como um *proxy*, requisitando os dados de cada ID à PokeAPI (API de terceiros).
6.  **Transformação de Dados:** O back-end processa a resposta completa da PokeAPI, extrai apenas os dados necessários (ID, nome, imagem, tipos) e os formata.
7.  **Resposta JSON:** O servidor envia uma resposta `JSON` formatada de volta ao cliente.
8.  **Renderização (Cliente):** O JavaScript no `index.php` recebe o JSON, armazena os dados e atualiza dinamicamente a tabela HTML e a paginação, sem recarregar a página.

---

## 💻 Tecnologias Utilizadas

* **Front-End (Client-Side):**
    * `HTML5`: Estrutura da página.
    * `CSS3` (via [Bootstrap 5.3](https://getbootstrap.com/)): Estilização e componentes de UI.
    * `JavaScript` (ES6+): Lógica do cliente, gerenciamento de estado.
    * `jQuery (3.7.1)`: Manipulação do DOM e simplificação de requisições AJAX (`$.post`).

* **Back-End (Server-Side):**
    * `PHP (8.x)`: Linguagem de script do servidor.
    * `Funções Nativas do PHP`:
        * `file_get_contents`: Para consumir a API externa (PokeAPI).
        * `filter_var`: Para sanitização de entradas.
        * `json_decode` / `json_encode`: Para manipulação de dados JSON.

---

## 🧬 Componentes do Projeto

Esta seção detalha as responsabilidades de cada arquivo principal.

### 📄 `Front/index.php` (Front-End)

Este arquivo é a interface do usuário (UI) e contém toda a lógica do lado do cliente.

**Principais Responsabilidades:**

* **Interface do Usuário (HTML/Bootstrap):**
    * Fornece um formulário para a entrada de IDs de Pokémon.
    * Exibe uma tabela para listar os Pokémon encontrados.
    * Apresenta um seletor de paginação.
* **Lógica de Interação (JavaScript/jQuery):**
    * **Formulário Dinâmico:** Permite ao usuário adicionar (`#novo_pokemon`) ou remover (`.remover-input`) campos de entrada de ID dinamicamente.
    * **Comunicação Assíncrona (AJAX):**
        * Intercepta o evento `submit` do formulário (`#form-pokemons`).
        * Serializa os dados do formulário e os envia para `../Back/server.php` via `$.post`.
        * Exibe um indicador de "loading" durante a requisição.
    * **Gerenciamento de Estado (Client-Side):**
        * Mantém um array JavaScript local (`pokemons[]`) para armazenar os dados de todos os Pokémon carregados na sessão.
    * **Renderização Dinâmica:**
        * `modificaTabela()`: Renderiza a tabela HTML com base no array `pokemons` e na página atual.
        * `atualizaPaginacao()`: Recalcula e exibe as opções de página com base no número total de Pokémon no array local.
    * **Manipulação de Dados (Client-Side):**
        * Permite a exclusão (`.delete_pokemon`) de Pokémon da tabela. Esta operação afeta apenas o array local (`pokemons`) e não faz requisição ao back-end.

---

### 📄 `Back/server.php` (Back-End)

Este arquivo atua como o *endpoint* da API interna do projeto. Ele é responsável por receber requisições, processar dados e se comunicar com serviços externos.

**Fluxo de Execução e Responsabilidades:**

1.  **Verificação de Método:**
    * O script primeiro valida se a requisição é do tipo `POST`.
    * Caso contrário, retorna um código de status `405 (Method Not Allowed)`.

2.  **Sanitização de Entrada:**
    * Recebe o array `id_pokemon[]` enviado pelo `$_POST`.
    * Itera sobre o array e utiliza `filter_var($id, FILTER_VALIDATE_INT)` para garantir que todos os dados de entrada sejam inteiros válidos, prevenindo entradas maliciosas ou inválidas.

3.  **Lógica de Negócios e Consumo de API:**
    * Utiliza um bloco `try...catch` para um tratamento robusto de erros.
    * **`requisicaoAPIPokemon($idPoke)`:** Função que constrói a URL da PokeAPI e utiliza `@file_get_contents` para buscar os dados do Pokémon. Lança uma `Exception` se a API retornar um erro (ex: Pokémon não encontrado).
    * **`limpaArray($array_pokemon)`:** Função de *transformação*. Recebe o JSON complexo retornado pela PokeAPI e o formata em um array associativo PHP simples, contendo apenas os dados que o front-end necessita (`id`, `nome`, `url_imagem`, `tipos`).

4.  **Formatação da Resposta:**
    * **Sucesso:** Se todas as requisições à PokeAPI forem bem-sucedidas, o script define o `Content-Type` como `application/json` e envia uma resposta `HTTP 200` com o array de Pokémon formatados (`echo json_encode(...)`).
    * **Erro:** Se a PokeAPI falhar em encontrar um ID (capturado pelo `catch`), o script retorna um `HTTP 404 (Not Found)` com uma mensagem de erro em JSON.

---

## 🛠️ Como Executar

1.  **Ambiente de Servidor:**
    * Este projeto **requer um servidor web com suporte a PHP** (ex: XAMPP, WAMP, MAMP, ou o servidor embutido do PHP) para executar o `server.php`.

2.  **Estrutura de Pastas:**
    * Certifique-se de que os arquivos estejam na estrutura de pastas correta, pois o `index.php` faz uma requisição relativa para `../Back/server.php`.
    ```
    /projeto/
    |-- Front/
    |   |-- index.php
    |
    |-- Back/
    |   |-- server.php
    ```

3.  **Acesso:**
    * Inicie seu servidor web.
    * Acesse a aplicação pelo navegador através do caminho para o `index.php` (ex: `http://localhost/projeto/Front/index.php`).