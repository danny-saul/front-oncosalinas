
var tabla;
var tabla2;
var detalleProducto = [];

_init();
function _init() {

  datatablelistarpaciente();
  select_productos();
  agregarProductos();
  guardar_venta();
  cargarStorageCliente();
  generarNumerosVentas();
  /*imprimir();
  buscar_producto(); */

}


function generarNumerosVentas() {
  peticionJWT({
    url: urlServidor + 'ventas/generar_aleartorio_ventas/Tabla_Ventas',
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
      //       console.log(response);
      if (response.estado) {
        $('#num-consulta').text(response.numero);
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

function guardarCodigo() {
  let num_venta = $('#num-consulta').text();

  let json = {
    num_venta: {
      num_venta: num_venta,
      id_tablas: 'Tabla_Ventas'
    }
  }

  peticionJWT({
    url: urlServidor + 'ventas/aumentarAleartoriosVentas',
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
      console.log(response);
      generarNumerosVentas();
    },
    error: function (jqXHR, status, error) {
      console.log('Disculpe, existió un problema');
    },
    complete: function (jqXHR, status) {
      // console.log('Petición realizada');
    }
  });
}



function cargarStorageCliente() {
  let usuario = JSON.parse(localStorage.getItem('sesion'));
  let nombres = usuario.persona.nombre + ' ' + usuario.persona.apellido;

  $('#usuario-nombre').text(nombres);

}



function datatablelistarpaciente() {

  tabla = $('#tabla-listar-clientes').DataTable({
    "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
    "responsive": true, "lengthChange": false, "autoWidth": false,
    "aProcessing": true,//Activamos el procesamiento del datatables
    "aServerSide": true,//Paginación y filtrado realizados por el servidor
    "ajax":
    {
      url: urlServidor + 'ventas/listardatatable',
      type: "get",
      dataType: "json",
      beforeSend: function (xhr) {
        // Envía el token JWT en el encabezado Authorization
        let token = localStorage.getItem('token');
        if (token) {
          xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        }
      },
      error: function (e) {
        console.log(e.responseText);
      }
    },
    destroy: true,
    "iDisplayLength": 4,//Paginación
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



function seleccionar(id) {

  peticionJWT({
    // la URL para la petición
    url: urlServidor + 'ventas/listarclientexid/' + id,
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
      if (response.estado) {
        console.log(response);
        $('#cliente-id').val(response.cliente.id);
        //  $('#producto-codigo').val(categoria);
        $('#nombres-apellidos').text(response.cliente.persona.nombre + ' ' + response.cliente.persona.apellido);
        $('#cedula').text(response.cliente.persona.cedula);
        $('#telefono').text(response.cliente.persona.telefono);
        $('#direccion').text(response.cliente.persona.direccion);


      }
    },
    error: function (jqXHR, status, error) {
      console.log('Disculpe, existió un problema');
    },
    complete: function (jqXHR, status) {
      // console.log('Petición realizada');
    }
  });
  $('#modal-ver-clientes').modal('hide');


}


/*   function datatableproducto() {

    tabla2 = $('#tabla-listar-producto').DataTable({
      "lengthMenu": [5, 10, 25, 75, 100],//mostramos el menú de registros a revisar
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "aProcessing": true,//Activamos el procesamiento del datatables
      "aServerSide": true,//Paginación y filtrado realizados por el servidor
      "ajax":
      {
        url: urlServidor + 'ventas/listardatatableprod',
        type: "get",
        dataType: "json",
        beforeSend: function(xhr) {
            // Envía el token JWT en el encabezado Authorization
            let token = localStorage.getItem('token');
            if (token) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            }
        },
        error: function (e) {
          console.log(e.responseText);
        }
      },
      destroy: true,
      "iDisplayLength": 5,//Paginación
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
  } */

/*   function seleccionar_prod(id) {



    peticionJWT({
      // la URL para la petición
      url: urlServidor + 'ventas/listarproductoid/' + id,
      // especifica si será una petición POST o GET
      type: 'GET',
      // el tipo de información que se espera de respuesta
      dataType: 'json',
      beforeSend: function(xhr) {
        // Envía el token JWT en el encabezado Authorization
        let token = localStorage.getItem('token');
        if (token) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        }
    },
      success: function (response) {
        if (response.estado) {
               console.log(response);
          $('#producto-id').val(response.producto.id);
          $('#producto-nombres').val(response.producto.nombre_producto);
          $('#producto-stock').val(response.producto.stock);
          $('#producto-cantidad').val(response.producto.cantidad);
          $('#descripcion-producto').val(response.producto.descripcion);
          $('#precioventa-producto').val(response.producto.precio_venta);
  
  
        }
      },
      error: function (jqXHR, status, error) {
        console.log('Disculpe, existió un problema');
      },
      complete: function (jqXHR, status) {
        // console.log('Petición realizada');
      }
    });
    $('#modal-ver-producto').modal('hide');
  
  
  } */


/* function select_productos() {
  peticionJWT({
    // la URL para la petición
    url: urlServidor + 'ventas/listar_producto',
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
      if (response.length > 0) {
        //  console.log(response);
        let tr = '';
        let i = 1;
        console.log(response);
        response.forEach(element => {
          let imagen = element.imagen;

          let img2 = `<img src="${urlServidor}productos/productos/${imagen}" class="img-circle elevation-2" alt="User Image" with="50px" height="60px">`;

          tr += `<tr id="file-prod-${element.id}">
                          <td>${i}</td>
                          <td style="display: none">${element.id}</td>
                          <td style="display: none">${img2}</td>
                          <td>${element.codigo}</td>
                          <td>${element.categoria.nombre_categoria}</td>
                          <td>${element.nombre_producto} ${element.descripcion}</td>
                          <td style="display: none">${element.descripcion}</td>
                          <td>${element.stock}</td>
                          <td>${element.precio_venta}</td>
                          <td style="display: none">${element.precio_compra}</td>
                          <td style="display: none">${element.tipo_iva}</td>
                          <td style="display: none">${element.lleva_iva}</td>
      
                          <td>
                            <div class="div">
                              <button class="btn btn-danger btn-sm" data-dismiss="modal" onclick="seleccionar_producto(${element.id})">
                                <i class="fas fa-check"></i>
                              </button>
                            </div>
                          </td>
                        </tr>`;
          i++;
        });
        $('#producto-body').html(tr);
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

function select_productos() {
  peticionJWT({
    url: urlServidor + 'ventas/listar_producto',
    type: 'GET',
    dataType: 'json',
    beforeSend: function (xhr) {
      let token = localStorage.getItem('token');
      if (token) {
        xhr.setRequestHeader('Authorization', 'Bearer ' + token);
      }
    },
    success: function (response) {
      if (response.length > 0) {
        let tr = '';
        let i = 1;
        response.forEach(element => {
          let imagen = element.imagen;
          let img2 = `<img src="${urlServidor}productos/productos/${imagen}" class="img-circle elevation-2" alt="User Image" width="50px" height="60px">`;

          tr += `<tr id="file-prod-${element.id}">
                  <td>${i}</td>
                  <td style="display: none">${element.id}</td>
                  <td style="display: none">${img2}</td>
                  <td>${element.codigo}</td>
                  <td>${element.categoria.nombre_categoria}</td>
                  <td>${element.nombre_producto} ${element.descripcion}</td>
                  <td style="display: none">${element.descripcion}</td>
                  <td>${element.stock}</td>
                  <td>${element.precio_venta}</td>
                  <td style="display: none">${element.precio_compra}</td>
                  <td style="display: none">${element.tipo_iva}</td>
                  <td style="display: none">${element.lleva_iva}</td>
                  <td>
                    <div class="div">
                      <button class="btn btn-danger btn-sm" data-dismiss="modal" onclick="seleccionar_producto(${element.id})">
                        <i class="fas fa-check"></i>
                      </button>
                    </div>
                  </td>
                </tr>`;
          i++;
        });
        $('#producto-body').html(tr);
      }
    },
    error: function () {
      console.log('Disculpe, existió un problema');
    }
  });
}

$(document).ready(function () {
  $('#buscar-prod').on('keyup', function () {
    let valor = $(this).val().toLowerCase();

    $('#producto-body tr').filter(function () {
      let textoFila = $(this).text().toLowerCase();
      $(this).toggle(textoFila.indexOf(valor) > -1);
    });
  });

  // Cargar productos cuando se abre el modal
  $('#modal-ver-producto').on('show.bs.modal', function () {
    $('#buscar-prod').val(''); // limpiar búsqueda anterior
    select_productos();        // cargar productos
  });
});



function agregarProductos() {
  $('#agregar-producto').click(function () {

    let producto_id = $('#producto-id').val();
    let nombre = $('#producto-nombres').val();
    let cantidad = $('#producto-cantidad').val();
    let descripcion = $('#descripcion-producto').val();
    let precio_venta = $('#precioventa-producto').val();
    let tipo_iva = $('#producto-tipoiva').val();
    let lleva_iva = $('#producto-llevaiva').val();
    let descripcion2 = $('#descripcion-2').val();
    let stock = parseInt($('#producto-stock').val());
    let totalParcial = Number((parseInt(cantidad) * parseFloat(precio_venta)).toFixed(2));

      // Calcular IVA si aplica
    let ivaValor = 0;
    if (parseInt(lleva_iva) === 1) {
      if (parseInt(tipo_iva) === 2) {
        ivaValor = totalParcial * 0.15;
      } else if (parseInt(tipo_iva) === 6) {
        ivaValor = totalParcial * 0.05;
      } else if (parseInt(tipo_iva) === 3) {
        ivaValor = totalParcial * 0.15;
      }
      // Agrega más tipos si los manejas
    }


    toastr.options = {
      "closeButton": true,
      "preventDuplicates": true,
      "positionClass": "toast-top-center",
    };

    if (producto_id.length == 0) {
      toastr["error"]('Seleccione un Producto', "Producto");
    } else
      if (cantidad.length == 0) {
        toastr["error"]('Ingrese una cantidad', "Producto");
      } else
        if (parseInt(cantidad) == 0 || parseInt(cantidad) < 0) {
          toastr["error"]('Ingrese un valor mayor a 0', "Producto");
        } else
          if (parseInt(cantidad) > stock) {
            toastr["error"]('Cantidad supera al stock', "Producto");
          } else {

            let json = {
              producto_id: parseInt(producto_id),
              nombre: nombre,
              cantidad: parseInt(cantidad),
              descripcion: descripcion,
              //   descripcion1: descripcion1,
              descripcion2: descripcion2,
              precio_venta: parseFloat(precio_venta),
              totalParcial: parseFloat(totalParcial),
              descuento: 0,
              tipo_iva: tipo_iva,
              lleva_iva: lleva_iva,
              iva_prod: parseFloat(ivaValor.toFixed(2)) // IVA calculado por producto

            }
            validar(json);
            tabla_actualizar();


          }
  });
}

function aumentar(e) {
  const buttonAumentar = e.target;
  const trPadre = buttonAumentar.closest('.itemNew');
  const classId = trPadre.querySelector('.id').innerHTML;
  let id = Number(classId);

  if (e.target.classList.contains('btn-primary')) {
    detalleProducto.forEach((res) => {
      if (res.producto_id === id) {
        console.log(res);
        res.cantidad++;
        res.totalParcial = (res.cantidad * res.precio_venta).toFixed(2);
        console.log('aumentando');
        tabla_actualizar();
        actualizarDatos();
      }
    });
  }
}

function disminuir(e) {
  const buttonDisminuir = e.target;
  const trPadre = buttonDisminuir.closest('.itemNew');
  const classId = trPadre.querySelector('.id').innerHTML;
  let id = Number(classId);

  for (let i = 0; i < detalleProducto.length; i++) {
    if (detalleProducto[i].producto_id === id) {
      detalleProducto[i].cantidad--;
      detalleProducto[i].totalParcial = (detalleProducto[i].cantidad * detalleProducto[i].precio_venta).toFixed(2);

      if (detalleProducto[i].cantidad === 0) {
        detalleProducto.splice(i, 1);
        //  vaciarTextTotales();
      }
      console.log('disminuyendo');
      tabla_actualizar();
      actual
      izarDatos();
    }
  }

}

function borrarItem(e) {
  const btn = e.target;
  const trPadre = btn.closest('.itemNew');
  const classId = trPadre.querySelector('.id').innerHTML;
  let id = Number(classId);

  for (let j = 0; j < detalleProducto.length; j++) {
    if (detalleProducto[j].producto_id === id) {
      detalleProducto.splice(j, 1);
    }
  }
  trPadre.remove();
  actualizarDatos();
  // $('#venta-descuento').text('0.00');
  // $('#orden-subtotal').text('0.00');
  // $('#orden-total').text('0.00');






}

function eliminar_producto(producto_id, totalParcial) {
  let tr = '#fila-producto-' + producto_id;
  $(tr).remove();

  actualizarDatos();
}

/*     function actualizarDatos() {
      let tr = $('#productos-agregados tr');
      let subtotal = 0;
      let total = 0;
    
      for (let i = 0; i < tr.length; i++) {
        let hijos = tr[i].children;
        subtotal += parseFloat(hijos[4].innerText);
    
      }
    
      let iva = Number(subtotal.toFixed(2) * 0);
     
      total = Number(subtotal) + Number(iva.toFixed(2));
    
      $('#orden-subtotal').text(subtotal.toFixed(2));
      $('#orden-iva').text(iva.toFixed(2));
      $('#orden-total').text(total.toFixed(2));
    
    } */

function actualizarDatos() {
  let subtotalSinImpuestos = 0;
  let subtotal0 = 0;
  let subtotal5 = 0;
  let subtotal15 = 0;
  let subtotalNoObjeto = 0;
  let subtotalExento = 0;

  let iva15 = 0;
  let iva5 = 0;

  let totalDescuento = 0;
  let total = 0;

  detalleProducto.forEach(item => {
    const cantidad = parseFloat(item.cantidad);
    const precio = parseFloat(item.precio_venta);
    const descuento = parseFloat(item.descuento || 0);
    const llevaIVA = parseInt(item.lleva_iva);        // 1 o 0
    const tipoIVA = parseInt(item.tipo_iva);    // 0,2,6,7,8

    const subtotalProducto = cantidad * precio;
    const totalParcial = subtotalProducto - descuento;

    subtotalSinImpuestos += totalParcial;
    totalDescuento += descuento;

    if (llevaIVA === 1) {
      switch (tipoIVA) {
        case 2: // IVA 15%
          subtotal15 += totalParcial;
          iva15 += totalParcial * 0.15;
          break;
        case 6: // Tarifa especial 5%
          subtotal5 += totalParcial;
          iva5 += totalParcial * 0.05;
          break;
        case 0: // IVA 0%
          subtotal0 += totalParcial;
          break;
        default:
          subtotal0 += totalParcial;
          break;
      }
    } else {
      if (tipoIVA === 7) {
        subtotalNoObjeto += totalParcial;
      } else if (tipoIVA === 8) {
        subtotalExento += totalParcial;
      } else {
        subtotal0 += totalParcial;
      }
    }
 
  });


  total = subtotalSinImpuestos + iva15 + iva5;

  $('#subtotal-sin-impuestos').text(subtotalSinImpuestos.toFixed(2));
  $('#subtotal-0').text(subtotal0.toFixed(2));
  $('#subtotal-5').text(subtotal5.toFixed(2));
  $('#subtotal-15').text(subtotal15.toFixed(2));
  $('#subtotal-no-objeto').text(subtotalNoObjeto.toFixed(2));
  $('#subtotal-excento').text(subtotalExento.toFixed(2));
  $('#orden-descuento').text(totalDescuento.toFixed(2));
  $('#iva-15').text(iva15.toFixed(2));
  $('#iva-especial').text(iva5.toFixed(2));
  $('#orden-total').text(total.toFixed(2));
}




function limpiarCampos() {
  $('#producto-id').val('');
  $('#producto-nombres').val('');
  $('#producto-cantidad').val('');
  $('#producto-stock').val('');
  $('#precioventa-producto').val('');
  $('#descripcion-producto').val('');
  $('#preciocompra-producto').val('');
  /*    $('#descripcion-1').val('');
     $('#descripcion-2').val(''); */
}

function guardar_venta() {
  $('#guardar-venta').click(function () {

    toastr.options = {
      "closeButton": true,
      "preventDuplicates": true,
      "positionClass": "toast-top-right",
      "progressBar": true,
    };

    let num_venta = $('#num-consulta').text();
    let fecha = $('#fecha-o').text();
    let descuento = $('#orden-descuento').text();
    let usuario_id = JSON.parse(localStorage.getItem('sesion')).id;
    let paciente_id = $('#cliente-id').val();
    let subtotal = $('#orden-subtotal').text();
    let iva = $('#orden-iva').text();
    let total = $('#orden-total').text();
    let descripcion1 = $('#descripcion-1').val();
    let descripcion2 = $('#descripcion-2').val();

    let subtotal_sin_impuestos = $('#subtotal-sin-impuestos').text();
    let subtotal_0 = $('#subtotal-0').text();
    let subtotal_5 = $('#subtotal-5').text();
    let subtotal_15 = $('#subtotal-15').text();
    let subtotal_especial = $('#subtotal-especial').text();
    let subtotal_no_objeto = $('#subtotal-no-objeto').text();
    let subtotal_exento = $('#subtotal-excento').text();
    let iva_5 = $('#iva-especial').text();   // 5% (tarifa especial)
    let iva_15 = $('#iva-15').text();        // 15%
    let forma_pago = $('#forma-pago option:selected').val(); // Asegúrate de tener este input en el HTML (select o hidden)


    let object = array_producto();
    //console.log(object);


    if (paciente_id == 0) {
      toastr["error"]("Seleccione un cliente", "Ventas");
    } else if (object == false) {
      toastr["error"]("Debe Ingresar Productos", "Ventas");
    } else {
      
      let json = {
        venta: {
          num_venta,
          fecha,
          descuento,
          usuario_id,
          paciente_id,
          subtotal,
          subtotal_sin_impuestos,
          subtotal_0,
          subtotal_5,
          subtotal_15,
          subtotal_especial,
          subtotal_no_objeto,
          subtotal_exento,
          iva,
          iva_5,
          iva_15,
          total,
          forma_pago,
          descripcion1,
          descripcion2
        },
        ordenes_ventas: object.ordenes_ventas,
        detalle_venta: object.detalle_venta
      };
      console.log(json);
      //  imprimir();
    ajax_guardar(json);
    }

  });

}


function array_producto() {
  let tr = $('#productos-agregados tr');

  let detalle_venta = [];
  let ordenes_ventas = { citas_id: '0' };
  let json = {};

  for (let i = 0; i < tr.length; i++) {
    let hijos = tr[i].children;

  //  let cantidad = hijos[0].innerText;
   let cantidad = $(hijos[0]).find('.input-cantidad').val();

    let precio_unitario = hijos[3].innerText;
    let total = hijos[4].innerText;
    let subtotal = hijos[4].innerText;
    let producto_id = hijos[7].innerText;
    /* let descripcion1 = hijos[10].innerText;
    let descripcion2 = hijos[11].innerText; */
    let es_orden = hijos[9].innerText;
    let citas_id = hijos[8].innerText;

    let descuento = $(hijos[10]).find('.input-descuento').val();
    let iva_prod = hijos[13]?.innerText || 0; // <- aquí tomas el valor del IVA

    console.log(hijos);

    if (citas_id == '0') {
      let object = { cantidad, precio_unitario, total, subtotal, iva_prod,descuento, producto_id, es_orden };
      detalle_venta.push(object);
    } else {

      ordenes_ventas.citas_id = citas_id;
    }

    json = {
      ordenes_ventas, detalle_venta
    }

  }
  return json;
}
function ajax_guardar(json) {
  peticionJWT({
    // la URL para la petición
    url: urlServidor + 'ventas/guardarventas',
    // especifica si será una petición POST o GET
    type: 'POST',

    data: "data=" + JSON.stringify(json),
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
      console.log(response);
      if (response.status) {

        toastr.options = {
          "closeButton": true,
          "preventDuplicates": true,
          "positionClass": "toast-top-right",
          "progressBar": true,
        };
        toastr["success"](response.mensaje, "Venta");
        guardarCodigo();
        $('#productos-agregados').html('');
        $('#orden-subtotal').html('');
        $('#orden-iva').html('');
        $('#orden-descuento').html('');
        $('#orden-total').html('');
        $('#descripcion-1').text('');
        $('#descripcion-2').text('');

        $('#cliente-id').text('');
        $('#cedula').text('');
        $('#nombres-apellidos').text('');
        $('#telefono').text('');
        $('#direccion').text('');
        select_productos();

        setTimeout(function () {
          location.reload();
        }, 1000);

        //   actualizar_card();

      } else {
        toastr["error"](response.mensaje, "Venta");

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




function validar(json) {
  let subtotal = 0.00;
  for (let i = 0; i < detalleProducto.length; i++) {//abrir el detalleArray
    if (detalleProducto[i].producto_id === json.producto_id) {//cuando se repite el id producto
      detalleProducto[i].cantidad = detalleProducto[i].cantidad + json.cantidad;
      subtotal = Number((detalleProducto[i].totalParcial) + (json.totalParcial));
      detalleProducto[i].totalParcial = subtotal;
      return detalleProducto;
    }
  }
  detalleProducto.push(json);
  return detalleProducto;
}

function tabla_actualizar() {

  const tbody = document.getElementById('productos-agregados');
  tbody.innerHTML = '';

  if (detalleProducto === undefined) {
    detalleProducto = [];
  } else {
    detalleProducto.forEach(e => {
      const tr = document.createElement('tr');
      tr.classList.add('itemNew');

      containerChelas = `
          
         <td>
          <input type="number" class="form-control form-control-sm input-cantidad" value="${e.cantidad}" min="1" style="width:70px;">
        </td>
          <td>${e.nombre}</td>
          <td>${e.descripcion}</td>
          <td>${e.precio_venta}</td>
          <td class="total-parcial">${e.totalParcial}</td>
          <td>
          <button class="btn btn-primary btn-sm">
              <i class="fas fa-plus"></i>
          </button>
          <button class="btn btn-dark btn-sm">
              <i class="fas fa-minus"></i>
          </button>
        </td>
  
          <th>
            <div>
                <button class="btn btn-danger delete">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
           </th>
  
  
          
           
        <th style="display:none;" class="id">${e.producto_id}</th>
        <td style="display:none;">0</td>
        <td style="display:none;">N</td>

         <td>
          <input type="number" class="form-control form-control-sm input-descuento" value="${e.descuento || 0}" min="0" style="width:80px;">
        </td>
          <td>${e.tipo_iva}</td>
          <td>${e.lleva_iva}</td>
          <td class="iva-prod">${e.iva_prod}</td>


     </tr> `;

      tr.innerHTML = containerChelas;
      tbody.append(tr);
      tr.querySelector('.delete').addEventListener('click', borrarItem);
      tr.querySelector('.btn-primary').addEventListener('click', aumentar);
      tr.querySelector('.btn-dark').addEventListener('click', disminuir);
      actualizarDatos();
      limpiarCampos();

    });
  }

}


function seleccionar_producto(id) {
  let fila = '#file-prod-' + id;
  let f = $(fila)[0].children;
  console.log(f);

  //    let categoria = f[2].innerText;
  let nombre = f[5].innerText;
  let descripcion = f[6].innerText;
  let categoria = f[4].innerText;
  let stock = f[7].innerText;
  let precio_venta = f[9].innerText;
  let precio_compra = f[7].innerText;
  let tipo_iva = f[10].innerText;
  let lleva_iva = f[11].innerText;
  toastr.options = {
    "closeButton": true,
    "preventDuplicates": true,
    "positionClass": "toast-top-right",
    "progressBar": true,
  };

  if (stock > 0) {
    $('#producto-id').val(id);
    //  $('#producto-codigo').val(categoria);
    $('#producto-nombres').val(nombre);
    $('#producto-stock').val(stock);
    $('#precioventa-producto').val(precio_venta);
    $('#descripcion-producto').val(categoria + ' ' + descripcion);
    $('#preciocompra-producto').val(precio_compra);
    $('#producto-tipoiva').val(tipo_iva);
    $('#producto-llevaiva').val(lleva_iva);




  } else {
    toastr["error"]("Producto en stock 0", "Ventas");

  }



  $('#btn-borrar').show();
}


$(document).on('input', '.input-cantidad, .input-descuento', function () {
  const fila = $(this).closest('tr');
  const id = parseInt(fila.find('.id').text());

  let cantidad = parseFloat(fila.find('.input-cantidad').val());
  let descuento = parseFloat(fila.find('.input-descuento').val());
  let precio = parseFloat(fila.find('td:eq(3)').text());

  if (isNaN(cantidad) || cantidad < 1) cantidad = 1;
  if (isNaN(descuento) || descuento < 0) descuento = 0;

  // Actualizar detalleProducto
  for (let i = 0; i < detalleProducto.length; i++) {
    if (detalleProducto[i].producto_id === id) {
      detalleProducto[i].cantidad = cantidad;
      detalleProducto[i].descuento = descuento;

      const subtotal = (precio * cantidad) - descuento;
      detalleProducto[i].totalParcial = subtotal.toFixed(2);
      fila.find('.total-parcial').text(subtotal.toFixed(2));
      break;
    }
  }

  actualizarDatos();
});
