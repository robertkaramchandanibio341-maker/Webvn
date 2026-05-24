FROM php:8.2-apache

# Enable mod_rewrite
RUN a2enmod rewrite

# Set document root to /var/www/html (default)
ENV APACHE_DOCUMENT_ROOT /var/www/html

# Copy all files
COPY . /var/www/html/

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

# Create index.php if not exists (optional)
RUN echo "<?php echo 'Webhook is working!'; ?>" > /var/www/html/index.php

EXPOSE 80