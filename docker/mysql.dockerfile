FROM mysql:5.7.32

ARG uuid

# To fix the problem of permissions
RUN usermod -u $uuid www-data

USER www-data