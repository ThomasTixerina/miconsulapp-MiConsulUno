#Change image version in docker compose yml
VERSION = "v0.0.7"
TXT_VERSION = "v007"
docker compose build --no-cache
docker "save miconsul-php-apache:$VERSION" -o "miconsul-php-apache$TXT_VERSION.tar"
docker save "miconsul-mysql:$VERSION" -o miconsul-mysql$TXT_VERSION.tar
