var tabla;

$(document).ready(function () {
    _init();
});


function _init() {
    cargarDoctor();
    dt_listarmedicoxid();
    eventosFiltros();

}


function eventosFiltros() {
    $('#fecha_desde, #fecha_hasta').on('change', function () {
        if (tabla) tabla.ajax.reload();
    });

    $('#cita-medico').on('change', function () {
        if (tabla) tabla.ajax.reload();
    });
}

function cargarDoctor() {
    peticionJWT({
        url: urlServidor + 'doctor/listardoctor',
        type: 'GET',
        dataType: 'json',
        beforeSend: function (xhr) {
            let token = localStorage.getItem('token');
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function (response) {
            //   console.log(response);
            if (response.status) {
                let data = response.doctor.map(element => ({
                    id: element.id,
                    text: element.persona.nombre + ' ' + element.persona.apellido + ' - ' + element.persona.cedula
                }));

                // 👇 AGREGA OPCIÓN TODOS
                data.unshift({
                    id: '',
                    text: 'Todos'
                });

                $('#cita-medico').select2({
                    data: data,
                    placeholder: 'Seleccione un médico',
                    allowClear: true
                });

            }
        },
        error: function (jqXHR, status, error) {
            console.log('Disculpe, existió un problema');
        },
        complete: function (jqXHR, status) {
            // console.log('Petición realizada');
        }
    });
}



function dt_listarmedicoxid() {

    let token = localStorage.getItem('token');

    if (!token) {
        window.location = urlCliente + 'login';
        return;
    }

    tabla = $('#tabla-pendientes').DataTable({
        "lengthMenu": [5, 10, 25, 75, 100],
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,

        "serverSide": false,
        "processing": true,

        "ajax": {
            url: urlServidor + 'citas/listardatatablegeneralpendientessignos/',
            type: "GET",
            dataType: "json",
            // dataSrc: "aaData", // 👈 🔥 ESTO FALTABA

            dataSrc: function (json) {
                console.log("RESPUESTA BACK:", json);
                return json.aaData;
            },

            data: function (d) {
                d.fecha_desde = $('#fecha_desde').val();
                d.fecha_hasta = $('#fecha_hasta').val();
                d.doctor_id = $('#cita-medico').val();
            },

            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },

            error: function (jqXHR) {
                console.log('Error AJAX:', jqXHR.status, jqXHR.responseText);
            }
        },

        destroy: true,
        "iDisplayLength": 10,
    });
}


function filtrar() {
    //   $('#tabla-pendientes').DataTable().ajax.reload();
    $('#tabla-pendientes').DataTable().ajax.reload();
}

function limpiar() {
    $('#fecha_desde').val('');
    $('#fecha_hasta').val('');
    $('#cita-medico').val('').trigger('change');

    tabla.ajax.reload();
}



function signos(id, paciente_id) {
    // Guardar el id de la cita en el localStorage
    localStorage.setItem('citas_id', id);

    // Guardar el id del paciente en el localStorage
    localStorage.setItem('paciente_id', paciente_id);

    console.log(localStorage);
    // Redirigir a la página donde gestionas la cita
    location.href = urlCliente + 'gestion/ingresarsignos';
    
    cambiar_estado_signos(id)
}





/* function cambiarsignos_cita(id) {

    Swal.fire({
        title: '¿Estás seguro?',
        text: "Deseas Cancelar esta cita medica?.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            cambiar_estado_signos(id);
        }
    });
} */


function cambiar_estado_signos(id) {
    peticionJWT({
        url: urlServidor + 'citas/cambiarestadosignos/' + id, // Asegúrate de cambiar la ruta
        type: 'GET',
        dataType: 'json',
        beforeSend: function (xhr) {
            let token = localStorage.getItem('token');
            if (token) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            }
        },
        success: function (response) {

            if (response.status) {

              /*   Swal.fire({
                    title: "Citas Medicas",
                    text: 'Se ha ingresado al modulo de  signos vitales',
                    icon: 'success'
                }) */


            }
        },
        error: function (jqXHR, status, error) {
            console.log('Disculpe, existió un problema');
        }
    });
}
