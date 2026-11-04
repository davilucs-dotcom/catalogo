# Catálogo de Alianças e Joias

Vitrine responsiva em PHP e MySQL para apresentar joias sob encomenda e receber pedidos de orçamento pelo WhatsApp. Não há carrinho nem pagamento online.

## Requisitos

- PHP 8.0+ com extensões `pdo_mysql`, `fileinfo` e `iconv` (compatível com o PHP 8.0.30 do XAMPP instalado)
- MySQL 8.0+ (ou MariaDB compatível)
- Apache compatível com `.htaccess` ou servidor PHP embutido para desenvolvimento

## Estrutura

```text
assets/
  css/style.css
  images/                # fotos de demonstração e criações do ateliê
  js/app.js
admin/
  index.php              # painel e listagem de produtos
  login.php
  logout.php
  produto-form.php       # criação e edição
  produto-delete.php
config/database.php
includes/
  bootstrap.php
  functions.php
  header.php
  footer.php
  picture.php             # imagens responsivas com WebP e fallback JPEG
  whatsapp-float.php
uploads/                 # imagens enviadas no painel
database/schema.sql
index.php
catalogo.php
produto.php
create-admin.php         # criação segura do primeiro usuário (CLI)
```

## Instalação local

1. Crie o banco e as tabelas importando `database/schema.sql`.
2. Configure as variáveis de ambiente `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` e `WHATSAPP_NUMBER`. O telefone deve conter código do país e DDD, somente números. O número informado para testes já está configurado como `5594981131869` (55 + 94 + número local); sem variável de ambiente, esse será o número usado pelos links do WhatsApp. Se escolher outro `DB_NAME`, ajuste também o nome do banco no início de `database/schema.sql`.
3. Crie um usuário administrador pelo PowerShell:

   ```sh
   $env:ADMIN_PASSWORD='uma-senha-forte-com-12-caracteres-ou-mais'; & 'C:\xampp\php\php.exe' create-admin.php admin; Remove-Item Env:\ADMIN_PASSWORD
   ```

   Troque o exemplo por uma senha sua com pelo menos 12 caracteres. Execute o comando a partir da pasta do projeto.
4. Garanta permissão de escrita na pasta `uploads/` para o usuário do servidor web.
5. Para usar o XAMPP, inicie Apache e MySQL no XAMPP Control Panel e coloque ou aponte o projeto para a pasta `C:\xampp\htdocs\catalogo`. Importe `database/schema.sql` pelo phpMyAdmin (`http://localhost/phpmyadmin`). Com a configuração padrão, o site estará em `http://localhost/catalogo/`.

   Como alternativa, se o PHP já estiver no PATH e o MySQL rodando, inicie o servidor local:

   ```sh
   php -S 127.0.0.1:8000
   ```

6. Acesse `http://127.0.0.1:8000`; o painel fica em `/admin/`.

Para produção, use HTTPS, defina credenciais fortes nas variáveis de ambiente, desabilite a listagem de diretórios e configure o servidor para impedir a execução de scripts dentro de `uploads/`. O `.htaccess` incluído também bloqueia execução/listagem no Apache.

## Funcionalidades

- Página inicial com proposta de valor, processo em etapas, galeria do ateliê e dúvidas frequentes.
- Catálogo com filtros por categoria e material em botões fáceis de usar no celular.
- Página de produto com galeria ampliável, navegação por toque, descrição técnica, seleção de aro para anéis e alianças e orçamento no WhatsApp com link da peça.
- Acessibilidade básica com link para pular ao conteúdo, navegação por teclado e suporte a preferência por movimento reduzido.
- Imagens locais em WebP com fallback JPEG e metadados para compartilhamento social.
- Painel com autenticação, proteção CSRF e operações de criação, leitura, edição e exclusão de produtos.
- Upload de imagens limitado a JPEG, PNG e WebP, com verificação MIME e tamanho máximo de 5 MB por imagem. A galeria aceita várias fotos.

O preço é apenas estimativo; o orçamento final deve ser confirmado pelo atendimento. As fotos demonstrativas dos produtos iniciais vêm do Unsplash. A galeria da página inicial usa as fotos locais otimizadas em `assets/images/`; adicione ou substitua os arquivos nessa pasta e atualize as referências em `index.php` para trocar essa seleção.

“Alma Joias” é um nome provisório usado no layout. Substitua pelo nome e pela identidade do seu negócio antes de publicar.
