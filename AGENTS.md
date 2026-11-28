# SOLE Sneakers Store

O enunciado de Aplicações Centradas em Redes prevalece sobre funcionalidades adicionais. Consulte os requisitos em `docs/REQUIREMENTS_CHECKLIST.md`.

- Use Laravel MVC e Breeze Blade. Mantenha a lógica em controladores, Form Requests, modelos e serviços pequenos.
- Use MySQL para desenvolvimento e demonstração. Use SQLite apenas para testes compatíveis e uma base MySQL dedicada para testes de integração.
- Proteja a administração no servidor. O registo público cria clientes. Âmbitos privados obtêm a conta da sessão.
- Escreva a interface em português de Portugal. Use EUR, Atlantic/Madeira e nomes do domínio como Marca e Sapatilha.
- Valide dados e ficheiros no servidor. Utilize Cloudinary em produção e o modo local explícito em desenvolvimento.
- Exclua credenciais, logs, dependências e dados privados do Git. Preserve alterações e histórico existentes.
- Antes de cada commit, reveja o diff e os ficheiros a incluir, confirme a ausência de segredos e execute as verificações pertinentes. Escreva mensagens em PT-PT.
- Registe resultados reais em `docs/PROJECT_STATUS.md` e `docs/ACTIVITY_LOG.md`. Distinga configuração, testes locais e verificação de serviços externos.
