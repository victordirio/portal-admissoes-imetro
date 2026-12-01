# Inventário de imagens e marcas

Os ficheiros de imagem ficam em `assets/images/`, junto dos restantes assets da aplicação, sem criar uma segunda pasta de assets na raiz. Os SVGs originais devem ser mantidos como SVG quando fornecidos.

| Ficheiro recomendado | Pasta | Utilização | Dimensão/proporção recomendada | Desktop/mobile | Estado |
|---|---|---|---|---|---|
| `logo-imetro-original.png` | `assets/images/identidade/` | Cabeçalho, rodapé e identificação institucional | Original 283 × 235 px; preservar proporção | Uma versão responsiva | Já existe; original PNG copiado do website institucional, sem alterações |
| `logo-imetro-horizontal.svg` | `assets/images/identidade/` | Variante horizontal do cabeçalho, caso seja fornecida | SVG vectorial; viewBox horizontal | Uma versão | Aguarda envio; não encontrada no website consultado |
| `logo-imetro-simbolo.svg` | `assets/images/identidade/` | Favicon e aplicações compactas, caso seja fornecido | SVG vectorial quadrado | Uma versão | Aguarda envio; não encontrada no website consultado |
| `campus-imetro-principal.webp` | `assets/images/campus/` | Imagem institucional da homepage | 16:9, mínimo recomendado 1600 × 900 px | Desktop e crop mobile | Aguarda envio; nenhuma fotografia local |
| `campus-imetro-institucional.webp` | `assets/images/campus/` | Apresentação da instituição | 4:3, mínimo recomendado 1200 × 900 px | Desktop e crop mobile | Aguarda envio |
| `curso-engenharia-civil.webp` | `assets/images/cursos/` | Detalhe de Engenharia Civil | 4:3, mínimo recomendado 1200 × 900 px | Desktop e crop mobile | Aguarda envio |
| `curso-ciencias-computacao.webp` | `assets/images/cursos/` | Detalhe de Ciências da Computação | 4:3, mínimo recomendado 1200 × 900 px | Desktop e crop mobile | Aguarda envio |
| `curso-{slug}.webp` | `assets/images/cursos/` | Imagem de cada licenciatura, quando autorizada | 4:3, mínimo recomendado 1200 × 900 px | Desktop e crop mobile | Aguarda confirmação e envio para cada curso |
| `evento-{slug}.webp` | `assets/images/eventos/` | Notícia ou evento oficial publicado | 16:9, mínimo recomendado 1200 × 675 px | Desktop e crop mobile | Aguarda envio; não usar fotografias aleatórias |
| `admissoes-{slug}.webp` | `assets/images/admissoes/` | Editais, campanhas ou informação de admissão autorizada | 16:9, mínimo recomendado 1200 × 675 px | Desktop e crop mobile | Aguarda envio |

Não foram adicionadas fotografias de stock nem imagens geradas. A interface funciona sem depender das imagens pendentes. Ícones de licenciaturas são servidos pelo Font Awesome 6.4.0, a mesma família de ícones carregada pelo website institucional; não substituem fotografias de cursos ou campus.
