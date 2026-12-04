@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="page-head">
                        <div>
                            <h1 class="page-title">Consulta de pagos</h1>
                            <p class="page-sub">Elige el período, escribe el código de la imagen y consulta.</p>
                        </div>
                        <span class="user-chip">CI <b>{{ Auth::user()->ci ?? '—' }}</b></span>
                    </div>

                    <form class="query-bar" id="formConsultaPagos" method="POST" action="{{ route('pagos.consultar') }}">
                        @csrf
                        <div>
                            <label for="anio" class="form-label">Año</label>
                            <input type="text" class="form-control" id="anio" name="anio" inputmode="numeric" value="{{ date('Y') }}" required>
                        </div>
                        <div>
                            <label for="mes" class="form-label">Mes</label>
                            <select class="form-select" id="mes" name="mes" required>
                                <option value="1" {{ date('n') == 1 ? 'selected' : '' }}>Enero</option>
                                <option value="2" {{ date('n') == 2 ? 'selected' : '' }}>Febrero</option>
                                <option value="3" {{ date('n') == 3 ? 'selected' : '' }}>Marzo</option>
                                <option value="4" {{ date('n') == 4 ? 'selected' : '' }}>Abril</option>
                                <option value="5" {{ date('n') == 5 ? 'selected' : '' }}>Mayo</option>
                                <option value="6" {{ date('n') == 6 ? 'selected' : '' }}>Junio</option>
                                <option value="7" {{ date('n') == 7 ? 'selected' : '' }}>Julio</option>
                                <option value="8" {{ date('n') == 8 ? 'selected' : '' }}>Agosto</option>
                                <option value="9" {{ date('n') == 9 ? 'selected' : '' }}>Septiembre</option>
                                <option value="10" {{ date('n') == 10 ? 'selected' : '' }}>Octubre</option>
                                <option value="11" {{ date('n') == 11 ? 'selected' : '' }}>Noviembre</option>
                                <option value="12" {{ date('n') == 12 ? 'selected' : '' }}>Diciembre</option>
                                <option value="13" {{ date('n') == 13 ? 'selected' : '' }}>Aguinaldo</option>
                            </select>
                        </div>
                        <div class="captcha-col">
                            <label for="answer" class="form-label">Código de verificación</label>
                            <div class="captcha-line">
                                <img id="captchaImage" src="" alt="Captcha">
                                <button type="button" class="btn btn-icon" title="Nuevo captcha" onclick="refreshCaptcha()">
                                    <img src="{{ asset('res/refresh.png') }}" alt="Refrescar" width="18" height="18">
                                </button>
                                <input id="answer" name="answer" type="text" class="form-control" placeholder="Escribe el código" autocomplete="off" required>
                                <input type="hidden" id="captcha_id" name="captcha_id">
                            </div>
                        </div>
                        <div class="go-col">
                            <button type="submit" class="btn btn-primary">Consultar</button>
                        </div>
                    </form>

                    {{-- TABLA DE RESULTADOS --}}
                    <div id="tablaResultadosContainer" style="display: none;">
                        <div class="results-head"><h2>Resultados</h2><div class="results-total">Total <b id="totalMonto">—</b></div></div>
                        <div class="table-responsive">
                            <table id="tablaResultados" class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Año</th>
                                        <th>Mes</th>
                                        <th>Cédula</th>
                                        <th>Nombre</th>
                                        <th>Entidad</th>
                                        <th>Concepto</th>
                                        <th>Recepción</th>
                                        <th>Estado</th>
                                        <th>Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No hay datos para mostrar</td>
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
            document.getElementById('answer').value = '';
            refreshCaptcha();
            return;
        }

        // 🔹 Limpiar el DataTable si ya existe
        if ($.fn.DataTable.isDataTable('#tablaResultados')) {
            $('#tablaResultados').DataTable().clear().destroy();
        }

        // 🔹 Llenar las filas nuevas
        const tbody = document.querySelector('#tablaResultados tbody');
        tbody.innerHTML = '';

        const fmt = n => 'Gs. ' + Number(n || 0).toLocaleString('es-PY');
        const meses = ['', 'Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre','Aguinaldo'];
        const esc = v => String(v ?? '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
        let total = 0;

        resultados.forEach(fila => {
            const monto = Number(fila[11]) || 0;
            total += monto;
            const estado = String(fila[10] || '');
            const cls = /PAGADO/i.test(estado) ? 'ok' : 'pend';
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${esc(fila[0])}</td>
                <td>${esc(meses[Number(fila[1])] || fila[1])}</td>
                <td>${esc(fila[2])}</td>
                <td class="cell-name">${esc(fila[3])} ${esc(fila[4])}</td>
                <td class="cell-entity">${esc(fila[7])}</td>
                <td>${esc(fila[8])}</td>
                <td>${esc(fila[9])}</td>
                <td><span class="pill ${cls}">${esc(estado)}</span></td>
                <td data-order="${monto}">${fmt(monto)}</td>
            `;
            tbody.appendChild(tr);
        });
        document.getElementById('totalMonto').textContent = fmt(total);

        // 🔹 Mostrar contenedor solo después de llenar
        document.getElementById('tablaResultadosContainer').style.display = 'block';

        // 🔹 Vaciar el captcha usado y pedir uno nuevo
        document.getElementById('answer').value = '';
        refreshCaptcha();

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


@endsection
