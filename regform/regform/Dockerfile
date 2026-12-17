FROM php:8.3-apache
COPY index.php style.css script.js jquery.min.js /var/www/html/
# Render expects the app on port 10000
RUN sed -i 's/80/10000/' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf
EXPOSE 10000
