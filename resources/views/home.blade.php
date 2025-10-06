@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    <h5 class="mb-3">Consulta de Pagos - MEF</h5>

                    {{-- FORMULARIO DE CONSULTA --}}
                    <form class="row g-3 mb-4" id="formConsultaPagos" method="POST" action="{{ route('pagos.consultar') }}">
                        @csrf

                        {{-- Año --}}
                        <div class="col-md-4">
                            <label for="anio" class="form-label">Año:</label>
                            <input type="text" class="form-control" id="anio" name="anio" placeholder="Ej: 2025" required>
                        </div>

                        {{-- Mes --}}
                        <div class="col-md-6">
                            <label for="mes" class="form-label">Mes:</label>
                            <select class="form-select" id="mes" name="mes" required>
                                <option value="" selected disabled>Seleccione un mes</option>
                                <option value="1">Enero</option>
                                <option value="2">Febrero</option>
                                <option value="3">Marzo</option>
                                <option value="4">Abril</option>
                                <option value="5">Mayo</option>
                                <option value="6">Junio</option>
                                <option value="7">Julio</option>
                                <option value="8">Agosto</option>
                                <option value="9">Septiembre</option>
                                <option value="10">Octubre</option>
                                <option value="11">Noviembre</option>
                                <option value="12">Diciembre</option>
                                <option value="13">Aguinaldo</option>
                            </select>
                        </div>

                        {{-- BOTÓN CONSULTAR --}}
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Consultar</button>
                        </div>

                        {{-- BLOQUE CAPTCHA (MEF) --}}
                        <div class="col-12 mt-4">
                            <label for="answer" class="form-label">Verificación (Captcha):</label>
                            <div class="d-flex align-items-center gap-2">
                                {{-- Imagen captcha --}}
                                <img id="captchaImage"
                                     src=""
                                     alt="Captcha"
                                     style="height: 45px; border:1px solid #ccc; border-radius:5px;">

                                {{-- Botón refrescar --}}
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="refreshCaptcha()">
                                    <img src="{{ asset('res/refresh.png') }}" alt="Refrescar" width="18" height="18">
                                </button>

                                {{-- Campo respuesta --}}
                                <input id="answer" name="answer" type="text"
                                       class="form-control w-auto"
                                       placeholder="Ingresar código"
                                       required
                                       style="max-width: 200px;">

                                {{-- Captcha ID oculto --}}
                                <input type="hidden" id="captcha_id" name="captcha_id">
                            </div>
                        </div>
                    </form>

                    <hr>

                    {{-- TABLA DE RESULTADOS --}}
                    <div id="tablaResultadosContainer" style="display: none;">
                        <h6 class="fw-bold mb-2">Resultados:</h6>
                        <div class="table-responsive">
                            <table id="tablaResultados" class="table table-bordered table-striped table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Año</th>
                                        <th>Mes</th>
                                        <th>Cédula</th>
                                        <th>Nombres</th>
                                        <th>Apellidos</th>
                                        <th>Entidad</th>
                                        <th>Concepto</th>
                                        <th>Fecha Recepción</th>
                                        <th>Estado Pago</th>
                                        <th>Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">No hay datos para mostrar</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- LIBRERÍAS DATATABLES --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

{{-- SCRIPT PRINCIPAL --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    refreshCaptcha(); // carga inicial del captcha
    document.getElementById('formConsultaPagos').addEventListener('submit', enviarConsulta);
});

// 🔄 OBTENER CAPTCHA
function refreshCaptcha() {
    fetch("{{ route('captcha.mef') }}")
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert("Error al obtener el captcha del MEF");
                return;
            }
            document.getElementById("captchaImage").src = "data:image/png;base64," + data.captcha_base64;
            document.getElementById("captcha_id").value = data.captcha_id;
        })
        .catch(error => {
            console.error("Error cargando captcha:", error);
            alert("No se pudo conectar con el servicio del MEF");
        });
}

// 📤 CONSULTAR PAGOS (sin recargar la página)
function enviarConsulta(event) {
    event.preventDefault();

    const form = document.getElementById('formConsultaPagos');
    const formData = new FormData(form);

    fetch("{{ route('pagos.consultar') }}", {
        method: "POST",
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
            refreshCaptcha();
            return;
        }

        const resultados = data.resultados?.result?.data || [];

        if (resultados.length === 0) {
            alert("No se encontraron resultados.");
            return;
        }

        // 🔹 Limpiar el DataTable si ya existe
        if ($.fn.DataTable.isDataTable('#tablaResultados')) {
            $('#tablaResultados').DataTable().clear().destroy();
        }

        // 🔹 Llenar las filas nuevas
        const tbody = document.querySelector('#tablaResultados tbody');
        tbody.innerHTML = '';

        resultados.forEach(fila => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${fila[0] || ''}</td> <!-- Año -->
                <td>${fila[1] || ''}</td> <!-- Mes -->
                <td>${fila[2] || ''}</td> <!-- CI -->
                <td>${fila[3] || ''}</td> <!-- Nombre -->
                <td>${fila[4] || ''}</td> <!-- Apellido -->
                <td>${fila[7] || ''}</td> <!-- Entidad -->
                <td>${fila[8] || ''}</td> <!-- Concepto -->
                <td>${fila[9] || ''}</td> <!-- Fecha Recepción -->
                <td>${fila[10] || ''}</td> <!-- Estado Pago -->
                <td>${fila[11] || ''}</td> <!-- Monto -->
            `;
            tbody.appendChild(tr);
        });

        // 🔹 Mostrar contenedor solo después de llenar
        document.getElementById('tablaResultadosContainer').style.display = 'block';

        // 🔹 Inicializar DataTable con un pequeño retardo (asegura render completo)
        setTimeout(() => {
            $('#tablaResultados').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
                },
                pageLength: 5,
                responsive: true
            });
        }, 150);
    })
    .catch(error => {
        console.error("Error al consultar pagos:", error);
        alert("Error al conectar con el servicio del MEF.");
    });
}

</script>
<style>
/* 🌙 Corrección visual para modo oscuro en DataTables */
body, .dataTables_wrapper {
    color: #f8f9fa !important;
}

table.dataTable thead th {
    background-color: #343a40 !important;
    color: #f8f9fa !important;
    border-color: #454d55 !important;
}

table.dataTable tbody td {
    color: #f8f9fa !important;
    background-color: #212529 !important;
    border-color: #454d55 !important;
}

table.dataTable tbody tr:hover {
    background-color: #2c3034 !important;
}

div.dataTables_wrapper div.dataTables_length label,
div.dataTables_wrapper div.dataTables_filter label,
div.dataTables_wrapper div.dataTables_info,
div.dataTables_wrapper div.dataTables_paginate {
    color: #f8f9fa !important;
}

div.dataTables_wrapper input[type="search"],
div.dataTables_wrapper select {
    background-color: #2c3034 !important;
    color: #f8f9fa !important;
    border: 1px solid #495057 !important;
}

div.dataTables_wrapper input[type="search"]:focus,
div.dataTables_wrapper select:focus {
    background-color: #343a40 !important;
    border-color: #6c757d !important;
}

.table-striped > tbody > tr:nth-of-type(odd) > * {
    background-color: #2b3035 !important;
}

.table-striped > tbody > tr:nth-of-type(even) > * {
    background-color: #1f2326 !important;
}
</style>

@endsection
