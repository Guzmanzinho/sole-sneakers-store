# Publicação da SOLE

O enunciado indica GitHub, Render via Docker, Aiven para MySQL e Cloudinary para imagens. O [aviso de fim do MySQL gratuito de Aiven](https://aiven.io/docs/products/mysql/howto/mysql-free-tier-migration-options) estabelece que novas instâncias gratuitas deixaram de estar disponíveis a 6 de novembro de 2026. Para uma demonstração gratuita, obtenha a confirmação do docente antes de tratar outro fornecedor como cumprimento do requisito académico.

## Preparar o MySQL

Para Aiven, crie ou use um serviço MySQL autorizado. No painel, obtenha o host, porta, base, utilizador, palavra-passe e CA do projeto. Crie as contas de administração da base e da aplicação com os privilégios correspondentes. Consulte [os passos de configuração MySQL](https://aiven.io/docs/products/mysql/get-started) e [a documentação do certificado](https://aiven.io/docs/platform/concepts/tls-ssl-certificates).

A opção de demonstração usa [MySQL 8.4 no plano gratuito Enzonic](https://enzonic.dev/databases/mysql/). Confirme no painel que a instância selecionada é MySQL e que o plano é gratuito. Obtenha os parâmetros de ligação e a cadeia de confiança do servidor. Se o certificado estiver assinado por uma CA pública use, no contentor, `/etc/ssl/certs/ca-certificates.crt` como `MYSQL_ATTR_SSL_CA`. Para uma CA do fornecedor, use um ficheiro entregue pelo painel autorizado. Valide o nome do servidor e a ligação por TLS antes de publicar a demonstração. No cliente MySQL 8.4, use o hostname também em --tls-sni-servername para que o Enzonic encaminhe a sessão para a branch correta.

Se o fornecedor aceitar uma lista de IP, autorize os [intervalos de saída do serviço Render](https://render.com/docs/outbound-ip-addresses) e a origem de administração durante a migração. Faça a verificação local com cliente MySQL, um certificado CA confiável e o hostname do fornecedor.

```sh
mysql --host="$DB_HOST" --port="$DB_PORT" --user="$DB_USERNAME" --password \
  --tls-sni-servername="$DB_HOST" \
  --ssl-mode=VERIFY_IDENTITY --ssl-ca="$MYSQL_ATTR_SSL_CA" "$DB_DATABASE" \
  -e "SHOW SESSION STATUS WHERE Variable_name IN ('Ssl_cipher','Ssl_version');"
```

## Preparar GitHub e Cloudinary

1. Use um repositório GitHub autorizado. Preserve o histórico da árvore `main` e selecione o acesso adequado ao docente. Use `git remote add origin <URL_AUTORIZADO>` se o repositório ainda não tiver remoto, seguido de `git push -u origin main`.
2. Crie ou escolha um ambiente autorizado na [consola Cloudinary](https://cloudinary.com/documentation/php_integration) e obtenha `CLOUDINARY_URL`. O plano gratuito tem um limite de créditos, descrito em [Billing and Plans](https://cloudinary.com/documentation/billing_and_plans). Configure o valor como segredo, apenas no servidor.
3. Se o domínio de imagens tiver políticas de transformação restritas, autorize as transformações da aplicação ou use versões aprovadas no ambiente Cloudinary.

## Preparar a primeira publicação no Render Free

1. No [painel de Render](https://dashboard.render.com/), inicie sessão e abra **New → Blueprint**. Autorize apenas o acesso GitHub necessário ao repositório SOLE, selecione `main` e reveja o plano **Free** do serviço. O ficheiro `render.yaml` configura Docker, a porta predefinida, `/up` e a publicação depois de Actions passar.
2. Preencha os campos de configuração do Blueprint. Use a mesma `APP_KEY` em cada publicação. Use o hostname HTTPS atribuído pelo Render. A aplicação utiliza automaticamente `RENDER_EXTERNAL_URL` quando `APP_URL` não está definida.
3. Na configuração do MySQL, use os valores de `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` e `MYSQL_ATTR_SSL_CA` que correspondem à instância e à sua CA. Configure `CLOUDINARY_URL` como segredo e confirme que `APP_DEBUG=false`, os cookies são seguros e a sessão usa a base de dados.
4. O Blueprint permite as migrations no arranque com `SOLE_RUN_MIGRATIONS=true` e o histórico de migrations do Laravel. As migrations existentes são incrementais. As cargas de demonstração são executadas uma vez, separadamente, a partir de uma máquina autorizada. Consulte os passos seguintes.

Se o painel indicar um plano pago, mantenha a preparação em pausa e reveja o plano escolhido. O plano gratuito não suporta o comando de pré-deploy. [Render Free](https://render.com/docs/free) · [Render Blueprint](https://render.com/docs/blueprint-spec)

## Aplicar as migrations e verificar a publicação

Pode executar também as migrations numa máquina autorizada com o mesmo código, as variáveis da base remota e o certificado CA armazenados em configuração privada. Em Windows, utilize um ficheiro ignorado `.env.producao` e inicie cada comando com `php artisan --env=producao`. Valide primeiro o host, a base, o certificado e a cópia de segurança aplicável. Use o PHP local ou uma execução pontual da imagem Docker com o ficheiro de ambiente e a CA montados apenas em tempo de execução.

```sh
php artisan migrate:status
php artisan migrate --force
php artisan db:seed --class=CatalogoSeeder --force
php artisan db:seed --class=ContasDemonstracaoSeeder --force
```

Execute os seeders apenas na configuração inicial da demonstração. Antes do segundo seeder, defina as quatro variáveis privadas `SOLE_ADMIN_*` e `SOLE_CLIENT_*`. Use palavras-passe de teste exclusivas e guarde-as fora do repositório. As migrations seguintes devem ser incrementais. Em serviços pagos, o comando de pré-deploy de Render pode executar `php artisan migrate --force`. [Etapas de deploy de Render](https://render.com/docs/deploys#pre-deploy-command)

Para usar email em Render Free, configure um transporte por HTTPS. O código inclui Resend. Depois de validar o remetente no fornecedor, defina `MAIL_MAILER=resend`, `RESEND_API_KEY`, `MAIL_FROM_ADDRESS` e `SOLE_CONTACT_EMAIL`. Os portos SMTP 25, 465 e 587 estão bloqueados nesse plano. [Limitação SMTP de Render](https://render.com/changelog/free-web-services-will-no-longer-allow-outbound-traffic-to-smtp-ports)

## Aceitação da publicação

O health check `/up` confirma o arranque da aplicação. Verifique a base de dados separadamente com o comando TLS acima e confirme que o catálogo apresenta os dados semeados.

| Perfil | Verificações |
| --- | --- |
| Visitante | Início, catálogo, pesquisa, filtros, preço ascendente e descendente, paginação, detalhes de sapatilha, marcas e relações, destaque ao atualizar e contactos. |
| Cliente | Registo, login, perfil, favoritos, logout e recusa do painel de administração. |
| Administração | Login, painel, CRUD dos dois modelos, validação, integridade da marca com produtos e ciclo de imagens. |
| Serviço | HTTPS, cookies, responsividade, consola, ausência de HTTP 500, persistência após redeploy e primeira resposta depois de o serviço hibernar. |

Para o ensaio Cloudinary, crie uma sapatilha identificada como temporária. Confirme o primeiro recurso na consola e os campos de imagem no MySQL. Substitua-o e registe a nova referência, confirme que a antiga foi eliminada, volte a consultar depois de redeploy e elimine o registo de ensaio. Confirme na consola que o segundo recurso também foi eliminado. Guarde evidência sem incluir segredos.
