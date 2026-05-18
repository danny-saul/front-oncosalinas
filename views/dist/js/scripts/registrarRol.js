_init();

function _init(){
    guardarRol();
    cargarRolDT();
  
    editandoRolModal();

}

function cargarRolDT(){
    tabla = $('#tabla-rol').DataTable({
        "lengthMenu": [ 5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
            {
                url:  urlServidor + 'rol/datatableRol',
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


function cargarRolDT2(){
    tabla = $('#tabla-rol').DataTable({
        "lengthMenu": [ 5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
            {
                url:  urlServidor + 'rol/datatableRol',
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

function guardarRol(){
    $('#nuevo-rol').submit(function(e){
        e.preventDefault();
        let rol = $('#new-rol-nombre').val();

        toastr.options = {
            "closeButton": true,
            "preventDuplicates": true,
            "positionClass": "toast-top-center",
        };

        if(rol.length == 0){
            toastr["error"]('Ingrese el nombre de un rol', "Rol");
        }else{
            let json ={
                rol:{
                    rol,
                }
            }
            guardandoRol(json);
        }       
    });
}

function guardandoRol(json){
    $.ajax({
        url:urlServidor  +'rol/guardar2',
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
                toastr["success"](response.mensaje, "Roles")
                $('#nuevo-rol')[0].reset();
                cargarRolDT2();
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




function editar_roles(id){
    $('#modal-editar-rol').modal('show');
    cargarRol2(id);
    
 }
 
 function cargarRol2(id){
     $.ajax({
         url:urlServidor  +'rol/listar2/'+id,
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
                 $('#editar-rol-id').val(response.rol.id);
                 $('#editar-nombre-rol').val(response.rol.rol);
    
             } 
         },
         error : function(jqXHR, status, error) {
             console.log('Disculpe, existió un problema');
         },
         complete : function(jqXHR, status) {
         }
     });
 }
 
 function editandoRolModal(){
     $('#btn-update-rol').click(function(){
 
         let id = $('#editar-rol-id').val();    
         let rol = $('#editar-nombre-rol').val();            
         let json = {
             rol: {
                 id:id,
                 rol: rol,
             }
         };
         //console.log(json);
 
         $.ajax({
             // la URL para la petición
             url : urlServidor + 'rol/editar',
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
                     $('#modal-editar-rol').modal('hide');
                     cargarRolDT();
                 
                    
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

 function eliminar_roles(id){
    let data = {
        rol: {
            id: id,
        }
    };
    $.ajax({
        // la URL para la petición
        url : urlServidor + 'rol/eliminar/'+id,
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
                cargarRolDT();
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

