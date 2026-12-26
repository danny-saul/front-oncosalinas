var tabla;

_init();

function _init() {
   // dt_listarmedicoxid_atendidas();
    guardarconsentimiento();
}

 
 

 
function guardarconsentimiento() {

    $('#guardar-consentimiento').click(function () {

 
       // alert(citas_id);
        let json = {

            co_para: $('#c-informadopara').val(),

            co_servicio: $('#c-servicio').val(),

            grafico: $('#c-grafico').val(),

            direccion: $('#direccion-trabajo').val(),

            co_duracion: $('#c-duracion').val(),

            co_beneficios: $('#c-beneficios').val(),

            co_riesgos: $('#c-riesgosfrecuentes').val(),
            co_riesgosgraves: $('#c-riesgosgraves').val(),
            co_riesgosespecificos: $('#c-riesgosespecificos').val(),
            co_alternativas: $('#c-alternativas').val(),
            co_descripcion: $('#c-descripcion').val(),
            co_consecuencias: $('#c-consecuencia').val(),
     

        };

        console.log(json);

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

                Swal.fire({

                    icon: 'success',
                    title: 'Certificado guardado'

                });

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




function cargarCertificado() {

    let citas_id = localStorage.getItem('citas_id');

    peticionJWT({

        url: urlServidor + 'certificadomedico/certificadocargar/' + citas_id,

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

                let data = response.certificado;

                $('#dia-descanso').val(data.dia_descanso);

                $('#actividad-laboral').val(data.actividad_laboral);

                $('#entidad-trabajo').val(data.entidad_laboral);

                $('#direccion-trabajo').val(data.direccion);

                $('#observacion-certificado').val(data.observacion);

                $('#tipo-contingencia2').val(data.tipo_contingencia_id);

                $('#tipo-aislamiento2').val(data.aislamiento_id);

            }

        }

    });

}




$('#btn-certificado').click(function () {

    cargarTipocontingencia();

    cargaraislamiento();

    setTimeout(() => {

        cargarCertificado();

    }, 500);

});

 