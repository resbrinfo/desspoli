# 1. Configurações Básicas
Options -MultiViews -Indexes
RewriteEngine On

# No servidor real, o RewriteBase é apenas a barra
RewriteBase /

# 2. Impede que a reescrita afete arquivos reais (CSS, JS, Imagens)
RewriteCond %{REQUEST_FILENAME} -f [OR]
RewriteCond %{REQUEST_FILENAME} -d
RewriteRule ^ - [L]

# 3. Forçar remoção do .php das URLs (Redirecionamento 301)
RewriteCond %{THE_REQUEST} ^[A-Z]{3,}\s/+(.+)\.php[\s?] [NC]
RewriteRule ^ /%1 [R=301,L]

# 4. Mapeia a URL limpa para o arquivo .php internamente
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME}.php -f
RewriteRule ^([^/]+)/?$ $1.php [L]

# 5. Forçar HTTPS (Cadeado de Segurança)
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# 6. Erro 404 Personalizado
ErrorDocument 404 /404.php