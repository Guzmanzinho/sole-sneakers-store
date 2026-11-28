# Arquitetura da SOLE

Laravel resolve as rotas de `routes/web.php` e `routes/auth.php`. Os controladores públicos consultam os modelos Eloquent e devolvem vistas Blade. Os controladores reservados validam os formulários e aplicam as regras de criação, edição e eliminação. Ambos usam componentes Blade para apresentar informação do catálogo.

```mermaid
erDiagram
    MARCAS ||--o{ SAPATILHAS : agrupa
    USERS ||--o{ FAVORITOS : guarda
    SAPATILHAS ||--o{ FAVORITOS : integra
    MARCAS {
        bigint id PK
        varchar nome UK
        varchar slug UK
        text descricao
        varchar imagem_url
        varchar imagem_public_id
    }
    SAPATILHAS {
        bigint id PK
        bigint marca_id FK
        varchar nome
        varchar slug UK
        text descricao
        decimal preco
        varchar cor
        varchar genero
        varchar categoria
        int stock
        varchar imagem_url
        varchar imagem_public_id
    }
    USERS {
        bigint id PK
        varchar email UK
        varchar password
        bool is_admin
    }
    FAVORITOS {
        bigint user_id PK,FK
        bigint sapatilha_id PK,FK
    }
```

## Catálogo público

`HomeController` consulta novidades, categorias e marcas. `SapatilhaController` aplica os parâmetros GET validados por `FiltrosCatalogoRequest` e devolve resultados paginados. A ordenação é escolhida de uma lista fixa. `MarcaController` usa a relação Eloquent para apresentar as sapatilhas de uma marca. Os detalhes públicos usam slugs e a administração usa identificadores internos.

O compositor de vistas em `AppServiceProvider` invoca `DestaqueSapatilha` nas cinco páginas previstas. A consulta usa os dados atuais e exclui o último destaque guardado na sessão, quando existe outra opção. Num catálogo vazio, o componente não é apresentado.

## Administração e utilizadores

O Breeze gere o registo, as sessões, a renovação da palavra-passe e a atualização do perfil. O grupo `admin` exige autenticação e a autorização `administrar`. Apenas operações internas criam administradores. O grupo de favoritos usa o cliente autenticado como proprietário e a base de dados impede a repetição do par utilizador/sapatilha.

Os Form Requests do CRUD validam tipos, limites, campos obrigatórios e imagens. Uma marca com sapatilhas associadas mantém-se protegida pelo controlador e pela chave estrangeira. As vistas usam escape de Blade para dados introduzidos e formulários protegidos por CSRF.

## Imagens e correio

`ArmazenamentoImagem` envia ficheiros através do SDK PHP de Cloudinary ou do disco de desenvolvimento. Guarda a URL HTTPS e o identificador remoto. `ImagensCatalogo` controla a escrita da referência e só pede a eliminação da imagem anterior depois de guardar a nova. Se a escrita falhar, tenta remover o ficheiro recém-criado. A limpeza regista o tipo de erro sem dados de autenticação.

`ContactoController` valida a mensagem e usa Laravel Mail. O endereço de resposta é o email validado do visitante. O limite de pedidos é definido na rota. O modo de demonstração escreve no log local. Render pode usar o transporte HTTPS de Resend quando o remetente e a chave estiverem configurados.

## Execução

A imagem Docker compila os recursos com Node.js e serve o diretório `public` com Apache e PHP. As sessões e os dados do catálogo persistem em MySQL. A configuração de deploy exige um certificado CA para MySQL remoto e preserva a validação do servidor.
