# Relatório de validação - Fase 2

## Correcções realizadas

- Substituição segura da revisão da pré-candidatura por `textContent` e elementos DOM criados por código.
- Correcção das hierarquias HTML, atributos `time`, `aria-label` e secções sem cabeçalhos.
- Menu mobile com `aria-expanded`, `aria-controls`, controlo por teclado e fecho com Escape.
- Sessões com `HttpOnly`, `SameSite=Strict` e `Secure` activado em HTTPS.
- Validações server-side reforçadas para cursos, notícias, eventos e estados de candidaturas.
- Gestão completa de eventos no Backoffice.
- Resposta HTTP 404 para cursos inválidos ou inexistentes.
- Credenciais removidas do SQL e da interface de login.
- Conta administrativa configurável por variáveis de ambiente.
- `.env` excluído do controlo de versões e `.env.example` criado.

## Testes executados

| Teste | Resultado |
|---|---|
| `php -l` em todos os PHP | Aprovado |
| Páginas públicas | Todas com HTTP 200 |
| Cursos inválidos/inexistentes | HTTP 404 |
| Rotas administrativas sem login | HTTP 302 para login |
| Login e logout | Aprovados |
| Cookie de sessão | HttpOnly e SameSite=Strict confirmados |
| Falta de CSRF | HTTP 403 |
| Pré-candidatura e persistência | Aprovadas |
| Entrada HTML/JavaScript maliciosa | Renderizada como texto, sem execução |
| CRUD de cursos | Aprovado com limpeza dos dados temporários |
| CRUD de notícias | Aprovado com limpeza dos dados temporários |
| CRUD de eventos | Aprovado com limpeza dos dados temporários |
| Validação W3C HTML das páginas públicas | Aprovada |
| W3C HTML na preparação da entrega (7 páginas públicas) | Aprovada: 0 mensagens por página |
| Docker Compose com `.env.example` | Configuração validada |
| Importação SQL em volume Docker isolado e novo | Aprovada: 3 departamentos, 4 cursos, 2 notícias e 2 eventos |
| Criação idempotente do administrador a partir de `ADMIN_*` | Aprovada pelo script de arranque |

## Problemas ainda existentes

- O validador CSS W3C remoto não respondeu por uma falha interna do serviço.
- Lighthouse/axe não estavam disponíveis no ambiente.
- Chrome/Firefox não estavam disponíveis como executáveis locais; o fluxo foi testado pelo navegador integrado disponível.
- HTTPS completo não pode ser demonstrado em HTTP local; a configuração activa `Secure` em ambiente HTTPS.

## Recomendação de entrega

Manter todas as palavras-passe em `.env`, gerar uma chave administrativa própria antes da apresentação e utilizar HTTPS ao publicar. Não incluir `.env` no ZIP ou no controlo de versões.
