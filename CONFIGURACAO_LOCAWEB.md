# Configuração do Servidor Locaweb

## Dados do Servidor

- **Domínio:** macd.pageup.net.br
- **Tipo:** Subdomínio
- **Diretório Raiz Atual:** `/public_html/igreja`

## Análise do Problema

### Estrutura do Projeto

```
igreja/
├── public/              ← Pasta que deve ser o diretório raiz
│   ├── .htaccess
│   ├── index.php        ← Arquivo de entrada da aplicação
│   └── ...
├── src/
├── config/
└── ...
```

### Problema Identificado

O diretório raiz está configurado como `/public_html/igreja`, mas o `index.php` está dentro da pasta `public/`. Isso significa que o servidor não consegue encontrar o arquivo de entrada da aplicação.

## Solução

### Configuração Correta no Locaweb

No painel de configuração do subdomínio, altere o **Diretório raiz** para:

```
/public_html/igreja/public
```

### Passos para correção:

1. Acesse o painel de controle da Locaweb
2. Vá em **Hospedagem** → **Gerenciador de Arquivos** ou **Subdomínios**
3. Selecione o subdomínio `macd.pageup.net.br`
4. Procure a opção **Diretório Raiz** ou **Pasta raiz**
5. Altere de `/public_html/igreja` para `/public_html/igreja/public`
6. Salve as alterações

## Verificação

Após a correção, acesse `https://macd.pageup.net.br` e verifique se:
- A página inicial carrega corretamente
- As rotas funcionam (ex: `/login`, `/admin`)

## Arquivo .htaccess Necessário

A pasta `public/` deve conter um arquivo `.htaccess` com o seguinte conteúdo:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

Este arquivo garante que todas as requisições sejam redirecionadas para o `index.php`, que por sua vez usa o roteamento da aplicação.
