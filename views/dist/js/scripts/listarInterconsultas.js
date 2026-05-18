var tabla;
var detalle_diagnostico = [];
_init();
function _init() {
  
    dt_listarinterconsulta();
    cargarDiagnostico();
    cargarTipo_diagnostico();
    agregarDiagnosticosInterconsulta();
    guardarInterconsultaRespuesta();
   
}

function dt_listarinterconsulta() {
   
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
            url: urlServidor + 'interconsulta/dtlistar' ,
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


function dt_listarinterconsulta2() {
   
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
            url: urlServidor + 'interconsulta/dtlistar' ,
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


function cargarDiagnostico() {


    $('#interconsulta-diagnostico1-respuesta').select2({
        dropdownParent: $('#modal-interconsulta-respuesta'), 
        placeholder: 'Buscar diagnóstico...',
        allowClear: true,
        minimumInputLength: 2,
        ajax: {
            url: urlServidor + 'diagnostico/buscar',
            dataType: 'json',
            delay: 250,
            headers: {
                Authorization: 'Bearer ' + localStorage.getItem('token')
            },
            data: function (params) {
                return {
                    q: params.term
                };
            },
            processResults: function (data) {
                if (data.status && data.diagnostico) {
                    return {
                        results: data.diagnostico.map(item => ({
                            id: item.id,
                            text: item.clave + ' - ' + item.descripcion
                        }))
                    };
                } else {
                    return {
                        results: []
                    };
                }
            },
            cache: true
        },
        language: {
            inputTooShort: function () {
                return 'Por favor ingrese 2 o más caracteres'; // Mensaje en español
            },
            noResults: function () {
                return 'No se encontró ningún diagnóstico';
            }
        }
    });

}


function cargarTipo_diagnostico() {
    peticionJWT({
        url: urlServidor + 'diagnostico/listartipo',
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
            //   console.log(response);

            if (response.status) {
                let option = '<option value="0">Seleccione el tipo de diagnostico</option>';
                response.diagnostico.forEach(element => {
                    option += `<option value=${element.id}>${element.tipo_diagnostico} </option>`;
                });
                $('#tipo_diagnostico_interconsulta_respuesta').html(option);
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


function agregarDiagnosticosInterconsulta() {

    $("#btn-agregar-diagnosticos-definitivos-interconsulta-respuesta").click(function () {
        //  alert('hola');
        let diagnosticocie10_id = $("#interconsulta-diagnostico1-respuesta option:selected").val();
        let tipo_diagnostico_id = $('#tipo_diagnostico_interconsulta_respuesta option:selected').val();

        if (diagnosticocie10_id == 0) {
            Swal.fire({
                title: "Receta",
                text: 'Seleccione un diagnostico',
                icon: 'error'
            });
        } else

            if (tipo_diagnostico_id == 0) {
                Swal.fire({
                    title: "Receta",
                    text: 'Seleccione un el tipo de diagnostico',
                    icon: 'error'
                })
            } else {
                peticionJWT({
                    // la URL para la petición
                    url: urlServidor + "diagnostico/listar/" + diagnosticocie10_id,

                    // especifica si será una petición POST o GET
                    type: "GET",
                    // el tipo de información que se espera de respuesta
                    dataType: "json",
                    beforeSend: function (xhr) {
                        // Envía el token JWT en el encabezado Authorization
                        let token = localStorage.getItem('token');
                        if (token) {
                            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                        }
                    },
                    success: function (response) {
                        // console.log(response);
                        if (response.status) {

                            let tipo_diagnostico_id = $('#tipo_diagnostico_interconsulta_respuesta option:selected').val();
                            let tipo_diagnostico = $('#tipo_diagnostico_interconsulta_respuesta option:selected').text();
                            let nombre_diagnostico = response.diagnosticos.clave + ' ' + response.diagnosticos.descripcion


                            let cantidad = $('#cantidad').val();
                            let stock = $('#cantidad').val();
                            let precio_venta = $('#cantidad').val();
                            let totalParcial = Number((parseInt(cantidad) * parseFloat(precio_venta)).toFixed(2));

                            if (diagnosticocie10_id.length == 0) {
                                Swal.fire({
                                    title: "Receta",
                                    text: 'Seleccione un Diagnostico',
                                    icon: 'error'
                                })

                            } else
                                if (cantidad.length == 0) {
                                    Swal.fire({
                                        title: "Receta",
                                        text: 'Ingrese una Cantidad',
                                        icon: 'error'
                                    })

                                } else
                                    if (parseInt(cantidad) == 0 || parseInt(cantidad) < 0) {
                                        Swal.fire({
                                            title: "Receta",
                                            text: 'Ingrese un valor mayor a 0',
                                            icon: 'error'
                                        })
                                    } else
                                        if (tipo_diagnostico_id.length == 0) {
                                            Swal.fire({
                                                title: "Receta",
                                                text: 'Seleccione un tipo de diagnostico',
                                                icon: 'error'
                                            })

                                        } else
                                            if (parseInt(cantidad) > stock) {
                                                Swal.fire({
                                                    title: "Receta",
                                                    text: 'Cantidad supera al stock',
                                                    icon: 'error'
                                                })

                                            } else {

                                                let json = {
                                                    diagnosticocie10_id: parseInt(diagnosticocie10_id),
                                                    cantidad: parseInt(cantidad),
                                                    nombre_diagnostico: nombre_diagnostico,
                                                    tipo_diagnostico_id: parseInt(tipo_diagnostico_id),
                                                    tipo_diagnostico: tipo_diagnostico,
                                                    precio_venta: parseFloat(precio_venta),
                                                    totalParcial: parseFloat(totalParcial),

                                                }
                                                //    console.log(json);
                                                validar2(json);
                                                tabla_actualizar2();



                                            }



                        }

                    },
                    error: function (jqXHR, status, error) {
                        console.log("Disculpe, existió un problema");
                    },
                    complete: function (jqXHR, status) {
                        // console.log('Petición realizada');
                    },
                });
            }

    });
}


function validar2(json) {
    let subtotal = 0.00;
    for (let i = 0; i < detalle_diagnostico.length; i++) {//abrir el detalleArray
        if (detalle_diagnostico[i].diagnosticocie10_id === json.diagnosticocie10_id) {//cuando se repite el id producto
            detalle_diagnostico[i].cantidad = detalle_diagnostico[i].cantidad + json.cantidad;
            subtotal = Number((detalle_diagnostico[i].totalParcial) + (json.totalParcial));
            detalle_diagnostico[i].totalParcial = subtotal;
            return detalle_diagnostico;
        }
    }
    detalle_diagnostico.push(json);
    return detalle_diagnostico;
}

function tabla_actualizar2() {

    const tbody = document.getElementById('tabla-diagnostico1-interconsulta-respuesta');
    tbody.innerHTML = '';

    if (detalle_diagnostico === undefined) {
        detalle_diagnostico = [];
    } else {
        detalle_diagnostico.forEach(e => {
            const tr = document.createElement('tr');
            tr.classList.add('itemNew');

            containerChelas = `
      <td> </td>
      <td>${e.tipo_diagnostico}</td>
      <td>${e.nombre_diagnostico}</td>

      <th>
        <div>
            <button class="btn btn-danger delete">
                <i class="fas fa-trash"></i>
            </button>
        </div>
       </th>
       
    <th style="display:none;" class="id">${e.diagnosticocie10_id}</th>
    <th style="display:none;" class="id">${e.tipo_diagnostico_id}</th>
    <th style="display:none;" class="id">0</th>
 </tr> `;

            tr.innerHTML = containerChelas;
            tbody.append(tr);
            tr.querySelector('.delete').addEventListener('click', borrarItem_diagnostico);
            /*     tr.querySelector('.btn-primary').addEventListener('click', aumentar);
                 tr.querySelector('.btn-dark').addEventListener('click', disminuir); */

            /*  actualizarDatos();*/
            /*  limpiarCampos_diag(); */
        });
    }

}

function borrarItem_diagnostico(e) {
    const btn = e.target;
    const trPadre = btn.closest('.itemNew');
    const classId = trPadre.querySelector('.id').innerHTML;
    let id = Number(classId);

    for (let j = 0; j < detalle_diagnostico.length; j++) {
        if (detalle_diagnostico[j].diagnosticocie10_id === id) {
            detalle_diagnostico.splice(j, 1);
        }
    }
    trPadre.remove();
    //  actualizarDatos_diagnostico();

}

function limpiarCampos_diag() {
    let option_lab = '<option value=0>Seleccione el Diagnostico</option>';
    $('#interconsulta-diagnostico1-respuesta').html(option_lab);
    /* $('#justificacion-laboratorio').val('');
    $('#resumen-laboratorio').val(''); */


}



function editar_interconsulta(id){
    $('#modal-interconsulta-respuesta').modal('show');
     cargarSoli(id)
}
 

function cargarSoli(id){
     $.ajax({
         url:urlServidor  +'interconsulta/listarSoli/'+id,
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
                 $('#editar-soli-id').val(response.soli.id);
             
    
             } 
         },
         error : function(jqXHR, status, error) {
             console.log('Disculpe, existió un problema');
         },
         complete : function(jqXHR, status) {
         }
     });
 }


function guardarInterconsultaRespuesta() {
    $('#btn-guardar-interconsulta-respuesta').click(function () {

        let doctor_id = JSON.parse(localStorage.getItem('sesion-2'));

        //  console.log(doctor_id);

        let id = $('#editar-soli-id').val();
        let cuadro_clinico_p = $('#cuadroclinico-interconsulta-respuesta').val();
        let resumen_criterio = $('#resumen-interconsulta-respuesta').val();
        let plan_diagnostico_propuesto = $('#plan-interconsulta-respuesta').val();
        let plan_terapeutico_propuesto = $('#planterapeutico-interconsulta-respuesta').val();
        
        let array2 = [];
        let body2 = $('#tabla-diagnostico1-interconsulta-respuesta tr');
    
        
        

        if (body2.length > 0) {
            for (let j = 0; j < body2.length; j++) {
                let td2 = body2[j].children;
                //  console.log(td2);
                let diagnosticocie10_id = td2[4].innerText;
                let tipo_diagnostico_id = td2[5].innerText;

                let object2 = {
                    diagnosticocie10_id: diagnosticocie10_id,
                    tipo_diagnostico_id: tipo_diagnostico_id,
                }
                array2.push(object2);
            }

        }









        let json = {
            solicitud_interconsulta: {
                id,
                resumen_criterio ,
                cuadro_clinico_p , 
                plan_diagnostico_propuesto  ,
                plan_terapeutico_propuesto,
                doctor_id


            },
               
               respuesta_interconsulta: array2,
 
        }

      //  console.log(json);
      ajaxGuardandoInterconsulta(json);

       /*  if (!validar_registroatencion(json)) {
            //  console.log("faltan datos");

        } else {
           


        } */


    });
}

function validar_registroatencion(json) {
    let historial_clinico = json.historial_clinico;
    if (historial_clinico.motivo_consulta == 0) {
        Swal.fire({
            title: "Ingrese el Motivo de la Consulta en Anamnesis",
            text: 'Atencion Medica',
            icon: 'error'
        })
        return false;
    } else if (historial_clinico.enfermedad_actual == 0) {
        Swal.fire({
            title: "Ingrese la Historia de la Enfermedad Actual en Anamnesis",
            text: 'Atencion Medica',
            icon: 'error'
        })
        return false;
    } else if (historial_clinico.antecedentes == 0) {
        Swal.fire({
            title: "Ingrese los Antecedentes Personales del Paciente en Anamnesis",
            text: 'Atencion Medica',
            icon: 'error'
        })
        return false;
    } else if (historial_clinico.antecedentes_familiares == 0) {
        Swal.fire({
            title: "Ingrese los Antecedentes Familiares del Paciente Anamnesis",
            text: 'Atencion Medica',
            icon: 'error'
        })
        return false;
    } else if (historial_clinico.examen_fisico == 0) {
        Swal.fire({
            title: "Ingrese el Examen Fisico en Anamnesis",
            text: 'Atencion Medica',
            icon: 'error'
        })
        return false;
    } else if (historial_clinico.plan == 0) {
        Swal.fire({
            title: "Ingrese el Plan de Tratamiento en Anamnesis",
            text: 'Atencion Medica',
            icon: 'error'
        })
        return false;
    } else if (historial_clinico.alergias == 0) {
        Swal.fire({
            title: "Ingrese las Alergias del Paciente en Anamnesis",
            text: 'Atencion Medica',
            icon: 'error'
        })
        return false;
    } else if (historial_clinico.evolucion == 0) {
        Swal.fire({
            title: "Ingrese la Evolucion en Anamnesis",
            text: 'Atencion Medica',
            icon: 'error'
        })

    } else {
        return true
    }




}

function ajaxGuardandoInterconsulta(json) {
    peticionJWT({
        url: urlServidor + 'interconsulta/guardando_interconsultarespuesta',
        type: 'POST',
        data: 'data=' + JSON.stringify(json),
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
                    text: 'Atencion Medica',
                    icon: 'success'
                })

                 $('#modal-interconsulta-respuesta').modal('hide');

                     dt_listarinterconsulta2();
                
            } else {
                Swal.fire({
                    title: response.mensaje,
                    text: 'Atencion Medica',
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






}
