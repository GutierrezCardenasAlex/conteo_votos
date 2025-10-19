@extends('layouts.user')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


@section('content')
<div class="container">
    <h1>Gestión de Votos</h1>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">Agregar Voto</button>

    {{-- 🔍 Buscador por Recinto --}}
<div class="mb-3">
    <input type="text" id="buscarRecinto" class="form-control" placeholder="Buscar por Recinto...">
</div>

    <table class="table table-bordered" id="tablaVotos">
        <thead>
            <tr>
                <th>#</th>
                <th>Recinto</th>
                <th>Número de Mesa</th>
                <th>LIBRE</th>
                <th>PDC</th>
                <th>Votos Válidos</th>
                <th>Votos en Blanco</th>
                <th>Votos Nulos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($votos as $voto)
            <tr>
                <td>{{ $voto->id_votos }}</td>
                <td>
    <!-- {{ $voto->mesaRecintos->seccion1 ?? '' }}, 
    {{ $voto->mesaRecintos->seccion2 ?? '' }}, 
    {{ $voto->mesaRecintos->asiento_electoral ?? '' }},  -->
    {{ $voto->mesaRecintos->recinto_electoral ?? '' }}
</td>
                <td>{{ $voto->num_acta }}</td>
                <td>{{ $voto->c_libre }}</td>
                <td>{{ $voto->c_pdc }}</td>
                <td>{{ $voto->voto_valido }}</td>
                <td>{{ $voto->voto_blanco }}</td>
                <td>{{ $voto->voto_nulo }}</td>
                <td>
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $voto->id_votos }}">Editar</button>
                    <!-- <form action="{{ route('votos_todos.destroy', $voto->id_votos) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                    </form> -->
                </td>
            </tr>

            <!-- Modal de edición -->
  <!-- Modal de edición -->
<div class="modal fade" id="editModal{{ $voto->id_votos }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('votos_todos.update', $voto->id_votos) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">✏️ Editar Voto</h5> <br>
                    <h5 class="modal-title fw-bold">{{ $voto->mesaRecintos->recinto_electoral ?? '' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body bg-light">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6 d-flex align-items-center bg-white p-2 rounded shadow-sm">
                            <label class="mb-0 fw-semibold">Libre</label>
                            <input type="number" name="c_libre" id="c_libreEdit{{ $voto->id_votos }}" value="{{ $voto->c_libre }}" class="form-control ms-2" style="max-width: 100px;" required>
                        </div>

                        <div class="col-md-6 d-flex align-items-center bg-white p-2 rounded shadow-sm">
                            <label class="mb-0 fw-semibold">PDC</label>
                            <input type="number" name="c_pdc" id="c_pdcEdit{{ $voto->id_votos }}" value="{{ $voto->c_pdc }}" class="form-control ms-2" style="max-width: 100px;" required>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Votos Válidos</label>
                            <input type="number" name="voto_valido" id="voto_validoEdit{{ $voto->id_votos }}" value="{{ $voto->voto_valido }}" class="form-control shadow-sm" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Votos en Blanco</label>
                            <input type="number" name="voto_blanco" value="{{ $voto->voto_blanco }}" class="form-control shadow-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Votos Nulos</label>
                            <input type="number" name="voto_nulo" value="{{ $voto->voto_nulo }}" class="form-control shadow-sm" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 rounded-bottom-4">
                    <button type="submit" class="btn btn-success px-4 shadow-sm">💾 Guardar Cambios</button>
                    <button type="button" class="btn btn-secondary px-4 shadow-sm" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </form>
    </div>
</div>

            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal de creación -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="form-votos" action="{{ route('votos_todos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">🗳️ Agregar Voto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body bg-light">

{{-- 🔍 Recinto --}}
<div class="mb-4">
    <label class="form-label fw-semibold">Recinto</label>
    
    {{-- Título dinámico --}}
    <h5 id="tituloRecinto">Recinto: </h5>

    <input type="text" id="buscarRecinto" placeholder="Buscar..." class="form-control mb-2 shadow-sm">

    <select name="id_mesas" id="selectRecinto" class="form-select shadow-sm" size="5" required>
        @foreach ($mesasRecintos as $mesaRecinto)
            @php
                $color = 'green'; // color base
            @endphp
            <option 
                value="{{ $mesaRecinto->id_mesas }}"
                data-cantidad="{{ $mesaRecinto->cantidad_mesas }}"
                style="color: {{ $color }};"
                {{ $mesaRecinto->cantidad_mesas == 0 ? 'disabled' : '' }}
            >
                {{ $mesaRecinto->seccion2 }}, 
                {{ $mesaRecinto->asiento_electoral }}, 
                {{ $mesaRecinto->recinto_electoral }} — 
                Mesas: {{ $mesaRecinto->cantidad_mesas }}
            </option>
        @endforeach
    </select>
</div>

{{-- 🧾 Número de Mesa (igual a cantidad de mesas) --}}
<div class="mb-4">
    <label class="form-label fw-semibold">Número de Mesa</label>
    <input type="text" id="num_acta" name="num_acta" class="form-control shadow-sm" readonly>
</div>
                    {{-- 🗳️ Candidatos --}}
                    <div class="row g-3">
                        <div class="col-md-6 d-flex align-items-center bg-white p-2 rounded shadow-sm">
                            <img src="{{ asset('admin_assets/images/candidatos/tuto_quiroga.jpg') }}" alt="Tuto Quiroga" class="me-2 rounded-circle border" style="width: 45px; height: 45px; object-fit: cover;">
                            <label class="mb-0 fw-semibold">Libre</label>
                            <input type="number" name="c_libre" id="c_libre" class="form-control ms-2" style="max-width: 80px;" required>
                        </div>

                        <div class="col-md-6 d-flex align-items-center bg-white p-2 rounded shadow-sm">
                            <img src="{{ asset('admin_assets/images/candidatos/rodrigo_paz.jpg') }}" alt="Rodrigo Paz" class="me-2 rounded-circle border" style="width: 45px; height: 45px; object-fit: cover;">
                            <label class="mb-0 fw-semibold">PDC</label>
                            <input type="number" name="c_pdc" id="c_pdc" class="form-control ms-2" style="max-width: 80px;" required>
                        </div>
                    </div>

                    {{-- 📊 Votos --}}
                    <hr class="my-4">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Votos Válidos</label>
                            <input type="number" name="voto_valido" id="voto_valido" class="form-control shadow-sm" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Votos en Blanco</label>
                            <input type="number" name="voto_blanco" id="voto_blanco" class="form-control shadow-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Votos Nulos</label>
                            <input type="number" name="voto_nulo" id="voto_nulo" class="form-control shadow-sm" required>
                        </div>
                    </div>

                    {{-- 📸 Imagen --}}
                    <hr class="my-4">
                    <div class="mb-3">
                        <label for="image" class="form-label fw-semibold">Subir Imagen</label>
                        <input type="file" name="image" id="image" accept="image/*" class="form-control shadow-sm">
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 rounded-bottom-4">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">💾 Guardar</button>
                    <button type="button" class="btn btn-secondary px-4 shadow-sm" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputBuscar = document.getElementById('buscarRecinto');
    const selectRecinto = document.getElementById('selectRecinto');
    const tituloRecinto = document.getElementById('tituloRecinto');

    // 🔍 Filtrado de recintos
    inputBuscar.addEventListener('keyup', () => {
        const filtro = inputBuscar.value.toLowerCase();
        for (let option of selectRecinto.options) {
            const texto = option.text.toLowerCase();
            option.style.display = texto.includes(filtro) ? '' : 'none';
        }
    });

    // 🌟 Cambiar título y color al seleccionar
    selectRecinto.addEventListener('change', () => {
        const selected = selectRecinto.options[selectRecinto.selectedIndex];
        
        // Actualizar el título
        let nombreRecinto = selected.textContent.split('—')[0].trim(); // toma solo la parte antes de "— Mesas"
        tituloRecinto.textContent = `Recinto: ${nombreRecinto}`;

        // Resetear colores
        for (let option of selectRecinto.options) {
            option.style.backgroundColor = ''; // quitar color previo
            option.style.color = 'green'; // restaurar color base
        }

        // Poner color al seleccionado
        selected.style.backgroundColor = '#cce5ff'; // azul claro
        selected.style.color = '#000'; // texto negro
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputBuscar = document.getElementById('buscarRecinto');
    const tabla = document.getElementById('tablaVotos');
    const filas = tabla.getElementsByTagName('tr');

    inputBuscar.addEventListener('keyup', () => {
        const filtro = inputBuscar.value.toLowerCase();

        for (let i = 1; i < filas.length; i++) { // saltar el header
            const recinto = filas[i].getElementsByTagName('td')[1]; // columna Recinto
            if (recinto) {
                const texto = recinto.textContent.toLowerCase();
                filas[i].style.display = texto.includes(filtro) ? '' : 'none';
            }
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputBuscar = document.getElementById('buscarRecinto');
    const selectRecinto = document.getElementById('selectRecinto');
    const numActa = document.getElementById('num_acta');

    // 🔍 Filtrado de recintos
    inputBuscar.addEventListener('keyup', () => {
        const filtro = inputBuscar.value.toLowerCase();
        for (let option of selectRecinto.options) {
            const texto = option.text.toLowerCase();
            option.style.display = texto.includes(filtro) ? '' : 'none';
        }
    });

    // 🧾 Asignar número de mesa igual a cantidad_mesas
    selectRecinto.addEventListener('change', () => {
        const selected = selectRecinto.options[selectRecinto.selectedIndex];
        const cantidad = parseInt(selected.getAttribute('data-cantidad')) || 0;

        if (cantidad > 0) {
            numActa.value = cantidad; // Asignar el valor al input
        } else {
            numActa.value = ''; // Vaciar si no hay mesas
        }
    });
});
</script>

<script>
    // Selección del input de imagen
    const imageInput = document.getElementById('image');
        const hiddenInput = document.getElementById('imageBase64');

        // Convertir la imagen a Base64 cuando se seleccione
        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (file) {
                const reader = new FileReader();

                reader.onload = function(event) {
                    const base64String = event.target.result.split(',')[1]; // Base64 sin el prefijo
                    hiddenInput.value = base64String;
                };

                reader.readAsDataURL(file); // Leer el archivo como Base64
            }
        });
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputLibre = document.getElementById('c_libre');
    const inputPdc = document.getElementById('c_pdc');
    const inputValidos = document.getElementById('voto_valido');

    function calcularVotosValidos() {
        const libre = parseInt(inputLibre.value) || 0;
        const pdc = parseInt(inputPdc.value) || 0;
        inputValidos.value = libre + pdc;
    }

    // Escuchar cambios en ambos campos
    inputLibre.addEventListener('input', calcularVotosValidos);
    inputPdc.addEventListener('input', calcularVotosValidos);
});
</script>
{{-- JS para llenar dinámicamente las mesas y deshabilitar las ya registradas --}}
<script>
    const votosRegistrados = @json($votosRegistrados ?? []);

    document.addEventListener('DOMContentLoaded', () => {
        const selectRecinto = document.getElementById('selectRecinto');
        const selectMesa = document.getElementById('num_acta');
        const buscarRecinto = document.getElementById('buscarRecinto');

        // 🔍 Filtrado de recintos por búsqueda
        buscarRecinto.addEventListener('input', () => {
            const term = buscarRecinto.value.toLowerCase();
            Array.from(selectRecinto.options).forEach(option => {
                option.style.display = option.text.toLowerCase().includes(term) ? '' : 'none';
            });
        });

        // ⚡ Llenar dinámicamente número de mesa según recinto seleccionado
        selectRecinto.addEventListener('change', () => {
            const idRecinto = selectRecinto.value;
            const cantidad = parseInt(selectRecinto.options[selectRecinto.selectedIndex].dataset.cantidad) || 0;

            selectMesa.innerHTML = ''; // limpiar opciones anteriores

            for (let i = 1; i <= cantidad; i++) {
                const option = document.createElement('option');
                option.value = i;
                option.textContent = `Mesa ${i}`;

                // ⚠️ Deshabilitar mesas ya registradas
                if (votosRegistrados[idRecinto] && votosRegistrados[idRecinto].includes(i)) {
                    option.disabled = true;
                    option.textContent += ' (Registrada)';
                    option.style.color = 'gray';
                }

                selectMesa.appendChild(option);
            }
        });
    });
</script>

{{-- JS para votos válidos automáticos --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[id^="editModal"]').forEach(modal => {
        const id = modal.id.replace('editModal', ''); // Extrae el ID del voto

        const cLibre = document.getElementById(`c_libreEdit${id}`);
        const cPdc = document.getElementById(`c_pdcEdit${id}`);
        const votoValido = document.getElementById(`voto_validoEdit${id}`);

        if (cLibre && cPdc && votoValido) {
            const actualizarVotosValidos = () => {
                votoValido.value = (parseInt(cLibre.value) || 0) + (parseInt(cPdc.value) || 0);
            };

            cLibre.addEventListener('input', actualizarVotosValidos);
            cPdc.addEventListener('input', actualizarVotosValidos);

            // Cuando se abre el modal, recalcula los valores
            modal.addEventListener('shown.bs.modal', actualizarVotosValidos);
        }
    });
});
</script>

{{-- Alertas con SweetAlert2 --}}
@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: "{{ session('error') }}",
        confirmButtonText: 'Aceptar'
    });
</script>
@endif

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: "{{ session('success') }}",
        confirmButtonText: 'Aceptar'
    });
</script>
@endif


@endsection
