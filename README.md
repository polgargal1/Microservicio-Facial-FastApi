# Proyecto: Microservicio de Reconocimiento Facial

Este proyecto es un sistema que usa reconocimiento facial para iniciar sesión en una plataforma. La idea es que, en lugar de usar una contraseña tradicional, la página pueda verificar quién eres usando la cámara.

Cuando empezamos a montar esto nos dimos cuenta de que mezclar librerías de inteligencia artificial con la parte web típica daba muchos problemas de compatibilidad y versiones (que si Python por un lado, PHP por otro...). Para solucionar este lío y que el proyecto funcione en cualquier ordenador a la primera, decidimos meter todo en **Docker**. Así, cada pieza de la aplicación corre de forma aislada y no chocan entre sí.

La arquitectura del proyecto está dividida en 3 partes principales:

### 1. El microservicio de Python (FastAPI + DeepFace)
Aquí es donde ocurre el reconocimiento facial en sí. Está programado con Python, ya que es el estándar para cosas de inteligencia artificial. Concretamente, usa una librería llamada DeepFace apoyada en TensorFlow y Numpy.
Funciona como una pieza totalmente independiente (por eso lo de "microservicio"). Su única función en la vida es recibir una foto, analizarla y devolver un resultado diciendo si la cara coincide o no.

### 2. La parte web (Laravel)
Esta es la interfaz visual, lo que tú ves y usas desde el navegador. Está desarrollada en PHP usando el framework Laravel. 
Para que la cámara funcione integrada en la propia pestaña del navegador usamos una tecnología llamada **WebRTC**. 
Básicamente, Laravel controla la página web, toma la foto a través del navegador, y se la manda por detrás al microservicio de Python para preguntarle si le da acceso al usuario.

### 3. La base de datos (PostgreSQL)
Es la base de datos principal de la aplicación. Aquí es donde se almacena la información de los usuarios registrados y el resto de los datos de la plataforma para llevar el control.

---

### ¿Cómo funciona el flujo completo?

El proceso desde que entras hasta que inicias sesión es el siguiente:
1. Accedes a la página desde la web hecha en Laravel.
2. La web te pide permiso para usar la cámara y toma una captura de tu cara (mediante WebRTC).
3. Laravel procesa esa imagen y se la pasa de forma interna al contenedor de Python.
4. Python utiliza la IA de DeepFace para procesar la imagen y comprobar que eres tú.
5. Una vez comparadas las caras, Python envía el resultado final de vuelta a Laravel.
6. Si el resultado es positivo, Laravel te concede el acceso y entras a la plataforma.

Hacerlo de esta forma y con Docker nos ahorra muchos problemas. Si quiero seguir trabajando en el proyecto en el portátil de la universidad, me lo descargo, tiro un par de comandos de Docker y todo el entorno se levanta automáticamente sin tener que volver a instalar programas ni pelearme con configuraciones raras.
