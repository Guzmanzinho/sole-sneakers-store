# Estado e verificações da SOLE

## Verificação local em 28 de novembro de 2026

| Verificação | Resultado |
| --- | --- |
| PHP e Laravel | PHP 8.4.28, Laravel 13.44.1, Breeze Blade 2.4.2, Composer 2.11.3 |
| Frontend | Node.js 24.22.3, npm 11.19.1, Vite 8.4.0, Tailwind 4.3.5, Alpine 3.17.5, GSAP 3.15.1 e Lucide 1.83.0 |
| Aplicação e dados | MySQL Community Server 8.4.13, seis migrations aplicadas, 28 sapatilhas, oito marcas e duas contas de demonstração |
| Testes em SQLite | 43 de 43 testes passaram, 203 asserções |
| Testes em MySQL | 43 de 43 testes passaram, 203 asserções, na base dedicada `sole_testing` |
| Ferramentas | `npm ci`, `npm run build`, Pint, `php artisan migrate:status` e `php artisan route:list --except-vendor` concluídos |
| Dependências | Composer validou o manifesto e os audits de Composer e npm encontraram zero vulnerabilidades nas versões instaladas nessa data |
| Chrome com Playwright | Sete páginas públicas em cinco larguras de 390 a 1920 px e cinco páginas administrativas a 390 px, sem imagens em falta, erros de consola ou deslocamento horizontal da página |
| Percursos no navegador | Destaque em refresh, menu móvel, teclado, pesquisa, preço crescente e decrescente, login cliente e admin, favoritos, upload local e envio para correio de demonstração |
| Git | Histórico local incremental, com mensagens em PT-PT e autoria técnica Codex. |

A verificação de imagens usa o disco local no navegador e simulação dos erros do serviço remoto nos testes automatizados. O modo local serve a imagem pela aplicação e não precisa de uma ligação simbólica de armazenamento.

A revisão móvel corrigiu o deslocamento da página causado por uma tabela e pelo seletor de ficheiros. A tabela continua a permitir deslocamento dentro da sua área. O teste confirmou também o carregamento de GSAP e a conclusão da animação do destaque.

## Reiniciar este ambiente Windows

Nesta cópia de trabalho, as ferramentas portáteis e os dados MySQL estão na pasta `work`. Os comandos seguintes partem da pasta que contém `work` e `outputs`. Se o MySQL local já estiver ativo na porta 33316, avance para o segundo terminal.

```powershell
$mysql = (Resolve-Path 'work/sole-mysql/mysql-8.4.13-winx64/bin/mysqld.exe').Path
$dados = (Resolve-Path 'work/sole-mysql/data').Path
& $mysql --no-defaults "--datadir=$dados" --port=33316 --bind-address=127.0.0.1 --mysqlx=OFF
```

No segundo terminal, inicie a aplicação com o catálogo e as contas já carregados.

```powershell
$php = (Resolve-Path 'work/sole-toolchain/php.exe').Path
Set-Location 'outputs/SOLE'
& $php artisan serve --host=127.0.0.1 --port=8092 --no-reload
```

Os emails e palavras-passe das duas contas locais estão nas variáveis `SOLE_ADMIN_*` e `SOLE_CLIENT_*` do ficheiro privado `.env`.

## Publicação

- Dockerfile, configuração Apache, Compose e GitHub Actions estão preparados. Docker não estava disponível no ambiente Windows usado nestas verificações.
- Render, Aiven, Enzonic, Cloudinary e correio real precisam das respetivas contas e segredos para verificação remota. O repositório está pronto para associar ao GitHub autorizado.
- Aiven encerrou novas instâncias MySQL gratuitas em 6 de novembro de 2026. A demonstração alternativa em Render com outro MySQL depende de aceitação académica e de uma ligação TLS efetivamente verificada.
- A minuta do relatório foi revista na exportação de uma página para PDF. O aluno deve inserir a identificação e a [capa oficial CTeSP da Universidade da Madeira](https://www.uma.pt/sobre/servicos-administrativos/gabinete-de-comunicacao-e-marketing/formularios/) antes de exportar o ficheiro de entrega.
- A primeira página do enunciado indica 4 de novembro de 2026. A secção de entrega indica 4 de dezembro de 2026 e defesa a 5 de dezembro. O rascunho de email inclui a pergunta ao docente.
