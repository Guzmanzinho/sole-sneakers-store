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

## Reiniciar no Windows

Consulte [INICIO_WINDOWS.md](INICIO_WINDOWS.md) para arrancar e parar a partir da cópia principal.

## Publicação em 3 de dezembro de 2026

| Verificação | Estado confirmado |
| --- | --- |
| GitHub | Ramo `main` publicado no repositório dedicado. Os 13 commits originais e o commit de consolidação foram preservados. |
| Verificações locais | Vite e Laravel Pint passaram. O comando de chave gerou uma chave em falta, preservou a chave válida numa segunda execução e recusou a chave inválida. A integridade do `.env` local foi preservada. |
| PHP local | A política de controlo de aplicações do Windows bloqueou a extensão OpenSSL portátil. A execução atual da suíte e o Composer ficaram condicionados pela extensão. Os resultados da auditoria de novembro permanecem registados acima. |
| Docker e Actions | [GitHub Actions](https://github.com/Guzmanzinho/sole-sneakers-store/actions/runs/47130390899) confirmou Composer, npm, Vite, Pint, as suítes em SQLite e MySQL, a construção da imagem e o ensaio de Apache, ficheiros privados, extensões, ligação MySQL e sessão no contentor. |
| MySQL e TLS | Aiven retirou a criação gratuita de MySQL. Enzonic oferece MySQL 8.4 com TLS e é uma alternativa provisória. A instância remota, o teste de TLS e a autorização do docente estão pendentes. |
| Cloudinary e Render | O painel Render reconheceu o repositório, o ramo main e o Blueprint gratuito. A criação do serviço depende das credenciais MySQL e Cloudinary. A URL pública e os ensaios de imagens continuam pendentes. |
| Entrega | O relatório PDF foi guardado na pasta privada de entrega com a capa CTeSP fornecida pelo aluno. A tarefa em Teams indica 3 de dezembro de 2026 às 23h59. A secção de entrega do enunciado indica 4 de dezembro e defesa a 5 de dezembro. |

A documentação de publicação está em [DEPLOYMENT.md](DEPLOYMENT.md). O repositório dedicado está em [GitHub](https://github.com/Guzmanzinho/sole-sneakers-store).
