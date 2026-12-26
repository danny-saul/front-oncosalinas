_init();

function _init(){
    guardarDiagnostico();
    cargarDiagnosticoDT();
  
    editandoDiagnosticoModal();

}

function cargarDiagnosticoDT(){
    tabla = $('#tabla-diagnostico').DataTable({
        "lengthMenu": [ 5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
            {
                url:  urlServidor + 'diagnostico/datatableDiagnostico',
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


function cargarDiagnosticoDT2(){
    tabla = $('#tabla-diagnostico').DataTable({
        "lengthMenu": [ 5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
            {
                url:  urlServidor + 'diagnostico/datatableDiagnostico',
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

function guardarDiagnostico(){
    $('#nuevo-diagnostico').submit(function(e){
        e.preventDefault();
        let descripcion = $('#new-diagnostico-nombre').val();
        let clave = $('#new-diagnostico-clave').val();

        toastr.options = {
            "closeButton": true,
            "preventDuplicates": true,
            "positionClass": "toast-top-center",
        };

        if(descripcion.length == 0){
            toastr["error"]('Ingrese el nombre del diagnostico', "Diagnostico");
        }else if (clave.length ==0){

            toastr["error"]('Ingrese la clave del diagnostico', "Diagnostico");
        
        }else{
            let json ={
                diagnostico:{
                    descripcion,
                    clave
                }
            }
            guardandoDiagnostico(json);
        }       
    });
}

function guardandoDiagnostico(json){
    $.ajax({
        url:urlServidor  +'diagnostico/guardar',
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
                toastr["success"](response.mensaje, "Diagnostico")
                $('#nuevo-diagnostico')[0].reset();
                cargarDiagnosticoDT2();
            } else{
                toastr["error"](response.mensaje, "Diagnostico")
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




function editar_diagnostico(id){
    $('#modal-editar-diagnostico').modal('show');
    cargarDiagnostico2(id);
    
 }
 
 function cargarDiagnostico2(id){
     $.ajax({
         url:urlServidor  +'diagnostico/listar/'+id,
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
                 $('#editar-diagnostico-id').val(response.diagnosticos.id);
                 $('#editar-nombre-diagnostico').val(response.diagnosticos.descripcion);
                 $('#editar-clave-diagnostico').val(response.diagnosticos.clave);
    
             } 
         },
         error : function(jqXHR, status, error) {
             console.log('Disculpe, existió un problema');
         },
         complete : function(jqXHR, status) {
         }
     });
 }
 
 function editandoDiagnosticoModal(){
     $('#btn-update-diagnostico').click(function(){
 
         let id = $('#editar-diagnostico-id').val();    
         let descripcion = $('#editar-nombre-diagnostico').val();            
         let clave = $('#editar-clave-diagnostico').val();            
         let json = {
             diagnostico: {
                 id:id,
                 descripcion: descripcion,
                 clave: clave,
             }
         };
         //console.log(json);
 
         $.ajax({
             // la URL para la petición
             url : urlServidor + 'diagnostico/editar',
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
                     $('#modal-editar-diagnostico').modal('hide');
                     cargarDiagnosticoDT();
                 
                    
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

 function eliminar_diagnostico(id){
    let data = {
        diagnostico: {
            id: id,
        }
    };
    $.ajax({
        // la URL para la petición
        url : urlServidor + 'diagnostico/eliminar/'+id,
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
                toastr["success"]("Se Ha eliminado el diagnostico del sistema", "Diagnostico");
                cargarDiagnosticoDT();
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

