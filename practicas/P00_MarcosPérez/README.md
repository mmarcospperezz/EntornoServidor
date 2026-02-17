# Proyecto Figurines Store

## Descripción del Proyecto

Figurines Store es una aplicación web desarrollada en PHP que permite gestionar una tienda en línea especializada en figuritas de personajes de series, cómics y películas. La aplicación incluye funcionalidades de autenticación de usuarios, gestión de inventario de productos y operaciones CRUD (Crear, Leer, Actualizar, Eliminar) sobre las figuritas.

Este proyecto fue desarrollado como práctica para la asignatura de Entorno Servidor en el ciclo de Desarrollo de Aplicaciones Web (DAW).

## Arquitectura del Proyecto

El proyecto sigue una estructura organizada basada en el patrón de diseño MVC (Modelo-Vista-Controlador) con separación de responsabilidades:

```
P00_MarcosPérez/
├── app/                          # Lógica de aplicación
│   ├── core/                     # Núcleo de la aplicación
│   │   └── CoreDB.php           # Clase para conexión a base de datos
│   ├── models/                  # Modelos de datos
│   │   ├── Product.php          # Clase abstracta base para productos
│   │   ├── Figurine.php         # Modelo específico para figuritas
│   │   ├── User.php             # Modelo para usuarios
│   │   └── ...                  # Otros modelos (ComicBook, Clothing, etc.)
│   └── repositories/            # Capa de acceso a datos (DAO)
│       ├── figurine-DAO.php     # DAO para figuritas
│       └── user-DAO.php         # DAO para usuarios
├── public/                      # Archivos públicos accesibles desde web
│   ├── index-new.php           # Página principal de la aplicación
│   ├── login.php               # Página de inicio de sesión
│   ├── register.php            # Página de registro
│   ├── closesession.php        # Cierre de sesión
│   ├── css/                    # Hojas de estilo
│   └── js/                     # Scripts JavaScript
├── resources/                  # Recursos estáticos
│   ├── assets/
│   │   └── scriptDB.sql        # Script de creación de base de datos
│   └── views/                  # Vistas (layouts y componentes)
│       ├── components/         # Componentes reutilizables
│       └── layouts/            # Layouts base (header, footer)
└── utils/                      # Utilidades auxiliares
```

## Tecnologías Utilizadas

- **Backend:**
  - PHP 8.x
  - MySQL/MariaDB
  - mysqli (extensión PHP para MySQL)

- **Frontend:**
  - HTML5
  - CSS3
  - JavaScript (ES6+)

- **Patrones de Diseño:**
  - MVC (Modelo-Vista-Controlador)
  - DAO (Data Access Object)
  - Singleton (para conexión a BD)

- **Seguridad:**
  - Sesiones PHP
  - Hashing de contraseñas con `password_hash()`
  - Cookies para "recordar usuario"
  - Validación de entrada de datos

## Funcionalidades Principales

### 1. Autenticación de Usuarios
- **Registro:** Creación de nuevas cuentas de usuario
- **Inicio de sesión:** Autenticación con usuario/correo y contraseña
- **Recordar sesión:** Opción de mantener sesión activa con cookies
- **Cierre de sesión:** Terminación de sesión activa

### 2. Gestión de Figuritas
- **Crear figurita:** Añadir nuevos productos al inventario
- **Listar figuritas:** Visualización de todas las figuritas disponibles
- **Eliminar figurita:** Remover productos del inventario
- **Validación de datos:** Verificación de campos obligatorios y formatos

### 3. Modelo de Datos
- **Jerarquía de productos:** Clase abstracta `Product` con especialización `Figurine`
- **Cálculo de IVA:** Método abstracto para calcular impuestos
- **Gestión de stock:** Métodos para actualizar inventario

## Base de Datos

### Estructura
La aplicación utiliza una base de datos MySQL llamada `friking` con las siguientes tablas:

#### Tabla `users`
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);
```

#### Tabla `figurines`
```sql
CREATE TABLE figurines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    description TEXT,
    material VARCHAR(50),
    dimensions VARCHAR(50),
    series VARCHAR(100)
);
```

### Datos de Prueba
El script incluye usuarios de prueba y figuritas de ejemplo de diferentes series como Dragon Ball, Naruto, Marvel, DC Comics, etc.

## Instalación y Configuración

### Prerrequisitos
- Servidor web (Apache/Nginx) con soporte PHP
- PHP 8.0 o superior
- MySQL/MariaDB
- Extensión mysqli habilitada en PHP

### Pasos de Instalación

1. **Clonar o descargar el proyecto:**
   ```bash
   git clone [url-del-repositorio]
   cd P00_MarcosPérez
   ```

2. **Configurar la base de datos:**
   - Crear una base de datos MySQL llamada `friking`
   - Ejecutar el script `resources/assets/scriptDB.sql`
   - Verificar las credenciales en `app/core/CoreDB.php`

3. **Configurar el servidor web:**
   - Apuntar el document root a la carpeta `public/`
   - Asegurarse de que las URLs reescriban correctamente

4. **Acceder a la aplicación:**
   - Abrir el navegador en `http://localhost/public/login.php`
   - Usar credenciales de prueba: `admin` / `admin`

## Uso de la Aplicación

### Flujo de Usuario Típico

1. **Acceso inicial:** El usuario accede a la aplicación y es redirigido al login
2. **Autenticación:** Introduce credenciales o se registra si es nuevo
3. **Dashboard principal:** Una vez logueado, puede:
   - Ver la lista de figuritas disponibles
   - Añadir nuevas figuritas mediante el formulario
   - Eliminar figuritas existentes
4. **Cierre de sesión:** El usuario puede cerrar sesión en cualquier momento

### Formularios y Validación

- **Formulario de creación de figurita:** Campos obligatorios con validación
- **Formulario de eliminación:** Requiere ID válido
- **Mensajes de error:** Se muestran errores específicos para cada campo

## Aspectos Técnicos Destacables

### Patrón DAO
La capa de acceso a datos utiliza el patrón DAO para separar la lógica de negocio del acceso a datos:

```php
class FigurineDAO {
    private mysqli $conn;

    public function __construct() {
        $this->conn = CoreDB::getConnection();
    }

    public function save(Figurine $figurine): bool {
        // Lógica de inserción/actualización
    }

    public function findAll(): array {
        // Lógica de consulta
    }
}
```

### Herencia en Modelos
Los modelos siguen una jerarquía de herencia:

```php
abstract class Product {
    // Propiedades comunes
    abstract public function calculateVAT(): float;
}

class Figurine extends Product {
    // Propiedades específicas
    public function calculateVAT(): float {
        return $this->price * 0.21; // 21% IVA
    }
}
```

### Seguridad
- **Hashing de contraseñas:** Uso de `password_hash()` y `password_verify()`
- **Prevención de inyección SQL:** Prepared statements con mysqli
- **Validación de entrada:** Sanitización y verificación de datos
- **Control de sesiones:** Gestión segura de sesiones PHP

## Limitaciones y Mejoras Futuras

### Limitaciones Actuales
- Solo gestión de figuritas (no otros productos como cómics o ropa)
- No hay sistema de pedidos o carrito de compras
- Interfaz básica sin framework frontend
- No hay paginación en listas largas

### Posibles Mejoras
- Implementar gestión completa de otros productos
- Añadir sistema de pedidos y carrito
- Integrar un framework frontend (Vue.js, React)
- Implementar API REST para separación frontend/backend
- Añadir roles de usuario (admin, cliente)
- Implementar logging y auditoría
- Añadir tests unitarios

## Conclusión

Este proyecto demuestra los conceptos fundamentales del desarrollo web con PHP, incluyendo la estructuración de código siguiendo patrones de diseño, gestión segura de bases de datos, autenticación de usuarios y validación de formularios. Aunque es una aplicación básica, sirve como base sólida para expandir funcionalidades y aprender mejores prácticas en desarrollo web.

---

**Autor:** Marcos Pérez  
**Fecha:** Enero 2026  
**Versión:** 1.0</content>
<parameter name="filePath">/home/diurno/DAW/EntornoServidor/practicas/P00_MarcosPérez/README.md