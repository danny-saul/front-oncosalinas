var tabla;

_init();
function _init() {
    dt_listarConsentimiento();
    NewselectConsentimientoCie();
    guardarconsentimiento();
}



function dt_listarConsentimiento() {

    let token = localStorage.getItem('token');

    if (!token) {
        window.location = urlCliente + 'login';
        return;
    }


    tabla = $('#tabla-pendientes').DataTable({
        "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "processing": true,
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
        {
            url: urlServidor + 'consentimiento/dtlistar',
            type: "get",
            beforeSend: function (xhr) {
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
        "iDisplayLength": 8,//Paginación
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



function dt_listarConsentimiento2() {

    let token = localStorage.getItem('token');

    if (!token) {
        window.location = urlCliente + 'login';
        return;
    }


    tabla = $('#tabla-pendientes').DataTable({
        "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "processing": true,
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
        {
            url: urlServidor + 'consentimiento/dtlistar',
            type: "get",
            beforeSend: function (xhr) {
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
        "iDisplayLength": 8,//Paginación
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



function editar_consentimiento(id) {
    //  alert(id);
    $('#modal-registrar-consentimiento').modal('show');
    cargarConsentimientoinf(id);

}


function NewselectConsentimientoCie() {

    peticionJWT({

        url: urlServidor + "diagnostico/listar",
        type: "GET",
        dataType: "json",

        success: function (response) {

            if (response.status) {

                let data = response.diagnostico.map(element => ({
                    id: element.id,
                    text: element.clave + ' ' + element.descripcion
                }));

                $('#c-diagnostico').empty();

                $('#c-diagnostico').select2({
                    data: data,
                    dropdownParent: $('#modal-registrar-consentimiento'),
                    width: '100%'
                });


            }
        }
    });
}


function cargarConsentimientoinf(id) {


    peticionJWT({

        url: urlServidor + 'consentimiento/listarconsentimientoxId/' + id,

        type: 'GET',

        dataType: 'json',

        beforeSend: function (xhr) {

            let token = localStorage.getItem('token');

            if (token) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            }

        },

        success: function (response) {

            console.log(response);

            if (response.status) {

                let data = response.consentimiento;

                $('#c-informadopara').val(data.co_para);

                $('#c-servicio').val(data.co_servicio);

                $('#c-procedimiento').val(data.co_procedimientorecomendado);

                $('#c-consiste').val(data.co_conciste);

                $('#c-realiza').val(data.co_realiza);

                $('#c-duracion').val(data.co_duracion);

                $('#c-beneficios').val(data.co_beneficios);
                /*     $('#c-diagnostico').val(data.diagnosticocie10_id); */

                $('#c-diagnostico')
                    .val(String(data.diagnosticocie10_id))
                    .trigger('change');

                $('#c-riesgosfrecuentes').val(data.co_riesgos);
                $('#c-riesgosgraves').val(data.co_riesgosgraves);
                $('#c-riesgosespecificos').val(data.co_riesgosespecificos);
                $('#c-alternativas').val(data.co_alternativas);
                $('#c-descripcion').val(data.co_descripcion);
                $('#c-consecuencia').val(data.co_consecuencias);


            }

        }

    });

}



function guardarconsentimiento() {

    $('#guardar-consentimiento').off('click').on('click', function () {

        let citas_id = localStorage.getItem('citas_id');
        let grafico = $('#c-grafico')[0].files[0];

        let nombreGrafico = grafico ? grafico.name : 'grafico.jpg';

        let json = {

            citas_id,

            co_para: $('#c-informadopara').val(),
            co_servicio: $('#c-servicio').val(),
            diagnosticocie10_id: $('#c-diagnostico').val(),
            co_procedimientorecomendado: $('#c-procedimiento').val(),
            grafico: nombreGrafico,

            co_conciste: $('#c-consiste').val(),
            co_realiza: $('#c-realiza').val(),
            co_duracion: $('#c-duracion').val(),
            co_beneficios: $('#c-beneficios').val(),
            co_riesgos: $('#c-riesgosfrecuentes').val(),
            co_riesgosgraves: $('#c-riesgosgraves').val(),
            co_riesgosespecificos: $('#c-riesgosespecificos').val(),
            co_alternativas: $('#c-alternativas').val(),
            co_descripcion: $('#c-descripcion').val(),
            co_consecuencias: $('#c-consecuencia').val()

        };

        peticionJWT({

            url: urlServidor + 'consentimiento/guardarconsentimiento',
            type: 'POST',
            data: json,
            dataType: 'json',

            beforeSend: function (xhr) {

                let token = localStorage.getItem('token');

                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }

            },

            success: function (response) {

                if (grafico) {

                    let formData = new FormData();
                    formData.append('fichero', grafico);

                    peticionJWT({

                        url: urlServidor + 'consentimiento/subirGraficoPdf',
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        dataType: 'json',

                        beforeSend: function (xhr) {

                            let token = localStorage.getItem('token');

                            if (token) {
                                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                            }

                        },

                        success: function (responseImg) {

                            Swal.fire({
                                icon: 'success',
                                title: 'Consentimiento guardado'
                            }).then(() => {

                                if ($.fn.DataTable.isDataTable('#tabla-pendientes')) {
                                    $('#tabla-pendientes').DataTable().ajax.reload(null, false);
                                }

                                $('#modal-registrar-consentimiento').modal('hide');

                            });


                        },



                        error: function () {

                            Swal.fire({
                                icon: 'warning',
                                title: 'Consentimiento guardado, pero hubo un error al subir el gráfico'
                            });

                        }

                    });

                } else {

                    Swal.fire({
                        icon: 'success',
                        title: 'Consentimiento guardado'
                    }).then(() => {

                        if ($.fn.DataTable.isDataTable('#tabla-pendientes')) {
                            $('#tabla-pendientes').DataTable().ajax.reload(null, false);
                        }

                        $('#modal-registrar-consentimiento').modal('hide');

                    });


                }

            },

            error: function () {

                Swal.fire({
                    icon: 'error',
                    title: 'Error al guardar'
                });

            }

        });

    });

}


