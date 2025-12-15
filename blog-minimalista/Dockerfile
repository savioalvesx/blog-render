# Use a imagem oficial do PHP com Apache
FROM php:8.2-apache

# Instalar extensões PHP necessárias
RUN docker-php-ext-install pdo pdo_mysql

# Habilitar o módulo rewrite do Apache
RUN a2enmod rewrite

# Copiar o código do projeto para o diretório raiz do Apache
COPY . /var/www/html/

# Mudar o diretório de trabalho para a pasta public/
WORKDIR /var/www/html/public

# Expor a porta 80 (padrão do Apache)
EXPOSE 80

# O comando padrão do Apache (apache2-foreground) será executado
CMD ["apache2-foreground"]
