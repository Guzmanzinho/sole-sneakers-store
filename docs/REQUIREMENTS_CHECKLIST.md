# Checklist do enunciado

Referência — Projeto final de Aplicações Centradas em Redes, versão 1.0, ano letivo 2026/2027.

| Requisito | Estado | Implementação ou evidência |
| --- | --- | --- |
| Tema individual «Loja de Sapatilhas» | Implementado | A confirmação de que o tema é único na turma cabe ao aluno. |
| Laravel MVC e MySQL | Verificado localmente | Rotas, controladores, modelos Eloquent e vistas Blade. Migrations e suíte de integração em MySQL 8.4. |
| Dois modelos além de User e tabelas correspondentes | Verificado | Modelos `Marca` e `Sapatilha` e migrations do catálogo. |
| Campos descritivos e URL de imagem | Verificado | Nome, descrição, cor, género, categoria, preço, stock e referências das imagens. |
| Relação um para muitos | Verificado | `hasMany` em Marca, `belongsTo` em Sapatilha e chave estrangeira na migration. `RelacoesCatalogoTest`. |
| Controlador por modelo principal | Implementado | `MarcaController` e `SapatilhaController`, públicos e administrativos. |
| Listas públicas dos dois modelos com ligação aos detalhes | Verificado | `/marcas` e `/sapatilhas`. `CatalogoPublicoTest` e Chrome. |
| Detalhes públicos com imagem maior | Verificado | Vistas `marcas/show` e `sapatilhas/show`, revistas em Chrome. |
| Lista de entradas relacionadas em detalhes | Verificado | A ficha de marca lista as suas sapatilhas. A ficha de sapatilha oferece a ligação à marca e modelos relacionados. |
| CRUD através de formulários | Verificado | Recursos administrativos de marcas e sapatilhas. `AdministracaoTest`. |
| Campos obrigatórios e comprimento mínimo | Verificado | `RegistoMarcaRequest`, `RegistoSapatilhaRequest` e erros apresentados no formulário. |
| Validação do tamanho e tipo de imagem | Verificado localmente | `ImagemCatalogoRequest` verifica conteúdo, extensão, MIME, tamanho e dimensões. Testes com imagens e ficheiros inválidos. |
| Mensagens de validação próprias | Verificado | `lang/pt_PT/validation.php` e mensagens específicas nos Form Requests. |
| Breeze, registo e login | Verificado | Autenticação Breeze Blade, testes Breeze e sessões em Chrome. |
| Áreas guest, autenticada e administradora | Verificado | Middleware `auth` e Gates. A navegação apresenta as ações adequadas. Teste de escalada por registo. |
| Pesquisa num campo | Verificado | Pesquisa por nome e filtros em `FiltrosCatalogoRequest` e `SapatilhaController`. |
| Ordenação ascendente e descendente nos controlos | Verificado | Controlos de preço crescente e decrescente, testados com dados diferentes. |
| Contactos | Verificado | `/contactos`, informação de demonstração e teste do formulário. |
| Layout e navegação dependente da sessão | Verificado | Componentes `pagina`, `loja` e `admin-layout`, nome e sessão na navegação. |
| Destaque aleatório ao entrar e atualizar | Verificado | Compositor de vistas em início, dois listados e dois detalhes. Testes com zero, um e vários produtos. |
| Nomes adequados ao tema | Implementado | Modelos, controladores, vistas, serviços e textos do catálogo. |
| Usabilidade, apresentação e responsive | Verificado em Chrome | Cinco larguras, navegação por teclado, formulários, estado vazio, imagens e consola. |
| Paginação | Verificado | Catálogo, marcas, gestão e favoritos. O catálogo conserva os filtros. |
| Envio de email na página de contactos | Verificado com transporte local | Validação, CSRF, limitação de pedidos e Laravel Mail. O envio externo depende de configuração autorizada. |
| Cloudinary para uploads | Implementado e testado com simulação | SDK e serviço de uploads, substituição e limpeza. O teste remoto exige uma conta Cloudinary. |
| GitHub | Publicado e verificado | Histórico original em `main` e [CI concluída](https://github.com/Guzmanzinho/sole-sneakers-store/actions/runs/47130390899). |
| Aiven MySQL | Configuração preparada | Aiven encerrou o nível gratuito. O MySQL 8.4 alternativo requer ligação TLS verificada e aceitação académica. |
| Render com Docker | Blueprint reconhecido | Render reconheceu o Blueprint Free. A criação do serviço e a verificação de HTTPS e `/up` dependem das credenciais dos serviços externos. |
| Relatório final e capa | PDF privado preparado | Capa CTeSP fornecida pelo aluno e unidade curricular confirmadas. Falta integrar os resultados do deploy quando este for validado. |
| Entrega e defesa | Materiais preparados | O Teams indica entrega até 3 de dezembro de 2026 às 23h59. Falta adicionar a URL Render e confirmar as contas públicas. |

Os exemplos de permissões de compra do enunciado são concretizados neste tema pelos acessos ao catálogo, à gestão e aos favoritos.
