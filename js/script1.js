$(function () {
    $('#login-form').submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: 'router.php?action=login',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    $('#loginResult').text('Login Okay');
                    setTimeout(function () {
                        window.location.href = 'index.php';
                    }, 1000);
                } else {
                    $('#loginResult').text(response.message || 'Error en el login');
                }
            },
            error: function () {
                $('#loginResult').text('Error de conexión con el servidor');
            }
        });
    });

 if ($('#citasTable').length) {
        fetchCitas();
    }

    $('#citasForm').submit(function (e) {
        e.preventDefault();
        let formData = $(this).serialize();
        let action = $('#id').val() ? 'updateCitas' : 'createCitas';

        $.post(`router.php?action=${action}`, formData, function (response) {
            if (response.status === 'success') {
                $('#citasResult').text('Cita guardada correctamente');
                $('#citasForm')[0].reset();
                $('#cancelEdit').hide();
                fetchCitas();
            } else {
                $('#citasResult').text(response.message || 'Error al guardar la cita');
            }
        }, 'json');
    });

    $('#cancelEdit').click(function () {
        $('#citasForm')[0].reset();
        $('#id').val('');
        $(this).hide();
        $('#citasResult').text('');
    });

    $('#loadCitas').on('click', function() {
        fetchCitas();
    });
});

function fetchCitas() {
    $.get('router.php?action=listCitas', function (response) {
        let rows = '';
        if (response.status === 'success' && response.data.length > 0) {
            response.data.forEach(cita => {
                rows += `
                    <tr>
                        <td>${cita.id}</td>
                        <td>${cita.nombre_paciente}</td>
                        <td>${cita.fecha}</td>
                        <td>${cita.hora}</td>
                        <td><span class="estado-${cita.estado}">${cita.estado}</span></td>
                        <td>${cita.nombre_usuario}</td>
                        <td>
                            <button onclick="editCita(${cita.id})" class="btn-edit">Editar</button>
                            <button onclick="deleteCita(${cita.id})" class="btn-delete">Eliminar</button>
                        </td>
                    </tr>`;
            });
        } else {
            rows = '<tr><td colspan="7">No hay citas registradas</td></tr>';
        }
        $('#citasTable tbody').html(rows);
    }, 'json').fail(function() {
        $('#citasTable tbody').html('<tr><td colspan="7">Error al cargar las citas</td></tr>');
    });
}

function editCita(id) {
    $.get(`router.php?action=showCitas&id=${id}`, function (response) {
        if (response.status === 'success') {
            let cita = response.data;
            $('#id').val(cita.id);
            $('#nombre_paciente').val(cita.nombre_paciente);
            $('#fecha').val(cita.fecha);
            $('#hora').val(cita.hora);
            $('#estado').val(cita.estado);
            $('#nombre_usuario').val(cita.nombre_usuario);
            $('#cancelEdit').show();
            $('#citasResult').text('Editando cita...');
        } else {
            alert('Error al cargar la cita: ' + (response.message || 'Error desconocido'));
        }
    }, 'json').fail(function() {
        alert('Error de conexión al cargar la cita');
    });
}

function deleteCita(id) {
    if (confirm('¿Estás seguro de eliminar esta cita?')) {
        $.post('router.php?action=deleteCitas', { id }, function (response) {
            if (response.status === 'success') {
                $('#citasResult').text('Cita eliminada correctamente');
                fetchCitas();
            } else {
                alert(response.message || 'Error al eliminar la cita');
            }
        }, 'json').fail(function() {
            alert('Error de conexión al eliminar la cita');
        });
    }
}