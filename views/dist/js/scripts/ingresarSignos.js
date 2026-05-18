$(function () {
    _init();

    function _init() {


        storage_citas();
        guardarsignos();
        listar_resumen();


    }


    function storage_citas() {
        let id = localStorage.getItem('citas_id');

        peticionJWT({
            // la URL para la petición
            url: urlServidor + 'citas/listarcitasxid/' + id,
            // especifica si será una petición POST o GET
            type: 'GET',
            // el tipo de información que se espera de respuesta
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
                    $('#cita-id').text(response.citas.id);
                    $('#citas-id').val(response.citas.id);
                    $('#paciente-id').val(response.citas.paciente_id);
                    //   $('#doctor-id').val(response.citas.doctor.id);
                    $('#nombres-apellidos').text(response.citas.paciente.persona.nombre + ' ' + response.citas.paciente.persona.apellido);
                    $('#medico-nombre').text(response.citas.doctor.persona.nombre + ' ' + response.citas.doctor.persona.apellido);
                    $('#cedula').text(response.citas.paciente.persona.cedula);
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



    function listar_resumen() {
        // Obtener paciente_id directamente desde localStorage
        let paciente_id = localStorage.getItem('paciente_id');

        if (!paciente_id) {
            console.error('No se encontró el paciente_id en localStorage');
            return;
        }

        // Mostrar el loader mientras se hace la petición
        $('#loader').show();

        peticionJWT({
            url: urlServidor + 'citas/listarcitas_xid/' + paciente_id,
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
                    console.log(response);

                    // Usar un documentFragment para construir el HTML
                    let fragment = document.createDocumentFragment();
                    let div = '';

                    let fechaNacimiento = response.paciente.persona.fecha_nacimiento;
                    let fechaNac = new Date(fechaNacimiento);
                    let hoy = new Date();
                    let diff = hoy.getTime() - fechaNac.getTime();
                    let edad = new Date(diff);

                    let años = edad.getUTCFullYear() - 1970;
                    let meses = edad.getUTCMonth();
                    let días = edad.getUTCDate() - 1;

                    $('#resumen-edad').text(`${años} años, ${meses} meses y ${días} días`);
                    $('#resumen-paciente').text(response.paciente.persona.nombre + ' ' + response.paciente.persona.apellido);
                    $('#resumen-fechanac').text(response.paciente.persona.fecha_nacimiento);
                    $('#resumen-cedula').text(response.paciente.persona.cedula);
                    $('#resumen-tel').text(response.paciente.persona.celular);
                    $('#direccion-resumen').text(response.paciente.persona.direccion);
                    $('#sexo-tipo').text(response.paciente.persona.sexo.tipo);
                    $('#id-historia').text(response.paciente.id);


                    // Ordenar las citas por fecha descendente
                    response.citas.sort((a, b) => new Date(b.fecha_hora) - new Date(a.fecha_hora));



                }




            },

            error: function (jqXHR, status, error) {
                console.log('Disculpe, existió un problema');
            },
            complete: function (jqXHR, status) {
                $('#loader').hide(); // Ocultar el loader
            }
        });
    }



    function guardarsignos() {
        $('#btn-guardar').click(function () {

            let citas_id = localStorage.getItem('citas_id');
            
            let temperatura = $('#h-temperatura').val();
            let peso = $('#h-peso').val();
            let talla = $('#h-talla').val();
            let presion_arterial = $('#h-presion-arterial').val();
            let imc = $('#h-imc').val();
            let pulso = $('#h-pulso').val();
            let frecuencia_respiratoria = $('#h-frecuencia-respiratoria').val();
            let saturacion_oxigeno = $('#h-saturacion').val();


            let json = {
                examen_fisica: {
                    citas_id,
                    temperatura,
                    peso,
                    talla,
                    presion_arterial,
                    imc,
                    pulso,
                    frecuencia_respiratoria,
                    saturacion_oxigeno
                },


            };

            //validacion para datos de personas
            if (!validadrsigno(json)) {
                console.log("llene los campos de datos de persona");
            } else {
                //       //Realizar peticion ajax
                console.log(json);
                guardandosignos(json);

            }
        });
    }

    function validadrsigno(json) {
        let examen_fisica = json.examen_fisica;
        console.log(examen_fisica);
        toastr.options = {
            "closeButton": true,
            "preventDuplicates": true,
            "positionClass": "toast-top-right",
            "progressBar": true,
        };

        if (examen_fisica.temperatura == 0) {
            toastr["warning"]("Debe ingresar temperatura");

            return false;

        } else if (examen_fisica.peso == 0) {
            toastr["warning"]("Debe ingresar peso");

            return false;

        } else if (examen_fisica.talla == 0) {
            toastr["warning"]("Debe ingresar talla");

            return false;

        } else if (examen_fisica.saturacion_oxigeno == 0) {
            toastr["warning"]("Debe ingresar saturacion oxigeno");

            return false;

        } else if (examen_fisica.presion_arterial == 0) {
            toastr["warning"]("Debe ingresar presion arterial");

            return false;

        } else if (examen_fisica.frecuencia_respiratorio == 0) {
            toastr["warning"]("Debe ingresar frecuencia respiratorio");

            return false;

        } else {

            return true;
        }
    }


    function guardandosignos(json) {

        peticionJWT({
            url: urlServidor + 'citas/guardar_signos',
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
                //    console.log(response);
                toastr.options = {
                    "closeButton": true,
                    "preventDuplicates": true,
                    "positionClass": "toast-top-right",
                    "progressBar": true,
                };

                if (response.estado) {
                    toastr["success"](response.mensaje, "Registro de signos vitales");
                    location.href = urlCliente + 'gestion/signosvitales';


                } else {
                    toastr["error"](response.mensaje, "Signos Vitales");
                }
            },
            error: function (jqXHR, status, error) {
                console.log('Disculpe, existió un problema');
            }
        });


    }




});



