var tabla;
var detalle_diagnostico = [];


_init();
function _init() {
    dt_listarmedicoxid();
    // editandoresultado();
    editandoOrdenModal();
    //  cargarDiagnostico();
    //  agregarDiagnosticos1();
}

function dt_listarmedicoxid() {

    //   let medico_id = JSON.parse(localStorage.getItem('sesion-2'));

    let token = localStorage.getItem('token');

    if (!token) {
        window.location = urlCliente + 'login';
        return;
    }



    tabla = $('#tabla-pendientes').DataTable({
        "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
        {
            url: urlServidor + 'examenes_imagen/listardatatablegeneralrecepcion/',
            type: "get",
            dataType: "json",
            beforeSend: function (xhr) {
                // Envía el token JWT en el encabezado Authorization

                xhr.setRequestHeader('Authorization', 'Bearer ' + token);

            },
            error: function (jqXHR) {
                if (jqXHR.status === 401) {
                    localStorage.removeItem('token');
                    window.location = urlCliente + 'login';
                } else {
                    console.log('Error AJAX:', jqXHR.status, jqXHR.responseText);
                }
            }
        },
        destroy: true,
        "iDisplayLength": 5,//Paginación
        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando un total de 0 registros",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix": "",
            "sSearch": "Buscar:",
            "sUrl": "",
            "sInfoThousands": ",",
            "sLoadingRecords": "Cargando...",

            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },

            "oAria": {
                "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }

        }//cerrando language
    });
}

function dt_listarmedicoxid2() {

    //   let medico_id = JSON.parse(localStorage.getItem('sesion-2'));

    let token = localStorage.getItem('token');

    if (!token) {
        window.location = urlCliente + 'login';
        return;
    }



    tabla = $('#tabla-pendientes').DataTable({
        "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
        {
            url: urlServidor + 'examenes_imagen/listardatatablegeneralrecepcion/',
            type: "get",
            dataType: "json",
            beforeSend: function (xhr) {
                // Envía el token JWT en el encabezado Authorization

                xhr.setRequestHeader('Authorization', 'Bearer ' + token);

            },
            error: function (jqXHR) {
                if (jqXHR.status === 401) {
                    localStorage.removeItem('token');
                    window.location = urlCliente + 'login';
                } else {
                    console.log('Error AJAX:', jqXHR.status, jqXHR.responseText);
                }
            }
        },
        destroy: true,
        "iDisplayLength": 5,//Paginación
        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando un total de 0 registros",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix": "",
            "sSearch": "Buscar:",
            "sUrl": "",
            "sInfoThousands": ",",
            "sLoadingRecords": "Cargando...",

            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },

            "oAria": {
                "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }

        }//cerrando language
    });
}




//function subir_pdf(id){

/*     localStorage.setItem('citas_id', id); 
    console.log(localStorage);
    location.href = urlCliente + 'gestion/atendercitas';  */
/*   $('#modal-editar-orden').modal('show');
  cargarOrden(id);
*/


//}


function subir_pdf(id) {
    // Guardar el id de la cita en el localStorage
    localStorage.setItem('orden_id', id);
    //  alert(id);
    // Guardar el id del paciente en el localStorage
    //  localStorage.setItem('paciente_id', paciente_id);

    console.log(localStorage);

    // Redirigir a la página donde gestionas la cita
    location.href = urlCliente + 'examenes/subirinformeimg';
}







/*   
  function dt_listarmedicoxid2() {
   
    let medico_id = JSON.parse(localStorage.getItem('sesion-2'));

    tabla = $('#tabla-pendientes').DataTable({
        "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
        {
            url: urlServidor + 'examenes_imagen/listardatatable/' + medico_id ,
            type: "get",
            dataType: "json",
            beforeSend: function(xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },
            error: function (e) {
                console.log(e.responseText);
            }
        },
        destroy: true,
        "iDisplayLength": 5,//Paginación
        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando un total de 0 registros",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix": "",
            "sSearch": "Buscar:",
            "sUrl": "",
            "sInfoThousands": ",",
            "sLoadingRecords": "Cargando...",

            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },

            "oAria": {
                "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }

        }//cerrando language
    });
} */



function reprogramar(id) {
    $('#modal-editar-orden').modal('show');
    cargarOrden(id)
}


function cargarOrden(id) {
    // let token = JSON.parse(localStorage.getItem('token'));
    console.log(id);

    peticionJWT({
        url: urlServidor + 'examenes_imagen/listarordene_xid/' + id,
        type: 'GET',
        dataType: 'json',
        beforeSend: function (xhr) {
            // Envía el token JWT en el encabezado Authorization
            let token = localStorage.getItem('token');
            if (token) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            }
        },
        success: function (response) {
            let tr2 = '';

            console.log(response);
            if (response.estado) {


                $('#e-orden-id').val(response.ordenes.id);//rol_id
               
                $('#e-doctor-id').val(response.ordenes.doctor.id);//correo_usuario



                $('#ord-fecha-hora').val(response.ordenes.fecha);
                $('#numorden-lab').text(response.ordenes.numero_orden);
                $('#tip-estudio').text(response.ordenes.tipo_estudio.descripcion);

                $('#estudio-imagenologo').text(response.ordenes.doctor.persona.nombre + ' ' + response.ordenes.doctor.persona.apellido);
                $('#estudio-doctor').text(response.ordenes.doctor.persona.nombre + ' ' + response.ordenes.doctor.persona.apellido);
                $('#estudio-paciente').text(response.ordenes.paciente.persona.nombre + ' ' + response.ordenes.paciente.persona.apellido);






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




function editandoOrdenModal() {
    $('#btn-update').click(function () {

        let id = $('#e-orden-id').val();
        let fechaInput = $('#ord-fecha-hora').val();

        // Convertir a formato compatible MySQL
        let fechaFormateada = fechaInput.replace('T', ' ') + ':00';

        let json = {
            orden: {
                id: id,
                fecha: fechaFormateada
            }
        };

        console.log("Datos enviados:", json);

        peticionJWT({
            url: urlServidor + 'examenes_imagen/editarOrdenFecha',
            type: 'POST',
            data: { data: JSON.stringify(json) },
            dataType: 'json',
            beforeSend: function (xhr) {
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },
            success: function (response) {
                if (response.status) {
                    Swal.fire({
                        title: response.mensaje,
                        text: 'Ordenes',
                        icon: 'success'
                    });

                    $('#modal-editar-orden').modal('hide');
                    dt_listarmedicoxid2(); // recarga la tabla de órdenes
                } else {
                    Swal.fire({
                        title: response.mensaje,
                        text: 'Laboratorio',
                        icon: 'error'
                    });
                }
            },
            error: function (jqXHR, status, error) {
                console.error('Error al editar orden:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo actualizar la orden',
                    icon: 'error'
                });
            }
        });
    });
}



/* 
function editandoOrdenModal() {
    $('#btn-update').click(function () {

        let id = $('#e-orden-id').val();
     
        let fechaInput = $('#ord-fecha-hora').val();

        let fechaFormateada = fechaInput.replace('T', ' ') + ':00';

        console.log(fechaFormateada);


        console.log(fechaFormateada);



        let json = {
            orden: {
                id: id,
           
                fecha: fechaFormateada


            },


        };

        console.log(json);

        peticionJWT({
            // la URL para la petición
            url: urlServidor + 'examenes_imagen/editarOrdenFecha',
            type: 'POST',
            data: { data: JSON.stringify(json) },
            dataType: 'json',
            beforeSend: function (xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },
            success: function (response) {
                
                if (response.status) {
                    Swal.fire({
                        title: response.mensaje,
                        text: 'Ordenes',
                        icon: 'success'
                    })


                    $('#modal-editar-orden').modal('hide');
                    dt_listarmedicoxid2();
                } else {
                    Swal.fire({
                        title: response.mensaje,
                        text: 'Laboratorio',
                        icon: 'error'
                    })


                }
            },
            error: function (jqXHR, status, error) {
                console.log('Disculpe, existió un problema');
            },
            complete: function (jqXHR, status) {
                // console.log('Petición realizada');
            }
        });





    });





} */