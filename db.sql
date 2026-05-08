-- 1. Listado de Sensores ordenados Alfabéticamente
SELECT nombre 
FROM sensores 
ORDER BY nombre ASC;

-- 2. Cantidad de Sensores Por Central (Estación)
SELECT e.nombre AS Estacion, COUNT(es.sensor_id) AS Cantidad_Sensores
FROM estaciones e
JOIN estacion_sensor es ON e.id_estacion = es.estacion_id
GROUP BY e.nombre;

-- 3. Sensores de la Estación ubicada en Lat: 34.540037 Long: -58.558841
SELECT s.nombre
FROM sensores s
JOIN estacion_sensor es ON s.id = es.sensor_id
JOIN estaciones e ON es.estacion_id = e.id_estacion
WHERE e.latitud = 34.540037 AND e.longitud = -58.558841;

-- 4. Sensores en Localidades que comienzan con “V”
SELECT DISTINCT s.nombre
FROM sensores s
JOIN estacion_sensor es ON s.id = es.sensor_id
JOIN estaciones e ON es.estacion_id = e.id_estacion
JOIN localidad l ON e.localidad = l.Id
WHERE l.nombre LIKE 'V%';

-- 5. Promedio de Consumo Corriente en el Día de Hoy para Villa Ballester
SELECT AVG(m.valor) AS Promedio_Corriente
FROM medicion m
JOIN estacion_sensor es ON m.esstacion_sensor_id = es.id
JOIN estaciones e ON es.estacion_id = e.id_estacion
JOIN sensores s ON es.sensor_id = s.id
JOIN localidad l ON e.localidad = l.Id
WHERE l.nombre = 'Villa Ballester' 
  AND s.nombre = 'Corriente' 
  AND m.fecha = CURDATE();

-- 6. Valor Máximo de Potencia en el Día de Hoy para Villa Ballester
SELECT MAX(m.valor) AS Max_Potencia
FROM medicion m
JOIN estacion_sensor es ON m.esstacion_sensor_id = es.id
JOIN estaciones e ON es.estacion_id = e.id_estacion
JOIN sensores s ON es.sensor_id = s.id
JOIN localidad l ON e.localidad = l.Id
WHERE l.nombre = 'Villa Ballester' 
  AND s.nombre = 'Potencia' 
  AND m.fecha = CURDATE();

-- 7. Valor Mínimo de Tensión en el mes de Abril para Villa Ballester
SELECT MIN(m.valor) AS Min_Tension
FROM medicion m
JOIN estacion_sensor es ON m.esstacion_sensor_id = es.id
JOIN estaciones e ON es.estacion_id = e.id_estacion
JOIN sensores s ON es.sensor_id = s.id
JOIN localidad l ON e.localidad = l.Id
WHERE l.nombre = 'Villa Ballester' 
  AND s.nombre = 'Tensión' 
  AND MONTH(m.fecha) = 4;