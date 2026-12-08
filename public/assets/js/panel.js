/**
 * Panel general con Chart.js.
 * Pinto los indicadores y las dos graficas con los datos que entrega el
 * servidor y los actualizo cuando cambia el filtro de categoria o proveedor.
 */
(function () {
    'use strict';

    var contenedor = document.getElementById('datosPanel');
    if (!contenedor || !window.Chart) {
        return;
    }

    var datos;
    try {
        datos = JSON.parse(contenedor.textContent);
    } catch (error) {
        return;
    }

    var estilo = getComputedStyle(document.documentElement);
    var colorTexto = estilo.getPropertyValue('--texto').trim() || '#232019';
    var colorSuave = estilo.getPropertyValue('--texto-suave').trim() || '#6d6455';
    var colorLinea = estilo.getPropertyValue('--linea').trim() || '#c7baa2';
    var colorAcento = estilo.getPropertyValue('--acento').trim() || '#171512';

    Chart.defaults.font.family = "'Jost', 'Segoe UI', Arial, sans-serif";
    Chart.defaults.font.size = 11;
    Chart.defaults.color = colorSuave;

    var idioma = (window.PETABYTE && window.PETABYTE.idioma) || 'es';
    var mensajes = (window.PETABYTE && window.PETABYTE.mensajes) || {};
    var etiquetaProductos = mensajes.productos || 'Productos';
    var formatoNumero = new Intl.NumberFormat(idioma === 'en' ? 'en-US' : 'es-MX', { maximumFractionDigits: 0 });
    var formatoMoneda = new Intl.NumberFormat(idioma === 'en' ? 'en-US' : 'es-MX', {
        style: 'currency',
        currency: 'MXN',
        maximumFractionDigits: 0
    });

    var graficaCategorias = new Chart(document.getElementById('graficaCategorias'), {
        type: 'bar',
        data: {
            labels: datos.categorias.etiquetas,
            datasets: [{
                label: etiquetaProductos,
                data: datos.categorias.valores,
                backgroundColor: colorAcento,
                hoverBackgroundColor: colorSuave,
                maxBarThickness: 20
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 350 },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: colorAcento,
                    titleColor: colorTexto,
                    bodyColor: colorTexto,
                    displayColors: false,
                    callbacks: {
                        label: function (contexto) {
                            return formatoNumero.format(contexto.raw) + ' ' + etiquetaProductos.toLowerCase();
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: colorSuave },
                    grid: { color: colorLinea, drawBorder: false }
                },
                y: {
                    ticks: { color: colorTexto, autoSkip: false },
                    grid: { display: false }
                }
            }
        }
    });

    var graficaEstados = new Chart(document.getElementById('graficaEstados'), {
        type: 'doughnut',
        data: {
            labels: datos.estados.etiquetas,
            datasets: [{
                data: datos.estados.valores,
                backgroundColor: [colorAcento, colorSuave, colorLinea],
                borderColor: estilo.getPropertyValue('--superficie').trim() || '#f4edde',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            animation: { duration: 350 },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 10,
                        boxHeight: 10,
                        padding: 16,
                        color: colorTexto
                    }
                },
                tooltip: {
                    backgroundColor: colorAcento,
                    titleColor: colorTexto,
                    bodyColor: colorTexto,
                    callbacks: {
                        label: function (contexto) {
                            return contexto.label + ': ' + formatoNumero.format(contexto.raw);
                        }
                    }
                }
            }
        }
    });

    var filtroCategoria = document.getElementById('filtroCategoria');
    var filtroProveedor = document.getElementById('filtroProveedor');
    var urlApi = (window.PETABYTE ? window.PETABYTE.urlBase : '') + '/api/panel.php';

    function pintarRecientes(lista) {
        var cuerpo = document.querySelector('[data-tabla-recientes]');
        if (!cuerpo) {
            return;
        }

        cuerpo.innerHTML = '';

        if (!lista.length) {
            var filaVacia = document.createElement('tr');
            var celdaVacia = document.createElement('td');
            celdaVacia.colSpan = 4;
            celdaVacia.className = 'tabla-vacia';
            celdaVacia.textContent = (window.PETABYTE && window.PETABYTE.mensajes.sinDatos) || 'No hay informacion para mostrar';
            filaVacia.appendChild(celdaVacia);
            cuerpo.appendChild(filaVacia);
            return;
        }

        lista.forEach(function (producto) {
            var fila = document.createElement('tr');

            var celdaProducto = document.createElement('td');
            var enlace = document.createElement('a');
            enlace.className = 'celda-producto';
            enlace.href = (window.PETABYTE ? window.PETABYTE.urlBase : '') + '/productos/ver.php?id=' + producto.id;
            var imagen = document.createElement('img');
            imagen.src = producto.imagen;
            imagen.alt = '';
            imagen.loading = 'lazy';
            var texto = document.createElement('span');
            texto.className = 'celda-texto';
            var nombre = document.createElement('span');
            nombre.className = 'celda-nombre';
            nombre.textContent = producto.nombre;
            var fecha = document.createElement('small');
            fecha.className = 'celda-fecha';
            fecha.textContent = producto.fecha;
            texto.appendChild(nombre);
            texto.appendChild(fecha);
            enlace.appendChild(imagen);
            enlace.appendChild(texto);
            celdaProducto.appendChild(enlace);

            var celdaCategoria = document.createElement('td');
            celdaCategoria.textContent = producto.categoria;

            var celdaPrecio = document.createElement('td');
            celdaPrecio.className = 'columna-numero';
            celdaPrecio.textContent = producto.precio;

            var celdaStock = document.createElement('td');
            celdaStock.className = 'columna-numero';
            celdaStock.textContent = producto.existencias;

            fila.appendChild(celdaProducto);
            fila.appendChild(celdaCategoria);
            fila.appendChild(celdaPrecio);
            fila.appendChild(celdaStock);
            cuerpo.appendChild(fila);
        });
    }

    function actualizar(datosNuevos) {
        var productos = document.querySelector('[data-kpi="productos"]');
        var valor = document.querySelector('[data-kpi="valor"]');
        var bajo = document.querySelector('[data-kpi="bajo"]');

        if (productos) {
            productos.textContent = formatoNumero.format(datosNuevos.kpis.productos);
        }
        if (valor) {
            valor.textContent = formatoMoneda.format(datosNuevos.kpis.valor);
        }
        if (bajo) {
            bajo.textContent = formatoNumero.format(datosNuevos.kpis.bajo);
        }

        graficaCategorias.data.labels = datosNuevos.categorias.etiquetas;
        graficaCategorias.data.datasets[0].data = datosNuevos.categorias.valores;
        graficaCategorias.update();

        graficaEstados.data.labels = datosNuevos.estados.etiquetas;
        graficaEstados.data.datasets[0].data = datosNuevos.estados.valores;
        graficaEstados.update();

        pintarRecientes(datosNuevos.recientes);
    }

    function actualizarUrl(categoria, proveedor) {
        if (!window.history || !window.history.replaceState) {
            return;
        }
        var parametros = [];
        if (categoria > 0) {
            parametros.push('categoria=' + encodeURIComponent(categoria));
        }
        if (proveedor > 0) {
            parametros.push('proveedor=' + encodeURIComponent(proveedor));
        }
        var ruta = window.location.pathname + (parametros.length ? '?' + parametros.join('&') : '');
        window.history.replaceState({}, '', ruta);
    }

    var peticionActiva = 0;

    function consultar() {
        var categoria = filtroCategoria ? filtroCategoria.value : '0';
        var proveedor = filtroProveedor ? filtroProveedor.value : '0';
        var numeroPeticion = ++peticionActiva;

        fetch(urlApi + '?categoria=' + encodeURIComponent(categoria) + '&proveedor=' + encodeURIComponent(proveedor), {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin'
        })
            .then(function (respuesta) {
                if (!respuesta.ok) {
                    throw new Error('Respuesta no valida');
                }
                return respuesta.json();
            })
            .then(function (datosNuevos) {
                if (numeroPeticion !== peticionActiva || !datosNuevos.ok) {
                    return;
                }
                actualizar(datosNuevos);
                actualizarUrl(parseInt(categoria, 10), parseInt(proveedor, 10));
            })
            .catch(function () {
                if (window.console && console.warn) {
                    console.warn(mensajes.errorPanel || 'No fue posible actualizar los indicadores.');
                }
            });
    }

    if (filtroCategoria) {
        filtroCategoria.addEventListener('change', consultar);
    }
    if (filtroProveedor) {
        filtroProveedor.addEventListener('change', consultar);
    }
})();
