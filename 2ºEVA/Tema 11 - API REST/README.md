# Tema 11 - Programación de servicios web: API REST

Material del Tema 11 de DWES (Aula Virtual, IES Tetuán de las Victorias), que es lo que estamos dando ahora en clase con el profesor Alberto.

El código de ejemplo del tema está en [Soluciones de Profesor Alberto](../../1%C2%BAEVA/Soluciones%20de%20Profesor%20Alberto):
- `ServiciosWEB_TEO` → teoría de introducción a REST en PHP
- `Servicios_REST/EjemploAPI` → consumir APIs desde PHP (`Eje01` y `Eje02` con el tiempo por comunidades)
- `Servicios_REST/EjemploREST` → servidor REST en PHP (`srv`) y cliente en JavaScript (`front`)
- `Servicios_REST/Asincrono` → peticiones asíncronas desde JS

## Introducción a los servicios web

| Recurso | Enlace |
|---|---|
| Introducción a los servicios web (PDF) | Apuntes del Aula Virtual: `SERVICIOS WEB.pdf` |
| Vídeo: qué es API REST | https://openwebinars.net/blog/que-es-rest-conoce-su-potencia/ |
| API REST (BBVA) | https://bbvaopen4u.com/es/actualidad/api-rest-que-es-y-cuales-son-sus-ventajas-en-el-desarrollo-de-proyectos |
| Códigos de estado HTTP | https://es.wikipedia.org/wiki/Anexo:C%C3%B3digos_de_estado_HTTP |

## Peticiones a un servicio API REST

| Recurso | Enlace |
|---|---|
| Servicios API más conocidos (imagen) | `APIS.gif` del Aula Virtual |
| Ejemplos de APIs públicas | https://medium.com/@diego.coder/las-mejores-apis-p%C3%BAblicas-para-practicar-programaci%C3%B3n-a7419ecc968e |
| API de OpenWeatherMap | https://openweathermap.org/ |
| Consultas de API desde PHP | https://github.com/albertoinfo/php2026/tree/main/Servicios_REST/EjemploAPI |

## Servicio API REST en PHP

| Recurso | Enlace |
|---|---|
| Introducción a REST en PHP | [ServiciosWEB_TEO/7-introduccion-a-rest-en-php.md](../../1%C2%BAEVA/Soluciones%20de%20Profesor%20Alberto/ServiciosWEB_TEO/7-introduccion-a-rest-en-php.md) |
| Ejemplos servidor REST | https://github.com/albertoinfo/php2026/tree/main/Servicios_REST |
| Cliente REST: Postman | https://www.postman.com/ |
| Pruebas con Postman | [Mis pruebas.postman_collection.json](Mis%20pruebas.postman_collection.json) |
| Ejemplo de API REST con Laravel (descargar) | https://drive.google.com/file/d/1o-guAPk5az721KCFPV3slv7x7M_pbG1s/view |
| Problemas en API con PHP y permisos CORS | https://desarrolloweb.com/articulos/solucion-problemas-api-php-cors-post.html |

### Pruebas con Postman

La colección `Mis pruebas.postman_collection.json` se importa en Postman (Import → archivo). Prueba el servidor `EjemploREST/srv/server.php` con el recurso `clientes`:

| Petición | Método | URL |
|---|---|---|
| GET todos | GET | `server.php/clientes/` |
| GET 1001 | GET | `server.php/clientes/1001` |
| PUT incrementa veces al cliente 1001 | PUT | `server.php/clientes/1001` con body JSON `{"valor": "10"}` |
| POST Alta 5001 | POST | `server.php/clientes/5001` |
| DELETE borrar 5001 | DELETE | `server.php/clientes/5001` |

Ojo: las URLs de la colección apuntan a la ruta del profesor (`localhost/php/CURSO_2022_2023/php2022/...`). Hay que cambiarlas por la ruta donde tengas el ejemplo en tu `htdocs`.

## ¿Qué es CORS? (peticiones entre dominios diferentes)

CORS (Cross-Origin Resource Sharing) es un mecanismo de seguridad del navegador que permite que una página web pida recursos (APIs, fuentes, imágenes...) a un dominio distinto. Relaja la Política de Origen Único (Same-Origin Policy), que por defecto bloquea esas peticiones. Funciona porque el servidor de destino responde con cabeceras HTTP (como `Access-Control-Allow-Origin`) que autorizan al origen de la petición, y el navegador comprueba esas cabeceras para decidir si deja pasar la respuesta o la bloquea.

**Paso a paso:**
1. **Política de Origen Único:** por defecto el navegador no deja que un script de `dominio-a.com` haga peticiones a `dominio-b.com`, para protegerte de sitios maliciosos.
2. **Petición de origen cruzado:** cuando la página de `dominio-a.com` pide algo a `dominio-b.com` (con `fetch` o `XMLHttpRequest`), el navegador añade la cabecera `Origin` con tu origen.
3. **Respuesta del servidor:** si `dominio-b.com` tiene CORS configurado, responde con cabeceras como `Access-Control-Allow-Origin` indicando qué dominios pueden acceder.
4. **Verificación del navegador:**
   - **Petición simple** (GET/POST/HEAD y ciertas cabeceras): el navegador mira la cabecera de la respuesta. Si `Access-Control-Allow-Origin` coincide con tu origen, se comparte el recurso; si no, se bloquea.
   - **Petición compleja (preflight)** (PUT, DELETE o cabeceras personalizadas): el navegador manda antes una petición `OPTIONS`. El servidor responde con los métodos y cabeceras permitidos y, si todo está bien, el navegador envía la petición original.

**En resumen:** CORS es una conversación de seguridad entre el navegador y el servidor. El servidor tiene que decirle al navegador qué orígenes son de confianza, y el navegador hace de portero bloqueando el acceso si no hay permiso.

En PHP se suele resolver añadiendo al principio del servidor:

```php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
```
