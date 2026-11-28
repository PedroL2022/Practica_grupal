
<div align="center">

# DEJA TU COMENTARIO
### PROYECTO GRUPAL

**INTEGRANTES**

Fayder Encarnacion Bautista - 2024-1377  
Pedro Julio Lantigua Martínez - 2025-2022  
Jeiko Rafael Miranda Disla - 2022-1333  
Erik Santiago Paredes Adon - 2015-3042  
Yonathan Ramírez - 2025-2025

**MATERIA**

Programación Web

**MAESTRO**

Daniel Parra

**FECHA**

28-11-2026

---

</div>

## Introducción

El presente proyecto consiste en el desarrollo de **“Deja tu comentario”**, un sitio web diseñado para facilitar la recepción, el almacenamiento y la publicación de comentarios por parte de los usuarios.

La propuesta busca ofrecer un espacio sencillo y accesible donde las personas puedan compartir sus opiniones, mientras que estas quedan disponibles para su posterior consulta.

Para su desarrollo utilizamos herramientas y tecnologías de programación web, incluyendo HTML, CSS, Bootstrap y PHP, con el propósito de crear una interfaz organizada, funcional y adaptable a las necesidades del sistema. Asimismo, implementamos un mecanismo para almacenar los comentarios recibidos y presentarlos de manera clara dentro del sitio web.

Este proyecto fue desarrollado como parte de la asignatura **Programación Web**, mediante un trabajo grupal en el que distribuimos las responsabilidades relacionadas con el diseño de la interfaz, la programación frontend y backend utilizando PHP, el almacenamiento de los comentarios, las pruebas y la publicación del sistema.


## Objetivos del proyecto

El principal objetivo detrás de la creación de este sitio web es ofrecer a los usuarios un espacio digital donde puedan expresar sus opiniones y compartir sus experiencias de manera sencilla y accesible. A través de este sistema, buscamos facilitar la recepción y publicación de comentarios, permitiendo que cada aporte sea almacenado y presentado de forma organizada para su posterior consulta.

## Características

### Interfaz intuitiva y fácil de utilizar

- El sitio web cuenta con un diseño limpio y organizado que facilita la navegación de los usuarios.
- Distribución clara de los elementos para mejorar la experiencia de uso.
- Acceso rápido al formulario de comentarios desde la página principal.

### Formulario de comentarios

- Permite a los usuarios ingresar su nombre y comentario de forma sencilla.
- Campos claramente identificados para facilitar el registro de información.

### Almacenamiento y visualización de comentarios

- Los usuarios pueden consultar los comentarios registrados dentro del sitio web.
- Los comentarios enviados son almacenados en un archivo de texto para su conservación y consulta posterior.
- La información se guarda de manera organizada para facilitar su gestión.
- Los comentarios se presentan de forma clara y ordenada, permitiendo una lectura sencilla.


## Arquitectura del sistema

![Arquitectura del sistema](imagenes/arquitctura.png)

Para llevar a cabo el desarrollo de este proyecto, hemos utilizado diferentes herramientas y tecnologías de desarrollo web que nos permitieron construir una plataforma funcional, organizada y visualmente atractiva. Cada una de estas herramientas cumplió una función específica dentro del proceso, desde la creación de la interfaz hasta el procesamiento y almacenamiento de los comentarios enviados por los usuarios.

En cuanto al diseño visual, utilizamos una plantilla basada en Bootstrap, que nos sirvió como base para desarrollar la interfaz del sitio web.

Para desarrollar nuestro sitio web, utilizamos HTML y CSS para estructurar y personalizar la interfaz, integrando recursos de Bootstrap y Bootstrap Icons para mejorar su apariencia. Por otra parte, empleamos PHP para procesar los datos enviados mediante el formulario y gestionar el almacenamiento de los comentarios para su posterior visualización.


## Interfaz y visualización

![Interfaz del proyecto](imagenes/interfaz.png)

Hemos diseñado una interfaz sencilla, moderna y fácil de utilizar, pensada para que los usuarios puedan compartir sus opiniones de manera rápida y sin complicaciones. La estructura del sitio fue organizada de forma clara, permitiendo que cada elemento tenga una ubicación visible y accesible dentro de la página.

La página principal cuenta con un encabezado llamativo que invita a los usuarios a dejar sus comentarios mediante el mensaje **“Su opinión es importante”**. Debajo de este encabezado se encuentra el formulario principal, donde los usuarios pueden introducir su nombre y escribir su comentario de forma directa.

El diseño busca que el proceso sea intuitivo, reduciendo al mínimo los pasos necesarios para realizar una publicación. Para mejorar la apariencia visual del sistema, utilizamos Bootstrap como base de diseño, realizando diversas personalizaciones en colores, estilos y distribución de los elementos para adaptarlos a la identidad del proyecto.


## Prueba de publicación de comentarios

**Objetivo:**

Verificar que el sistema permita registrar y mostrar correctamente los comentarios realizados por los usuarios.

**Aspectos evaluados:**

- Publicación correcta del comentario ingresado.
- Visualización del nombre del usuario que realiza el comentario.
- Registro y presentación de la fecha y hora de publicación.
- Visualización adecuada del contenido del comentario en la interfaz.
- Actualización del contador de comentarios.

**Resultado:**

La prueba fue satisfactoria. El sistema registró correctamente el comentario de prueba y mostró el nombre del usuario, la fecha y hora correspondientes, así como el contenido publicado. Asimismo, el contador de comentarios se actualizó correctamente, confirmando el funcionamiento esperado del módulo de comentarios.


## Prueba de actualización de la página

**Objetivo:**

Verificar que los comentarios publicados continúen apareciendo correctamente después de actualizar la página.

**Aspectos evaluados:**

- Permanencia de los comentarios después de actualizar el navegador.
- Visualización correcta de los comentarios almacenados.
- Conservación del orden de publicación.
- Actualización correcta del contador de comentarios.

**Resultado:**

La prueba fue exitosa. Al actualizar la página, los comentarios publicados permanecieron visibles gracias a la lectura correcta de la información almacenada en el archivo de texto utilizado por el sistema. Asimismo, se mantuvo el orden de publicación y el contador de comentarios mostró la cantidad correspondiente, confirmando que la información se conserva correctamente al recargar la página.

![Pruebas](imagenes/pruebas.png)