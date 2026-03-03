¿Qué es MediCorpEx?

MediCorpEx es un sistema web de gestión médica diseñado para:

Administrar usuarios (administradores, médicos y clientes/pacientes)

Gestionar consultas médicas

Registrar diagnósticos

Controlar productos o medicamentos

Generar facturas

Coordinar entregas (delivery)

Automatizar procesos internos del sistema de salud

Está construido principalmente con:

PHP (backend)

HTML/CSS (estructura y diseño)

MariaDB (base de datos)

Manejo de sesiones con $_SESSION

Control de roles mediante TIPO_USUARIO (ADM, MED, CLI)

🧠 Conceptualmente, ¿qué tipo de sistema es?

MediCorpEx es un:

✅ Sistema de Información

✅ Sistema de Gestión Clínica

✅ Sistema Web con Arquitectura Cliente-Servidor

✅ Sistema Multiusuario con control de permisos

✅ Aplicación CRUD (Create, Read, Update, Delete)

👥 Estructura de usuarios y roles

El sistema trabaja con distintos tipos de usuario:

🔹 Administrador (ADM)

Gestiona usuarios

Supervisa consultas

Controla productos

Revisa facturación

Administra entregas

🔹 Médico (MED)

Visualiza consultas asignadas

Registra diagnósticos

Actualiza estados médicos

Consulta historial del paciente

🔹 Cliente / Paciente (CLI)

Agenda citas

Consulta historial

Ve facturas

Solicita productos

Este control se hace mediante sesiones activas en PHP:

$_SESSION['TIPO_USUARIO']
🗄️ Base de Datos: Estructura Central

Tu base de datos se llama:

🗂️ medicorpex (MariaDB)

Contiene tablas como:

usuario

consulta

diagnostico

producto

factura

delivery

Cada tabla cumple una función específica dentro del flujo médico-administrativo.

🔄 Flujo general del sistema

El paciente se registra.

Inicia sesión.

Agenda una consulta.

El médico visualiza la consulta.

El médico registra un diagnóstico.

Se generan productos o medicamentos.

Se crea una factura.

Si aplica, se coordina el delivery.

Es un flujo clínico completo digitalizado.

🧩 Módulos principales de MediCorpEx
1️⃣ Módulo de Autenticación

Login

Registro

Cierre de sesión

Validación de roles

2️⃣ Módulo de Gestión de Usuarios

Crear usuarios

Editar perfil

Cambiar contraseña

Control de permisos

3️⃣ Módulo de Consultas

Agendamiento

Visualización por médico

Gestión de estado

4️⃣ Módulo de Diagnóstico

Registro médico

Asociación con consulta

Historial clínico

5️⃣ Módulo de Productos

Inventario

Control de stock

Asociación a facturación

6️⃣ Módulo de Facturación

Generación automática

Cálculo de totales

Asociación con productos

7️⃣ Módulo de Delivery

Asignación de entregas

Estado de envío

Confirmación de recepción

💻 Aspecto técnico

MediCorpEx funciona bajo arquitectura:

Cliente → Servidor → Base de Datos

El usuario interactúa desde el navegador.

PHP procesa la solicitud.

MariaDB consulta o modifica datos.

Se devuelve respuesta al usuario.

Es un modelo clásico MVC simplificado (aunque no esté estructurado formalmente como framework).

🎨 Diseño y Experiencia de Usuario

Tú ya tienes:

Header y footer definidos

Estilo moderno

Interfaz coherente

Posible integración de carruseles visuales

Diseño adaptable para mejorar UX

🚀 ¿Qué representa MediCorpEx a nivel profesional?

Para ti como desarrollador, MediCorpEx es:

🔥 Un proyecto de portafolio fuerte

🧠 Una demostración de arquitectura backend

📊 Un ejemplo real de sistema empresarial

🏥 Una simulación funcional de software clínico

Si lo documentas bien, puede convertirse en:

Proyecto de grado

Producto comercial

SaaS médico

Base para startup de salud digital

📈 Potencial de crecimiento

Podrías agregar:

📱 App móvil conectada

🤖 Chatbot médico (como el que quieres implementar)

📊 Panel administrativo con estadísticas

🧾 Facturación electrónica real

🔐 Encriptación avanzada de datos médicos

☁️ Migración a servidor en la nube

🧭 En resumen

MediCorpEx es un sistema integral de gestión médica digital, desarrollado por ti, que automatiza:

Atención médica

Diagnóstico

Inventario

Facturación

Entregas

Combina programación web, bases de datos y diseño de sistemas en una solución funcional y escalable.
