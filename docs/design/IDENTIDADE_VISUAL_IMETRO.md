# Identidade visual do IMETRO

Observação realizada em 1 de dezembro de 2026. A referência visual foi o website institucional, não as páginas antigas de requisitos do ano lectivo 2025/2026.

## Páginas e evidência consultadas

- [Homepage com www](http://www.imetroangola.com/) e [homepage sem www](http://imetroangola.com/): ambas serviram a mesma identidade visual e conteúdo de admissão por HTTP.
- A variante HTTPS com `www` não carregou no navegador durante a inspecção; por isso, as fontes e ligações oficiais foram verificadas na versão HTTP efectivamente apresentada.
- [Página de licenciaturas antiga](http://www.imetroangola.com/licenciaturas.html): apresenta requisitos e taxas de 2025/2026. Esses valores não foram reutilizados como válidos para 2026/2027.
- [Detalhe de Engenharia Civil](http://www.imetroangola.com/Engenharia-Civil.html) e [página de boas-vindas](http://www.imetroangola.com/bemvindo.html): consultadas para comparar conteúdos e identificar páginas antigas.
- [Edital de acesso](http://www.imetroangola.com/Editaldoexame.pdf), [manual do exame](http://www.imetroangola.com/manualdoexame.pdf), [SISA](https://sisa.unimetro.org/viewCandidaturaOnlineAviso) e [WhatsApp institucional](https://wa.me/244997438199): ligações encontradas na homepage.

## Tipografia observada

Os estilos computados da homepage mostraram:

| Uso | Família | Peso/tamanho observado |
|---|---|---|
| Texto geral, navegação e formulários | Poppins | 400, 16 px; altura de linha computada de 26,4 px |
| Títulos de secção | Fraunces | 700; `h2` da área de destaque medido em 43,8 px no viewport do navegador |
| Títulos de cartões de cursos | Fraunces | 700; 18,4 px medidos |
| Ligações dos cartões | Poppins | 600; 14,4 px medidos |

O HTML institucional carrega Fraunces 600/700 e Poppins 400/500/600/700 via Google Fonts. O navegador também carregou o CSS do Font Awesome 6.4.0. Os ficheiros de fonte são servidos pelo fornecedor; não foi encontrado um pacote local WOFF/WOFF2 no repositório institucional consultado.

## Cores e componentes

Valores declarados na folha de estilos institucional e conferidos com estilos computados:

| Token/elemento | Valor |
|---|---|
| Azul profundo do cabeçalho | `#082F55` |
| Azul médio | `#0B4F8A` |
| Azul oceano para acções/ícones | `#0077BE` |
| Amarelo torrado/detalhe institucional | `#DAA520` |
| Amarelo claro | `#F7EBC4` |
| Texto principal | `#0F1A2A` |
| Fundo neutro | `#F4F7FA` |
| Linha/borda | `#E1E8F0` |
| Texto secundário | `#5A6678` |
| Fundo do rodapé | `#061F39` |

- Cabeçalho: fundo azul profundo, linha dourada inferior de 3 px; altura definida em 76 px no CSS desktop. A renderização observada a 876 px de largura tinha 68 px.
- A imagem institucional é exibida com cerca de 54 px de altura no cabeçalho; a barra desktop usa content container até 1240 px.
- O conteúdo principal usa containers até 1200 px.
- Cartão de curso: fundo branco, linha `#E1E8F0`, raio de 14 px; tamanho medido de 370 × 185 px no viewport de 876 px.
- Ligações rápidas da homepage: raio de 18 px e sombra azul difusa. O botão principal usa `#DAA520`; os links e ícones usam `#0077BE`.
- O menu desktop inclui dropdown de licenciaturas com categorias. A folha carrega um menu compacto para larguras menores; o portal mantém menu acessível por botão.
- O rodapé institucional usa azul muito escuro e ligações para SISA, investigação e outros canais.

## Logótipo e ícones

- O logótipo público encontrado é [logo-imetro-original.png](../../assets/images/identidade/logo-imetro-original.png), copiado sem edição de `http://www.imetroangola.com/fotos/logo.png`.
- Dimensão de origem: 283 × 235 px, PNG RGBA. Não foi encontrado SVG original público; o PNG foi preservado, sem redesenho ou conversão.
- A homepage institucional usa ícones Font Awesome 6.4.0, incluindo ícones de cursos e contactos. Não foram localizados SVGs oficiais separados para cada curso; os ícones do catálogo no portal usam a mesma família carregada da CDN.

## Conteúdo institucional confirmado e discrepâncias

- Nome: Instituto Superior Politécnico Metropolitano de Angola.
- Inscrição oficial: SISA, em `https://sisa.unimetro.org/viewCandidaturaOnlineAviso`.
- Contactos apresentados na homepage: Morro Bento, Luanda, Angola; `+244 997 438 199`; `Imetroangola17@gmail.com`; WhatsApp `https://wa.me/244997438199`.
- A homepage mostra 12 cartões de licenciatura; o formulário oficial ligado à homepage apresenta 13 opções, incluindo Ciências da Computação, ausente do bloco de cartões.
- O catálogo pedido no briefing agrega 6 cursos em Ciências Tecnológicas e Engenharia, 4 em Ciências Económicas e Gestão e 3 na Área de Ciências Sociais. A fonte usa “Ciências Sociais” como área, não como departamento.
- A ligação do edital é publicada na homepage, mas o ano lectivo e a validade não foram confirmados nesta inspecção. O portal mantém a ligação e pede confirmação no documento/SISA; não apresenta taxas, calendário ou requisitos de 2025/2026 como actuais.
- O formulário de pré-candidatura do projecto permanece demonstrativo e não substitui nem envia dados ao SISA.

## Aplicação ao portal

As cores, fontes, cabeçalho, logótipo e família de ícones observados foram aplicados aos ecrãs públicos e administrativos. A navegação do portal adapta-se ao processo de admissão; a ligação `portalimetro` do site institucional não foi alterada. URLs de produção não autorizadas não foram configuradas.
