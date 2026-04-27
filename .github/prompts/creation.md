# Objetivo

Crear una plataforma administrativa, estilo SaaS para administrar invitaciones digitales y eventos. Debe incluir tanto la configuración de los datos de la invitación, como el registro de los invitados.

# Stack Tecnológico
* Ambiente: Docker
* Backend: PHP 8 o supererior con Laravel 11 o superior. Usar última versión estable.
* Frontend: Sistema de plantillas de Laravel
* Base de Datos: Última versión estable de MySQL compatible con el backend previsto.

# Features mínimas
* Alta/Baja/Cambio de eventos
* Alta/Baja/Cambio de invitados por evento
* Listado de eventos
* Listado de invitados por evento

# Entidades mínimas
* Invitados:
    - Nombre
    - Cantidad. Se debe poder especificar entre cantidad de adultos y niños.
    - Evento al que fue invitado (referencia a la entidad eventos).
* Eventos:
    - Nombre
    - Fecha
    - Hora
    - Link de google maps para iframe
* Invitaciones:
    - Evento al que pertenece
    - Texto de portada
    - Texto de mensaje a invitados
    - Nombre del cumpleañero
    - Url pública de Goolge Drive de la fotografía del cumpleañero
    - Estado: Confirmada/Pendiente confirmar
    - Fecha de confirmación de la asistencia
    - Invitado (referencia a la entidad invitados)
* Usuarios
    - Nombre
    - Correo
    - Contraseña
    - Rol: Administrador(Acceso total)/Administrador de evento (Acceso solo al evento) 


    