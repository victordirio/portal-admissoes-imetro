# Portal de Admissões IMETRO

Protótipo académico PHP/MySQL implementado segundo a especificação fornecida.

## Estrutura

- `public/`: páginas do portal público.
- `admin/`: autenticação e backoffice administrativo.
- `config/`: ligação PDO e funções comuns.
- `database/imetro_admissions.sql`: criação das tabelas e dados demonstrativos.
- `assets/css/`: folha de estilos responsiva.
- `assets/js/`: interações públicas e administrativas.
- `assets/images/`: logótipo institucional original e pastas reservadas a imagens oficiais.
- `docs/IDENTIDADE_VISUAL_IMETRO.md`: valores observados no site institucional e fontes consultadas.
- `docs/ASSET-MANIFEST.md`: inventário de imagens existentes e por fornecer.
- `RELATORIO-VALIDACAO-FASE2.md`: registo de correcções e resultados de testes.
- `RELATORIO_TECNICO_IMETRO.pdf`: relatório académico com arquitectura, funcionalidades, sitemap, testes, validação W3C e limitações.
- `SITEMAP.svg`: mapa visual da navegação pública e administrativa.
- `apache/portal-security.conf`: bloqueia o acesso HTTP a configurações, dados, ficheiros ocultos e documentação.

O Apache do container aplica estas regras através do Dockerfile, mesmo quando o projecto é montado em `/var/www/html`. A configuração também impede a listagem de directórios e devolve HTTP 404 para `database/create-admin.php`.

## Instalação local

### Opção recomendada: Docker

Requisitos: Docker Engine/Desktop com Docker Compose v2 e acesso à Internet na primeira execução (para descarregar as imagens base).

1. Na raiz do projecto, copie o exemplo:

   ```sh
   cp .env.example .env
   ```

2. Edite `.env` e defina palavras-passe próprias. `DB_PASSWORD` e `MARIADB_PASSWORD` têm de ser iguais; use também valores próprios em `MARIADB_ROOT_PASSWORD` e `ADMIN_PASSWORD`.
3. Inicie o Docker Engine e execute:

   ```sh
   ./start.sh
   ```

   O script constrói o PHP 8.3/Apache com PDO MySQL, inicia MariaDB, importa o SQL na primeira inicialização e cria/actualiza o administrador usando as variáveis `ADMIN_*`.

4. Abra `http://localhost:8000/public/index.php`. A administração fica em `http://localhost:8000/admin/login.php`, usando `ADMIN_EMAIL` e `ADMIN_PASSWORD` configurados no `.env`.

   No exemplo, o acesso demonstrativo (`DEMO_ADMIN_EMAIL` e `DEMO_ADMIN_PASSWORD`) é público e criado separadamente. `SHOW_DEMO_CREDENTIALS=true` apresenta-o apenas fora de produção; defina-o como `false` e `APP_ENV=production` em ambientes institucionais. Nunca reutilize as credenciais de demonstração em produção.

Para parar os serviços:

```sh
docker compose down
```

Para apagar também os dados locais da base:

```sh
docker compose down -v
```

> `docker compose down -v` elimina permanentemente os dados do volume local MariaDB. Não execute se precisar conservar as pré-candidaturas.

### Base de dados já existente

O ficheiro `database/imetro_admissions.sql` só é importado automaticamente quando o volume MariaDB é criado pela primeira vez. Para instalações existentes, faça primeiro uma cópia de segurança e reveja `database/migrations/2026-12-01-align-institutional-content.sql`. A migração não elimina cursos nem pré-candidaturas: desactiva apenas os registos demonstrativos identificados e acrescenta os cursos institucionais em falta.

### Execução sem Docker

Instale PHP 8.3 com `pdo_mysql` e `mbstring`, e MySQL/MariaDB. Configure no ambiente do PHP `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `ADMIN_NAME`, `ADMIN_EMAIL` e `ADMIN_PASSWORD`. O utilizador SQL precisa de poder criar a base `imetro_admissions` definida no ficheiro. Importe `database/imetro_admissions.sql`, crie a conta através da CLI com `php database/create-admin.php` e sirva a raiz do projecto com `php -S localhost:8000`. No Docker Compose, a criação é executada por `./start.sh` ou manualmente com `docker compose exec -T web php database/create-admin.php`. O script de criação administrativa recusa pedidos HTTP.

## Backoffice

- `admin/login.php`: autenticação de administradores.
- `admin/index.php`: indicadores e últimas pré-candidaturas.
- `admin/cursos.php`: criar, editar, remover e publicar/despublicar cursos.
- `admin/noticias.php`: criar, editar, remover e publicar/despublicar notícias.
- `admin/eventos.php`: criar, editar, remover e publicar/despublicar eventos.
- `admin/candidaturas.php`: pesquisar, filtrar por curso e alterar o estado administrativo.

As operações administrativas requerem sessão autenticada e token CSRF. As submissões e conteúdos deste protótipo são demonstrativos.

## Conta administrativa demonstrativa

- URL: `http://localhost:8000/admin/login.php`
- Configure `ADMIN_EMAIL` e `ADMIN_PASSWORD` no ficheiro `.env`.
- Execute `./start.sh` para criar ou actualizar a conta local.

Altere todas as palavras-passe antes de publicar o protótipo num ambiente partilhado.
