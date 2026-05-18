 
_init();
function _init() {
  storage();
  editandousuariol();
}




function storage() {
 
  let id = JSON.parse(localStorage.getItem('sesion')).id;
  console.log(id);
  
    $('#id-usuario').val(JSON.parse(localStorage.getItem('sesion')).id);
  

}


function editandousuariol() {
    $('#editar-usuario').submit(function (e) {
        e.preventDefault();

        let id = $('#id-usuario').val();
       
        // 🔐 CONTRASEÑAS
        let password = $('#editar-contra1').val();
        let password2 = $('#editar-contra1').val();

        // 🔥 VALIDACIÓN
        if (password !== '' || password2 !== '') {
            if (password !== password2) {
                Swal.fire({
                    title: "Error",
                    text: "Las contraseñas no coinciden",
                    icon: 'error'
                });
                return;
            }
        }

        let json = {
            usuario: {
                id: id,
                // 🔐 PASSWORD
                password: password,
                password2: password2
            }
        };

        peticionJWT({
            url: urlServidor + 'usuario/editarpassword',
            type: 'POST',
            data: { data: JSON.stringify(json) },
            dataType: 'json',
            beforeSend: function(xhr) {
                let token = localStorage.getItem('token');
                if (token) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },
            success: function (response) {

                if (response.status) {
                    Swal.fire({
                        title: "Listo!",
                        text: response.mensaje,
                        icon: 'success'
                    });

                    // 🔥 LIMPIAR SOLO PASSWORDS
                    $('#editar-contra1').val('');
                     

                } else {
                    Swal.fire({
                        title: "Error!",
                        text: response.mensaje,
                        icon: 'error'
                    });
                }
            },
            error: function () {
                console.log('Disculpe, existió un problema');
            }
        });
    });
}