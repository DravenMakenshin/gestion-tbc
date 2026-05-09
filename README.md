# Sistema de Gestión TBC

Sistema web desarrollado en Laravel para la consulta de centros, administración de alumnos, captura de calificaciones e importación de datos desde archivos Excel.

## Tecnologías utilizadas

- PHP 8.3
- Laravel 13
- MySQL
- Blade
- Bootstrap 5
- AJAX
- Maatwebsite Excel

---

# Módulos del sistema

## Inicio

Pantalla principal con navegación visual hacia:

- Centros
- Alumnos
- Calificaciones

---

## Centros

Permite consultar los centros TBC importados desde Excel.

Funciones:

- Listado de centros
- Búsqueda por centro o municipio
- Paginación
- Vista de detalle

---

## Alumnos

Permite administrar alumnos importados desde Excel.

Funciones:

- Listado de alumnos
- Búsqueda por nombre, apellido o matrícula
- Vista de detalle
- Edición de información
- Guardado en base de datos

---

## Calificaciones

Permite capturar calificaciones por alumno y materia.

Funciones:

- Selección de alumno
- Selección de materia
- Captura de tres parciales
- Cálculo automático del promedio
- Validación de calificaciones entre 0 y 10
- Guardado mediante AJAX

---

## Web Service JSON

Endpoint opcional para consultar datos de un alumno en formato JSON.

Ejemplo:

```text
http://127.0.0.1:8000/api/alumnos/233
```

Respuesta esperada:

```json
{
    "id": 233,
    "matricula": "TBC130001001",
    "nombre": "María de la Luz Perez Bush",
    "estatus": "Alumno Activo",
    "genero": "M",
    "generacion": "1",
    "centro": "Telebachillerato Comunitario Jerécuaro - El Tepozán",
    "calificaciones": []
}
```

---

# Instalación del proyecto

## 1. Clonar repositorio

```bash
git clone URL_DEL_REPOSITORIO
cd gestion-tbc
```

---

## 2. Instalar dependencias PHP

```bash
composer install
```

---

## 3. Copiar archivo de ambiente

```bash
copy .env.example .env
```

---

## 4. Generar llave de aplicación

```bash
php artisan key:generate
```

---

## 5. Configurar base de datos

Crear una base de datos llamada:

```sql
gestion_tbc
```

Configurar el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_tbc
DB_USERNAME=root
DB_PASSWORD=
```

---

## 6. Ejecutar migraciones

```bash
php artisan migrate
```

---

## 7. Cargar materias

```bash
php artisan db:seed --class=MateriasSeeder
```

---

## 8. Copiar archivos Excel

Colocar:

- CentrosTBC.xlsx
- AlumnosTBC.xlsx

en:

```text
storage/app/imports
```

---

## 9. Importar datos

Iniciar servidor:

```bash
php artisan serve
```

Abrir:

```text
http://127.0.0.1:8000/importar
```

---

## 10. Ejecutar sistema

```bash
php artisan serve
```

Abrir:

```text
http://127.0.0.1:8000
```

---

# Estructura de Base de Datos

## Tabla: centros

Almacena la información de los centros TBC.

Campos principales:

- clave
- telebachillerato
- clave_centro_trabajo
- municipio
- encargado
- correo_encargado

---

## Tabla: alumnos

Almacena información de alumnos.

Campos principales:

- matricula
- centro_id
- estatus
- nombre
- paterno
- materno
- genero
- generacion
- municipio_residencia
- pais_nacimiento
- fecha_nacimiento

---

## Tabla: materias

Almacena materias disponibles.

Campos principales:

- nombre
- semestre

---

## Tabla: calificaciones

Almacena calificaciones capturadas.

Campos principales:

- alumno_id
- materia_id
- parcial_1
- parcial_2
- parcial_3
- promedio
- estatus

---

# Manejo de errores

Durante el desarrollo se implementó:

- Validación de filas vacías
- Manejo de duplicados
- Validación de matrículas
- Relación automática entre alumnos y centros
- Validación de rangos de calificaciones
- Manejo de fechas inválidas provenientes de Excel

---

# Decisiones técnicas

## Laravel

Se eligió Laravel por su arquitectura MVC y facilidad para organizar el sistema.

---

## Blade

Se utilizó Blade como motor de plantillas para construir vistas dinámicas.

---

## Bootstrap 5

Se utilizó Bootstrap 5 para crear una interfaz moderna y responsiva.

---

## AJAX

Se utilizó AJAX para guardar calificaciones sin recargar la página.

---

## MySQL

Se utilizó MySQL para almacenar toda la información del sistema.

---

# Autor

Proyecto desarrollado como evaluación práctica para la gestión de centros, alumnos y calificaciones TBC.
