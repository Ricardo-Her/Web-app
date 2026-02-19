console.log('Javascript funciona');
$(document).ready(function(){

listarlineas();
var editar = '';

//cambiar entre el boton guardar y actualizar
$("#nuevo").click(function() {
  editar = false;
  $("#actualizar").attr('disabled', true);
  $("#guardar").attr('disabled', false);
  $('#add-line').trigger('reset');
});

//guardar datos de proyecto
$("#add-line").submit(function(e){
var info = {
  titulo: $("#titulo").val(),
  descripcion: $("#descripcion").val(),
  id: $("#idlinea").val()
};

var url='';
if (editar === false) {
  url ="controlador/guardar-linea.php";
} else if(editar === true) {
  url ="controlador/actualizar-linea.php";
}

$.post(url,info, function(response){
  console.log(response);
  alert(response);
  $('#add-line').trigger('reset');
  listarlineas();
  $('#modallinea').modal('toggle');
});
e.preventDefault();
});

//mostrar todos loe eventos
function listarlineas(){

  $.ajax({
  url: 'controlador/listarlineas.php',
  type: 'GET',
  cache: false,
  success: function(response){
    var lineas = JSON.parse(response);
    var listar = '';
    lineas.forEach(function(lineas) {
      listar += "<tr myidlinea='".concat(lineas.linea_id, "'>",
        "<td>", lineas.linea_id, "</td>",
        "<td>", lineas.titulo, "</td>",
        "<td>", lineas.descripcion, "</td>",
        "<td><button class='btn btn-danger eliminar'><b>X</b></button></td>",
        "<td><button class='btn btn-success editar' data-bs-toggle='modal' data-bs-target='#modallinea'><b>A</b></button></td>",
        "</tr>");
    });
    $('#datos').html(listar);
  }
  });

}

//eliminar proyecto
$(document).on('click', '.eliminar', function(e) {
  if(confirm('¿Estás seguro que deseas dar de baja esta línea?')) {
    var element = document.activeElement.parentElement.parentElement;
    var id = $(element).attr('myidlinea');
    $.post('controlador/eliminar-linea.php', {id:id}, function(response){
      console.log(response);
      alert(response);
      listarlineas();
    });
  }
});

//editar proyecto
$(document).on('click', '.editar', function(e) {
  $("#actualizar").attr('disabled', false);
  $("#guardar").attr('disabled', true);
  var element = document.activeElement.parentElement.parentElement;
  var id = $(element).attr('myidlinea');
  $.post('controlador/cargarlinea.php', {id:id}, function(response) {
    var mostrarlinea = JSON.parse(response);
    $('#titulo').val(mostrarlinea.titulo);
    $('#descripcion').val(mostrarlinea.descripcion);
    $('#idlinea').val(mostrarlinea.linea_id);
    editar = true;
  });
});

});