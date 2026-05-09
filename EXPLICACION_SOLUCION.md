# Explicación de la solución

## 1. Diseño

El sistema fue diseñado como una aplicación web administrativa para gestionar información de centros TBC, alumnos y calificaciones.

La base de datos se dividió en cuatro tablas principales:

- centros
- alumnos
- materias
- calificaciones

La tabla alumnos se relaciona con centros mediante `centro_id`.

La tabla calificaciones se relaciona con alumnos y materias mediante:

- alumno_id
- materia_id

Esto permite registrar varias calificaciones por alumno, dependiendo de la materia.

## 2. Flujo del sistema

El usuario entra a la pantalla de inicio y puede navegar hacia tres módulos principales:

### Centros

Consulta todos los centros importados desde Excel.  
Permite buscar por nombre del centro o municipio.  
También permite ver el detalle completo de cada centro.

### Alumnos

Consulta los alumnos importados desde Excel.  
Permite buscar por matrícula, nombre o apellido.  
También permite ver el detalle y editar datos principales del alumno.

### Calificaciones

Permite seleccionar un alumno y una materia.  
El usuario captura tres calificaciones parciales.  
El sistema calcula automáticamente el promedio.  
Después, mediante AJAX, guarda la calificación sin recargar la página.

## 3. Importación de datos

Se utilizaron los archivos:

- CentrosTBC.xlsx
- AlumnosTBC.xlsx

Para la importación se utilizó la librería Maatwebsite Excel.

Durante la importación se aplicaron validaciones para evitar errores:

- Se saltan encabezados.
- Se ignoran filas vacías.
- Se evita duplicar centros.
- Se evita duplicar alumnos.
- Se relacionan alumnos con centros.
- Se ignoran fechas inválidas del Excel.

Uno de los problemas encontrados fue que algunas fechas del archivo de alumnos se interpretaban como fechas inválidas, por ejemplo `-0001-11-30`.  
Para resolverlo, se decidió establecer esas fechas como `null`, evitando que MySQL rechazara el registro.

## 4. Decisiones técnicas

Se utilizó Laravel porque ofrece una estructura clara y organizada para separar responsabilidades:

- Models para representar tablas.
- Controllers para la lógica del sistema.
- Migrations para crear la base de datos.
- Blade para crear las vistas.
- Routes para definir navegación.

Se utilizó Bootstrap 5 porque permite crear una interfaz responsiva y visualmente clara.

Se utilizó AJAX en calificaciones porque era un requisito del proyecto y mejora la experiencia del usuario al guardar sin recargar la página.

Se creó un Web Service JSON para permitir que los datos de un alumno puedan ser consultados por sistemas externos o una app móvil.

## 5. Problemas encontrados

### Problema 1: extensión ZIP de PHP

La librería de Excel requería la extensión ZIP.  
Se solucionó activando `extension=zip` en PHP dentro de Laragon.

### Problema 2: fechas inválidas del Excel

El archivo de alumnos contenía fechas que Laravel/MySQL no podía interpretar correctamente.  
Se solucionó estableciendo las fechas inválidas como `null`.

### Problema 3: nombre plural de la tabla calificaciones

Laravel intentaba buscar una tabla llamada `calificacions`, pero la tabla real se llamaba `calificaciones`.  
Se solucionó indicando manualmente el nombre de la tabla en el modelo:

```php
protected $table = 'calificaciones';
```

### Problema 4: IDs de alumnos

Después de varias importaciones, los IDs no iniciaban en 1.

Se verificó el ID real del primer alumno utilizando:

```bash
php artisan tinker
```

y posteriormente:

```php
App\Models\Alumno::first()->id;
```

---

## 6. Web Service JSON

Se implementó un endpoint JSON para consultar información de alumnos.

Endpoint:

```text
/api/alumnos/{id}
```

Ejemplo:

```text
http://127.0.0.1:8000/api/alumnos/233
```

El servicio devuelve:

- id
- matrícula
- nombre
- estatus
- género
- generación
- centro
- calificaciones

Este endpoint permite que aplicaciones externas o aplicaciones móviles consuman la información del sistema.

---

## 7. Validaciones implementadas

El sistema implementa validaciones en:

### Importación

- Filas vacías
- Duplicados
- Matrículas
- Fechas inválidas

### Calificaciones

- Valores numéricos
- Rangos entre 0 y 10
- Validación de alumno
- Validación de materia

---

## 8. Conclusión

El sistema cumple con los requisitos solicitados:

- Diseño de base de datos
- Importación de datos desde Excel
- Consulta de centros
- Detalle de centros
- Gestión de alumnos
- Captura de calificaciones con AJAX
- Validaciones
- Web Service JSON

La solución permite administrar de forma más eficiente la información de centros, alumnos y calificaciones mediante una aplicación web organizada, funcional y responsiva.
