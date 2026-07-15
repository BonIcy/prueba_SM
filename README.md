# Aplicativo Médico - Symfony 1.4

## Descripción del proyecto

Aplicativo Médico es un sistema web desarrollado utilizando Symfony 1.4 bajo el patrón de arquitectura MVC (Modelo - Vista - Controlador). El objetivo principal del proyecto es administrar la información de pacientes, médicos y citas médicas mediante tres módulos CRUD completamente relacionados entre sí, incorporando además un sistema de autenticación mediante sfGuard y el consumo de una API pública (Rick & Morty API).

El proyecto fue desarrollado siguiendo los requisitos establecidos para la evaluación, implementando además mejoras visuales mediante Bootstrap, DataTables y una organización del código basada en las buenas prácticas del framework.

---

# Objetivos

## Objetivo general

Desarrollar una aplicación web capaz de administrar la información de un consultorio médico utilizando Symfony 1.4, implementando operaciones CRUD relacionadas, autenticación de usuarios y consumo de una API externa.

## Objetivos específicos

- Implementar tres módulos CRUD completamente funcionales.
- Relacionar las entidades mediante claves foráneas.
- Implementar autenticación utilizando sfGuard.
- Restringir el acceso a usuarios autenticados.
- Consumir una API pública.
- Implementar búsqueda y paginación.
- Mejorar la experiencia de usuario mediante Bootstrap.
- Utilizar DataTables para facilitar la consulta de información.

---

# Requisitos de la actividad

El proyecto cumple con los requerimientos solicitados.

| Requisito | Estado |
|-----------|--------|
| CRUD Pacientes | Cumplido |
| CRUD Médicos | Cumplido |
| CRUD Citas | Cumplido |
| Relaciones entre CRUD | Cumplido |
| sfGuard | Cumplido |
| API pública | Cumplido |
| Listado de API | Cumplido |
| Búsqueda | Cumplido |
| Paginación | Cumplido |
| Bootstrap | Implementado |
| Formularios en una vista | Implementado |
| Mejoras visuales | Implementado |
| Organización del código | Implementado |

---

# Tecnologías utilizadas

## Backend

- PHP
- Symfony 1.4
- Doctrine ORM
- sfDoctrineGuardPlugin

## Frontend

- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- jQuery

## Librerías

- DataTables
- Bootstrap Modal
- Bootstrap Components

## API

Rick and Morty API

https://rickandmortyapi.com/

---

# Arquitectura del proyecto

El proyecto fue desarrollado utilizando el patrón MVC implementado por Symfony.

```
Usuario

    │

    ▼

Routing

    │

    ▼

Actions

    │

    ▼

Doctrine Models

    │

    ▼

Base de datos

    │

    ▼

Vista (Templates)

    │

    ▼

Respuesta HTML
```

Cada petición realizada por el navegador sigue este flujo.

Cuando el usuario solicita una página, Symfony analiza la ruta solicitada y determina qué acción debe ejecutarse.

Posteriormente la acción consulta los modelos Doctrine.

Los modelos realizan las consultas SQL necesarias.

Finalmente la información es enviada a la vista correspondiente para generar el HTML mostrado al usuario.

---

# Estructura general del proyecto

El proyecto mantiene la estructura tradicional de Symfony 1.4.

```
apps/
    frontend/
        modules/
            panel/
                actions/
                templates/
                lib/

config/

data/

lib/

plugins/
    sfDoctrineGuardPlugin/

web/

cache/

log/
```

## apps/frontend/modules/panel

Este módulo concentra prácticamente toda la lógica del aplicativo.

Dentro de este módulo se encuentran:

- CRUD de pacientes.
- CRUD de médicos.
- CRUD de citas.
- Vista de la API.
- Formularios.
- Templates.
- Partials.

---

# Base de datos

El sistema está compuesto por tres entidades principales.

## Pacientes

Representa la información personal del paciente.

Campos principales

- id
- nombre
- apellido
- documento
- teléfono
- correo

---

## Médicos

Representa el personal médico disponible.

Campos principales

- id
- nombre
- apellido
- especialidad
- teléfono
- correo

---

## Citas

Representa la programación de una consulta médica.

Campos principales

- id
- paciente_id
- medico_id
- fecha
- hora
- estado
- motivo

Esta tabla es la encargada de relacionar los otros dos CRUD.

---

# Relación entre entidades

El proyecto no implementa tres CRUD independientes.

Cada uno mantiene una relación lógica con los demás.

```
Paciente

      │

      │

      ▼

     Cita

      ▲

      │

      │

Médico
```

Una cita siempre pertenece a un paciente.

Una cita siempre pertenece a un médico.

Gracias a Doctrine ORM fue posible acceder fácilmente a la información relacionada mediante métodos como:

```php
$cita->getPaciente()->getNombre();

$cita->getMedico()->getNombre();
```

Esto evita realizar consultas SQL manuales y aprovecha completamente las relaciones definidas por Doctrine.

---

# CRUD de Pacientes

El primer módulo desarrollado corresponde al registro de pacientes.

Permite administrar completamente la información personal de cada paciente.

## Operaciones implementadas

### Crear

El registro se realiza mediante un formulario mostrado dentro de un Modal de Bootstrap.

Al enviar la información:

- Symfony valida los datos.
- Se crea un objeto Paciente.
- Doctrine inserta el registro.
- Se redirecciona nuevamente al panel.

---

### Consultar

Los pacientes son consultados desde la base de datos utilizando Doctrine.

Posteriormente son enviados al template.

Finalmente DataTables convierte la tabla HTML en una tabla interactiva con:

- búsqueda
- paginación
- ordenamiento
- cantidad de registros

---

### Editar

Cada registro posee un botón Editar.

Este botón envía el identificador del paciente.

```
panel/editPaciente?id=5
```

La acción correspondiente:

- obtiene el paciente
- carga la información
- llena el formulario
- guarda los cambios

---

### Eliminar

La eliminación se realiza mediante un formulario POST.

Antes de enviar la petición se muestra una confirmación utilizando JavaScript.

```javascript
return confirm('¿Eliminar paciente?');
```

De esta forma se evita eliminar información accidentalmente.

---

# CRUD de Médicos

El segundo módulo administra la información de los médicos.

Su funcionamiento es equivalente al CRUD de pacientes.

## Información administrada

- nombre
- apellido
- especialidad
- teléfono
- correo

Todas las operaciones fueron implementadas utilizando Doctrine Forms.

Bootstrap se encarga de mostrar el formulario dentro de un Modal.

DataTables administra el listado.

---

# CRUD de Citas

Este módulo representa el núcleo del sistema.

Mientras los otros dos CRUD almacenan información independiente, este módulo conecta ambas entidades.

Una cita siempre necesita:

- un paciente existente
- un médico existente

Por esta razón el formulario utiliza relaciones Doctrine para cargar automáticamente los registros disponibles.

Cada cita almacena además:

- fecha
- hora
- estado
- motivo

Esto convierte a la tabla de citas en el punto de unión de toda la base de datos.

---

# Formularios

Una de las mejoras implementadas fue utilizar varios formularios dentro de una misma vista.

Cada CRUD posee su propio formulario.

```
form_paciente

form_medico

form_cita
```

En lugar de redireccionar constantemente al usuario hacia páginas diferentes, los formularios son mostrados mediante ventanas modales de Bootstrap.

Esto mejora considerablemente la experiencia de usuario ya que permite crear nuevos registros sin abandonar el panel principal.

Además, cuando ocurre un error de validación, la lógica implementada vuelve a abrir automáticamente el Modal correspondiente, evitando que el usuario tenga que repetir el proceso manualmente.

---

# Uso de Bootstrap

Bootstrap fue utilizado para modernizar completamente la interfaz.

Entre los componentes implementados se encuentran:

- Navbar responsive.
- Botones con estilos personalizados.
- Modales.
- Contenedores.
- Sistema Grid.
- Clases utilitarias.
- Espaciados.
- Formularios.
- Colores consistentes.

El objetivo fue mantener una interfaz limpia, intuitiva y fácil de utilizar, mejorando significativamente la experiencia respecto a los estilos por defecto de Symfony 1.4.

---

# Integración de DataTables

Cada uno de los tres CRUD utiliza DataTables para convertir las tablas HTML en tablas dinámicas.

Las características implementadas son:

- búsqueda en tiempo real.
- paginación automática.
- ordenamiento por columnas.
- selección del número de registros por página.
- traducción completa al español mediante el archivo oficial de internacionalización.

La inicialización se realiza desde JavaScript utilizando jQuery, aplicando la configuración de idioma a cada tabla de forma independiente.

# Sistema de autenticación con sfGuard

Uno de los requisitos principales del proyecto consistía en implementar un sistema de autenticación de usuarios utilizando **sfDoctrineGuardPlugin (sfGuard)**.

Para cumplir este requerimiento se instaló y configuró el plugin oficial de Symfony 1.4, encargado de gestionar la autenticación y autorización de usuarios dentro de la aplicación.

El acceso al panel administrativo únicamente está disponible para usuarios autenticados, garantizando que las operaciones sobre la base de datos solo puedan ser realizadas por personal autorizado.

## Funcionalidades implementadas

El sistema de autenticación permite:

- Inicio de sesión.
- Cierre de sesión.
- Validación automática de credenciales.
- Restricción de acceso a módulos protegidos.
- Manejo de sesiones.
- Obtención del usuario autenticado.

Una vez el usuario inicia sesión correctamente, Symfony almacena la sesión y permite acceder a la información del usuario mediante:

```php
$sf_user->getGuardUser()
```

A partir de este objeto se obtiene el nombre del usuario autenticado, el cual es mostrado en la barra de navegación.

```php
$sf_user->getGuardUser()->getUsername()
```

---

# Restricción de acceso

El sistema fue diseñado para impedir el acceso al panel principal sin autenticación.

Antes de mostrar las opciones administrativas, el layout verifica si existe una sesión activa.

```php
$sf_user->isAuthenticated()
```

Cuando la condición es verdadera se muestran:

- Usuario autenticado.
- Acceso al Panel.
- Acceso a la API.
- Botón de cierre de sesión.

En caso contrario únicamente se muestra el botón para iniciar sesión.

Este mecanismo evita que usuarios no autorizados puedan acceder directamente mediante la URL.

---

# Consumo de API externa

Como parte de los requerimientos del proyecto se implementó una vista independiente para consumir una API pública.

La API seleccionada fue:

Rick and Morty API

https://rickandmortyapi.com/

Esta API fue elegida por ser completamente pública, gratuita, estable y contar con documentación oficial.

---

# Información consumida

Para cada personaje se muestran los siguientes datos:

- Imagen
- Nombre
- Estado
- Especie
- Género
- Lugar de origen

Cada personaje es representado mediante una tarjeta visual diseñada con CSS.

---

# Funcionamiento del consumo

La consulta se realiza desde el servidor utilizando PHP.

El controlador realiza la petición HTTP hacia la API pública.

Posteriormente:

1. Se recibe la respuesta JSON.
2. El JSON es convertido a un arreglo de PHP.
3. Los datos son enviados al template.
4. El template genera dinámicamente las tarjetas de personajes.

Este proceso desacopla completamente la lógica del controlador respecto de la vista.

---

# Implementación de búsqueda

La vista de la API incorpora un formulario de búsqueda.

El usuario puede escribir el nombre de un personaje.

Ejemplo:

```
Rick
```

El valor ingresado es enviado mediante GET.

```
?search=Rick
```

Posteriormente el controlador agrega dicho parámetro a la consulta realizada sobre la API.

Gracias a esto únicamente son devueltos los personajes cuyo nombre coincide con el criterio de búsqueda.

Cuando no existen resultados se muestra un mensaje indicando que no se encontraron personajes.

---

# Implementación de la paginación

La Rick and Morty API devuelve los personajes divididos por páginas.

El controlador obtiene la cantidad total de páginas disponibles mediante la información incluida en la respuesta JSON.

Posteriormente se generan dinámicamente los enlaces de navegación.

```
1 2 3 4 5 ...
```

Cada enlace conserva además el parámetro de búsqueda para evitar perder el filtro aplicado por el usuario.

Ejemplo:

```
?page=5&search=rick
```

Durante el desarrollo se detectó que mostrar todas las páginas generaba un desplazamiento horizontal cuando el número de páginas era elevado.

Para solucionar este inconveniente se mejoró el diseño de la paginación mediante Flexbox, permitiendo que los botones se distribuyan automáticamente en varias filas cuando el ancho disponible no es suficiente.

Esta mejora evita la aparición de scroll horizontal y mejora considerablemente la experiencia de usuario en diferentes resoluciones de pantalla.

---

# Organización de las vistas

El proyecto fue organizado utilizando la estructura recomendada por Symfony.

Las vistas principales fueron divididas en archivos independientes para facilitar su mantenimiento.

Entre ellas se encuentran:

- indexSuccess.php
- apiSuccess.php
- editPacienteSuccess.php
- editMedicoSuccess.php
- editCitaSuccess.php

Además se implementaron partials para reutilizar formularios.

```
_form_paciente.php

_form_medico.php

_form_cita.php
```

Esta separación evita duplicar código y facilita futuras modificaciones.

---

# Layout principal

Toda la aplicación utiliza un único layout compartido.

Este archivo contiene los elementos comunes presentes en todas las páginas.

Entre ellos:

- Inclusión de Bootstrap.
- Inclusión de DataTables.
- Inclusión de jQuery.
- Barra de navegación.
- Verificación del usuario autenticado.
- Renderizado del contenido mediante:

```php
<?php echo $sf_content ?>
```

Gracias a esta estructura cualquier modificación realizada sobre el layout afecta automáticamente todas las vistas del proyecto.

---

# Barra de navegación

Durante el desarrollo se realizaron varias mejoras sobre la barra de navegación.

Inicialmente estaba compuesta únicamente por enlaces simples.

Posteriormente fue rediseñada utilizando Bootstrap para obtener una interfaz más moderna y organizada.

La barra de navegación incluye:

- Nombre del aplicativo.
- Usuario autenticado.
- Acceso al Panel.
- Acceso a la API.
- Botón para cerrar sesión.
- Botón para iniciar sesión cuando no existe una sesión activa.

Visualmente se implementó:

- Gradiente de color.
- Colores consistentes.
- Responsive Design.
- Mejor distribución de elementos.
- Mejor contraste.
- Efectos hover.

Estas mejoras forman parte del apartado de experiencia de usuario solicitado como punto adicional.

---

# Integración de Bootstrap

Bootstrap fue utilizado en diferentes componentes del sistema.

Entre ellos:

- Navbar.
- Botones.
- Modales.
- Formularios.
- Espaciados.
- Contenedores.
- Grid System.
- Clases utilitarias.

Gracias a Bootstrap fue posible reducir considerablemente la cantidad de estilos personalizados necesarios para construir la interfaz.

---

# Modales

Uno de los puntos adicionales implementados consiste en utilizar múltiples formularios dentro de una única vista.

En lugar de redireccionar al usuario hacia otra página para crear un registro, cada formulario aparece dentro de un Modal de Bootstrap.

Esto permite registrar:

- Pacientes.
- Médicos.
- Citas.

Sin abandonar el panel principal.

Además se implementó lógica adicional para reabrir automáticamente el Modal cuando ocurre un error de validación, evitando que el usuario tenga que volver a abrirlo manualmente.

---

# Validaciones

Durante la creación y edición de registros se utilizan las validaciones proporcionadas por Symfony Forms y Doctrine.

Estas validaciones garantizan que la información almacenada en la base de datos sea consistente.

Entre las validaciones implementadas se encuentran:

- Campos obligatorios.
- Tipos de datos.
- Relaciones válidas entre entidades.
- Conversión automática de datos.

Cuando una validación falla el formulario conserva la información previamente ingresada para facilitar la corrección por parte del usuario.

---

# Estilos personalizados

Aunque Bootstrap proporciona una gran cantidad de componentes, también se desarrolló una hoja de estilos personalizada.

Su objetivo fue mantener una identidad visual uniforme en toda la aplicación.

Entre los elementos personalizados se encuentran:

- Tarjetas de la API.
- Encabezados.
- Colores institucionales.
- Formularios.
- Botones.
- Tablas.
- DataTables.
- Paginación.
- Navbar.
- Login.
- Sombras.
- Espaciados.
- Responsive Design.

Esto permitió adaptar Bootstrap a las necesidades específicas del proyecto.

---

# Flujo completo de funcionamiento

El comportamiento general del sistema puede resumirse mediante el siguiente flujo:

```
Usuario

↓

Inicio de sesión

↓

sfGuard valida credenciales

↓

Acceso al Panel

↓

Consulta de Doctrine

↓

Obtención de información

↓

Renderizado de Templates

↓

Interacción mediante Bootstrap y DataTables

↓

Operaciones CRUD

↓

Actualización de Base de Datos
```

Para la vista de la API el flujo cambia ligeramente:

```
Usuario

↓

Formulario de búsqueda

↓

Petición HTTP

↓

Rick and Morty API

↓

Respuesta JSON

↓

Procesamiento en PHP

↓

Renderizado de tarjetas

↓

Paginación
```

---

# Buenas prácticas implementadas

Durante el desarrollo del proyecto se procuró seguir las recomendaciones de Symfony 1.4.

Entre ellas destacan:

- Separación entre lógica y presentación.
- Uso del patrón MVC.
- Reutilización de código mediante partials.
- Uso de Doctrine ORM.
- Uso de formularios Doctrine.
- Uso de Bootstrap para componentes visuales.
- Organización modular.
- Uso de DataTables para consultas.
- Uso de rutas mediante `url_for()`.
- Uso de confirmaciones antes de eliminar registros.
- Código organizado por módulos.
- Estilos centralizados en una hoja CSS.
- Layout compartido para todas las vistas.

---

# Instalación del proyecto

Para ejecutar el proyecto es necesario contar con:

- PHP 5.x compatible con Symfony 1.4.
- Symfony 1.4.
- Base de datos MySQL.
- Servidor Apache.
- XAMPP o entorno equivalente.

Posteriormente se deben realizar los siguientes pasos:

1. Clonar el proyecto.
2. Configurar la conexión a la base de datos.
3. Crear la base de datos correspondiente.
4. Ejecutar las migraciones o cargar el esquema.
5. Instalar el plugin sfDoctrineGuardPlugin.
6. Crear un usuario administrador.
7. Limpiar la caché de Symfony.
8. Iniciar el servidor web.

Una vez realizado este proceso la aplicación estará disponible para su utilización.

---

# Requisitos cumplidos

El proyecto satisface completamente los requisitos establecidos para la actividad.

Se implementaron correctamente:

- Tres CRUD relacionados entre sí.
- Operaciones Crear.
- Operaciones Consultar.
- Operaciones Editar.
- Operaciones Eliminar.
- Sistema de autenticación mediante sfGuard.
- Consumo de API pública.
- Listado dinámico de personajes.
- Búsqueda.
- Paginación.
- Bootstrap.
- Múltiples formularios en una sola vista.
- Mejoras visuales.
- Organización del código.
- Buenas prácticas de desarrollo.

---

# Posibles mejoras futuras

Aunque el sistema cumple completamente con los requerimientos planteados, existen funcionalidades que podrían incorporarse en versiones posteriores.

Algunas de ellas son:

- Gestión de especialidades como una entidad independiente.
- Roles y permisos personalizados mediante sfGuard.
- Historial clínico para pacientes.
- Agenda médica por calendario.
- Reportes en PDF.
- Exportación a Excel.
- Notificaciones por correo electrónico.
- Dashboard con estadísticas.
- Validaciones mediante AJAX.
- Consumo de múltiples APIs.
- Diseño responsive más avanzado.
- Implementación de filtros combinados.
- Carga asíncrona de información mediante AJAX.

---

# Conclusiones

El desarrollo de este proyecto permitió aplicar de forma práctica los principales conceptos del framework Symfony 1.4, integrando tanto herramientas propias del framework como tecnologías complementarias del ecosistema web.

La implementación de tres módulos CRUD relacionados permitió comprender el funcionamiento de Doctrine ORM y el manejo de relaciones entre entidades, mientras que el uso de sfGuard facilitó la incorporación de un sistema de autenticación seguro basado en sesiones.

Asimismo, la integración de Bootstrap, DataTables y una API pública enriqueció la experiencia del usuario y permitió construir una interfaz moderna con funcionalidades dinámicas como búsqueda, paginación y formularios modales.

Finalmente, la organización del proyecto siguiendo el patrón MVC, la reutilización de componentes mediante partials y el uso de un layout compartido contribuyen a mantener un código estructurado, escalable y sencillo de mantener, cumpliendo satisfactoriamente con los requisitos funcionales y los puntos adicionales propuestos para la actividad.