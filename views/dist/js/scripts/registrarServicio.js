_init();

function _init(){
    guardarServicio();
    cargarServicioDT();
  
    editandoServicioModal();

}

function cargarServicioDT(){
    tabla = $('#tabla-servicio').DataTable({
        "lengthMenu": [ 5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
            {
                url:  urlServidor + 'servicios/datatableServicios',
                type : "get",
                dataType : "json",	
                  beforeSend: function(xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },					
                error: function(e){
                    console.log(e.responseText);	
                }
            },
        destroy: true,
        "iDisplayLength": 7,//Paginación
        "language": {
            "sProcessing":     "Procesando...",
            "sLengthMenu":     "Mostrar _MENU_ registros",
            "sZeroRecords":    "No se encontraron resultados",
            "sEmptyTable":     "Ningún dato disponible en esta tabla",
            "sInfo":           "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty":      "Mostrando un total de 0 registros",
            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix":    "",
            "sSearch":         "Buscar:",
            "sUrl":            "",
            "sInfoThousands":  ",",
            "sLoadingRecords": "Cargando...",
            
            "oPaginate": {          
                "sFirst":    "Primero",
                "sLast":     "Último",
                "sNext":     "Siguiente",
                "sPrevious": "Anterior"
            },
            
            "oAria": {
                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }

        }//cerrando language
    });
}


function cargarServicioDT2(){
    tabla = $('#tabla-servicio').DataTable({
        "lengthMenu": [ 5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
            {
                url:  urlServidor + 'servicios/datatableServicios',
                type : "get",
                dataType : "json",	
                  beforeSend: function(xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },					
                error: function(e){
                    console.log(e.responseText);	
                }
            },
        destroy: true,
        "iDisplayLength": 7,//Paginación
        "language": {
            "sProcessing":     "Procesando...",
            "sLengthMenu":     "Mostrar _MENU_ registros",
            "sZeroRecords":    "No se encontraron resultados",
            "sEmptyTable":     "Ningún dato disponible en esta tabla",
            "sInfo":           "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty":      "Mostrando un total de 0 registros",
            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix":    "",
            "sSearch":         "Buscar:",
            "sUrl":            "",
            "sInfoThousands":  ",",
            "sLoadingRecords": "Cargando...",
            
            "oPaginate": {          
                "sFirst":    "Primero",
                "sLast":     "Último",
                "sNext":     "Siguiente",
                "sPrevious": "Anterior"
            },
            
            "oAria": {
                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }

        }//cerrando language
    });
}

function guardarServicio(){
    $('#nuevo-servicio').submit(function(e){
        e.preventDefault();
        let detalle_servicio = $('#new-servicio-nombre').val();
        let precio = $('#new-servicio-precio').val();

        toastr.options = {
            "closeButton": true,
            "preventDuplicates": true,
            "positionClass": "toast-top-center",
        };

        if(detalle_servicio.length == 0){
            toastr["error"]('Ingrese el nombre del servicio', "Servicio");
        } else if (precio.length == 0){
            toastr["error"]('Ingrese el precio del servicio', "Servicio");

        }
        
        else{
            let json ={
                servicio:{
                    detalle_servicio,
                    precio
                }
            }
            guardandServicio(json);
        }       
    });
}

function guardandServicio(json){
    $.ajax({
        url:urlServidor  +'servicios/guardar2',
        type:'POST',
        data: 'data=' + JSON.stringify(json),
        dataType:'json',
            beforeSend: function(xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },	
        success:function(response){
        //    console.log(response);
            toastr.options = {
                "closeButton": true,
                "preventDuplicates": true,
                "positionClass": "toast-top-center",
            };

            if(response.status){
                toastr["success"](response.mensaje, "Servicio")
                $('#nuevo-servicio')[0].reset();
                cargarServicioDT2();
            } else{
                toastr["error"](response.mensaje, "Rol")
            }
        },
        error : function(jqXHR, status, error) {
            console.log('Disculpe, existió un problema');
        },
        complete : function(jqXHR, status) {
            // console.log('Petición realizada');
        }
    });
}




function editar_servicio(id){
    $('#modal-editar-servicio').modal('show');
    cargarRol2(id);
    
 }
 
 function cargarRol2(id){
     $.ajax({
         url:urlServidor  +'servicios/listar2/'+id,
         type:'GET',
         dataType:'json',
             beforeSend: function(xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },	
         
         success:function(response){
             console.log(response);
             if(response.status){            
                 $('#editar-servicio-id').val(response.servicio.id);
                 $('#editar-nombre-servicio').val(response.servicio.detalle_servicio);
                 $('#editar-precio-servicio').val(response.servicio.precio);
    
             } 
         },
         error : function(jqXHR, status, error) {
             console.log('Disculpe, existió un problema');
         },
         complete : function(jqXHR, status) {
         }
     });
 }
 
 function editandoServicioModal(){
     $('#btn-update-servicio').click(function(){
 
         let id = $('#editar-servicio-id').val();    
         let detalle_servicio = $('#editar-nombre-servicio').val();            
         let precio = $('#editar-precio-servicio').val();            
         let json = {
             servicio: {
                 id:id,
                 detalle_servicio: detalle_servicio,
                 precio:precio
             }
         };
         //console.log(json);
 
         $.ajax({
             // la URL para la petición
             url : urlServidor + 'servicios/editar',
             type : 'POST',
             data: {data: JSON.stringify(json)},
             dataType : 'json',
                 beforeSend: function(xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },	
             success : function(response){
                 //console.log(response);
                 toastr.options = {
                     "closeButton": true,
                     "preventDuplicates": true,
                     "positionClass": "toast-top-center",
                 };
 
                 if(response.status){
                     toastr["success"](response.mensaje, "Listo !");
                     $('#modal-editar-servicio').modal('hide');
                     cargarServicioDT();
                 
                    
                 }else{
                     toastr["error"](response.mensaje, "Error")
                 }
             },
             error : function(jqXHR, status, error) {
                 console.log('Disculpe, existió un problema');
             },
             complete : function(jqXHR, status) {
                 // console.log('Petición realizada');
             } 
         });
     });
 }

 function eliminar_servicio(id){
    let data = {
        servicio: {
            id: id,
        }
    };
    $.ajax({
        // la URL para la petición
        url : urlServidor + 'servicios/eliminar/'+id,
        // especifica si será una petición POST o GET
        type : 'DELETE',
        // el tipo de información que se espera de respuesta
        data: {data: JSON.stringify(data)},
        dataType : 'json',
            beforeSend: function(xhr) {
                // Envía el token JWT en el encabezado Authorization
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },	
        success : function(response) {
            toastr.options = {
                "closeButton": true,
                "preventDuplicates": true,
                "positionClass": "toast-top-center",
            };

            if(response.status){
                toastr["success"]("Se Ha eliminado el rol del sistema", "Roles");
                cargarServicioDT();
            }
        },
        error : function(jqXHR, status, error) {
            console.log('Disculpe, existió un problema');
        },
        complete : function(jqXHR, status) {
            // console.log('Petición realizada');
        }
    });

 }

