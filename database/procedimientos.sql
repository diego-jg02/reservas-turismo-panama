-- Procedimientos almacenados que usan los modelos de la aplicación.
-- Reconstruidos a partir del código PHP, porque no estaban en el script original.
USE panama_turismo;
DELIMITER //

CREATE PROCEDURE sp_obtener_contactos()
BEGIN
    SELECT * FROM contactos ORDER BY fecha_envio DESC;
END //

CREATE PROCEDURE sp_obtener_contacto_por_id(IN p_id INT)
BEGIN
    SELECT * FROM contactos WHERE id_contacto = p_id;
END //

CREATE PROCEDURE sp_crear_contacto(IN p_nombre VARCHAR(100), IN p_email VARCHAR(100), IN p_asunto VARCHAR(150), IN p_mensaje TEXT)
BEGIN
    INSERT INTO contactos (nombre, email, asunto, mensaje) VALUES (p_nombre, p_email, p_asunto, p_mensaje);
END //

CREATE PROCEDURE sp_marcar_respondido(IN p_id INT)
BEGIN
    UPDATE contactos SET estado = 'Respondido' WHERE id_contacto = p_id;
END //

CREATE PROCEDURE sp_eliminar_contacto(IN p_id INT)
BEGIN
    DELETE FROM respuestas_contacto WHERE id_contacto = p_id;
    DELETE FROM contactos WHERE id_contacto = p_id;
END //

CREATE PROCEDURE sp_crear_respuesta(IN p_id_contacto INT, IN p_respuesta TEXT)
BEGIN
    INSERT INTO respuestas_contacto (id_contacto, respuesta) VALUES (p_id_contacto, p_respuesta);
END //

CREATE PROCEDURE sp_obtener_respuesta_por_contacto(IN p_id INT)
BEGIN
    SELECT * FROM respuestas_contacto WHERE id_contacto = p_id ORDER BY fecha_respuesta DESC LIMIT 1;
END //

CREATE PROCEDURE sp_reservas_por_mes()
BEGIN
    SELECT MONTH(fecha_reserva) AS mes_num, COUNT(*) AS total
    FROM reservas WHERE YEAR(fecha_reserva) = YEAR(CURDATE())
    GROUP BY MONTH(fecha_reserva) ORDER BY mes_num;
END //

CREATE PROCEDURE sp_reservas_por_provincia()
BEGIN
    SELECT p.provincia, COUNT(*) AS total
    FROM reservas r INNER JOIN paquetes p ON p.id_paquete = r.id_paquete
    GROUP BY p.provincia ORDER BY total DESC;
END //

CREATE PROCEDURE sp_ultimas_reservas(IN p_limite INT)
BEGIN
    SELECT r.id_reserva, r.nombre_cliente, p.nombre AS paquete, r.fecha_reserva, r.total
    FROM reservas r INNER JOIN paquetes p ON p.id_paquete = r.id_paquete
    ORDER BY r.id_reserva DESC LIMIT p_limite;
END //

CREATE PROCEDURE sp_filtrar_reservas(IN p_busqueda VARCHAR(100), IN p_provincia VARCHAR(50), IN p_desde DATE, IN p_hasta DATE)
BEGIN
    SELECT r.*, p.nombre, p.provincia, p.precio
    FROM reservas r INNER JOIN paquetes p ON p.id_paquete = r.id_paquete
    WHERE (p_busqueda IS NULL OR p.nombre LIKE CONCAT('%', p_busqueda, '%'))
      AND (p_provincia IS NULL OR p.provincia = p_provincia)
      AND (p_desde IS NULL OR r.fecha_reserva >= p_desde)
      AND (p_hasta IS NULL OR r.fecha_reserva <= p_hasta)
    ORDER BY r.id_reserva DESC;
END //

DELIMITER ;
