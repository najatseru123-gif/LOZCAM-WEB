-- LOZCAM Supabase PostgreSQL Schema
-- Ejecutar completo en Supabase SQL Editor
-- Crea todas las tablas con IF NOT EXISTS y datos semilla al final

-- 1. roles
CREATE TABLE IF NOT EXISTS roles (
    id BIGSERIAL PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 2. usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id BIGSERIAL PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMPTZ,
    password VARCHAR(255) NOT NULL,
    rol_id BIGINT NOT NULL REFERENCES roles(id) ON DELETE CASCADE,
    estado VARCHAR(50) DEFAULT 'activo',
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 3. obras
CREATE TABLE IF NOT EXISTS obras (
    id BIGSERIAL PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE,
    presupuesto DECIMAL(12,2) DEFAULT 0,
    usuario_id BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    estado VARCHAR(50) DEFAULT 'En ejecución',
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 4. asignaciones
CREATE TABLE IF NOT EXISTS asignaciones (
    id BIGSERIAL PRIMARY KEY,
    obra_id BIGINT NOT NULL REFERENCES obras(id) ON DELETE CASCADE,
    usuario_id BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    rol_asignado VARCHAR(255),
    fecha_asignacion DATE,
    estado VARCHAR(50) DEFAULT 'Activo',
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 5. reportes
CREATE TABLE IF NOT EXISTS reportes (
    id BIGSERIAL PRIMARY KEY,
    nombre_proyecto VARCHAR(255) NOT NULL,
    tipo_proyecto VARCHAR(255) NOT NULL,
    nombre_completo VARCHAR(255) NOT NULL,
    dni_ruc VARCHAR(20) NOT NULL,
    direccion TEXT NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    estado VARCHAR(50) DEFAULT 'Pendiente',
    tiene_medidas BOOLEAN,
    archivo_topografico VARCHAR(500),
    comprobante_pago VARCHAR(500),
    fecha_cita DATE,
    hora_cita TIME,
    user_id BIGINT REFERENCES usuarios(id) ON DELETE CASCADE,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 6. pagos
CREATE TABLE IF NOT EXISTS pagos (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    reporte_id BIGINT NOT NULL REFERENCES reportes(id) ON DELETE CASCADE,
    cliente_id BIGINT REFERENCES usuarios(id) ON DELETE CASCADE,
    monto DECIMAL(10,2) NOT NULL,
    metodo_pago VARCHAR(100) NOT NULL,
    numero_operacion VARCHAR(100),
    comprobante VARCHAR(500),
    archivo_voucher VARCHAR(500),
    estado_sunat VARCHAR(20) DEFAULT 'Pendiente',
    estado VARCHAR(50) DEFAULT 'pendiente',
    fecha_pago TIMESTAMPTZ NOT NULL,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 7. citas
CREATE TABLE IF NOT EXISTS citas (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    fecha_cita DATE NOT NULL,
    hora_cita TIME NOT NULL,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 8. proyectos
CREATE TABLE IF NOT EXISTS proyectos (
    id BIGSERIAL PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    cliente_id BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    whatsapp_link VARCHAR(500),
    latitud DECIMAL(10,8),
    longitud DECIMAL(11,8),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 9. tareas
CREATE TABLE IF NOT EXISTS tareas (
    id BIGSERIAL PRIMARY KEY,
    proyecto_id BIGINT NOT NULL REFERENCES proyectos(id) ON DELETE CASCADE,
    nombre VARCHAR(255) NOT NULL,
    asignado_a BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    completada BOOLEAN DEFAULT false,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 10. users (Laravel standard)
CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMPTZ,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 11. password_resets
CREATE TABLE IF NOT EXISTS password_resets (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMPTZ
);

-- 12. failed_jobs (Laravel queue)
CREATE TABLE IF NOT EXISTS failed_jobs (
    id BIGSERIAL PRIMARY KEY,
    uuid VARCHAR(255) UNIQUE,
    connection TEXT NOT NULL,
    queue TEXT NOT NULL,
    payload TEXT NOT NULL,
    exception TEXT NOT NULL,
    failed_at TIMESTAMPTZ DEFAULT NOW()
);

-- 13. personal_access_tokens (Laravel Sanctum)
CREATE TABLE IF NOT EXISTS personal_access_tokens (
    id BIGSERIAL PRIMARY KEY,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) UNIQUE NOT NULL,
    abilities TEXT,
    last_used_at TIMESTAMPTZ,
    expires_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- DATOS SEMILLA
-- Roles
INSERT INTO roles (id, nombre, descripcion) VALUES
(1, 'Admin', 'Administrador del sistema'),
(2, 'Cliente', 'Cliente de LOZCAM'),
(3, 'Encargado', 'Encargado de obra/proyecto')
ON CONFLICT (id) DO NOTHING;

-- Usuario admin
INSERT INTO usuarios (id, nombre, email, password, rol_id, estado, created_at, updated_at) VALUES
(1, 'Admin General', 'admin@lozcam.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'aprobado', NOW(), NOW())
ON CONFLICT (email) DO NOTHING;

-- Usuario admin maestro
INSERT INTO usuarios (id, nombre, email, password, rol_id, estado, created_at, updated_at) VALUES
(2, 'Administrador LOZCAM', 'cristallegendario@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'aprobado', NOW(), NOW())
ON CONFLICT (email) DO NOTHING;

-- NOTA: El segundo password es un placeholder. Generar hash real con Laravel:
-- php artisan tinker
-- echo Hash::make('acerazul@123');

-- Fin del script. Todas las tablas y datos semilla creados.
