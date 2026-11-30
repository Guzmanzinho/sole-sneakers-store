# Arranque e paragem da SOLE em Windows

Abra a pasta do projeto num terminal de Windows. Execute iniciar.bat para iniciar o servidor em http://127.0.0.1:8094/ e abrir a loja no navegador. Mantenha essa janela aberta durante a utilização. Pode executar detener.bat noutra janela ou a partir do Explorador para parar a aplicação. A janela de início termina quando o servidor PHP é parado. Os scripts usam ficheiros locais e podem ser executados fora do Codex.

O lançador usa o MySQL local já ativo na porta indicada no .env. Se a porta estiver livre e houver uma instalação portátil configurada, inicia essa instância. A paragem identifica os processos registados pelo programa por PID, executável e hora de início. O MySQL gerido recebe um pedido de encerramento normal. Um MySQL aberto por outra ferramenta ou como serviço do Windows continua disponível.

Os logs de arranque e o estado dos processos ficam em .sole-runtime. Abra o terminal na pasta do projeto para ler mensagens de falha ao executar os ficheiros BAT. As alterações à base de dados são feitas separadamente com Artisan.

## Ferramentas desta instalação

Os caminhos abaixo partem da pasta work dentro de %USERPROFILE%\Documents\Codex\2026-11-28\files-pasted-by-the-user-proyecto.

| Ferramenta | Versão verificada | Ficheiro local |
| --- | --- | --- |
| PHP | 8.4.28 | sole-toolchain/php.exe |
| Composer | 2.11.3 | sole-composer/composer.phar |
| Node.js e npm | 24.22.3 e 11.19.1 | sole-node/node-v24.22.3-win-x64/node.exe e npm.cmd na mesma pasta |
| MySQL Community | 8.4.13 | sole-mysql/mysql-8.4.13-winx64/bin/mysqld.exe |
| Dados MySQL portáteis | Base sole | sole-mysql/data |

Pode definir SOLE_TOOLS_DIR para outro diretório com a mesma estrutura ou SOLE_PHP e SOLE_MYSQLD com caminhos completos. Se os executáveis portáteis estiverem ausentes, o lançador procura os executáveis no PATH. Para gerir outro MySQL portátil, defina SOLE_MYSQL_DATA e SOLE_MYSQL_ROOT_FILE para o diretório de dados já inicializado e para o ficheiro privado do operador root, usado para encerrar a instância. Para alterar a porta HTTP, defina SOLE_HTTP_PORT antes de iniciar.

## Reconstruir o ambiente

1. Instale PHP 8.4 x64 e habilite cURL, Fileinfo, GD, Intl, Mbstring, OpenSSL, PDO MySQL, PDO SQLite e Zip. Confirme com php -m. Instale Composer 2, Node.js 24 LTS com npm e MySQL Community Server 8.4. [PHP para Windows](https://www.php.net/downloads.php?os=windows) · [Composer](https://getcomposer.org/download/) · [Node.js](https://nodejs.org/en/download) · [MySQL Community](https://dev.mysql.com/downloads/mysql/)
2. Preserve o .env existente. Com uma cópia nova, crie o .env a partir de .env.example, configure a porta do MySQL e crie a base sole e um utilizador dedicado que corresponda ao ficheiro. Defina os quatro valores de contas de demonstração se optar pelos seeders.
3. A partir da raiz do projeto, instale as dependências fixadas e compile os recursos.

~~~powershell
composer install
npm.cmd ci
npm.cmd run build
~~~

4. Gere uma chave apenas se faltar num ambiente novo. Para recuperar os dados existentes, importe a cópia SQL privada num servidor MySQL local que tenha a base e as permissões corretas. Para criar a demo numa base nova, use os comandos seguintes.

~~~powershell
php artisan key:generate
php artisan migrate --seed
~~~

Use php artisan migrate ao atualizar uma base já em uso. As contas de demonstração podem ser criadas separadamente com php artisan db:seed --class=ContasDemonstracaoSeeder. Se usar os ficheiros portáteis, invoque php.exe pelo caminho completo e forneça o caminho de composer.phar como primeiro argumento.

Por fim, execute iniciar.bat e abra a página inicial, o catálogo e o login. Para verificar a base de dados, confirme que aparecem sapatilhas no catálogo.
