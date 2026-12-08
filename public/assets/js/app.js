/**
 * Interacciones generales de Petabyte.
 * Controlo el menu lateral, los avisos, las confirmaciones de borrado,
 * la vista previa de imagenes y la validacion del navegador.
 */
(function () {
    'use strict';

    var cuerpo = document.body;
    var mensajes = (window.PETABYTE && window.PETABYTE.mensajes) || {};
    var textoCampoObligatorio = mensajes.campoObligatorio || 'Este campo es obligatorio.';

    function abrirMenu() {
        cuerpo.classList.add('menu-abierto');
        var capa = document.querySelector('.capa-menu');
        if (capa) {
            capa.hidden = false;
        }
        var boton = document.querySelector('[data-abrir-menu]');
        if (boton) {
            boton.setAttribute('aria-expanded', 'true');
        }
    }

    function cerrarMenu() {
        cuerpo.classList.remove('menu-abierto');
        var capa = document.querySelector('.capa-menu');
        if (capa) {
            capa.hidden = true;
        }
        var boton = document.querySelector('[data-abrir-menu]');
        if (boton) {
            boton.setAttribute('aria-expanded', 'false');
        }
    }

    document.addEventListener('click', function (evento) {
        if (evento.target.closest('[data-abrir-menu]')) {
            abrirMenu();
            return;
        }
        if (evento.target.closest('[data-cerrar-menu]')) {
            cerrarMenu();
            return;
        }

        var tituloGrupo = evento.target.closest('[data-grupo-menu]');
        if (tituloGrupo) {
            var grupo = tituloGrupo.closest('.menu-grupo');
            if (grupo) {
                var abierto = grupo.classList.toggle('abierto');
                tituloGrupo.setAttribute('aria-expanded', abierto ? 'true' : 'false');
            }
            return;
        }

        var cerrarAviso = evento.target.closest('[data-cerrar-aviso]');
        if (cerrarAviso) {
            var aviso = cerrarAviso.closest('[data-aviso]');
            if (aviso) {
                aviso.remove();
            }
        }
    });

    document.addEventListener('keydown', function (evento) {
        if (evento.key === 'Escape') {
            cerrarMenu();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 1180) {
            cerrarMenu();
        }
    });

    var avisos = document.querySelectorAll('[data-aviso]');
    Array.prototype.forEach.call(avisos, function (aviso) {
        window.setTimeout(function () {
            if (aviso.parentNode) {
                aviso.remove();
            }
        }, 6500);
    });

    var formEliminar = document.getElementById('formEliminar');
    var textoEliminar = document.getElementById('modalEliminarTexto');
    var botonesEliminar = document.querySelectorAll('[data-eliminar]');

    Array.prototype.forEach.call(botonesEliminar, function (boton) {
        boton.addEventListener('click', function (evento) {
            evento.preventDefault();
            if (!formEliminar) {
                return;
            }
            var accion = boton.getAttribute('data-eliminar');
            var nombre = boton.getAttribute('data-nombre') || '';
            var plantilla = boton.getAttribute('data-mensaje') || (window.PETABYTE ? window.PETABYTE.mensajes.eliminarAviso : '');
            formEliminar.setAttribute('action', accion);
            if (textoEliminar) {
                textoEliminar.textContent = plantilla.replace(':nombre', nombre);
            }
            if (window.bootstrap && document.getElementById('modalEliminar')) {
                var modal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEliminar'));
                modal.show();
            } else if (window.confirm(plantilla.replace(':nombre', nombre))) {
                formEliminar.submit();
            }
        });
    });

    var formularios = document.querySelectorAll('form[data-validar]');
    Array.prototype.forEach.call(formularios, function (formulario) {
        formulario.addEventListener('submit', function (evento) {
            var valido = true;
            var primerError = null;
            var campos = formulario.querySelectorAll('input, select, textarea');

            Array.prototype.forEach.call(campos, function (campo) {
                if (campo.disabled || campo.type === 'hidden' || campo.type === 'submit') {
                    return;
                }
                var contenedor = campo.closest('.campo') || campo.closest('.campo-check');
                var mensaje = contenedor ? contenedor.querySelector('.campo-error') : null;

                function marcar(texto) {
                    valido = false;
                    if (contenedor) {
                        contenedor.classList.add('con-error');
                    }
                    if (mensaje) {
                        mensaje.textContent = texto;
                        mensaje.hidden = false;
                    }
                    if (!primerError) {
                        primerError = campo;
                    }
                }

                function limpiar() {
                    if (contenedor) {
                        contenedor.classList.remove('con-error');
                    }
                    if (mensaje) {
                        mensaje.hidden = true;
                    }
                }

                limpiar();

                if (campo.hasAttribute('required') && campo.value.trim() === '') {
                    marcar(campo.getAttribute('data-mensaje-requerido') || textoCampoObligatorio);
                    return;
                }

                if (campo.value.trim() === '') {
                    return;
                }

                if (campo.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(campo.value)) {
                    marcar(campo.getAttribute('data-mensaje-correo') || mensajes.correoInvalido || 'Escribe un correo válido.');
                    return;
                }

                if (campo.type === 'number') {
                    var numero = parseFloat(campo.value);
                    if (isNaN(numero)) {
                        marcar(mensajes.numeroInvalido || 'Escribe un número válido.');
                        return;
                    }
                    if (campo.hasAttribute('min') && numero < parseFloat(campo.getAttribute('min'))) {
                        marcar((mensajes.valorMinimo || 'El valor mínimo es :valor.').replace(':valor', campo.getAttribute('min')));
                        return;
                    }
                    if (campo.hasAttribute('max') && numero > parseFloat(campo.getAttribute('max'))) {
                        marcar((mensajes.valorMaximo || 'El valor máximo es :valor.').replace(':valor', campo.getAttribute('max')));
                        return;
                    }
                }

                if (campo.hasAttribute('minlength') && campo.value.trim().length < parseInt(campo.getAttribute('minlength'), 10)) {
                    marcar((mensajes.caracteresMinimos || 'Escribe al menos :total caracteres.').replace(':total', campo.getAttribute('minlength')));
                    return;
                }

                if (campo.hasAttribute('pattern') && campo.value !== '') {
                    var patron = new RegExp('^(?:' + campo.getAttribute('pattern') + ')$');
                    if (!patron.test(campo.value)) {
                        marcar(campo.getAttribute('data-mensaje-patron') || mensajes.formatoInvalido || 'El formato no es válido.');
                    }
                }
            });

            var clave = formulario.querySelector('[data-clave]');
            var confirmar = formulario.querySelector('[data-confirmar-clave]');
            if (clave && confirmar && clave.value !== '' && clave.value !== confirmar.value) {
                valido = false;
                var contenedorClave = confirmar.closest('.campo');
                var mensajeClave = contenedorClave ? contenedorClave.querySelector('.campo-error') : null;
                if (contenedorClave) {
                    contenedorClave.classList.add('con-error');
                }
                if (mensajeClave) {
                    mensajeClave.textContent = mensajes.clavesDistintas || 'Las contraseñas no coinciden.';
                    mensajeClave.hidden = false;
                }
                if (!primerError) {
                    primerError = confirmar;
                }
            }

            if (!valido) {
                evento.preventDefault();
                if (primerError) {
                    primerError.focus();
                }
            }
        });
    });

    var previsualizaciones = document.querySelectorAll('[data-vista-previa]');
    Array.prototype.forEach.call(previsualizaciones, function (entrada) {
        entrada.addEventListener('change', function () {
            var destino = document.querySelector(entrada.getAttribute('data-vista-previa'));
            if (!destino || !entrada.files || !entrada.files[0]) {
                return;
            }
            var archivo = entrada.files[0];
            if (!/^image\//.test(archivo.type)) {
                return;
            }
            var lector = new FileReader();
            lector.onload = function (carga) {
                destino.src = carga.target.result;
            };
            lector.readAsDataURL(archivo);
        });
    });

    var botonesConfirmar = document.querySelectorAll('[data-confirmar]');
    Array.prototype.forEach.call(botonesConfirmar, function (boton) {
        boton.addEventListener('click', function (evento) {
            var texto = boton.getAttribute('data-confirmar');
            if (texto && !window.confirm(texto)) {
                evento.preventDefault();
            }
        });
    });
})();
