# Histórico dos 13 commits originais

A ordem é cronológica. Cada entrada indica o hash completo, a mensagem original, os ficheiros principais e o total de caminhos alterados.

## bbf17e0 chore: inicializar projeto Laravel e configurar Git

Hash completo: `bbf17e06b4ccab6debf1b87d5b9a2a13b258f228`

`composer.json`, `package.json`, `bootstrap/app.php`, `routes/web.php`, `app/Models/User.php`. Total de caminhos alterados: 58.

## b7cacf6 docs: definir requisitos e plano de implementação

Hash completo: `b7cacf6f7bfd20180ad97c2ad7117f735689cf6e`

`AGENTS.md`, `docs/IMPLEMENTATION_PLAN.md`, `docs/PROJECT_STATUS.md`, `docs/ACTIVITY_LOG.md`. Total de caminhos alterados: 4.

## 60e29e6 feat: configurar autenticação Breeze e português europeu

Hash completo: `60e29e6590ace49d61fa06e9bafd88ba032a2ca5`

`composer.json`, `routes/auth.php`, `app/Http/Controllers/Auth/AuthenticatedSessionController.php`, `resources/views/auth/login.blade.php`, `lang/pt_PT.json`, `tests/Feature/Auth/AuthenticationTest.php`. Total de caminhos alterados: 63.

## 8052159 feat: criar modelos e relação entre marcas e sapatilhas

Hash completo: `80521594da034806956ba085e1b10e51c07f290e`

`app/Models/Marca.php`, `app/Models/Sapatilha.php`, `database/migrations/2026_11_28_000002_create_catalogo_tables.php`, `tests/Feature/RelacoesCatalogoTest.php`. Total de caminhos alterados: 8.

## 7de2770 feat: administrar marcas sapatilhas e imagens

Hash completo: `7de2770680cb61340f049637b6526c130c9b7914`

`app/Http/Controllers/Admin/DashboardController.php`, `app/Http/Controllers/Admin/MarcaController.php`, `app/Http/Controllers/Admin/SapatilhaController.php`, `app/Services/ArmazenamentoImagem.php`, `app/Services/ImagensCatalogo.php`, `tests/Feature/AdministracaoTest.php`. Total de caminhos alterados: 29.

## 6df8c5d feat: criar catálogo e contas de demonstração

Hash completo: `6df8c5d0816dbe23554d8d182e0e60de50446368`

`database/seeders/CatalogoSeeder.php`, `database/seeders/ContasDemonstracaoSeeder.php`, `public/catalogo/01.webp`, `.env.example`. Total de caminhos alterados: 33.

## c4d8948 feat: desenvolver loja pesquisa ordenação e destaques

Hash completo: `c4d8948af308cd6ea13e67ca682a23c73b4d352d`

`app/Http/Controllers/HomeController.php`, `app/Http/Controllers/SapatilhaController.php`, `app/Http/Controllers/MarcaController.php`, `app/Services/DestaqueSapatilha.php`, `resources/views/loja/inicio.blade.php`, `tests/Feature/CatalogoPublicoTest.php`. Total de caminhos alterados: 26.

## 2d19632 feat: guardar favoritos por conta

Hash completo: `2d19632cd8dc6867b11fc24428fcf264f82b9cdf`

`app/Http/Controllers/FavoritoController.php`, `app/Models/User.php`, `database/migrations/2026_11_28_000003_create_favoritos_table.php`, `resources/views/favoritos/index.blade.php`, `tests/Feature/FavoritosTest.php`. Total de caminhos alterados: 11.

## 894c54e style: consolidar identidade visual e acessibilidade

Hash completo: `894c54e2e927a766f69e2c131be0697ac72f6aa0`

`resources/css/sole.css`, `resources/js/app.js`, `resources/views/layouts/guest.blade.php`, `resources/views/layouts/app.blade.php`, `resources/views/auth/login.blade.php`. Total de caminhos alterados: 24.

## ce0175c fix: reforçar pesquisa e verificar limpeza de imagens

Hash completo: `ce0175c95b3f8fa1053700d5d6802f173bc68ae9`

`app/Http/Controllers/SapatilhaController.php`, `app/Http/Controllers/Admin/MarcaController.php`, `app/Http/Controllers/Admin/SapatilhaController.php`, `tests/Feature/AdministracaoTest.php`. Total de caminhos alterados: 4.

## b0d8fb0 build: preparar Docker CI e serviços de publicação

Hash completo: `b0d8fb0968ed17702c32d02b118c6df38af1da5d`

`Dockerfile`, `compose.yaml`, `.github/workflows/ci.yml`, `docker/entrypoint.sh`, `config/database.php`, `routes/auth.php`. Total de caminhos alterados: 18.

## 1b6c9a5 docs: registar verificações e preparar entrega académica

Hash completo: `1b6c9a53a71f478a6e127c98bcdd268c3d3a55f1`

`README.md`, `docs/REQUIREMENTS_CHECKLIST.md`, `docs/PROJECT_STATUS.md`, `docs/DEPLOYMENT.md`, `docs/DEFESA.md`, `docs/Mini Relatorio SOLE.docx`. Total de caminhos alterados: 14.

## 95397a8 fix: ajustar tabelas e formulários administrativos em telemóvel

Hash completo: `95397a8c6200591471e9b9610bcbe22eb7f72ebb`

`resources/css/sole.css`, `docs/PROJECT_STATUS.md`. Total de caminhos alterados: 2.
