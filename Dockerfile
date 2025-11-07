FROM php:5.6.31-apache

# Step 1: Replace repositories with Debian archive URLs.
# This ensures you are pulling packages from the correct location.
RUN echo "deb http://archive.debian.org/debian jessie main contrib non-free" > /etc/apt/sources.list && \
    echo "deb http://archive.debian.org/debian-security jessie/updates main contrib non-free" >> /etc/apt/sources.list

# Step 2: Now, install dependencies and ignore the expired keys.
# The --allow-unauthenticated flag is the key to bypass the GPG error.
RUN apt-get update --allow-unauthenticated && \
    apt-get install -y --allow-unauthenticated \
    libmysqlclient-dev && \
    docker-php-ext-install mysql mysqli pdo pdo_mysql && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# ... (el resto de tu Dockerfile sigue igual)
ADD ./app /var/www/html
RUN cp /usr/local/etc/php/php.ini-development /usr/local/etc/php/php.ini
COPY ./app/my-site.conf /etc/apache2/sites-available/my-site.conf
COPY ./app/zz-logging.ini /usr/local/etc/php/conf.d/
RUN mkdir -p /etc/apache2/conf-enabled/ && \
    echo 'SetEnv MYSQL_DB_CONNECTION ${MYSQL_DB_CONNECTION}' >> /etc/apache2/conf-enabled/environment.conf && \
    echo 'SetEnv MYSQL_DB_NAME ${MYSQL_DB_NAME}' >> /etc/apache2/conf-enabled/environment.conf && \
    echo 'SetEnv MYSQL_USER ${MYSQL_USER}' >> /etc/apache2/conf-enabled/environment.conf && \
    echo 'SetEnv MYSQL_PASSWORD ${MYSQL_PASSWORD}' >> /etc/apache2/conf-enabled/environment.conf && \
    echo 'SetEnv SITE_URL ${SITE_URL}' >> /etc/apache2/conf-enabled/environment.conf && \
    echo "ServerName localhost" >> /etc/apache2/apache2.conf && \
    a2enmod rewrite headers && \
    a2dissite 000-default && \
    a2ensite my-site

EXPOSE 80
EXPOSE 443
