# 📊 EduFin — Educación financiera e inversión para universitarios

Aplicación web responsiva desarrollada para una **tesis de finanzas**. Ayuda a jóvenes
universitarios ecuatorianos a **evaluar su educación financiera**, **conocer su perfil de
riesgo**, **simular inversiones** y **aprender** conceptos clave, todo conectado en una
experiencia continua que respalda el objetivo de la investigación.

> Demostración funcional (no usa bancos reales, dinero real, IA, pagos ni chatbots).

## ✨ Funcionalidades

1. **Registro de usuario** — nombre, edad, universidad y nivel de conocimiento financiero.
2. **Test de educación financiera** — 10 preguntas, puntuación y clasificación (Básico / Intermedio / Avanzado).
3. **Perfil de riesgo** — cuestionario que clasifica en Conservador / Moderado / Agresivo.
4. **Simulador de inversiones** — monto + horizonte + perfil → rendimiento estimado, ganancia
   proyectada y comparativa entre alternativas, con gráficos (interés compuesto).
5. **Sección educativa** — módulos didácticos (acción, bono, diversificación, riesgo–rentabilidad,
   interés compuesto, presupuesto) con seguimiento de progreso.
6. **Dashboard personalizado** — nivel financiero, perfil de riesgo, simulaciones y progreso educativo.

### La conexión entre módulos (clave para la tesis)
`Test` identifica el nivel → `Perfil de riesgo` personaliza el `Simulador` →
la `Sección educativa` recomienda contenido según el resultado → el `Dashboard` muestra el progreso.

## 🛠️ Tecnologías
- **Frontend:** HTML5, CSS3 (diseño responsivo, estética fintech), JavaScript (Chart.js para gráficos).
- **Backend:** PHP (PDO).
- **Base de datos:** MySQL.

## 🚀 Instalación (XAMPP)

1. Instala [XAMPP](https://www.apachefriends.org/) e inicia **Apache** y **MySQL**.
2. Copia la carpeta `edufin` dentro de `C:\xampp\htdocs\`.
   - Ruta resultante: `C:\xampp\htdocs\edufin\`
3. (Opcional) Ajusta las credenciales de MySQL en `config/config.php`
   (por defecto: usuario `root`, contraseña vacía).
4. Abre en el navegador:

   ```
   http://localhost/edufin/install.php
   ```

   Este instalador crea la base de datos `edufin`, todas las tablas y la **cuenta demo**.

5. Inicia sesión en `http://localhost/edufin/login.php`.

### 👤 Cuenta de demostración (con datos de ejemplo cargados)
- **Correo:** `demo@edufin.ec`
- **Contraseña:** `demo1234`

> Por seguridad, elimina `install.php` después de instalar.

### Alternativa: importar el SQL manualmente
Si prefieres phpMyAdmin: importa `sql/schema.sql` (crea la BD y las tablas) y luego abre
`install.php` una vez para cargar el usuario demo con la contraseña correctamente cifrada.

## 📂 Estructura del proyecto
```
edufin/
├── config/         Configuración y conexión PDO
├── includes/       Funciones, datos de contenido, header/footer
├── api/            Endpoint AJAX (progreso educativo)
├── assets/         CSS y JavaScript
├── sql/            Esquema de la base de datos
├── install.php     Instalador (crea BD + datos demo)
├── index.php       Entrada (redirige según sesión)
├── registro.php / login.php / logout.php
├── dashboard.php   Panel personalizado
├── test.php        Test de educación financiera
├── riesgo.php      Perfil de riesgo
├── simulador.php   Simulador de inversiones
└── educacion.php   Sección educativa
```

## 🔐 Notas técnicas
- Contraseñas cifradas con `password_hash()` (bcrypt).
- Consultas con sentencias preparadas (PDO) para prevenir inyección SQL.
- Salida escapada con `htmlspecialchars()` para prevenir XSS.
- Sesiones de PHP con `session_regenerate_id()` al iniciar sesión.

## 📝 Para la defensa
Entra con la cuenta demo: el dashboard ya muestra un recorrido completo (test, perfil,
simulación y progreso). Luego puedes ejecutar el flujo en vivo desde una cuenta nueva para
mostrar cómo cada módulo alimenta al siguiente.

---
Proyecto de tesis · demostración funcional.
