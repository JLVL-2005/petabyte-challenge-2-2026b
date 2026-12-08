<?php
/**
 * Generador de datos ficticios para Petabyte.
 * Escribi este script para producir el archivo datos.sql con 25 categorias,
 * 50 proveedores y 100 productos congruentes con la tematica de la tienda.
 * Los datos son ficticios y las cuentas de prueba se generan con password_hash.
 */

ob_start();

$categorias = [
    ['Laptops', 'Equipos portatiles para estudio, trabajo y creacion de contenido.', 'Computo'],
    ['Telefonos Apple', 'Modelos iPhone nuevos y reacondicionados con garantia.', 'Movil'],
    ['Telefonos Android', 'Smartphones Android de gama media y alta.', 'Movil'],
    ['Tabletas', 'Tabletas para lectura, dibujo y productividad movil.', 'Movil'],
    ['Audifonos inalambricos', 'Audifonos ligeros para llamadas y musica diaria.', 'Audio'],
    ['Audifonos de diadema', 'Cancelacion de ruido y sonido de alta fidelidad.', 'Audio'],
    ['Bocinas inteligentes', 'Bocinas con asistente de voz y conexion inalambrica.', 'Audio'],
    ['Microfonos', 'Microfonos USB y XLR para grabacion y transmision.', 'Audio'],
    ['Camaras web', 'Video en alta definicion para reuniones y transmisiones.', 'Accesorios'],
    ['Relojes inteligentes', 'Seguimiento de actividad y notificaciones en la muneca.', 'Movil'],
    ['Cargadores y cables', 'Carga rapida y accesorios certificados.', 'Accesorios'],
    ['Fundas y protectores', 'Proteccion para telefonos y tabletas.', 'Accesorios'],
    ['Soportes y monopies', 'Bases estables para camaras, monitores y telefonos.', 'Accesorios'],
    ['Accesorios para creadores', 'Iluminacion, audio y video para contenido digital.', 'Accesorios'],
    ['Almacenamiento portatil', 'Discos, unidades SSD y memorias para respaldo.', 'Almacenamiento'],
    ['Ratones y teclados', 'Perifericos para oficina, programacion y juego.', 'Accesorios'],
    ['Monitores', 'Pantallas para trabajo, estudio y entretenimiento.', 'Computo'],
    ['Audio profesional', 'Equipo de estudio para mezcla y grabacion.', 'Audio'],
    ['Hogar inteligente', 'Dispositivos conectados para una casa mas comoda.', 'Hogar'],
    ['Accesorios Apple', 'Complementos originales para el ecosistema Apple.', 'Accesorios'],
    ['Realidad virtual', 'Visores y accesorios para experiencias inmersivas.', 'Computo'],
    ['Robotica', 'Kits y componentes para proyectos de robotica.', 'Computo'],
    ['Impresion 3D', 'Impresoras, filamentos y refacciones.', 'Computo'],
    ['Energia', 'Respaldo electrico y soluciones de carga.', 'Accesorios'],
    ['Domotica', 'Automatizacion de iluminacion, clima y seguridad.', 'Hogar'],
];

$nombresProveedor = [
    'Distribuidora Altos del Norte', 'Tecnologia Occidente', 'Suministros Pacifico',
    'Grupo Andino Digital', 'Comercializadora Bajio', 'Enlace Tecnologico Nacional',
    'Importadora Delta', 'Mayoreo Electronico Azteca', 'Soluciones Integrales Nova',
    'Distribuidora Peninsular', 'Red de Proveedores Centro', 'Logistica Digital Metro',
    'Abastos Tecnologicos Sur', 'Conexion Global Mayorista', 'Proveedora de Sistemas Orion',
    'Almacenes Tecnicos del Valle', 'Grupo Meridiano Electronico', 'Distribuidora Costa Digital',
    'Suministros Corporativos Alfa', 'Importaciones Tecnicas Beta', 'Comercial NovaTech',
    'Mayorista de Computo Gamma', 'Distribuidora de Audio Sonora', 'Proveedora Movil Latina',
    'Almacen Digital Andino', 'Red Comercial Tecnologica', 'Grupo de Distribucion Cobalto',
    'Suministros de Oficina Digital', 'Importadora de Accesorios Cumbre', 'Distribuidora de Redes Prisma',
    'Proveedora de Energia Urbana', 'Comercializadora de Equipos Vertex', 'Almacenes de Tecnologia Aplicada',
    'Distribuidora Central de Hardware', 'Suministros Creativos Aurora', 'Importadora de Dispositivos Nexus',
    'Grupo de Logistica Tecnologica', 'Proveedora de Consumo Digital', 'Distribuidora de Soluciones Lambda',
    'Comercial de Electronica del Norte', 'Almacen de Componentes Sigma', 'Distribuidora de Perifericos Omega',
    'Proveedora Integral de Tecnologia', 'Importadora de Redes del Pacifico', 'Grupo de Suministros Mercurio',
    'Distribuidora de Innovacion Abierta', 'Comercializadora de Futuro Digital', 'Proveedora de Sistemas Emergentes',
    'Almacen de Tecnologia Experimental', 'Distribuidora de Proyectos Especiales',
];

$contactos = [
    'Ana Lucia Ramirez', 'Carlos Mendoza', 'Sofia Herrera', 'Jorge Salazar', 'Mariana Torres',
    'Luis Fernando Ortiz', 'Paola Gutierrez', 'Ricardo Vazquez', 'Daniela Flores', 'Hector Luna',
    'Gabriela Ramos', 'Miguel Angel Soto', 'Valeria Campos', 'Oscar Delgado', 'Fernanda Rios',
    'Alejandro Pena', 'Monica Estrada', 'Raul Cervantes', 'Patricia Nunez', 'Eduardo Ibarra',
];

$ciudades = [
    ['Guadalajara', 'Mexico'], ['Zapopan', 'Mexico'], ['Tlaquepaque', 'Mexico'],
    ['Tepatitlan', 'Mexico'], ['Lagos de Moreno', 'Mexico'], ['Leon', 'Mexico'],
    ['Queretaro', 'Mexico'], ['Ciudad de Mexico', 'Mexico'], ['Monterrey', 'Mexico'],
    ['Puebla', 'Mexico'], ['Merida', 'Mexico'], ['Tijuana', 'Mexico'],
    ['Miami', 'Estados Unidos'], ['Houston', 'Estados Unidos'], ['Shenzhen', 'China'],
    ['Taipei', 'Taiwan'], ['Madrid', 'Espana'], ['Bogota', 'Colombia'],
    ['Santiago', 'Chile'], ['Lima', 'Peru'],
];

$grupos = [
    1 => [
        ['MacBook Air 13 pulgadas M3', 'Apple', 'MBA13M3', 24999, 12, 12, 'Nuevo', 'apple-macbook-pro-14-inch-space-grey.webp', 'Laptop ultraligera con chip M3, 8 GB de memoria y 256 GB de almacenamiento.', 1],
        ['MacBook Pro 14 pulgadas M3 Pro', 'Apple', 'MBP14M3P', 42999, 6, 12, 'Nuevo', 'apple-macbook-pro-14-inch-space-grey.webp', 'Equipo profesional con pantalla Liquid Retina, 18 GB de memoria y 512 GB de almacenamiento.', 1],
        ['Zenbook 14 OLED', 'Asus', 'UX3405', 27999, 9, 24, 'Nuevo', 'asus-zenbook-pro-dual-screen-laptop.webp', 'Laptop con pantalla OLED, procesador Intel Core Ultra y diseno delgado.', 0],
        ['MateBook X Pro', 'Huawei', 'MATEBOOKXPRO', 31999, 4, 12, 'Nuevo', 'huawei-matebook-x-pro.webp', 'Portatil premium con pantalla tactil, 16 GB de memoria y 1 TB de almacenamiento.', 1],
        ['Yoga Slim 7', 'Lenovo', 'YOGASLIM7', 23499, 0, 24, 'Reacondicionado', 'lenovo-yoga-920.webp', 'Laptop convertible con pantalla tactil, teclado retroiluminado y carga rapida.', 0],
    ],
    2 => [
        ['iPhone 15 Pro 256 GB', 'Apple', 'A3102', 22999, 15, 12, 'Nuevo', 'iphone-13-pro.webp', 'Telefono con chip A17 Pro, pantalla Super Retina y camara principal de 48 megapixeles.', 1],
        ['iPhone 15 128 GB', 'Apple', 'A3090', 17999, 22, 12, 'Nuevo', 'iphone-13-pro.webp', 'Modelo con puerto USB C, Dynamic Island y camara de 48 megapixeles.', 0],
        ['iPhone 14 128 GB', 'Apple', 'A2882', 14999, 18, 12, 'Nuevo', 'iphone-x.webp', 'Telefono con pantalla OLED, chip A15 Bionic y modo accion.', 0],
        ['iPhone 13 128 GB', 'Apple', 'A2633', 11999, 30, 12, 'Reacondicionado', 'iphone-6.webp', 'Equipo revisado con bateria certificada, pantalla OLED y doble camara.', 0],
        ['iPhone SE 64 GB', 'Apple', 'A2782', 8999, 8, 12, 'Nuevo', 'iphone-5s.webp', 'Formato compacto con chip A15 Bionic, Touch ID y carga inalambrica.', 0],
    ],
    3 => [
        ['Galaxy S24 256 GB', 'Samsung', 'SM-S921B', 19999, 14, 12, 'Nuevo', 'samsung-galaxy-s10.webp', 'Smartphone con inteligencia artificial, pantalla Dynamic AMOLED y triple camara.', 1],
        ['Galaxy A55 128 GB', 'Samsung', 'SM-A556E', 8999, 25, 12, 'Nuevo', 'samsung-galaxy-s8.webp', 'Modelo de gama media con pantalla Super AMOLED y bateria de larga duracion.', 0],
        ['Reno 11 256 GB', 'Oppo', 'CPH2609', 10999, 11, 12, 'Nuevo', 'oppo-f19-pro-plus.webp', 'Telefono con camara retrato, carga rapida y acabado resistente al agua.', 0],
        ['Realme 12 Pro 256 GB', 'Realme', 'RMX3840', 9499, 19, 12, 'Nuevo', 'realme-c35.webp', 'Equipo con camara periscopica, pantalla curva y 67 watts de carga.', 0],
        ['Vivo V30 256 GB', 'Vivo', 'V2318', 10499, 7, 12, 'Nuevo', 'vivo-x21.webp', 'Smartphone delgado con iluminacion para retratos y bateria de 5000 miliamperios.', 0],
    ],
    4 => [
        ['iPad Mini 6 64 GB', 'Apple', 'MK7P3LZ', 12999, 10, 12, 'Nuevo', 'ipad-mini-2021-starlight.webp', 'Tableta compacta con chip A15 Bionic y pantalla Liquid Retina de 8.3 pulgadas.', 1],
        ['iPad 10a generacion 64 GB', 'Apple', 'MPQ03LZ', 9999, 16, 12, 'Nuevo', 'ipad-mini-2021-starlight.webp', 'Tableta con pantalla de 10.9 pulgadas, USB C y camara frontal centrada.', 0],
        ['Galaxy Tab S9 FE 128 GB', 'Samsung', 'SM-X510', 11999, 9, 12, 'Nuevo', 'samsung-galaxy-tab-s8-plus-grey.webp', 'Tableta con lapiz incluido, pantalla de 10.9 pulgadas y resistencia al agua.', 0],
        ['Galaxy Tab A9 64 GB', 'Samsung', 'SM-X110', 5499, 21, 12, 'Nuevo', 'samsung-galaxy-tab-white.webp', 'Tableta ligera para estudio y entretenimiento con pantalla de 8.7 pulgadas.', 0],
        ['Tab M11 128 GB', 'Lenovo', 'TB330FU', 4999, 0, 12, 'Reacondicionado', 'samsung-galaxy-tab-white.webp', 'Equipo revisado con pantalla de 11 pulgadas, lapiz y funda de proteccion.', 0],
    ],
    5 => [
        ['AirPods Pro 2 USB C', 'Apple', 'MTJV3LZ', 6499, 20, 12, 'Nuevo', 'apple-airpods.webp', 'Audifonos con cancelacion activa de ruido, audio espacial y estuche de carga.', 1],
        ['AirPods 3', 'Apple', 'MPNY3LZ', 4299, 25, 12, 'Nuevo', 'apple-airpods.webp', 'Audifonos ligeros con audio espacial y hasta treinta horas de escucha.', 0],
        ['Beats Flex', 'Beats', 'MYMC2LL', 1799, 35, 12, 'Nuevo', 'beats-flex-wireless-earphones.webp', 'Audifonos inalambricos con banda flexible y bateria para todo el dia.', 0],
        ['Galaxy Buds FE', 'Samsung', 'SM-R400', 2299, 14, 12, 'Nuevo', 'apple-airpods.webp', 'Audifonos con cancelacion de ruido y ajuste ergonomico para uso diario.', 0],
        ['FreeBuds SE 2', 'Huawei', 'T0013', 1299, 40, 12, 'Nuevo', 'beats-flex-wireless-earphones.webp', 'Audifonos compactos con estuche de carga y conexion Bluetooth estable.', 0],
    ],
    6 => [
        ['AirPods Max', 'Apple', 'MGYH3LZ', 13999, 5, 12, 'Nuevo', 'apple-airpods-max-silver.webp', 'Audifonos de diadema con audio de alta fidelidad y cancelacion activa de ruido.', 1],
        ['WH-1000XM5', 'Sony', 'WH1000XM5', 8999, 8, 12, 'Nuevo', 'wiki-audifonos.jpg', 'Modelo con cancelacion de ruido leader, llamadas nitidas y treinta horas de bateria.', 0],
        ['QuietComfort 45', 'Bose', 'QC45', 7999, 6, 12, 'Reacondicionado', 'wiki-audifonos.jpg', 'Audifonos revisados con cancelacion de ruido y perfil de sonido equilibrado.', 0],
        ['Tune 770NC', 'JBL', 'T770NC', 2999, 17, 12, 'Nuevo', 'wiki-audifonos.jpg', 'Audifonos con cancelacion adaptativa, bateria de setenta horas y plegado.', 0],
        ['ATH-M50x', 'Audio Technica', 'ATHM50X', 4499, 3, 12, 'Nuevo', 'wiki-audifonos.jpg', 'Audifonos de monitoreo con drivers de 45 milimetros y cable desmontable.', 0],
    ],
    7 => [
        ['Echo Dot 5a generacion', 'Amazon', 'B09B8V1LZ3', 1499, 30, 12, 'Nuevo', 'amazon-echo-plus.webp', 'Bocina inteligente con Alexa, control por voz y sonido envolvente.', 0],
        ['HomePod mini', 'Apple', 'MY5G2LZ', 2499, 18, 12, 'Nuevo', 'apple-homepod-mini-cosmic-grey.webp', 'Bocina compacta con Siri, audio de 360 grados y control del hogar.', 1],
        ['Echo Pop', 'Amazon', 'B09ZX5F7DB', 999, 45, 12, 'Nuevo', 'amazon-echo-plus.webp', 'Bocina inteligente compacta con Alexa y diseno para cualquier espacio.', 0],
        ['HomePod 2a generacion', 'Apple', 'MQJ83LZ', 6999, 7, 12, 'Nuevo', 'apple-homepod-mini-cosmic-grey.webp', 'Bocina de alta fidelidad con audio espacial y sensores de ambiente.', 0],
        ['Echo Show 8', 'Amazon', 'B0BLS3F5T9', 3499, 12, 12, 'Reacondicionado', 'amazon-echo-plus.webp', 'Pantalla inteligente con Alexa, videollamadas y control de dispositivos.', 0],
    ],
    8 => [
        ['Yeti Nano', 'Blue', 'YETINANO', 2499, 10, 24, 'Nuevo', 'wiki-microfono.jpg', 'Microfono USB con patron cardioide y omnidireccional para grabacion.', 0],
        ['NT1', 'Rode', 'NT1', 6999, 4, 24, 'Nuevo', 'wiki-microfono.jpg', 'Microfono de condensador de estudio con bajo ruido y soporte incluido.', 1],
        ['Wireless GO II', 'Rode', 'WIGOII', 5499, 6, 24, 'Nuevo', 'wiki-microfono.jpg', 'Sistema inalambrico de dos canales para entrevistas y video.', 0],
        ['Snowball', 'Blue', 'SNOWBALL', 1799, 15, 12, 'Nuevo', 'wiki-microfono.jpg', 'Microfono USB con tres patrones de captura y base ajustable.', 0],
        ['Q2U', 'Samson', 'Q2U', 2299, 0, 12, 'Reacondicionado', 'wiki-microfono.jpg', 'Microfono dinamico con conexion USB y XLR para podcast y streaming.', 0],
    ],
    9 => [
        ['Brio 4K', 'Logitech', 'BRIO', 4999, 8, 24, 'Nuevo', 'wiki-webcam.jpg', 'Camara web con video 4K, HDR y campo de vision ajustable.', 1],
        ['C920S', 'Logitech', 'C920S', 1799, 22, 12, 'Nuevo', 'wiki-webcam.jpg', 'Camara web Full HD con enfoque automatico y obturador de privacidad.', 0],
        ['500 FHD', 'Lenovo', '500FHD', 899, 35, 12, 'Nuevo', 'wiki-webcam.jpg', 'Camara web Full HD con microfonos integrados y clip universal.', 0],
        ['Kiyo', 'Razer', 'KIYO', 2999, 9, 24, 'Nuevo', 'wiki-webcam.jpg', 'Camara web para streaming con anillo de luz ajustable.', 0],
        ['PCW3', 'Aukey', 'PCW3', 1299, 14, 12, 'Reacondicionado', 'wiki-webcam.jpg', 'Camara web gran angular revisada con soporte para monitor.', 0],
    ],
    10 => [
        ['Apple Watch Series 9 41 mm', 'Apple', 'MR9A3LZ', 9999, 12, 12, 'Nuevo', 'apple-watch-series-4-gold.webp', 'Reloj con pantalla siempre activa, sensor de oxigeno y chip S9.', 1],
        ['Apple Watch SE 40 mm', 'Apple', 'MRE03LZ', 6499, 20, 12, 'Nuevo', 'apple-watch-series-4-gold.webp', 'Reloj con deteccion de caidas, entrenamiento y notificaciones.', 0],
        ['Galaxy Watch 6 40 mm', 'Samsung', 'SM-R930', 7999, 7, 12, 'Nuevo', 'apple-watch-series-4-gold.webp', 'Reloj con monitor de sueno, composicion corporal y Wear OS.', 0],
        ['GTS 4 Mini', 'Amazfit', 'GTS4MINI', 1999, 28, 12, 'Nuevo', 'apple-watch-series-4-gold.webp', 'Reloj ligero con GPS, catorce dias de bateria y mas de cien modos deportivos.', 0],
        ['Apple Watch Ultra 2', 'Apple', 'MREG3LZ', 18999, 3, 12, 'Reacondicionado', 'apple-watch-series-4-gold.webp', 'Equipo de titanio revisado con GPS de doble frecuencia y gran autonomia.', 0],
    ],
    11 => [
        ['Cargador USB C 30 W', 'Apple', 'MHJA3LZ', 899, 40, 12, 'Nuevo', 'apple-iphone-charger.webp', 'Cargador compacto de carga rapida compatible con iPhone y iPad.', 0],
        ['MagSafe Battery Pack', 'Apple', 'MJWY3LZ', 2999, 8, 12, 'Nuevo', 'apple-magsafe-battery-pack.webp', 'Bateria magnetica portatil para cargar el iPhone sin cables.', 0],
        ['BoostCharge 3 en 1', 'Belkin', 'BOOSTCHARGE', 2499, 12, 24, 'Nuevo', 'apple-airpower-wireless-charger.webp', 'Base inalambrica para cargar telefono, reloj y audifonos al mismo tiempo.', 1],
        ['Cable USB C a Lightning 2 m', 'Apple', 'MQGH2LZ', 599, 60, 12, 'Nuevo', 'apple-iphone-charger.webp', 'Cable de carga y sincronizacion con conectores reforzados.', 0],
        ['AirPower Wireless Charger', 'Apple', 'APW1', 1999, 5, 12, 'Reacondicionado', 'apple-airpower-wireless-charger.webp', 'Base de carga inalambrica revisada para dispositivos compatibles.', 0],
    ],
    12 => [
        ['Funda silicona MagSafe iPhone 15', 'Apple', 'MT203LZ', 1199, 30, 12, 'Nuevo', 'iphone-12-silicone-case-with-magsafe-plum.webp', 'Funda de silicona con imanes MagSafe y proteccion para la camara.', 0],
        ['Presidio iPhone 15 Pro', 'Speck', 'PRESIDIO', 699, 45, 12, 'Nuevo', 'iphone-12-silicone-case-with-magsafe-plum.webp', 'Funda transparente con proteccion contra caidas y bordes reforzados.', 0],
        ['UltraGlass protector', 'Belkin', 'ULTRAGLASS', 399, 80, 12, 'Nuevo', 'iphone-12-silicone-case-with-magsafe-plum.webp', 'Protector de pantalla templado con instalacion sencilla y alta transparencia.', 0],
        ['Rugged Armor tablet', 'Spigen', 'RUGGED', 899, 22, 12, 'Nuevo', 'iphone-12-silicone-case-with-magsafe-plum.webp', 'Funda resistente para tableta con esquinas reforzadas y soporte.', 0],
        ['Juice Pack iPhone 15', 'Mophie', 'JUICE', 1999, 6, 24, 'Reacondicionado', 'iphone-12-silicone-case-with-magsafe-plum.webp', 'Funda con bateria integrada revisada para extender la jornada.', 0],
    ],
    13 => [
        ['Monopie Compact', 'Manfrotto', 'COMPACT', 1899, 10, 24, 'Nuevo', 'monopod.webp', 'Monopie de aluminio con rotula y base para camara o telefono.', 0],
        ['Palo selfie MT-08', 'Ulanzi', 'MT08', 599, 35, 12, 'Nuevo', 'selfie-stick-monopod.webp', 'Palo selfie con tripie, control remoto y soporte para telefono.', 0],
        ['Pedestal ST-100', 'Neewer', 'ST100', 4499, 4, 12, 'Nuevo', 'tv-studio-camera-pedestal.webp', 'Pedestal de estudio con ruedas y ajuste de altura para camara.', 0],
        ['Soporte de escritorio', 'Vivo', 'STANDV001', 1299, 18, 24, 'Nuevo', 'monopod.webp', 'Soporte de metal para monitor con ajuste de altura y giro.', 0],
        ['Brazo articulado', 'Amazon Basics', 'ABMOUNT', 899, 14, 12, 'Nuevo', 'monopod.webp', 'Brazo articulado para monitor o tableta con montaje en escritorio.', 0],
    ],
    14 => [
        ['Aro de luz Ring18', 'Neewer', 'RING18', 1499, 20, 12, 'Nuevo', 'selfie-lamp-with-iphone.webp', 'Aro de luz de 18 pulgadas con tripie y soporte para telefono.', 0],
        ['Facecam 4K', 'Elgato', 'FACECAM', 5999, 5, 24, 'Nuevo', 'wiki-webcam.jpg', 'Camara web para creadores con video 4K y software de ajuste.', 1],
        ['Wave 3', 'Elgato', 'WAVE3', 3499, 10, 24, 'Nuevo', 'wiki-microfono.jpg', 'Microfono USB para podcast con controles tactiles y silenciamiento.', 0],
        ['Fondo verde plegable', 'Emart', 'GREEN100', 899, 12, 12, 'Nuevo', 'tv-studio-camera-pedestal.webp', 'Fondo croma de 100 por 150 centimetros con soporte plegable.', 0],
        ['Soporte ST-07', 'Ulanzi', 'ST07', 499, 40, 12, 'Nuevo', 'selfie-stick-monopod.webp', 'Soporte ajustable para telefono con montaje en escritorio.', 0],
    ],
    15 => [
        ['Disco duro externo 4 TB', 'Seagate', 'STKR4000400', 3299, 15, 24, 'Nuevo', 'wiki-disco-duro.jpg', 'Unidad de escritorio con conexion USB 3.0 y respaldo automatico.', 1],
        ['Disco duro externo 2 TB', 'Western Digital', 'WDBYVG0020', 1899, 25, 24, 'Nuevo', 'wiki-disco-duro.jpg', 'Disco portatil compacto con cifrado de hardware y software de respaldo.', 0],
        ['SSD portatil 1 TB', 'Samsung', 'MUPC1T0', 3499, 9, 36, 'Nuevo', 'wiki-disco-duro.jpg', 'Unidad SSD con velocidades de lectura de hasta 1050 megabytes por segundo.', 0],
        ['SSD portatil 500 GB', 'Crucial', 'CT500X8', 1599, 18, 36, 'Nuevo', 'wiki-disco-duro.jpg', 'Unidad compacta resistente a golpes con conexion USB C.', 0],
        ['Memoria USB 128 GB', 'Kingston', 'DTX128', 399, 70, 12, 'Nuevo', 'wiki-disco-duro.jpg', 'Memoria USB 3.2 con tapa retractil y alta velocidad de transferencia.', 0],
    ],
    16 => [
        ['MX Master 3S', 'Logitech', '910006559', 3499, 10, 24, 'Nuevo', 'wiki-raton.jpg', 'Mouse inalambrico ergonomico con sensor de 8000 puntos y desplazamiento rapido.', 1],
        ['DeathAdder V3', 'Razer', 'RZ010463', 2299, 16, 24, 'Nuevo', 'wiki-raton.jpg', 'Mouse gamer ultraligero con sensor optico de 30000 puntos.', 0],
        ['Keychron K2', 'Keychron', 'K2V2', 2999, 8, 12, 'Nuevo', 'wiki-teclado.jpg', 'Teclado mecanico inalambrico con iluminacion y distribucion compacta.', 0],
        ['MX Keys', 'Logitech', '920009416', 3199, 12, 24, 'Nuevo', 'wiki-teclado.jpg', 'Teclado inalambrico con teclas esfericas y deteccion de manos.', 0],
        ['K860 Ergo', 'Logitech', '920009052', 2799, 5, 24, 'Reacondicionado', 'wiki-teclado.jpg', 'Teclado ergonomico revisado con reposamanos y conexion multiple.', 0],
    ],
    17 => [
        ['Monitor 27 pulgadas 4K', 'LG', '27UP850', 8999, 7, 36, 'Nuevo', 'wiki-monitor.jpg', 'Pantalla 4K con USB C, cobertura DCI P3 y soporte ajustable.', 1],
        ['Monitor 24 pulgadas Full HD', 'Samsung', 'LS24C310', 3299, 20, 36, 'Nuevo', 'wiki-monitor.jpg', 'Monitor de oficina con panel IPS, 75 hercios y bordes delgados.', 0],
        ['Monitor gamer 27 pulgadas', 'Asus', 'VG27AQ', 7499, 9, 36, 'Nuevo', 'wiki-monitor.jpg', 'Pantalla QHD de 165 hercios con sincronizacion adaptativa.', 0],
        ['Monitor ultrawide 34 pulgadas', 'Dell', 'U3421WE', 15999, 4, 36, 'Nuevo', 'wiki-monitor.jpg', 'Pantalla curva para productividad con USB C y altavoces integrados.', 0],
        ['Monitor portatil 15.6 pulgadas', 'AOC', 'I1601FWUX', 3999, 0, 12, 'Reacondicionado', 'wiki-monitor.jpg', 'Monitor portatil revisado con conexion USB C y funda protectora.', 0],
    ],
    18 => [
        ['Scarlett Solo', 'Focusrite', 'SCARLETTSOLO', 3499, 8, 24, 'Nuevo', 'wiki-audifonos.jpg', 'Interfaz de audio USB con preamplificador y salida para monitores.', 0],
        ['ATH-M40x', 'Audio Technica', 'ATHM40X', 2999, 12, 24, 'Nuevo', 'wiki-audifonos.jpg', 'Audifonos de monitoreo con respuesta plana y cables intercambiables.', 0],
        ['NT1 Kit', 'Rode', 'NT1KIT', 7499, 5, 24, 'Nuevo', 'wiki-microfono.jpg', 'Microfono de condensador con soporte, pop filter y cable XLR.', 0],
        ['Eris 3.5', 'PreSonus', 'ERIS35', 4999, 6, 24, 'Nuevo', 'wiki-bocina.jpg', 'Par de monitores de estudio compactos con conexion balanceada.', 0],
        ['HDJ-X5', 'Pioneer', 'HDJX5', 3999, 4, 12, 'Reacondicionado', 'wiki-audifonos.jpg', 'Audifonos para DJ revisados con aislamiento de ruido y construccion resistente.', 0],
    ],
    19 => [
        ['Echo Hub', 'Amazon', 'B0C5H2Q7XK', 2999, 10, 12, 'Nuevo', 'amazon-echo-plus.webp', 'Panel inteligente para controlar dispositivos del hogar con Alexa.', 0],
        ['HomePod mini blanco', 'Apple', 'MY5G2LZB', 2499, 15, 12, 'Nuevo', 'apple-homepod-mini-cosmic-grey.webp', 'Bocina inteligente con Siri y automatizaciones para el hogar.', 0],
        ['Echo Dot con reloj', 'Amazon', 'B09WX6C5G7', 1799, 20, 12, 'Nuevo', 'amazon-echo-plus.webp', 'Bocina con pantalla de reloj, Alexa y sensores de temperatura.', 0],
        ['Tapo P100', 'TP-Link', 'TAPOP100', 399, 50, 24, 'Nuevo', 'amazon-echo-plus.webp', 'Enchufe inteligente con control por voz y programacion horaria.', 0],
        ['Tapo C200', 'TP-Link', 'TAPOC200', 899, 18, 24, 'Nuevo', 'wiki-webcam.jpg', 'Camara de seguridad interior con vision nocturna y movimiento.', 0],
    ],
    20 => [
        ['MagSafe Battery Pack', 'Apple', 'MJWY3LZ', 2999, 8, 12, 'Nuevo', 'apple-magsafe-battery-pack.webp', 'Bateria magnetica para iPhone con carga inalambrica portatil.', 0],
        ['Cargador Apple 20 W', 'Apple', 'MHJA3LZ', 699, 35, 12, 'Nuevo', 'apple-iphone-charger.webp', 'Adaptador de corriente USB C de carga rapida para iPhone.', 0],
        ['Correa deportiva Apple Watch', 'Apple', 'MTP03AM', 1199, 20, 12, 'Nuevo', 'apple-watch-series-4-gold.webp', 'Correa de fluoroelastomeros para Apple Watch en talla ajustable.', 0],
        ['Funda MagSafe iPhone 15', 'Apple', 'MT203LZ', 1199, 25, 12, 'Nuevo', 'iphone-12-silicone-case-with-magsafe-plum.webp', 'Funda de silicona con imanes para accesorios MagSafe.', 0],
        ['AirPods 2', 'Apple', 'MV7N2LZ', 3299, 12, 12, 'Nuevo', 'apple-airpods.webp', 'Audifonos inalambricos con estuche de carga y conexion automatica.', 0],
    ],
];

$codigos = [
    1 => 'LAP', 2 => 'IAP', 3 => 'AND', 4 => 'TAB', 5 => 'AUD', 6 => 'DIA', 7 => 'BOC',
    8 => 'MIC', 9 => 'WEB', 10 => 'REL', 11 => 'CAR', 12 => 'FUN', 13 => 'SOP', 14 => 'CRE',
    15 => 'ALM', 16 => 'PER', 17 => 'MON', 18 => 'APR', 19 => 'HOG', 20 => 'ACC',
];

function limpiar($texto)
{
    return str_replace("'", "''", $texto);
}

require_once __DIR__ . '/../app/i18n.php';

function acentuar($texto)
{
    return acentuarEspanol($texto);
}

function fecha($indice)
{
    $base = strtotime('2026-07-01 09:00:00');
    return date('Y-m-d H:i:s', $base + ($indice * 129600) + (($indice % 7) * 3600));
}

echo "-- Datos ficticios de Petabyte. Generados con database/generar_datos.php.\n";
echo "-- Uso: mysql -u root -p petabyte_tienda < database/datos.sql\n\n";
echo "USE petabyte_tienda;\n";
echo "SET NAMES utf8mb4;\n";
echo "START TRANSACTION;\n\n";

echo "-- Categorias\n";
foreach ($categorias as $indice => $categoria) {
    $id = $indice + 1;
    $activo = $id <= 20 ? 1 : 1;
    echo "INSERT INTO categorias (id, nombre, descripcion, departamento, activo) VALUES ("
        . $id . ", '" . limpiar(acentuar($categoria[0])) . "', '" . limpiar(acentuar($categoria[1])) . "', '"
        . $categoria[2] . "', " . $activo . ");\n";
}
echo "\n";

echo "-- Proveedores\n";
foreach ($nombresProveedor as $indice => $nombre) {
    $id = $indice + 1;
    $slug = strtolower($nombre);
    $slug = str_replace([' ', 'á', 'é', 'í', 'ó', 'ú', 'ñ'], ['', 'a', 'e', 'i', 'o', 'u', 'n'], $slug);
    $contacto = $contactos[$indice % count($contactos)];
    $ciudad = $ciudades[$indice % count($ciudades)];
    $correo = 'ventas' . $id . '@' . $slug . '.example.com';
    $telefono = $ciudad[1] === 'Mexico' ? '+52 33 1000 ' . str_pad((string) (1000 + $id), 4, '0', STR_PAD_LEFT) : '+1 305 555 ' . str_pad((string) (100 + $id), 4, '0', STR_PAD_LEFT);
    $web = 'https://example.com/proveedores/' . $slug;
    $dias = 3 + (($indice * 3) % 28);
    $calificacion = 3.5 + (($indice % 4) * 0.5);
    $registrado = date('Y-m-d', strtotime('2024-01-15') + ($indice * 18 * 86400));
    echo "INSERT INTO proveedores (id, nombre, contacto, correo, telefono, pais, ciudad, sitio_web, tiempo_entrega_dias, calificacion, activo, registrado_en) VALUES ("
        . $id . ", '" . limpiar(acentuar($nombre)) . "', '" . limpiar(acentuar($contacto)) . "', '" . $correo . "', '" . $telefono . "', '"
        . acentuar($ciudad[1]) . "', '" . acentuar($ciudad[0]) . "', '" . $web . "', " . $dias . ", " . number_format($calificacion, 1, '.', '') . ", 1, '" . $registrado . "');\n";
}
echo "\n";

echo "-- Productos\n";
$indiceGlobal = 0;
foreach ($grupos as $categoriaId => $productos) {
    foreach ($productos as $posicion => $producto) {
        $indiceGlobal++;
        $sku = 'PET-' . $codigos[$categoriaId] . '-' . str_pad((string) ($posicion + 1), 3, '0', STR_PAD_LEFT);
        $proveedorId = (($indiceGlobal - 1) % 45) + 1;
        $fecha = fecha($indiceGlobal);
        echo "INSERT INTO productos (nombre, descripcion, marca, modelo, sku, precio, existencias, garantia_meses, estado, categoria_id, proveedor_id, imagen, destacado, creado_en) VALUES ('"
            . limpiar(acentuar($producto[0])) . "', '" . limpiar(acentuar($producto[8])) . "', '" . limpiar($producto[1]) . "', '" . limpiar($producto[2]) . "', '"
            . $sku . "', " . number_format($producto[3], 2, '.', '') . ", " . $producto[4] . ", " . $producto[5] . ", '" . $producto[6] . "', "
            . $categoriaId . ", " . $proveedorId . ", 'assets/img/productos/" . $producto[7] . "', " . $producto[9] . ", '" . $fecha . "');\n";
    }
}
echo "\n";

echo "-- Usuarios de prueba\n";
$hashAdmin = password_hash('Petabyte2026!', PASSWORD_DEFAULT);
$hashUsuario = password_hash('Usuario2026!', PASSWORD_DEFAULT);
echo "INSERT INTO usuarios (nombre, usuario, correo, contrasena, rol, foto, activo) VALUES ('José Luis Vidrio Lizaola', 'admin', 'jose.vidrio1639@alumnos.udg.mx', '" . $hashAdmin . "', 'administrador', 'https://github.com/JLVL-2005.png?size=400', 1);\n";
echo "INSERT INTO usuarios (nombre, usuario, correo, contrasena, rol, foto, activo) VALUES ('Ana Sofia Ramirez', 'usuario', 'ana.ramirez@example.com', '" . $hashUsuario . "', 'usuario', NULL, 1);\n";
echo "\nCOMMIT;\n";

$sql = ob_get_clean();
$destino = __DIR__ . '/datos.sql';
file_put_contents($destino, $sql);
echo "Archivo generado: database/datos.sql (" . strlen($sql) . " bytes)\n";
