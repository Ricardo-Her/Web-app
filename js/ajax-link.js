console.log('Javascript funciona');
$(document).ready(function(){

listarlinks();
var editar=false;

//cambiar entre el boton guardar y actualizar
$("#nuevo").click(function() {
  $("#actualizar").attr('disabled', true);
  $("#guardar").attr('disabled', false);
  $('#add-link').trigger('reset');
});

//guardar datos de link
$("#add-link").submit(function(e){
var info = {
  titulo: $("#titulo").val(),
  url: $("#url").val(),
  descripcion: $("#descripcion").val(),
  id: $("#idlink").val()
};

var url='';
if (editar === false) {
  url ="controlador/guardar-link.php";
} else if(editar === true) {
  url ="controlador/actualizar-link.php";
}

$.post(url,info, function(response){
  console.log(response);
  alert(response);
  $('#add-link').trigger('reset');
  listarlinks();
  editar=false;
  $('#modalproyecto').modal('toggle');
});
e.preventDefault();
});

//mostrar todos los eventos
function listarlinks(){

  $.ajax({
  url: 'controlador/listarlinks.php',
  type: 'GET',
  cache: false,
  success: function(response){
    var proyecto = JSON.parse(response);
    var listar = '';
    proyecto.forEach(function(proyecto) {
      listar += "<tr myidproyecto='".concat(proyecto.enlace_id, "'>",
        "<td>", proyecto.enlace_id, "</td>",
        "<td>", proyecto.titulo, "</td>",
        "<td>", proyecto.descripcion, "</td>",
        "<td><button class='btn btn-danger eliminar'><b>X</b></button></td>",
        "<td><a href='", proyecto.url, "' class='btn btn-primary' target='_blank'><b>V</b></a></td>",
        "<td><button class='btn btn-success editar' data-bs-toggle='modal' data-bs-target='#modalproyecto'><b>A</b></button></td>",
        "</tr>");
    });
    $('#datos').html(listar);
  }
  });

}

//eliminar link
$(document).on('click', '.eliminar', function(e) {
  if(confirm('¿Estás seguro que deseas dar de baja este link?')) {
    var element = document.activeElement.parentElement.parentElement;
    var id = $(element).attr('myidproyecto');
    $.post('controlador/eliminar-link.php', {id:id}, function(response){
      console.log(response);
      alert(response);
      listarlinks();
    });
  }
});

//editar link
$(document).on('click', '.editar', function(e) {
  $("#actualizar").attr('disabled', false);
  $("#guardar").attr('disabled', true);
  var element = document.activeElement.parentElement.parentElement;
  var id = $(element).attr('myidproyecto');
  $.post('controlador/cargarlink.php', {id:id}, function(response) {
    var mostrarproyecto = JSON.parse(response);
    $('#titulo').val(mostrarproyecto.titulo);
    $('#url').val(mostrarproyecto.url);
    $('#descripcion').val(mostrarproyecto.descripcion);
    $('#idlink').val(mostrarproyecto.enlace_id);
    editar=true;
  });
});

});