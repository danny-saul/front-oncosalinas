var tabla;

_init();
function _init() {
    cargarEspecialidad();
    dt_listarmedico();
    editandoDoctor();
}

function dt_listarmedico() {
   
       let token = localStorage.getItem('token');

    if (!token) {
        window.location = urlCliente + 'login';
        return;
    }

    
    tabla = $('#tabla-medicos').DataTable({
        "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "processing": true,
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
        {
            url: urlServidor + 'doctor/dtlistar' ,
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


function dt_listarmedico2() {
   
       let token = localStorage.getItem('token');

    if (!token) {
        window.location = urlCliente + 'login';
        return;
    }

    
    tabla = $('#tabla-medicos').DataTable({
        "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
        {
            url: urlServidor + 'doctor/dtlistar' ,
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

function atender(id){
     alert(id);
     window.location = urlServidor + 'inicio/dashboard';
    
}

 
  function cargarEspecialidad() {
       peticionJWT({
            url: urlServidor + 'doctor/listarespecialidades',
            type: 'GET',
            dataType: 'json',
            beforeSend: function(xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },
            success: function (response) {
                console.log(response);
                if (response.status) {
                    let data = response.especialidades.map(element => ({
                        id: element.id,
                        text: element.nombre_especialidad
                    }));
    
                    $('#e-nuevo-especialidad').select2({
                        data: data,
                        
                       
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
 

function editar_doctor(id){
    $('#modal-editar-doctor').modal('show');
    cargarDoctor(id);
}


function cargarDoctor(id){

    let token = localStorage.getItem('token');

    $.ajax({
        url:urlServidor  +'doctor/listar/'+id,
        type:'GET',
        dataType: "json",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success:function(response){

            if(response.status){

                $('#e-d-doctor-id').val(response.doctor.id);
                $('#e-d-persona-id').val(response.doctor.persona.id);

                $('#e-d-cedula').val(response.doctor.persona.cedula);
                $('#e-d-nombre').val(response.doctor.persona.nombre);
                $('#e-d-apellido').val(response.doctor.persona.apellido);
                $('#e-d-telefono').val(response.doctor.persona.celular);
                $('#e-d-direccion').val(response.doctor.persona.direccion);

                $('#e-nuevo-senescyt').val(response.doctor.reg_senescyt);
                $('#e-nuevo-access').val(response.doctor.reg_access);

                $('#e-nuevo-especialidad')
                    .val(response.doctor.especialidades_id)
                    .trigger('change');

            }             
        }
    });
}

function editandoDoctor(){

    $('#btn-d-update').click(function(){
        
        let token = localStorage.getItem('token');

        let id = $('#e-d-doctor-id').val();
        let persona_id = $('#e-d-persona-id').val();
        let nombre = $('#e-d-nombre').val();
        let apellido = $('#e-d-apellido').val();
        let celular = $('#e-d-telefono').val();
        let direccion = $('#e-d-direccion').val();

        let especialidades_id = $('#e-nuevo-especialidad').val();
        let reg_access = $('#e-nuevo-access').val();
        let reg_senescyt = $('#e-nuevo-senescyt').val();
        let img_sello = $('#e-img-sello')[0].files[0];
        let def2 = (img_sello == undefined) ? 'sello.png' : img_sello.name; 


        let json = {
            doctor: {
                id:id,
                persona_id:persona_id,
                nombre:nombre,
                apellido:apellido,
                celular:celular,
                direccion:direccion,
                especialidades_id:especialidades_id,
                reg_access:reg_access,
                reg_senescyt:reg_senescyt,
                img_sello: def2,

            }
        }

        console.log(json);
        

        $.ajax({
            url : urlServidor + 'doctor/editar',
            type : 'POST',
            data: {data: JSON.stringify(json)},
            dataType : 'json',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            success : function(response){

                if(response.status){
                    toastr.success(response.mensaje);
                    $('#modal-editar-doctor').modal('hide');
                    tabla.ajax.reload();
                }else{
                    toastr.error(response.mensaje);
                }

            }
        });

          if (json.doctor.img_sello == 'sello.png') {
    
        } else {
            let img_sello = $('#e-img-sello')[0].files[0];
            let formData = new FormData();
            formData.append('fichero', img_sello);
    
           peticionJWT({
                // la URL para la petición
                url: urlServidor + 'doctor/fichero3',
                // especifica si será una petición POST o GET
                type: 'POST',
                // el tipo de información que se espera de respuesta
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                beforeSend: function(xhr) {
                    // Envía el token JWT en el encabezado Authorization
                    let token = localStorage.getItem('token');
                    if (token) {
                        xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                    }
                },
                success: function (responseImg) {
                    if (responseImg.status) {
    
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

    });

}