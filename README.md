# Portal de Admissões IMETRO

> **Aviso:** Este projecto é um protótipo académico, exclusivamente para apresentação. Não está integrado com os sistemas do IMETRO e não aceita candidaturas oficiais. Utilize apenas dados fictícios; não publique nem utilize este portal para inscrições reais.

Portal académico desenvolvido para a disciplina de Programação Web I. Este projecto reúne informação sobre cursos e admissões e demonstra, de ponta a ponta, um fluxo de candidatura aos exames de acesso e a sua gestão administrativa.

## A. Apresentação

Quem procura estudar no IMETRO pode consultar os cursos, ler informações sobre o processo de admissão, acompanhar notícias e eventos e percorrer um fluxo de candidatura de exemplo. Os registos são armazenados apenas na base de dados da aplicação e não são enviados ao IMETRO nem a sistemas oficiais.

O administrador entra no backoffice para gerir cursos, notícias e eventos, consultar candidaturas e actualizar o estado de cada registo.

## B. Tecnologias utilizadas

| Tecnologia | Utilização neste projecto |
|---|---|
| HTML5 | Estrutura das páginas e dos formulários. |
| CSS3 | Apresentação visual e adaptação a diferentes ecrãs. |
| JavaScript | Interacções do menu, formulários e candidatura demonstrativa. O projecto não depende de jQuery. |
| PHP 8.3 | Páginas dinâmicas, validação e operações do backoffice. |
| MariaDB 11 (compatível com MySQL) | Guarda cursos, notícias, eventos, administradores e candidaturas. |
| Apache | Serve as páginas PHP e aplica as regras de acesso do projecto. |
| Docker e Docker Compose V2 | Executam Apache/PHP e MariaDB sem instalação manual desses serviços. |

## C. Requisitos

- Docker Desktop ou Docker Engine em execução.
- Docker Compose V2, disponível pelo comando `docker compose`.
- Um navegador actualizado.
- Ligação à Internet na primeira execução, para descarregar as imagens Docker.

Com Docker, não é necessário instalar PHP, Apache ou MySQL/MariaDB manualmente. A tipografia e os ícones carregados de serviços externos podem precisar de Internet no navegador.

## D. Como instalar

### 1. Descarregar e abrir o projecto

Na página do repositório, escolha **Code > Download ZIP**, extraia o ficheiro e abra um terminal na pasta extraída, onde se encontram `compose.yaml` e `Dockerfile`.

Também pode clonar o repositório:

```sh
git clone https://github.com/victordirio/portal-admissoes-imetro.git
cd portal-admissoes-imetro
```

### 2. Criar e configurar o ambiente local

Linux ou macOS:

```sh
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Abra `.env` num editor de texto. Para uma demonstração local, os valores do exemplo já permitem arrancar. Se alterar `DB_PASSWORD`, actualize `MARIADB_PASSWORD` para o mesmo valor. Defina também palavras-passe próprias para `MARIADB_ROOT_PASSWORD` e `ADMIN_PASSWORD`; a palavra-passe administrativa deve ter pelo menos 8 caracteres. Os valores do exemplo são apenas demonstrativos e não devem ser usados num servidor público.

### 3. Validar e iniciar os serviços

Os comandos seguintes são iguais no terminal Linux/macOS e no Windows PowerShell:

```sh
docker compose config -q
docker compose up -d --build
docker compose ps
```

O primeiro comando valida a configuração sem imprimir os valores das variáveis. O segundo constrói a imagem da aplicação e inicia Apache/PHP e MariaDB. O serviço web aguarda que a verificação de saúde da base de dados passe.

Na saída de `docker compose ps`, confirme que `database` está `healthy` e `web` está `running`. Se a base ainda estiver a inicializar, aguarde alguns segundos e consulte:

```sh
docker compose logs --tail=50 database
docker compose logs --tail=50 web
```

### 4. Criar a conta administrativa

Depois de `database` estar `healthy` e `web` estar `running`, execute:

```sh
docker compose exec -T web php database/create-admin.php
```

O script lê `ADMIN_NAME`, `ADMIN_EMAIL` e `ADMIN_PASSWORD` do `.env`, cria ou actualiza essa conta e, quando a demonstração está activa, cria também a conta demonstrativa. Pode voltar a executar o comando para actualizar a palavra-passe administrativa.

## E. Inicialização da base de dados

No primeiro arranque com um volume Docker vazio, a imagem MariaDB executa `database/imetro_admissions.sql`. Esse ficheiro cria as tabelas e insere três departamentos, treze cursos e registos demonstrativos de notícias e eventos. As notícias e os eventos que não representam informação institucional confirmada estão inactivos.

A conta administrativa não é criada pelo SQL: é criada separadamente pelo comando `docker compose exec -T web php database/create-admin.php`, indicado acima. O Compose mantém os dados no volume `database_data`. Em arranques seguintes, o SQL de inicialização não é importado outra vez; os dados existentes são preservados. Para alterar a estrutura ou os dados de uma instalação existente, faça primeiro uma cópia de segurança e consulte as instruções em [`database/migrations/README.md`](database/migrations/README.md).

## F. Acesso ao portal

O Compose publica a aplicação na porta local **8000**, ligada apenas à própria máquina:

- Portal público: <http://localhost:8000/public/index.php>
- Backoffice: <http://localhost:8000/admin/index.php>
- Autenticação administrativa: <http://localhost:8000/admin/login.php>
- Cursos: <http://localhost:8000/public/cursos.php>
- Candidatura: <http://localhost:8000/public/precandidatura.php>

## G. Credenciais demonstrativas

Com o `.env.example` sem alterações e `SHOW_DEMO_CREDENTIALS=true`, ficam disponíveis localmente:

| Conta | Email | Palavra-passe |
|---|---|---|
| Administrador configurado | `admin@imetro.demo` | `change-this-admin-password` |
| Administrador de demonstração | `demo@imetro.demo` | `IMETRO-Demo-Only-2026` |

São credenciais públicas, destinadas exclusivamente à demonstração académica local. Altere-as antes de qualquer utilização partilhada e nunca as reutilize em produção. Se mudar os valores no `.env`, volte a executar o comando de criação da conta.

## H. Funcionalidades disponíveis

**Portal público**

- Consulta e pesquisa de licenciaturas e respectivos detalhes.
- Informação sobre o processo de admissão e documentação institucional.
- Candidatura demonstrativa aos exames de acesso, com validação por etapas e gravação local.
- Consulta de notícias e eventos publicados.
- Contactos institucionais e ligações para serviços externos.

**Backoffice**

- Autenticação administrativa protegida por sessão.
- Criação, edição, publicação e remoção de cursos.
- Gestão de notícias e eventos.
- Consulta e pesquisa de candidaturas.
- Actualização do estado das candidaturas.

## I. Encerrar e voltar a iniciar

Para parar os containers sem apagar os dados:

```sh
docker compose down
```

Para voltar a iniciar os serviços:

```sh
docker compose up -d
docker compose ps
```

`docker compose down -v` também remove o volume `database_data` e apaga os dados locais da base de dados. Só o execute se pretender começar de novo e não precisar das candidaturas guardadas.

## J. Solução de problemas

- **O Docker não está iniciado:** abra o Docker Desktop ou inicie o Docker Engine e repita `docker compose ps`.
- **A porta 8000 está ocupada:** em `compose.yaml`, altere apenas a porta do lado esquerdo de `127.0.0.1:8000:80`, por exemplo para `127.0.0.1:8080:80`. Volte a executar `docker compose up -d` e use `http://localhost:8080`.
- **A base de dados ainda está a inicializar:** aguarde que `database` fique `healthy` em `docker compose ps`; consulte `docker compose logs --tail=100 database`.
- **Erro de ligação à base de dados:** confirme que `DB_PASSWORD` e `MARIADB_PASSWORD` têm o mesmo valor em `.env`. Se alterar o ficheiro, recrie os serviços com `docker compose up -d`.
- **Erro de autenticação:** confirme `ADMIN_EMAIL` e `ADMIN_PASSWORD` em `.env` e execute novamente `docker compose exec -T web php database/create-admin.php`.
- **Um container termina ou não inicia:** consulte `docker compose ps -a` e `docker compose logs --tail=100`. Depois de corrigir a causa, tente `docker compose up -d --build`.
- **Precisa de reinicializar os dados:** `docker compose down -v` elimina as candidaturas e os restantes dados do volume. Faça uma cópia antes se precisar deles.

## K. Documentação adicional

- [Relatório técnico (PDF)](docs/relatorios/RELATORIO_TECNICO_IMETRO.pdf)
- [Sitemap do portal](docs/arquitetura/SITEMAP.svg)
- [Descrição do produto](docs/arquitetura/PRODUCT.md)
- [Design do portal](docs/design/DESIGN.md)
- [Identidade visual](docs/design/IDENTIDADE_VISUAL_IMETRO.md)
- [Inventário de imagens](docs/design/ASSET-MANIFEST.md)
- [Relatório de validação da Fase 2](docs/auditorias/RELATORIO-VALIDACAO-FASE2.md)
- [Instruções de migração da base de dados](database/migrations/README.md)

## Novas operações

- Execute `docker compose exec -T web php database/process-notifications.php` para processar a fila de notificações. Active `NOTIFICATION_ENABLED=true` no `.env`.
- Em Windows PowerShell, execute `.\scripts\backup-database.ps1` para criar uma cópia da base de dados em `backups/`.
- Para restaurar uma cópia: `.\scripts\restore-database.ps1 -BackupFile .\backups\imetro-AAAAMMdd-HHmmss.sql`.
- Execute `docker compose exec -T web php database/purge-expired-data.php` para apagar candidaturas demonstrativas após o período configurado em `DATA_RETENTION_DAYS`.
- O administrador pode exportar candidaturas demonstrativas em CSV e tratar pedidos de exportação ou eliminação em Privacidade.
- O proprietário pode criar contas administrativas, desactivar contas e consultar a auditoria das ações críticas.

## Segurança e ficheiros locais

O ficheiro `.env` contém configurações locais e está excluído do Git e do contexto Docker; não o partilhe nem o adicione ao repositório. O ficheiro versionado `.env.example` contém apenas valores demonstrativos. Antes de publicar o portal num servidor, configure credenciais próprias, desactive as credenciais de demonstração e reveja a configuração de produção.
