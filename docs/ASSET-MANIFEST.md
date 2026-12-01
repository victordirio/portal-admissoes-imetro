# Inventário de imagens e marcas

Os ficheiros originais recebidos são preservados nos caminhos e com os nomes fornecidos dentro de `imagens/`. Para entrega na página, foram criadas cópias WebP na pasta `assets/images/fotografias/`, com o mesmo nome-base, mantendo a resolução original e qualidade WebP 82. O HTML usa `picture` para preferir WebP e mantém o original como alternativa.

## Logótipo institucional

| Ficheiro | Dimensão | Estado | Utilização |
|---|---:|---|---|
| `assets/images/identidade/logo-imetro-original.png` | 283 × 235 px | Disponível; PNG original sem alterações | Cabeçalho público, homepage e acesso administrativo |

O original continua preservado e não foi convertido nem duplicado.

## Fotografias disponíveis e integradas

| Original (mantido) | Dimensões | Cópia optimizada | Página/secção de utilização |
|---|---:|---|---|
| `imagens/campus/campus-imetro-principal.jpg` | 1726 × 911 | `assets/images/fotografias/campus-imetro-principal.webp` | Homepage, hero |
| `imagens/campus/campus-imetro-patio-central.jpg` | 1365 × 768 | `assets/images/fotografias/campus-imetro-patio-central.webp` | Homepage, campus e instalações |
| `imagens/campus/campus-imetro-instalacoes.jpg` | 1376 × 768 | `assets/images/fotografias/campus-imetro-instalacoes.webp` | Homepage, espaços de aprendizagem |
| `imagens/estudantes/estudantes-vida-academica.jpg` | 2048 × 1365 | `assets/images/fotografias/estudantes-vida-academica.webp` | Homepage, vida académica |
| `imagens/estudantes/estudantes-sala-aula.jpg` | 2048 × 1365 | `assets/images/fotografias/estudantes-sala-aula.webp` | Homepage, vida académica |
| `imagens/estudantes/estudantes-estudo-grupo.jpg` | 2048 × 1365 | `assets/images/fotografias/estudantes-estudo-grupo.webp` | Homepage, vida académica |
| `imagens/laboratorios/laboratorio-informatica.jpg` | 1376 × 768 | `assets/images/fotografias/laboratorio-informatica.webp` | Homepage, espaços de aprendizagem |
| `imagens/laboratorios/laboratorio-aulas-praticas.jpg` | 1376 × 768 | `assets/images/fotografias/laboratorio-aulas-praticas.webp` | Homepage, espaços de aprendizagem |
| `imagens/admissoes/admissoes-atendimento-candidatos.jpg` | 1920 × 1080 | `assets/images/fotografias/admissoes-atendimento-candidatos.webp` | Processo de admissão, informação para candidatos |
| `imagens/admissoes/admissoes-sessao-informativa.jpg` | 1474 × 2048 | `assets/images/fotografias/admissoes-sessao-informativa.webp` | Processo de admissão, material informativo para consulta |
| `imagens/eventos/evento-graduacao.jpg` | 1365 × 2048 | `assets/images/fotografias/evento-graduacao.webp` | Homepage, vida académica |
| `imagens/noticias/noticia-atividade-academica.jpg` | 968 × 1280 | `assets/images/fotografias/noticia-atividade-academica.webp` | Homepage, destaques académicos |
| `imagens/eventos/evento-conferencia.jpg` | 2048 × 1365 | `assets/images/fotografias/evento-conferencia.webp` | Notícias, destaques institucionais |
| `imagens/noticias/noticia-projeto-institucional.jpg` | 2048 × 2048 | `assets/images/fotografias/noticia-projeto-institucional.webp` | Notícias, destaques institucionais |

**Nota sobre o formato de origem:** `campus-imetro-principal.jpg` tem conteúdo PNG apesar da extensão `.jpg`. O nome original foi mantido como acordado; a versão WebP é válida e usada pelo navegador.

**Nota sobre o conteúdo:** `admissoes-sessao-informativa.jpg` apresenta uma página textual, não uma fotografia de uma sessão. Foi preservada e é apresentada como material informativo, sem afirmar que mostra um evento.

As fotografias abaixo da primeira secção são carregadas com `loading="lazy"` e `decoding="async"`. Cada imagem declara dimensões intrínsecas e usa um enquadramento responsivo com `object-fit: cover`.

## Imagens ainda em falta

| Ficheiro esperado | Estado |
|---|---|
| `campus-imetro-fachada.jpg` | Ainda não existe no projecto |
| 13 fotografias específicas para licenciaturas | Ainda não fornecidas; os cartões mantêm os ícones institucionais actuais |
| `logo-imetro-horizontal.svg` e `logo-imetro-simbolo.svg` | Não encontrados; o PNG original continua a ser usado |

Não foram usadas imagens inventadas, de stock, nem fotografias de cursos diferentes. As secções de campus, vida académica, admissão, notícias e eventos usam apenas os ficheiros oficiais disponíveis.
