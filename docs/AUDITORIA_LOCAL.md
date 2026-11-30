# Auditoria técnica e visual da SOLE

A fase de consolidação preservou o código da loja e o desenho das páginas. A cópia de trabalho principal encontra-se em `%USERPROFILE%\Desktop\UMa\ACR\projeto_loja_de_sapatilhas`. Os lançadores BAT podem ser usados a partir do Explorador ou de um terminal do Windows.

## Integridade e cópia de segurança

- Antes de restaurar o Git, foi verificada uma cópia privada de 18 670 ficheiros e comparado o SHA-256 dos 229 ficheiros versionados com a árvore original. Os 229 coincidiram. O `.env` manteve o mesmo SHA-256 antes e depois da restauração.
- A cópia SQL privada da base `sole` foi importada numa instância MySQL isolada. A loja apresentou os produtos do catálogo a partir dessa cópia.
- O repositório original e a cópia restaurada passaram `git fsck --full --strict`. A cópia restaurada contém os 13 commits originais. O último commit dessa série é `95397a8c6200591471e9b9610bcbe22eb7f72ebb`. O repositório original contém ainda um blob solto, inspecionado na pesquisa de segredos.
- O ficheiro `SOLE-historial.bundle` passou `git bundle verify` e contém o histórico completo da série original. SHA-256 `859490C79F4F10400E6848D71FDE6651FF48580FB9251AE8FCB795CFA7B714EA`.
- A pesquisa original examinou 283 blobs alcançáveis e um blob solto. Foram verificadas extensões e nomes sensíveis, assinaturas de credenciais e chaves privadas, valores privados locais conhecidos e texto interno dos documentos Word. A única correspondência classificada foi a credencial descartável para os testes de CI. O alcance da pesquisa depende dos padrões e dos formatos examinados.
- O histórico de cada um dos 13 commits, com os hashes completos e os principais caminhos alterados, está em [HISTORIAL_GIT.md](HISTORIAL_GIT.md). Os comandos de recuperação estão em [RESTAURAR_GIT.md](RESTAURAR_GIT.md).

## Verificação local

- Laravel 13.44.1 e seis migrações aplicadas. A suíte passou nos dois motores, com 43 testes e 203 asserções em SQLite e os mesmos totais em MySQL numa base de testes. Laravel Pint, `composer validate --strict` e a compilação com Vite passaram.
- Chrome carregou as páginas públicas e autenticadas. Foram exercitados o acesso como cliente e administrador e a recusa da área administrativa ao cliente. Nas páginas capturadas foram verificadas as imagens, a consola e a ausência de deslocação horizontal.
- Os dois BAT foram executados na pasta definitiva. O ensaio usou a cópia isolada da base MySQL em `33317` e o servidor HTTP em `8095`. A janela de arranque foi mantida aberta durante o teste e a paragem foi confirmada pelo lançador e pelo registo de encerramento normal do MySQL.
- A configuração habitual abre `http://127.0.0.1:8094/`. Os caminhos e versões de PHP, Composer, Node.js e MySQL, bem como a reconstrução do ambiente, estão em [INICIO_WINDOWS.md](INICIO_WINDOWS.md).

## Capturas de revisão

As capturas foram feitas no Chrome com 1440 × 900 como área de visualização. As alturas superiores registam a página completa.

| Página | Ficheiro | Dimensões |
| --- | --- | --- |
| Início | [01-inicio.png](screenshots/review/01-inicio.png) | 1440 × 2591 |
| Catálogo de sapatilhas | [02-catalogo.png](screenshots/review/02-catalogo.png) | 1440 × 2405 |
| Detalhe de uma sapatilha | [03-detalhe-sapatilha.png](screenshots/review/03-detalhe-sapatilha.png) | 1440 × 2087 |
| Marcas | [04-marcas.png](screenshots/review/04-marcas.png) | 1440 × 2261 |
| Detalhe de uma marca | [05-detalhe-marca.png](screenshots/review/05-detalhe-marca.png) | 1440 × 1832 |
| Início de sessão | [06-inicio-sessao.png](screenshots/review/06-inicio-sessao.png) | 1440 × 900 |
| Favoritos | [07-favoritos.png](screenshots/review/07-favoritos.png) | 1440 × 900 |
| Dashboard administrativo | [08-dashboard-admin.png](screenshots/review/08-dashboard-admin.png) | 1440 × 900 |
| Gestão de sapatilhas | [09-gestao-sapatilhas.png](screenshots/review/09-gestao-sapatilhas.png) | 1440 × 1117 |
| Formulário de sapatilha | [10-formulario-sapatilha.png](screenshots/review/10-formulario-sapatilha.png) | 1440 × 948 |

Os favoritos mostram o estado vazio da conta de demonstração. O seletor de ficheiros do formulário usa o idioma do Chrome utilizado na captura.
