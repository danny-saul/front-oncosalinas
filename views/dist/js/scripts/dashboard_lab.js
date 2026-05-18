

_init();
    function _init() {
        cargandoDatos();
       
    }

    function cargandoDatos() {
        cantidadOrdenlab();
        function cantidadOrdenlab() {
           peticionJWT({
                url: urlServidor + 'examenes_laboratorio/contar_ordeneslab',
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
                        $('#ordenes-pendientes').text(response.cantidad);
                        $('#ordenes-pendientes-modelo').text(response.modelo);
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
 

    /*     contarOrdenesImagenesPendientes();
        function contarOrdenesImagenesPendientes() {
            let medico_id = JSON.parse(localStorage.getItem('sesion-2'));
           peticionJWT({

                url: urlServidor + 'examenes_imagen/contar_ordenesImagenespendiente/'+ medico_id,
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
                        $('#conta_img_pendiente').text(response.cantidad);
                        $('#nombre-img_pendiente').text(response.modelo);
                    }
                },
                error: function (jqXHR, status, error) {
                    console.log('Disculpe, existió un problema');
                },
                complete: function (jqXHR, status) {
                    // console.log('Petición realizada');
                }
            });
        } */

    }


