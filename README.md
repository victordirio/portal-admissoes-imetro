# Portal de Admissões IMETRO

Versão 1.0.0 — protótipo académico PHP/MySQL implementado para a disciplina de Programação Web I no IMETRO.

## Apresentação

- **Instituição:** Instituto Tecnológico do Imetro (IMETRO)
- **Disciplina:** Programação Web I
- **Objectivo:** permitir a consulta pública da oferta educativa e a submissão de pré-candidaturas, além de disponibilizar um backoffice para gerir cursos, notícias, eventos e candidaturas.
- **Tecnologias:** HTML5, CSS3, JavaScript, PHP 8.3, MySQL/MariaDB, Apache, Docker e Docker Compose.

## Funcionalidades

- Página inicial, catálogo de cursos, detalhes de curso e contactos.
- Processo de pré-candidatura em cinco etapas com validação, token CSRF e persistência em MariaDB.
- Login administrativo protegido por sessão.
- Dashboard e gestão de cursos, notícias, eventos e candidaturas.
- Pesquisa e filtros de candidaturas e alteração do estado administrativo.
- Design responsivo, JavaScript acessível e configuração Apache para bloquear ficheiros e directórios internos.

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

Requisitos:

- Docker Engine ou Docker Desktop iniciado.
- Docker Compose V2 (`docker compose`).
- Git opcional.
- Ligação à Internet na primeira execução para descarregar as imagens PHP/Apache e MariaDB.

1. Descompacte o ZIP e abra um terminal na pasta principal `PORTAL_ADMISSOES_IMETRO_V1.0.0`.
2. Na raiz do projecto, copie o exemplo:

   ```sh
   cp .env.example .env
   ```

3. Confirme as configurações demonstrativas em `.env`. `DB_PASSWORD` e `MARIADB_PASSWORD` têm de ser iguais. Use valores próprios em `MARIADB_ROOT_PASSWORD` e `ADMIN_PASSWORD`.
4. Valide a configuração antes de iniciar:

   ```sh
   docker compose config
   ```

5. Construa e inicie os serviços:

   ```sh
   docker compose up -d --build
   ./start.sh
   ```

   `./start.sh` cria ou actualiza o administrador usando `ADMIN_*` e pode ser executado após os containers terem arrancado.
6. Aguarde a saúde da base e confirme o estado:

   ```sh
   docker compose ps
   docker compose logs --tail=100 database
   docker compose logs --tail=100 web
   ```

   Os serviços podem demorar alguns segundos após `docker compose up`. Não continue até que o container `database` esteja `healthy`.

### Endereços e acesso

- Portal público: `http://127.0.0.1:8000/public/index.php`
- Catálogo de cursos: `http://127.0.0.1:8000/public/cursos.php`
- Pré-candidatura: `http://127.0.0.1:8000/public/precandidatura.php`
- Backoffice/login: `http://127.0.0.1:8000/admin/login.php`

No exemplo, as credenciais locais são exclusivamente demonstrativas:

- **Administrador:** `admin@imetro.demo` / `change-this-admin-password`
- **Administrador de demonstração:** `demo@imetro.demo` / `IMETRO-Demo-Only-2026`

Altere todas as palavras-passe antes de publicar o protótipo num ambiente partilhado. Nunca reutilize estas credenciais em produção.

Para parar os serviços:

```sh
docker compose down
```

Para apagar também os dados locais da base:

```sh
docker compose down -v
```

> `docker compose down -v` elimina permanentemente os dados do volume local MariaDB. Não execute se precisar conservar as pré-candidaturas.

Para reiniciar e consultar os logs:

```sh
docker compose up -d
docker compose logs -f
```

### Solução de problemas

- **Porta 8000 ocupada:** interrompa o processo que usa a porta ou altere `127.0.0.1:8000:80` no `compose.yaml` para outra porta local, por exemplo `127.0.0.1:8080:80`.
- **Docker não iniciado:** inicie Docker Engine/Docker Desktop e repita `docker compose ps`.
- **MariaDB ainda indisponível:** aguarde o estado `healthy`, depois execute `docker compose logs database`.
- **Erro de ligação MySQL:** confirme que `DB_PASSWORD` e `MARIADB_PASSWORD` são iguais e recrie os containers após corrigir `.env`.
- **Credenciais administrativas inválidas:** confirme `ADMIN_EMAIL` e `ADMIN_PASSWORD` em `.env`, recrie o administrador com `docker compose exec -T web php database/create-admin.php` e faça logout/login novamente.
- **Falha na inicialização:** execute `docker compose down`, `docker compose up -d --build` e consulte `docker compose logs`.
- **Ambiente demonstrativo novo:** execute `docker compose down -v` apenas após confirmar que não deseja conservar os dados locais e depois repita `docker compose up -d --build`.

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

## Identificação académica pendente

Os dados seguintes ainda não constam da documentação e devem ser confirmados pelo grupo antes da submissão ao professor:

- Nome completo dos estudantes: `Por confirmar`
- Grupo: `Por confirmar`
- Turma: `Por confirmar`
- Período lectivo: `Por confirmar`
