# Publicação da SOLE

O enunciado indica GitHub, Render via Docker, Aiven para MySQL e Cloudinary para imagens. O [aviso de fim do MySQL gratuito de Aiven](https://aiven.io/docs/products/mysql/howto/mysql-free-tier-migration-options) estabelece que novas instâncias gratuitas deixaram de estar disponíveis a 6 de novembro de 2026. Para uma demonstração gratuita, obtenha a confirmação do docente antes de tratar outro fornecedor como cumprimento do requisito académico.

## Preparar o MySQL

Para Aiven, crie ou use um serviço MySQL autorizado. No painel, obtenha o host, porta, base, utilizador, palavra-passe e CA do projeto. Crie as contas de administração da base e da aplicação com os privilégios correspondentes. Consulte [os passos de configuração MySQL](https://aiven.io/docs/products/mysql/get-started) e [a documentação do certificado](https://aiven.io/docs/platform/concepts/tls-ssl-certificates).

A opção de demonstração usa [MySQL 8.4 no plano gratuito Enzonic](https://enzonic.dev/databases/mysql/). Confirme no painel que a instância selecionada é MySQL e que o plano é gratuito. Obtenha os parâmetros de ligação e a cadeia de confiança do servidor. Se o certificado estiver assinado por uma CA pública use, no contentor, `/etc/ssl/certs/ca-certificates.crt` como `MYSQL_ATTR_SSL_CA`. Para uma CA do fornecedor, use um ficheiro entregue pelo painel autorizado. Valide o nome do servidor e a ligação por TLS antes de publicar a demonstração.

Se o fornecedor aceitar uma lista de IP, autorize os [intervalos de saída do serviço Render](https://render.com/docs/outbound-ip-addresses) e a origem de administração durante a migração. Faça a verificação local com cliente MySQL, um certificado CA confiável e o hostname do fornecedor.

```sh
mysql --host="$DB_HOST" --port="$DB_PORT" --user="$DB_USERNAME" --password \
  --ssl-mode=VERIFY_IDENTITY --ssl-ca="$MYSQL_ATTR_SSL_CA" "$DB_DATABASE" \
  -e "SHOW SESSION STATUS LIKE 'Ssl_cipher';"
```

## Preparar GitHub e Cloudinary

1. Use um repositório GitHub autorizado. Preserve o histórico da árvore `main` e selecione o acesso adequado ao docente. Use `git remote add origin <URL_AUTORIZADO>` se o repositório ainda não tiver remoto, seguido de `git push -u origin main`.
2. Crie ou escolha um ambiente autorizado na [consola Cloudinary](https://cloudinary.com/documentation/php_integration) e obtenha `CLOUDINARY_URL`. O plano gratuito tem um limite de créditos, descrito em [Billing and Plans](https://cloudinary.com/documentation/billing_and_plans). Configure o valor como segredo, apenas no servidor.
3. Se o domínio de imagens tiver políticas de transformação restritas, autorize as transformações da aplicação ou use versões aprovadas no ambiente Cloudinary.

## Configurar o serviço Render

1. Em Render, crie um **Web Service**, associe o repositório GitHub autorizado e selecione **Docker**. Use o Dockerfile da raiz, deixe o comando de arranque predefinido e indique `/up` como verificação de saúde.
2. Gere a chave com `php artisan key:generate --show` num ambiente privado e copie-a para o segredo `APP_KEY` de Render. Conserve a mesma chave entre novos deploys.
3. Configure `APP_ENV=production`, `APP_DEBUG=false` e `APP_URL` com o URL HTTPS atribuído. Use `SESSION_DRIVER=database`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true` e `CACHE_STORE=database`.
4. Defina `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` e `MYSQL_ATTR_SSL_CA`. Para Aiven, adicione `aiven-ca.pem` como **Secret File** e defina o caminho `/etc/secrets/aiven-ca.pem`.
5. Defina `SOLE_IMAGE_DRIVER=cloudinary` e `CLOUDINARY_URL`. Indique `SOLE_PUBLIC_EMAIL` apenas quando tiver um endereço a divulgar. Conserve `SOLE_DEMO=true` para identificar o catálogo académico.

Veja o [guia Laravel e Docker de Render](https://render.com/docs/deploy-php-laravel-docker) e as [variáveis e ficheiros secretos](https://render.com/docs/configure-environment-variables). Os uploads dinâmicos vão para Cloudinary. O sistema de ficheiros de Render é efémero.

## Aplicar as migrations e verificar a publicação

O plano gratuito de Render não tem comando de pré-deploy. Execute a migração numa máquina autorizada com o mesmo código, as variáveis da base remota e o certificado CA armazenados em configuração privada. Valide primeiro o host, a base, o certificado e a cópia de segurança aplicável. Use o PHP local ou uma execução pontual da imagem Docker com o ficheiro de ambiente e a CA montados apenas em tempo de execução.

```sh
php artisan migrate:status
php artisan migrate --force
php artisan db:seed --class=CatalogoSeeder --force
php artisan db:seed --class=ContasDemonstracaoSeeder --force
```

Execute os seeders apenas na configuração inicial da demonstração. Antes do segundo seeder, defina as quatro variáveis privadas `SOLE_ADMIN_*` e `SOLE_CLIENT_*`. Use palavras-passe de teste exclusivas e guarde-as fora do repositório. As migrations seguintes devem ser incrementais. Em serviços pagos, o comando de pré-deploy de Render pode executar `php artisan migrate --force`. [Etapas de deploy de Render](https://render.com/docs/deploys#pre-deploy-command)

Para usar email em Render Free, configure um transporte por HTTPS. O código inclui Resend. Depois de validar o remetente no fornecedor, defina `MAIL_MAILER=resend`, `RESEND_API_KEY`, `MAIL_FROM_ADDRESS` e `SOLE_CONTACT_EMAIL`. Os portos SMTP 25, 465 e 587 estão bloqueados nesse plano. [Limitação SMTP de Render](https://render.com/changelog/free-web-services-will-no-longer-allow-outbound-traffic-to-smtp-ports)

Abra a URL HTTPS e confirme `/up`, catálogo, detalhe de marca, início de sessão, papéis e uma submissão de imagem. Substitua e remova a imagem de ensaio e confirme os resultados em Cloudinary. Repita após um novo deploy para verificar a persistência. Registe a URL, o commit e as verificações que tiver efetuado.
