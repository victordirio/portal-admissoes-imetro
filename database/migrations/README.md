# Migrações de conteúdo

Faça uma cópia de segurança da base de dados antes de executar qualquer migração.

`2026-12-01-align-institutional-content.sql` preserva cursos e candidaturas existentes. Desactiva apenas cursos/notícias/eventos de demonstração identificados pelo nome e acrescenta as 13 licenciaturas institucionais que ainda não existam. Descrições, duração, regime e requisitos ficam explicitamente pendentes de confirmação.

`2026-12-08-operational-hardening.sql` adiciona tabelas de tentativas de login, auditoria, pedidos de privacidade e notificações, além dos campos de consentimento e gestão de contas. Pode ser executado várias vezes.
