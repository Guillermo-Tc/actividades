# actividad 

# función:
 asegurar que un nombre de usuario o cualquier cadena de texto no exceda una longitud máxima predefinida antes de ser procesada o almacenada, por ejemplo, en una base de datos.

Validación de Longitud: Comprueba si la longitud de la variable $nombre_usuario es mayor que el limite establecido por $max_longitud.

Truncamiento: Si la cadena excede la longitud máxima, la trunca automáticamente a ese limite para evitar errores o inconsistencias en el sistema (por ejemplo, desbordamientos de columna en una base de datos).

## casos que podrian pasar

**El usuario ingresa un nombre excesivamente largo accidentalmente.**
**El atacante intenta enviar datos maliciosos muy largos para forzar errores en el sistema.**

Este codigo utiliza un enfoque simple y directo para ilustrar la lógica de validacion y truncamiento.

El proposito de este ejemplo es excelente para captar la idea principal de la lógica de negocio en un entorno de producción o empresarial, la estructura de código se mejoraría o se harian mejores practicas

En un entorno empresarial este patron de validacion y truncamiento es fundamental en cualquier aplicación de software empresarial que maneje datos de entrada de usuarios o sistemas.

