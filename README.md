# SOLE Sneakers Store

Catálogo de sapatilhas para a unidade curricular de Aplicações Centradas em Redes do CTeSP em Tecnologias e Programação de Sistemas de Informação. A interface utiliza português de Portugal e apresenta os preços em euros.

A loja apresenta marcas e sapatilhas, pesquisa, filtros, ordenação, destaques aleatórios e favoritos privados. A área reservada usa Laravel Breeze e permite gerir marcas, sapatilhas e imagens com uma conta de administrador.

## Executar localmente

Instale PHP 8.4 com PDO MySQL, PDO SQLite, cURL, DOM, Fileinfo, GD, Intl, Mbstring, OpenSSL e Zip. Use Composer 2, Node.js 24 com npm, Git e MySQL 8.4. Para usar a base de dados incluída na configuração Compose, instale Docker com Compose.

```sh
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

Em PowerShell, use `Copy-Item .env.example .env` para copiar a configuração. Defina em `.env` o endereço, a porta e uma palavra-passe MySQL. Crie a base de dados e o utilizador local antes de executar as migrations. Se usar Compose, `docker compose up -d mysql` prepara a base de dados e o utilizador a partir dessas variáveis.

```sh
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8092
```

Abra [http://127.0.0.1:8092](http://127.0.0.1:8092). Pode usar `npm run dev` num segundo terminal para recompilar os recursos enquanto trabalha nas vistas.

## Contas de demonstração

Preencha `SOLE_ADMIN_EMAIL`, `SOLE_ADMIN_PASSWORD`, `SOLE_CLIENT_EMAIL` e `SOLE_CLIENT_PASSWORD` com valores exclusivos de teste. Use palavras-passe de pelo menos 12 caracteres. Crie as contas com `php artisan db:seed --class=ContasDemonstracaoSeeder`. O seeder conserva as contas existentes e recusa alterar o papel de uma conta que já existe.

## Imagens e correio

O modo local guarda os uploads no disco público de Laravel e serve-os pela aplicação. Para Cloudinary, use `SOLE_IMAGE_DRIVER=cloudinary` e a variável privada `CLOUDINARY_URL` obtida na consola do serviço. As ilustrações de demonstração vão no repositório e têm origem documentada em [Recursos gráficos](docs/ASSETS.md).

O transporte de correio local é `log`. A aplicação apresenta uma mensagem de demonstração nesse modo. Em ambiente público, configure um transporte real para ativar o contacto e a recuperação de palavra-passe. O endereço de destino do formulário é definido em `SOLE_CONTACT_EMAIL`.

## Verificações

```sh
npm run build
php artisan test
php vendor/bin/pint --test
php artisan route:list
php artisan migrate:status
```

O PHPUnit usa SQLite em memória por predefinição. Para os testes de integração, configure `DB_CONNECTION=mysql` e aponte `DB_DATABASE` para uma base dedicada e descartável. Os testes da aplicação recriam o esquema dessa base.

## Capturas locais

![Página inicial da SOLE em Chrome a 1440 píxeis](docs/screenshots/inicio-1440.png)

[Catálogo a 390 píxeis](docs/screenshots/catalogo-390.png) · [Ficha da sapatilha](docs/screenshots/detalhe-1440.png) · [Painel de administração](docs/screenshots/admin-1440.png)

## Documentação

- [Arquitetura e modelo de dados](docs/ARCHITECTURE.md)
- [Checklist do enunciado](docs/REQUIREMENTS_CHECKLIST.md)
- [Deploy com Docker, Render, Aiven e Cloudinary](docs/DEPLOYMENT.md)
- [Estado e resultados verificados](docs/PROJECT_STATUS.md)
- [Log de atividade](docs/ACTIVITY_LOG.md)
- [Preparação da defesa](docs/DEFESA.md)
- [Minuta editável do relatório](docs/Mini%20Relatorio%20SOLE.docx)

A publicação depende de um repositório remoto autorizado, das contas dos serviços e da confirmação do professor para a demonstração gratuita com um fornecedor alternativo de MySQL.
