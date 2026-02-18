-- Script SQL para datos de prueba
-- Ejecutar después de crear las tablas principales

-- IMPORTANTE: Este script es opcional, solo para testing
-- Si ya tienes datos reales en tus tablas, NO ejecutes este script

-- ============================================================
-- DATOS DE PRUEBA PARA TESTING
-- ============================================================

-- Insertar usuario de prueba
-- Usuario: test / Contraseña: test123
INSERT INTO usuarios (username, password_hash) VALUES 
('test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('demo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Nota: Estas contraseñas están hasheadas con password_hash()
-- La contraseña para ambos usuarios es: "test123"

-- ============================================================
-- CONSULTAS ÚTILES PARA DESARROLLO
-- ============================================================

-- Ver todos los usuarios
SELECT * FROM usuarios;

-- Ver todas las elecciones de un usuario específico
SELECT ue.*, p.name as pais_nombre, c.name as continente_nombre
FROM usuario_eleccion ue
LEFT JOIN paises p ON ue.id_pais = p.id
LEFT JOIN continentes c ON ue.id_continente = c.id
WHERE ue.user_id = 1;

-- Contar países por continente
SELECT c.name, COUNT(p.id) as total_paises
FROM continentes c
LEFT JOIN paises p ON c.id = p.region_id
WHERE p.flag = 1
GROUP BY c.id, c.name
ORDER BY total_paises DESC;

-- Ver países más populares (más agregados por usuarios)
SELECT p.name, COUNT(ue.id) as veces_agregado
FROM paises p
LEFT JOIN usuario_eleccion ue ON p.id = ue.id_pais
WHERE p.flag = 1
GROUP BY p.id, p.name
ORDER BY veces_agregado DESC
LIMIT 10;

-- Ver estadísticas de un usuario
SELECT 
    COUNT(*) as total_paises,
    SUM(CASE WHEN visitado = 0 THEN 1 ELSE 0 END) as deseados,
    SUM(CASE WHEN visitado = 1 THEN 1 ELSE 0 END) as visitados
FROM usuario_eleccion
WHERE user_id = 1;

-- ============================================================
-- LIMPIAR DATOS DE PRUEBA
-- ============================================================

-- Eliminar elecciones de usuario de prueba
-- DELETE FROM usuario_eleccion WHERE user_id IN (1, 2);

-- Eliminar usuarios de prueba
-- DELETE FROM usuarios WHERE username IN ('test', 'demo');

-- ============================================================
-- VERIFICACIONES DE INTEGRIDAD
-- ============================================================

-- Verificar si hay países sin continente
SELECT p.id, p.name, p.region_id
FROM paises p
WHERE p.region_id IS NULL AND p.flag = 1;

-- Verificar si hay registros huérfanos en usuario_eleccion
SELECT ue.*
FROM usuario_eleccion ue
LEFT JOIN usuarios u ON ue.user_id = u.id
WHERE u.id IS NULL;

-- Verificar duplicados en usuario_eleccion
SELECT user_id, id_pais, COUNT(*) as duplicados
FROM usuario_eleccion
GROUP BY user_id, id_pais
HAVING COUNT(*) > 1;

-- ============================================================
-- OPTIMIZACIÓN (Ejecutar si hay problemas de rendimiento)
-- ============================================================

-- Analizar y optimizar tablas
ANALYZE TABLE continentes;
ANALYZE TABLE paises;
ANALYZE TABLE usuarios;
ANALYZE TABLE usuario_eleccion;

-- Reconstruir índices si es necesario
-- ALTER TABLE paises DROP INDEX idx_paises_region_id;
-- ALTER TABLE paises ADD INDEX idx_paises_region_id (region_id);

-- ============================================================
-- BACKUP RÁPIDO
-- ============================================================

-- Para hacer backup de las elecciones de usuario:
-- mysqldump -u root -p nombre_bd usuario_eleccion > backup_elecciones.sql

-- Para restaurar:
-- mysql -u root -p nombre_bd < backup_elecciones.sql
