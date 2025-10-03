# MotorFix - Sistema de Gestión de Talleres Mecánicos

MotorFix es un sistema web completo para la gestión de talleres mecánicos que permite administrar usuarios, vehículos, servicios y diagnósticos de manera eficiente.

## 🚀 Características Principales

- **Gestión de Usuarios**: Administradores, mecánicos y clientes con roles diferenciados
- **Registro de Vehículos**: Control completo del inventario de vehículos de los clientes
- **Solicitud de Servicios**: Los clientes pueden solicitar servicios para sus vehículos
- **Diagnósticos**: Los mecánicos pueden realizar y registrar diagnósticos detallados
- **Historial Completo**: Seguimiento de todos los servicios y diagnósticos realizados

## 📋 Tabla de Contenidos

- [Instalación](#instalación)
- [Estructura de la Base de Datos](#estructura-de-la-base-de-datos)
- [Roles de Usuario](#roles-de-usuario)
- [Flujo de Trabajo](#flujo-de-trabajo)
- [Tecnologías Utilizadas](#tecnologías-utilizadas)
- [Uso del Sistema](#uso-del-sistema)

## 🛠 Instalación

### Requisitos Previos

- PHP >= 8.1
- Composer
- Node.js & npm
- MySQL/MariaDB
- Laravel 11.x

### Pasos de Instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/tu-usuario/MotorFix.git
   cd MotorFix
   ```

2. **Instalar dependencias de PHP**
   ```bash
   composer install
   ```

3. **Instalar dependencias de Node.js**
   ```bash
   npm install
   ```

4. **Configurar el archivo de entorno**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurar la base de datos**
   - Editar el archivo `.env` con los datos de tu base de datos
   - Ejecutar las migraciones:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Compilar assets**
   ```bash
   npm run build
   ```

7. **Iniciar el servidor**
   ```bash
   php artisan serve
   ```

## 🗄️ Estructura de la Base de Datos

### Tabla: Usuarios
```sql
CREATE TABLE Usuarios (
    IdUsuario INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Apellido VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Contraseña VARCHAR(255) NOT NULL,
    Rol ENUM('cliente','mecanico','admin') NOT NULL
);
```

### Tabla: Vehiculos
```sql
CREATE TABLE Vehiculos (
    IdVehiculo INT AUTO_INCREMENT PRIMARY KEY,
    IdCliente INT NOT NULL,
    Marca VARCHAR(50) NOT NULL,
    Modelo VARCHAR(50) NOT NULL,
    Año INT NOT NULL,
    Placa VARCHAR(20) NOT NULL UNIQUE,
    Observaciones TEXT,
    FOREIGN KEY (IdCliente) REFERENCES Usuarios(IdUsuario) ON DELETE CASCADE
);
```

### Tabla: Servicios
```sql
CREATE TABLE Servicios (
    IdServicio INT AUTO_INCREMENT PRIMARY KEY,
    IdVehiculo INT NOT NULL,
    IdCliente INT NOT NULL,
    FechaSolicitud DATETIME DEFAULT CURRENT_TIMESTAMP,
    Estado ENUM('Pendiente','En proceso','Resuelto') DEFAULT 'Pendiente',
    FOREIGN KEY (IdVehiculo) REFERENCES Vehiculos(IdVehiculo) ON DELETE CASCADE,
    FOREIGN KEY (IdCliente) REFERENCES Usuarios(IdUsuario) ON DELETE CASCADE
);
```

### Tabla: Problemas
```sql
CREATE TABLE Problemas (
    IdProblema INT AUTO_INCREMENT PRIMARY KEY,
    IdServicio INT NOT NULL,
    Descripcion TEXT NOT NULL,
    FOREIGN KEY (IdServicio) REFERENCES Servicios(IdServicio) ON DELETE CASCADE
);
```

### Tabla: Diagnosticos
```sql
CREATE TABLE Diagnosticos (
    IdDiagnostico INT AUTO_INCREMENT PRIMARY KEY,
    IdServicio INT NOT NULL,
    IdMecanico INT NOT NULL,
    FechaDiagnostico DATETIME DEFAULT CURRENT_TIMESTAMP,
    Diagnostico TEXT NOT NULL,
    CostoEstimado DECIMAL(10,2),
    Estado ENUM('En proceso','Resuelto') DEFAULT 'En proceso',
    FOREIGN KEY (IdServicio) REFERENCES Servicios(IdServicio) ON DELETE CASCADE,
    FOREIGN KEY (IdMecanico) REFERENCES Usuarios(IdUsuario) ON DELETE CASCADE
);
```

## 👥 Roles de Usuario

### 🔧 Administrador
- Crear y gestionar usuarios mecánicos
- Ver todos los servicios y diagnósticos del sistema
- Acceso a estadísticas generales
- Gestión completa del sistema

### 🚗 Cliente
- Registrar y gestionar sus vehículos
- Solicitar servicios de mantenimiento/reparación
- Ver historial completo de servicios
- Consultar diagnósticos y costos

### 🔩 Mecánico
- Ver servicios pendientes de diagnóstico
- Realizar y registrar diagnósticos
- Actualizar el estado de los servicios
- Ver historial de diagnósticos realizados

## 🔄 Flujo de Trabajo

### 1️⃣ Creación de Mecánicos (Admin)
1. El administrador inicia sesión en su dashboard
2. Navega a "Usuarios" → "Crear nuevo usuario"
3. Completa el formulario con los datos del mecánico
4. Asigna el rol "mecánico"

**Ejemplo:**
| Campo | Valor |
|-------|-------|
| Nombre | Juan |
| Apellido | Pérez |
| Email | juan@mecanico.com |
| Contraseña | 12345 |
| Rol | mecánico |

### 2️⃣ Registro de Cliente y Vehículo
**Paso A: Registro del cliente**
1. El cliente se registra en `register.php`
2. Completa sus datos personales
3. Se crea automáticamente con rol "cliente"

**Paso B: Agregar vehículo**
1. Cliente inicia sesión y va a "Agregar vehículo"
2. Registra los datos del vehículo

**Ejemplo:**
| Campo | Valor |
|-------|-------|
| Marca | Toyota |
| Modelo | Corolla |
| Año | 2018 |
| Placa | ABC-123 |
| Observaciones | Cambio de aceite |

### 3️⃣ Solicitud de Servicio
1. Cliente selecciona su vehículo
2. Describe el problema detectado
3. Se crea un nuevo servicio con estado "Pendiente"

**Ejemplo:**
| Campo | Valor |
|-------|-------|
| Vehículo | Corolla - ABC-123 |
| Descripción | Freno delantero no funciona |

### 4️⃣ Diagnóstico del Mecánico
1. Mecánico ve servicios pendientes
2. Selecciona un servicio para diagnosticar
3. Completa el diagnóstico con costo estimado
4. Actualiza el estado a "Resuelto"

**Ejemplo:**
| Campo | Valor |
|-------|-------|
| Diagnóstico | Cambio de pastillas de freno |
| Costo estimado | $50.00 |
| Estado | Resuelto |

### 5️⃣ Consulta de Historial
El cliente puede consultar todos sus servicios:

| Vehículo | Problema | Diagnóstico | Costo | Estado |
|----------|----------|-------------|-------|--------|
| Corolla - ABC-123 | Freno delantero no funciona | Cambio de pastillas de freno | $50.00 | Resuelto |

## 💻 Tecnologías Utilizadas

- **Backend**: Laravel 11.x (PHP)
- **Frontend**: Livewire, Flux Components
- **Base de Datos**: MySQL/SQLite
- **Autenticación**: Laravel Fortify
- **Estilos**: Tailwind CSS (vía Vite)
- **Testing**: PHPUnit

## 📱 Uso del Sistema

### Dashboard por Rol

| Rol | Funcionalidades |
|-----|-----------------|
| **Admin** | • Crear mecánicos<br>• Ver todos los servicios<br>• Estadísticas generales<br>• Gestión de usuarios |
| **Cliente** | • Registrar vehículos<br>• Solicitar servicios<br>• Ver historial<br>• Consultar diagnósticos |
| **Mecánico** | • Ver servicios pendientes<br>• Realizar diagnósticos<br>• Actualizar estados<br>• Ver historial propio |

### Estados de Servicio
- **Pendiente**: Servicio solicitado, esperando diagnóstico
- **En proceso**: Mecánico trabajando en el diagnóstico
- **Resuelto**: Servicio completado con diagnóstico final

## 🧪 Testing

Ejecutar las pruebas:
```bash
php artisan test
```

Ejecutar pruebas específicas:
```bash
php artisan test --filter=DashboardTest
```

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📞 Soporte

Si tienes alguna pregunta o problema, por favor abre un issue en el repositorio o contacta al equipo de desarrollo.

---

**MotorFix** - Simplificando la gestión de talleres mecánicos 🔧🚗