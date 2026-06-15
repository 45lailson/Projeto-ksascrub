# KSA Scrubs — catálogo profissional com categorias

Projeto em PHP 8, MySQL, JavaScript, HTML5 e Bootstrap 5 local. Não depende de CDN.

## Categorias disponíveis

A mesma estrutura de CRUD atende três vitrines separadas:

- Scrubs
- Jalecos
- Crocs

Os produtos continuam armazenados na tabela `scrubs` para preservar compatibilidade com instalações anteriores. A coluna `product_category` identifica a categoria de cada item.

## Landing page

- hero responsivo;
- vitrine visual por categoria;
- busca instantânea;
- filtro por categoria, cor, tamanho e destaque;
- ordenação por nome ou destaque;
- paginação com 3, 6 ou 9 itens por página;
- carrossel de fotos;
- zoom em tela cheia;
- fotos exibidas com `object-fit: contain` para preservar o enquadramento;
- animações leves com CSS e `IntersectionObserver`;
- respeito a `prefers-reduced-motion`;
- botão compacto do WhatsApp no celular.

## Painel administrativo

- dashboard com indicadores gerais e por categoria;
- páginas separadas no menu para Scrubs, Jalecos e Crocs;
- CRUD completo reutilizado pelas três categorias;
- cores e tamanhos reutilizáveis;
- múltipla seleção de cores e tamanhos;
- upload múltiplo de fotos;
- remoção de uma foto escolhida por engano antes de salvar;
- exclusão individual de fotos já cadastradas;
- logo pública e logo administrativa configuráveis;
- CRUD de administradores;
- login responsivo.

## Uploads

- JPG, JPEG ou PNG;
- máximo de 5 MB por imagem;
- máximo de 10 imagens por produto;
- validação JavaScript e PHP;
- MIME real validado com `finfo`;
- conteúdo validado com `getimagesize()`;
- nomes aleatórios gerados com `random_bytes()`.

## Instalação nova

Revise primeiro `config/database.php`. Por padrão, a conexão utiliza:

```php
'host' => getenv('DB_HOST') ?: '127.0.0.1',
'port' => getenv('DB_PORT') ?: '3306',
'name' => getenv('DB_NAME') ?: 'ksa_scrubs',
'user' => getenv('DB_USER') ?: 'root',
'pass' => getenv('DB_PASS') ?: '',
```

Depois importe:

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

Inicie na pasta do projeto:

```bash
php -S localhost:4800 -t .
```

Acesse:

```text
Landing page: http://localhost:4800/
Primeiro admin: http://localhost:4800/setup/create-admin.php
Login:         http://localhost:4800/login.php
Diagnóstico:   http://localhost:4800/scripts/check.php
```

## Atualizar uma instalação anterior

Faça backup de:

```text
config/database.php
uploads/scrubs/
uploads/branding/
```

Substitua os arquivos e execute:

```bash
php scripts/atualizar-banco.php
```

O script:

- mantém produtos antigos;
- classifica produtos antigos como `scrub`;
- cria as estruturas de cores e tamanhos ausentes;
- adiciona a coluna `scrubs.product_category`;
- adiciona o índice de categoria;
- preserva os dados existentes.

Também existe a migration isolada:

```bash
mysql -u root -p < database/migrations/003_add_product_categories.sql
```

## Rotas administrativas

```text
/admin/scrubs/index.php?type=scrub
/admin/scrubs/index.php?type=jaleco
/admin/scrubs/index.php?type=crocs
/admin/catalog-options/index.php
/admin/settings.php
```

Também existem atalhos:

```text
/admin/jalecos/index.php
/admin/crocs/index.php
```

## Docker

Quando PHP e MySQL estiverem na mesma rede Docker, use a variável de ambiente:

```bash
DB_HOST=db
```

Ao executar PHP diretamente na máquina local, use:

```bash
DB_HOST=127.0.0.1
```

## Validação da estrutura

```bash
php scripts/verificar-estrutura.php
```

Todos os assets principais são locais e recebem versão automática na URL para evitar cache antigo.
