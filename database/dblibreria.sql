CREATE DATABASE IF NOT EXISTS dblibreria CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE dblibreria;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS titulos;
DROP TABLE IF EXISTS tiendas;
DROP TABLE IF EXISTS publicadores;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------
-- Tabla publicadores (editoriales)
-- -----------------------------------------------------
CREATE TABLE publicadores (
    id_pub     CHAR(4)     NOT NULL,
    nombre_pub VARCHAR(40) NULL,
    ciudad     VARCHAR(20) NULL,
    estado     CHAR(2)     NULL,
    pais       VARCHAR(30) NULL DEFAULT 'USA',
    PRIMARY KEY (id_pub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO publicadores (id_pub, nombre_pub, ciudad, estado, pais) VALUES
('D001', 'Editora Corripio',                  'Santo Domingo',  NULL, 'República Dominicana'),
('D002', 'Editora Taller',                    'Santo Domingo',  NULL, 'República Dominicana'),
('U001', 'Algonquin Books of Chapel Hill',    'Chapel Hill',    'NC', 'USA'),
('U002', 'Riverhead Books',                   'New York',       'NY', 'USA');

-- -----------------------------------------------------
-- Tabla tiendas
-- -----------------------------------------------------
CREATE TABLE tiendas (
    id_tienda        CHAR(4)     NOT NULL,
    nombre_tienda    VARCHAR(40) NOT NULL,
    direccion_tienda VARCHAR(40) NULL,
    ciudad           VARCHAR(20) NULL,
    estado           CHAR(2)     NULL,
    cod_postal       CHAR(5)     NULL,
    PRIMARY KEY (id_tienda)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tiendas (id_tienda, nombre_tienda, direccion_tienda, ciudad, estado, cod_postal) VALUES
('6380', 'Eric the Read Books',                    '788 Catamaugus Ave.',   'Seattle',  'WA', '98056'),
('7066', 'Barnum''s',                              '567 Pasadena Ave.',     'Tustin',   'CA', '92789'),
('7067', 'News & Brews',                           '577 First St.',         'Los Gatos','CA', '96745'),
('7131', 'Doc-U-Mat: Quality Laundry and Books',   '24-A Avogadro Way',     'Remulade', 'WA', '98014'),
('7896', 'Fricative Bookshop',                     '89 Madison St.',        'Fremont',  'CA', '90019'),
('8042', 'Bookbeat',                               '679 Carson St.',        'Portland', 'OR', '89076');

-- -----------------------------------------------------
-- Tabla titulos (libros)
-- -----------------------------------------------------
CREATE TABLE titulos (
    id_titulo    VARCHAR(6)    NOT NULL,
    titulo       VARCHAR(80)   NOT NULL,
    autor        VARCHAR(60)   NULL,
    tipo         CHAR(12)      NOT NULL DEFAULT 'UNDECIDED',
    id_pub       CHAR(4)       NULL,
    precio       DECIMAL(10,2) NULL,
    avance       DECIMAL(10,2) NULL,
    total_ventas INT           NULL,
    notas        VARCHAR(200)  NULL,
    fecha_pub    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    contrato     TINYINT(1)    NOT NULL DEFAULT 0,
    PRIMARY KEY (id_titulo),
    KEY idx_titulos_pub (id_pub),
    CONSTRAINT fk_titulos_publicadores FOREIGN KEY (id_pub)
        REFERENCES publicadores (id_pub) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO titulos (id_titulo, titulo, autor, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato) VALUES
('NV1882', 'Enriquillo', 'Manuel de Jesús Galván', 'novela', 'D002', 15.00, 3000.00, 5200, 'Novela histórica sobre la resistencia del cacique taíno Enriquillo durante la colonización española.', '1882-01-01', 1),
('NV1936', 'La Mañosa', 'Juan Bosch', 'novela', 'D001', 12.50, 2500.00, 3100, 'Novela de Juan Bosch ambientada en la vida rural dominicana.', '1936-01-01', 1),
('NV1939', 'Over', 'Ramón Marrero Aristy', 'novela', 'D001', 14.00, 3500.00, 4800, 'Novela de denuncia social sobre la vida en los ingenios azucareros dominicanos.', '1939-01-01', 1),
('PO1949', 'Hay un país en el mundo', 'Pedro Mir', 'poesia', 'D002', 9.99, 1500.00, 6100, 'Poema emblemático de Pedro Mir, Poeta Nacional de la República Dominicana.', '1949-01-01', 1),
('NV1994', 'En el tiempo de las mariposas', 'Julia Álvarez', 'novela', 'U001', 16.95, 6000.00, 25000, 'Novela sobre las hermanas Mirabal y su lucha contra la dictadura de Trujillo.', '1994-01-01', 1),
('NV2007', 'La maravillosa vida breve de Óscar Wao', 'Junot Díaz', 'novela', 'U002', 18.00, 8000.00, 30000, 'Novela sobre un joven dominicano-estadounidense y la historia de su familia, marcada por la dictadura de Trujillo.', '2007-09-06', 1);