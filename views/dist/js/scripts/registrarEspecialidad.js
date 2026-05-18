_init();

function _init(){
    guardarEspecialidad();
    cargarEspecialidades();
  
    editandoEspecialidadModal();

}

function cargarEspecialidades(){
    tabla = $('#tabla-especialidad').DataTable({
        "lengthMenu": [ 5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "aProcessing": true,//Activamos el procesamiento del datatables
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        "ajax":
            {
                url:  urlServidor + 'especialidades/datatableEspecialidades',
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
        "iDisplayLength": 5,//Paginación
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

function guardarEspecialidad(){
    $('#nueva-especialidad').submit(function(e){
        e.preventDefault();
        let nombre_especialidad = $('#new-especialidad-nombre').val();

        toastr.options = {
            "closeButton": true,
            "preventDuplicates": true,
            "positionClass": "toast-top-center",
        };

        if(nombre_especialidad.length == 0){
            toastr["error"]('Ingrese el nombre de una categoria', "Categoria");
        }else{
            let json ={
                especialidad:{
                    nombre_especialidad,
                }
            }
            guardandoespecialidad(json);
        }       
    });
}

function guardandoespecialidad(json){
    $.ajax({
        url:urlServidor  +'especialidades/guardarespecialidad',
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
                toastr["success"](response.mensaje, "Especialidades")
                $('#nueva-especialidad')[0].reset();
                cargarEspecialidades();
            } else{
                toastr["error"](response.mensaje, "Especialidades")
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




function editar_especialidades(id){
    $('#modal-editar-especialidad').modal('show');
    cargarEspecialidades2(id);
    
 }
 
 function cargarEspecialidades2(id){
     $.ajax({
         url:urlServidor  +'especialidades/listar/'+id,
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
             //console.log(response);
             if(response.status){            
                 $('#editar-especialidad-id').val(response.especialidad.id);
                 $('#editar-nombre-especialidad').val(response.especialidad.nombre_especialidad);
    
             } 
         },
         error : function(jqXHR, status, error) {
             console.log('Disculpe, existió un problema');
         },
         complete : function(jqXHR, status) {
         }
     });
 }
 
 function editandoEspecialidadModal(){
     $('#btn-update-especialidad').click(function(){
 
         let id = $('#editar-especialidad-id').val();    
         let nombre_especialidad = $('#editar-nombre-especialidad').val();            
         let json = {
             especialidad: {
                 id:id,
                 nombre_especialidad: nombre_especialidad,
             }
         };
         //console.log(json);
 
         $.ajax({
             // la URL para la petición
             url : urlServidor + 'especialidades/editar',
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
                     $('#modal-editar-especialidad').modal('hide');
                     cargarEspecialidades();
                 
                    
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

 function eliminar_especialidades(id){
    let data = {
        especialidad: {
            id: id,
        }
    };
    $.ajax({
        // la URL para la petición
        url : urlServidor + 'especialidades/eliminar/'+id,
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
                toastr["success"]("Se Ha eliminado la especialidad del sistema", "Especialidad");
                cargarEspecialidades();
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

