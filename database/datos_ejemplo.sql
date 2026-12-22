-- Datos ficticios para probar la aplicación en local.
-- Panel: usuario "demo", contraseña "Demo2026!". Cámbiala si publicas la web.
USE panama_turismo;

INSERT INTO administradores (usuario, password) VALUES
    ('demo', '$2y$10$jY1LkmjQLqin2PIyKpVSC.HxDzMgLMywHFQamtdX0AtboEg//18eK');

INSERT INTO paquetes (nombre, provincia, descripcion, precio, dias, transporte, imagen) VALUES
    ('Islas de Bocas del Toro', 'Bocas del Toro', 'Recorrido en lancha por las islas, playa y snorkel.', 320.00, 3, 'Avión y lancha', 'Bocasdeltoro.jpg'),
    ('Escapada a Boquete', 'Chiriquí', 'Clima de montaña, café y vista al volcán.', 260.00, 3, 'Bus', 'imgp1.jpg'),
    ('Comarca Guna Yala', 'Guna Yala', 'Visita a comunidades e islas del Caribe.', 210.00, 2, '4x4 y lancha', 'imgp3.jpg'),
    ('El Valle de Antón', 'Coclé', 'Senderos, mercado y descanso entre montañas.', 95.00, 1, 'Bus', 'imgp4.jpg'),
    ('Isla Taboga', 'Panamá', 'Día de playa cerca de la ciudad.', 60.00, 1, 'Ferry', 'imgp5.jpg'),
    ('Portobelo histórico', 'Colón', 'Fuertes coloniales y bahía.', 75.00, 1, 'Bus', 'imgp7.jpg');

INSERT INTO reservas (id_paquete, nombre_cliente, email, telefono, fecha_reserva, personas, total, notas, fecha_creacion) VALUES
    (1, 'Cliente de prueba 1', 'cliente1@example.com', '6000-0001', '2026-07-10', 2, 640.00, NULL, '2026-04-12 10:00:00'),
    (5, 'Cliente de prueba 2', 'cliente2@example.com', '6000-0002', '2026-07-18', 4, 240.00, NULL, '2026-05-03 15:30:00'),
    (2, 'Cliente de prueba 3', 'cliente3@example.com', '6000-0003', '2026-08-02', 2, 520.00, NULL, '2026-05-21 09:15:00'),
    (3, 'Cliente de prueba 4', 'cliente4@example.com', '6000-0004', '2026-08-15', 3, 630.00, NULL, '2026-06-08 18:45:00'),
    (6, 'Cliente de prueba 5', 'cliente5@example.com', '6000-0005', '2026-08-20', 2, 150.00, NULL, '2026-06-19 11:20:00');
