<?php
/**
 * Manejo de idioma y de las traducciones de la interfaz.
 * El espanol se carga con un pequeno corrector de acentos para mantener
 * los textos legibles sin depender de la configuracion del servidor.
 */

function idiomaActual()
{
    static $idioma = null;
    if ($idioma !== null) {
        return $idioma;
    }

    $permitidos = ['es', 'en'];
    if (isset($_COOKIE['petabyte_idioma']) && in_array($_COOKIE['petabyte_idioma'], $permitidos, true)) {
        $idioma = $_COOKIE['petabyte_idioma'];
    } elseif (isset($_SESSION['idioma']) && in_array($_SESSION['idioma'], $permitidos, true)) {
        $idioma = $_SESSION['idioma'];
    } else {
        $idioma = 'es';
    }
    return $idioma;
}

function cargarIdioma()
{
    $idioma = idiomaActual();
    $archivo = APP_ROOT . '/lang/' . $idioma . '.php';
    if (!is_file($archivo)) {
        $archivo = APP_ROOT . '/lang/es.php';
        $idioma = 'es';
    }
    $traducciones = require $archivo;
    if ($idioma === 'es') {
        foreach ($traducciones as $clave => $texto) {
            $traducciones[$clave] = acentuarEspanol($texto);
        }
    }
    $GLOBALS['traducciones'] = $traducciones;
    $GLOBALS['idioma_actual'] = $idioma;
}

function t($clave, $reemplazos = [])
{
    if (!isset($GLOBALS['traducciones'])) {
        cargarIdioma();
    }
    $texto = isset($GLOBALS['traducciones'][$clave]) ? $GLOBALS['traducciones'][$clave] : $clave;
    if (!empty($reemplazos)) {
        $pares = [];
        foreach ($reemplazos as $buscar => $valor) {
            $pares[':' . $buscar] = (string) $valor;
        }
        $texto = strtr($texto, $pares);
    }
    return $texto;
}

function traduccionesParaJs()
{
    if (!isset($GLOBALS['traducciones'])) {
        cargarIdioma();
    }
    return $GLOBALS['traducciones'];
}

function acentuarEspanol($texto)
{
    $mapa = [
        'Version' => 'Versión', 'version' => 'versión',
        'Categoria' => 'Categoría', 'categoria' => 'categoría',
        'Categorias' => 'Categorías', 'categorias' => 'categorías',
        'Informacion' => 'Información', 'informacion' => 'información',
        'Descripcion' => 'Descripción', 'descripcion' => 'descripción',
        'Descripciones' => 'Descripciones', 'descripciones' => 'descripciones',
        'Sesion' => 'Sesión', 'sesion' => 'sesión',
        'Contrasena' => 'Contraseña', 'contrasena' => 'contraseña',
        'Direccion' => 'Dirección', 'direccion' => 'dirección',
        'Aplicacion' => 'Aplicación', 'aplicacion' => 'aplicación',
        'Configuracion' => 'Configuración', 'configuracion' => 'configuración',
        'Eliminacion' => 'Eliminación', 'eliminacion' => 'eliminación',
        'Confirmacion' => 'Confirmación', 'confirmacion' => 'confirmación',
        'Actualizacion' => 'Actualización', 'actualizacion' => 'actualización',
        'Codigo' => 'Código', 'codigo' => 'código',
        'Numero' => 'Número', 'numero' => 'número',
        'Telefono' => 'Teléfono', 'telefono' => 'teléfono',
        'Electronico' => 'Electrónico', 'electronico' => 'electrónico',
        'Electronica' => 'Electrónica', 'electronica' => 'electrónica',
        'Automatico' => 'Automático', 'automatico' => 'automático',
        'Grafico' => 'Gráfico', 'grafico' => 'gráfico',
        'Grafica' => 'Gráfica', 'grafica' => 'gráfica',
        'Dinamico' => 'Dinámico', 'dinamico' => 'dinámico',
        'Dinamica' => 'Dinámica', 'dinamica' => 'dinámica',
        'Basico' => 'Básico', 'basico' => 'básico',
        'Practica' => 'Práctica', 'practica' => 'práctica',
        'Practico' => 'Práctico', 'practico' => 'práctico',
        'Academico' => 'Académico', 'academico' => 'académico',
        'Academica' => 'Académica', 'academica' => 'académica',
        'Diseno' => 'Diseño', 'diseno' => 'diseño',
        'Ingenieria' => 'Ingeniería', 'ingenieria' => 'ingeniería',
        'Computacion' => 'Computación', 'computacion' => 'computación',
        'Tecnologia' => 'Tecnología', 'tecnologia' => 'tecnología',
        'Formacion' => 'Formación', 'formacion' => 'formación',
        'Reflexion' => 'Reflexión', 'reflexion' => 'reflexión',
        'Declaracion' => 'Declaración', 'declaracion' => 'declaración',
        'Revision' => 'Revisión', 'revision' => 'revisión',
        'Validacion' => 'Validación', 'validacion' => 'validación',
        'Anio' => 'Año', 'anio' => 'año',
        'Dias' => 'Días', 'dias' => 'días',
        'Pagina' => 'Página', 'pagina' => 'página',
        'Paginas' => 'Páginas', 'paginas' => 'páginas',
        'Tambien' => 'También', 'tambien' => 'también',
        'Ademas' => 'Además', 'ademas' => 'además',
        'Despues' => 'Después', 'despues' => 'después',
        'Aqui' => 'Aquí', 'aqui' => 'aquí',
        'Asi' => 'Así', 'asi' => 'así',
        'Segun' => 'Según', 'segun' => 'según',
        'Conexion' => 'Conexión', 'conexion' => 'conexión',
        'Opcion' => 'Opción', 'opcion' => 'opción',
        'Seleccion' => 'Selección', 'seleccion' => 'selección',
        'Restriccion' => 'Restricción', 'restriccion' => 'restricción',
        'Normalizacion' => 'Normalización', 'normalizacion' => 'normalización',
        'Proteccion' => 'Protección', 'proteccion' => 'protección',
        'Paginacion' => 'Paginación', 'paginacion' => 'paginación',
        'Exportacion' => 'Exportación', 'exportacion' => 'exportación',
        'Accion' => 'Acción', 'accion' => 'acción',
        'Edicion' => 'Edición', 'edicion' => 'edición',
        'Foranea' => 'Foránea', 'foranea' => 'foránea',
        'Unica' => 'Única', 'unica' => 'única',
        'Exito' => 'Éxito', 'exito' => 'éxito',
        'Pais' => 'País', 'pais' => 'país',
        'Fotografia' => 'Fotografía', 'fotografia' => 'fotografía',
        'Garantia' => 'Garantía', 'garantia' => 'garantía',
        'Computo' => 'Cómputo', 'computo' => 'cómputo',
        'Movil' => 'Móvil', 'movil' => 'móvil',
        'Ingles' => 'Inglés', 'ingles' => 'inglés',
        'Espanol' => 'Español', 'espanol' => 'español',
        'Sincronizacion' => 'Sincronización', 'sincronizacion' => 'sincronización',
        'Transmision' => 'Transmisión', 'transmision' => 'transmisión',
        'Grabacion' => 'Grabación', 'grabacion' => 'grabación',
        'Metodo' => 'Método', 'metodo' => 'método',
        'Articulos' => 'Artículos', 'articulos' => 'artículos',
        'Bateria' => 'Batería', 'bateria' => 'batería',
        'Publicacion' => 'Publicación', 'publicacion' => 'publicación',
        'Calificacion' => 'Calificación', 'calificacion' => 'calificación',
        'Duracion' => 'Duración', 'duracion' => 'duración',
        'Instalacion' => 'Instalación', 'instalacion' => 'instalación',
        'Documentacion' => 'Documentación', 'documentacion' => 'documentación',
        'Evaluacion' => 'Evaluación', 'evaluacion' => 'evaluación',
        'Explicacion' => 'Explicación', 'explicacion' => 'explicación',
        'Analisis' => 'Análisis', 'analisis' => 'análisis',
        'Logica' => 'Lógica', 'logica' => 'lógica',
        'Rapido' => 'Rápido', 'rapido' => 'rápido',
        'Unico' => 'Único', 'unico' => 'único',
        'Ultimo' => 'Último', 'ultimo' => 'último',
        'Proximo' => 'Próximo', 'proximo' => 'próximo',
        'Maximo' => 'Máximo', 'maximo' => 'máximo',
        'Minimo' => 'Mínimo', 'minimo' => 'mínimo',
        'Aprendi' => 'Aprendí', 'aprendi' => 'aprendí',
        'Disene' => 'Diseñé', 'disene' => 'diseñé',
        'Construi' => 'Construí', 'construi' => 'construí',
        'Implemente' => 'Implementé', 'implemente' => 'implementé',
        'Utilice' => 'Utilicé', 'utilice' => 'utilicé',
        'Contribuyo' => 'Contribuyó', 'contribuyo' => 'contribuyó',
        'Permitio' => 'Permitió', 'permitio' => 'permitió',
        'Nacio' => 'Nació', 'nacio' => 'nació',
        'Sustituyo' => 'Sustituyó', 'sustituyo' => 'sustituyó',
        'Mejoraria' => 'Mejoraría', 'mejoraria' => 'mejoraría',
        'Gustaria' => 'Gustaría', 'gustaria' => 'gustaría',
        'Comprendi' => 'Comprendí', 'comprendi' => 'comprendí',
        'Practicas' => 'Prácticas', 'practicas' => 'prácticas',
        'Tecnicas' => 'Técnicas', 'tecnicas' => 'técnicas',
        'Basicos' => 'Básicos', 'basicos' => 'básicos',
        'Economico' => 'Económico', 'economico' => 'económico',
        'Publico' => 'Público', 'publico' => 'público',
    ];

    $mapa += [
        'Academica' => 'Académica', 'academica' => 'académica',
        'Academicas' => 'Académicas', 'academicas' => 'académicas',
        'Accion' => 'Acción', 'accion' => 'acción',
        'Ademas' => 'Además', 'ademas' => 'además',
        'Analisis' => 'Análisis', 'analisis' => 'análisis',
        'Anio' => 'Año', 'anio' => 'año',
        'Aqui' => 'Aquí', 'aqui' => 'aquí',
        'Articulos' => 'Artículos', 'articulos' => 'artículos',
        'Asi' => 'Así', 'asi' => 'así',
        'Aun' => 'Aún', 'aun' => 'aún',
        'Autonomo' => 'Autónomo', 'autonomo' => 'autónomo',
        'Autonomia' => 'Autonomía', 'autonomia' => 'autonomía',
        'Busqueda' => 'Búsqueda', 'busqueda' => 'búsqueda',
        'Calificacion' => 'Calificación', 'calificacion' => 'calificación',
        'Caracteristicas' => 'Características', 'caracteristicas' => 'características',
        'Catalogo' => 'Catálogo', 'catalogo' => 'catálogo',
        'Categoria' => 'Categoría', 'categoria' => 'categoría',
        'Categorias' => 'Categorías', 'categorias' => 'categorías',
        'Clasificacion' => 'Clasificación', 'clasificacion' => 'clasificación',
        'Codigo' => 'Código', 'codigo' => 'código',
        'Companeros' => 'Compañeros', 'companeros' => 'compañeros',
        'Computacion' => 'Computación', 'computacion' => 'computación',
        'Computo' => 'Cómputo', 'computo' => 'cómputo',
        'Conexion' => 'Conexión', 'conexion' => 'conexión',
        'Construi' => 'Construí', 'construi' => 'construí',
        'Contrasena' => 'Contraseña', 'contrasena' => 'contraseña',
        'Contrasenas' => 'Contraseñas', 'contrasenas' => 'contraseñas',
        'Contribuyo' => 'Contribuyó', 'contribuyo' => 'contribuyó',
        'Creacion' => 'Creación', 'creacion' => 'creación',
        'Declaracion' => 'Declaración', 'declaracion' => 'declaración',
        'Descripcion' => 'Descripción', 'descripcion' => 'descripción',
        'Detras' => 'Detrás', 'detras' => 'detrás',
        'Dias' => 'Días', 'dias' => 'días',
        'Direccion' => 'Dirección', 'direccion' => 'dirección',
        'Disenar' => 'Diseñar', 'disenar' => 'diseñar',
        'Disene' => 'Diseñé', 'disene' => 'diseñé',
        'Diseno' => 'Diseño', 'diseno' => 'diseño',
        'Distribucion' => 'Distribución', 'distribucion' => 'distribución',
        'Documentacion' => 'Documentación', 'documentacion' => 'documentación',
        'Duracion' => 'Duración', 'duracion' => 'duración',
        'Edicion' => 'Edición', 'edicion' => 'edición',
        'Electronico' => 'Electrónico', 'electronico' => 'electrónico',
        'Electrico' => 'Eléctrico', 'electrico' => 'eléctrico',
        'Eliminacion' => 'Eliminación', 'eliminacion' => 'eliminación',
        'Encontre' => 'Encontré', 'encontre' => 'encontré',
        'Espanol' => 'Español', 'espanol' => 'español',
        'Evaluacion' => 'Evaluación', 'evaluacion' => 'evaluación',
        'Exito' => 'Éxito', 'exito' => 'éxito',
        'Explicacion' => 'Explicación', 'explicacion' => 'explicación',
        'Foraneas' => 'Foráneas', 'foraneas' => 'foráneas',
        'Formacion' => 'Formación', 'formacion' => 'formación',
        'Fotografia' => 'Fotografía', 'fotografia' => 'fotografía',
        'Funcion' => 'Función', 'funcion' => 'función',
        'Garantia' => 'Garantía', 'garantia' => 'garantía',
        'Gestion' => 'Gestión', 'gestion' => 'gestión',
        'Grafica' => 'Gráfica', 'grafica' => 'gráfica',
        'Graficas' => 'Gráficas', 'graficas' => 'gráficas',
        'Gustaria' => 'Gustaría', 'gustaria' => 'gustaría',
        'Implemente' => 'Implementé', 'implemente' => 'implementé',
        'Informacion' => 'Información', 'informacion' => 'información',
        'Ingenieria' => 'Ingeniería', 'ingenieria' => 'ingeniería',
        'Ingles' => 'Inglés', 'ingles' => 'inglés',
        'Interes' => 'Interés', 'interes' => 'interés',
        'Linea' => 'Línea', 'linea' => 'línea',
        'Mas' => 'Más', 'mas' => 'más',
        'Maximo' => 'Máximo', 'maximo' => 'máximo',
        'Mejoraria' => 'Mejoraría', 'mejoraria' => 'mejoraría',
        'Menu' => 'Menú', 'menu' => 'menú',
        'Metodo' => 'Método', 'metodo' => 'método',
        'Minimo' => 'Mínimo', 'minimo' => 'mínimo',
        'Modulos' => 'Módulos', 'modulos' => 'módulos',
        'Movil' => 'Móvil', 'movil' => 'móvil',
        'Musica' => 'Música', 'musica' => 'música',
        'Nacio' => 'Nació', 'nacio' => 'nació',
        'Navegacion' => 'Navegación', 'navegacion' => 'navegación',
        'Normalizacion' => 'Normalización', 'normalizacion' => 'normalización',
        'Numero' => 'Número', 'numero' => 'número',
        'Numeros' => 'Números', 'numeros' => 'números',
        'Ocurrio' => 'Ocurrió', 'ocurrio' => 'ocurrió',
        'Opcion' => 'Opción', 'opcion' => 'opción',
        'Operacion' => 'Operación', 'operacion' => 'operación',
        'Pagina' => 'Página', 'pagina' => 'página',
        'Paginas' => 'Páginas', 'paginas' => 'páginas',
        'Paginacion' => 'Paginación', 'paginacion' => 'paginación',
        'Pais' => 'País', 'pais' => 'país',
        'Permitio' => 'Permitió', 'permitio' => 'permitió',
        'Practica' => 'Práctica', 'practica' => 'práctica',
        'Practicas' => 'Prácticas', 'practicas' => 'prácticas',
        'Presentacion' => 'Presentación', 'presentacion' => 'presentación',
        'Proteccion' => 'Protección', 'proteccion' => 'protección',
        'Rapida' => 'Rápida', 'rapida' => 'rápida',
        'Rapidos' => 'Rápidos', 'rapidos' => 'rápidos',
        'Razon' => 'Razón', 'razon' => 'razón',
        'Reflexion' => 'Reflexión', 'reflexion' => 'reflexión',
        'Retroalimentacion' => 'Retroalimentación', 'retroalimentacion' => 'retroalimentación',
        'Revision' => 'Revisión', 'revision' => 'revisión',
        'Salio' => 'Salió', 'salio' => 'salió',
        'Seccion' => 'Sección', 'seccion' => 'sección',
        'Sesion' => 'Sesión', 'sesion' => 'sesión',
        'Solida' => 'Sólida', 'solida' => 'sólida',
        'Subtitulo' => 'Subtítulo', 'subtitulo' => 'subtítulo',
        'Sustituyo' => 'Sustituyó', 'sustituyo' => 'sustituyó',
        'Tamano' => 'Tamaño', 'tamano' => 'tamaño',
        'Tambien' => 'También', 'tambien' => 'también',
        'Tecnica' => 'Técnica', 'tecnica' => 'técnica',
        'Tecnologia' => 'Tecnología', 'tecnologia' => 'tecnología',
        'Telefono' => 'Teléfono', 'telefono' => 'teléfono',
        'Telefonos' => 'Teléfonos', 'telefonos' => 'teléfonos',
        'Titulo' => 'Título', 'titulo' => 'título',
        'Todavia' => 'Todavía', 'todavia' => 'todavía',
        'Ultimo' => 'Último', 'ultimo' => 'último',
        'Ultimos' => 'Últimos', 'ultimos' => 'últimos',
        'Unico' => 'Único', 'unico' => 'único',
        'Util' => 'Útil', 'util' => 'útil',
        'Utilice' => 'Utilicé', 'utilice' => 'utilicé',
        'Vacia' => 'Vacía', 'vacia' => 'vacía',
        'Vacio' => 'Vacío', 'vacio' => 'vacío',
        'Validacion' => 'Validación', 'validacion' => 'validación',
        'Valido' => 'Válido', 'valido' => 'válido',
        'Version' => 'Versión', 'version' => 'versión',
        'Audifonos' => 'Audífonos', 'audifonos' => 'audífonos',
        'Microfonos' => 'Micrófonos', 'microfonos' => 'micrófonos',
        'Microfono' => 'Micrófono', 'microfono' => 'micrófono',
        'Camara' => 'Cámara', 'camara' => 'cámara',
        'Camaras' => 'Cámaras', 'camaras' => 'cámaras',
        'Robotica' => 'Robótica', 'robotica' => 'robótica',
        'Impresion' => 'Impresión', 'impresion' => 'impresión',
        'Energia' => 'Energía', 'energia' => 'energía',
        'Domotica' => 'Domótica', 'domotica' => 'domótica',
        'Automatizacion' => 'Automatización', 'automatizacion' => 'automatización',
        'Portatiles' => 'Portátiles', 'portatiles' => 'portátiles',
        'Portatil' => 'Portátil', 'portatil' => 'portátil',
        'Tactil' => 'Táctil', 'tactil' => 'táctil',
        'Tactiles' => 'Táctiles', 'tactiles' => 'táctiles',
        'Megapixeles' => 'Megapíxeles', 'megapixeles' => 'megapíxeles',
        'Bateria' => 'Batería', 'bateria' => 'batería',
        'Inalambrica' => 'Inalámbrica', 'inalambrica' => 'inalámbrica',
        'Inalambrico' => 'Inalámbrico', 'inalambrico' => 'inalámbrico',
        'Inalambricos' => 'Inalámbricos', 'inalambricos' => 'inalámbricos',
        'Perifericos' => 'Periféricos', 'perifericos' => 'periféricos',
        'Programacion' => 'Programación', 'programacion' => 'programación',
        'Comoda' => 'Cómoda', 'comoda' => 'cómoda',
        'Muneca' => 'Muñeca', 'muneca' => 'muñeca',
        'Vision' => 'Visión', 'vision' => 'visión',
        'Deteccion' => 'Detección', 'deteccion' => 'detección',
        'Caidas' => 'Caídas', 'caidas' => 'caídas',
        'Sueno' => 'Sueño', 'sueno' => 'sueño',
        'Composicion' => 'Composición', 'composicion' => 'composición',
        'Magnetica' => 'Magnética', 'magnetica' => 'magnética',
        'Sincronizacion' => 'Sincronización', 'sincronizacion' => 'sincronización',
        'Instalacion' => 'Instalación', 'instalacion' => 'instalación',
        'Rotula' => 'Rótula', 'rotula' => 'rótula',
        'Tripie' => 'Tripié', 'tripie' => 'tripié',
        'Centimetros' => 'Centímetros', 'centimetros' => 'centímetros',
        'Automatico' => 'Automático', 'automatico' => 'automático',
        'Automatica' => 'Automática', 'automatica' => 'automática',
        'Retractil' => 'Retráctil', 'retractil' => 'retráctil',
        'Optico' => 'Óptico', 'optico' => 'óptico',
        'Mecanico' => 'Mecánico', 'mecanico' => 'mecánico',
        'Esfericas' => 'Esféricas', 'esfericas' => 'esféricas',
        'Multiple' => 'Múltiple', 'multiple' => 'múltiple',
        'Construccion' => 'Construcción', 'construccion' => 'construcción',
        'Fluoroelastomeros' => 'Fluoroelastómeros', 'fluoroelastomeros' => 'fluoroelastómeros',
        'Lapiz' => 'Lápiz', 'lapiz' => 'lápiz',
        'Oxigeno' => 'Oxígeno', 'oxigeno' => 'oxígeno',
        'Periscopica' => 'Periscópica', 'periscopica' => 'periscópica',
        'Milimetros' => 'Milímetros', 'milimetros' => 'milímetros',
        'Nitidas' => 'Nítidas', 'nitidas' => 'nítidas',
        'Lider' => 'Líder', 'lider' => 'líder',
        'Iluminacion' => 'Iluminación', 'iluminacion' => 'iluminación',
        'Definicion' => 'Definición', 'definicion' => 'definición',
        'Grabacion' => 'Grabación', 'grabacion' => 'grabación',
        'Transmision' => 'Transmisión', 'transmision' => 'transmisión',
        'Mexico' => 'México', 'mexico' => 'méxico',
        'Espana' => 'España', 'espana' => 'españa',
        'Taiwan' => 'Taiwán',
        'Bogota' => 'Bogotá', 'Queretaro' => 'Querétaro',
        'Merida' => 'Mérida', 'Leon' => 'León', 'Tepatitlan' => 'Tepatitlán',
        'Sofia' => 'Sofía', 'Monica' => 'Mónica', 'Raul' => 'Raúl',
        'Hector' => 'Héctor', 'Angel' => 'Ángel', 'Lucia' => 'Lucía',
        'Ramirez' => 'Ramírez', 'Gutierrez' => 'Gutiérrez',
        'Vazquez' => 'Vázquez', 'Rios' => 'Ríos', 'Pena' => 'Peña',
        'Nunez' => 'Núñez',
        'Bajio' => 'Bajío', 'Logistica' => 'Logística', 'logistica' => 'logística',
        'Tecnicos' => 'Técnicos', 'tecnicos' => 'técnicos',
        'Tecnologica' => 'Tecnológica', 'tecnologica' => 'tecnológica',
        'Electronica' => 'Electrónica', 'electronica' => 'electrónica',
        'Almacen' => 'Almacén', 'almacen' => 'almacén',
        'Pacifico' => 'Pacífico', 'pacifico' => 'pacífico',
        'Innovacion' => 'Innovación', 'innovacion' => 'innovación',
    ];

    static $patronListo = null;
    if ($patronListo === null) {
        $claves = array_keys($mapa);
        usort($claves, function ($a, $b) {
            return strlen($b) - strlen($a);
        });
        $patronListo = '/(?<!:)\b(' . implode('|', array_map('preg_quote', $claves)) . ')\b/u';
    }

    return preg_replace_callback($patronListo, function ($coincidencia) use ($mapa) {
        return $mapa[$coincidencia[1]];
    }, $texto);
}

function temaActual()
{
    $permitidos = ['arena', 'marfil', 'negro'];
    if (isset($_COOKIE['petabyte_tema']) && in_array($_COOKIE['petabyte_tema'], $permitidos, true)) {
        return $_COOKIE['petabyte_tema'];
    }
    if (isset($_SESSION['tema']) && in_array($_SESSION['tema'], $permitidos, true)) {
        return $_SESSION['tema'];
    }
    return 'arena';
}

function temaEtiqueta($tema)
{
    return t('tema.' . $tema);
}
