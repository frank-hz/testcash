# Ejecutar con Docker

Requisito: Docker Desktop abierto.

    git clone <url-del-repo> testcash
    cd testcash
    docker compose up -d --build

- App: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (usuario `testcash`, clave `secret`)
- Ver el arranque: `docker compose logs -f app`

La primera vez tarda unos minutos (instala dependencias y ejecuta migraciones).
Las claves son solo para desarrollo local.
