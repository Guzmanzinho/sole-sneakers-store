# Guia para a defesa da SOLE

## Percurso para demonstrar

1. Abra o início, atualize a página e observe a rotação do destaque. Abra o catálogo e mostre a pesquisa por nome, os filtros, a ordenação de preço e a paginação.
2. Abra uma sapatilha e siga a ligação para a marca. Explique por que o detalhe da marca só lista as sapatilhas ligadas àquela marca.
3. Entre como cliente, guarde um favorito e retire-o. Tente visitar `/admin` com a mesma conta para demonstrar a autorização.
4. Entre como administrador e abra a gestão de marcas e sapatilhas. Mostre os campos de validação e a proteção de uma marca com sapatilhas associadas.
5. Mostre o histórico Git e explique o estado das integrações externas com os resultados registados.

## Do pedido à vista

MVC separa dados, pedidos e apresentação. Em `routes/web.php`, cada rota associa um método HTTP e um caminho ao controlador. O navegador pode pedir `GET /sapatilhas?ordem=preco-asc`. O `FiltrosCatalogoRequest` valida a escolha, o `SapatilhaController` monta a consulta e Eloquent devolve as 12 entradas da página. Blade recebe os dados e gera o HTML.

`HomeController` seleciona as novidades e marcas. `SapatilhaController` apresenta o catálogo, a ficha e produtos relacionados. `MarcaController` apresenta a lista de marcas e as sapatilhas de cada marca. `ContactoController` valida o formulário e entrega a mensagem ao transporte de correio. `FavoritoController` gere a relação do cliente autenticado. Os controladores em `app/Http/Controllers/Admin` tratam da gestão interna e dos totais do painel.

## Dados e integridade

Eloquent representa linhas de tabelas como objetos. Nas migrations em `database/migrations` são definidos os campos, os índices e as chaves estrangeiras. `Marca::sapatilhas()` usa `hasMany` para obter vários produtos. `Sapatilha::marca()` usa `belongsTo` para chegar à marca. A chave `sapatilhas.marca_id` garante que a marca existe e protege a eliminação de uma marca em uso. O preço é decimal e o stock refere-se ao modelo.

Para favoritos, `User::favoritos()` usa `belongsToMany`. A chave composta guarda uma única ocorrência de cada par utilizador e sapatilha. A sessão fornece a identidade do utilizador a todos os pedidos privados.

## Sessão e formulários

Breeze instala as rotas de registo e sessão, os controladores e as vistas Blade. Autenticação verifica a identidade. Autorização decide o que essa identidade pode fazer. A rota reservada exige `auth` e o middleware `can:administrar`, definido a partir do Gate de `AppServiceProvider`. O campo de administrador é excluído dos dados aceites pelo registo e pelo perfil.

Formulários incluem o token CSRF para que o servidor rejeite pedidos de alteração sem a proteção da sessão. Blade escapa dados apresentados. Os Form Requests em `app/Http/Requests` validam texto, preço, stock, marca, género, categoria e ficheiros. Os formulários mostram erros junto dos campos. O ficheiro é validado por conteúdo, extensão e dimensões.

## Destaques, imagens e deploy

O compositor de vistas chama `DestaqueSapatilha` uma vez nas páginas previstas. A sessão guarda o último produto. Se houver outros, a consulta escolhe um diferente. Se o catálogo tiver um só, o destaque mantém-se. Sem registos, a vista suporta o estado vazio.

`ArmazenamentoImagem` chama Cloudinary a partir do servidor e regista a URL e o identificador do recurso. A substituição confirma primeiro a nova referência na base de dados. O ficheiro anterior só é removido depois dessa confirmação. No ambiente local, as imagens de ensaio usam o disco de Laravel.

Docker empacota PHP, Apache, Laravel e os recursos compilados. Render executa a imagem e termina a ligação HTTPS do navegador. MySQL recebe as ligações através de TLS e a autoridade certificadora verifica o certificado do servidor. A sequência de commits mostra quando cada unidade funcional foi construída e testada.

## Perguntas de treino

**Porque não se pode eliminar uma marca com sapatilhas?** A eliminação deixaria as sapatilhas sem marca. O controlador apresenta uma mensagem contextual e a chave estrangeira impede a operação mesmo num pedido concorrente.

**Como é evitada a promoção a administrador no registo?** O Breeze recebe apenas nome, email e palavra-passe. `is_admin` tem valor inicial falso e o Gate verifica esse atributo no servidor.

**Onde se decide o sentido da ordenação?** O Form Request aceita três valores conhecidos. O controlador associa cada valor a uma consulta com colunas fixas. A paginação mantém os filtros no URL.

**O que acontece se falhar o upload?** O formulário recebe um erro e o registo conserva a referência existente. Se a imagem tiver sido enviada e a escrita falhar, o serviço tenta remover a nova imagem.

**Como se impede que um cliente altere favoritos de outra pessoa?** A ação usa a conta da sessão para selecionar a relação. O URL identifica só a sapatilha.

**Qual é a evidência de publicação?** Aponte para a URL pública verificada, para a configuração usada e para os testes documentados. Explique os passos que ainda dependem de acesso ou aprovação.
