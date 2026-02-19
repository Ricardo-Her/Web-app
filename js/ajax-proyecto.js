console.log('Javascript funciona');
$(document).ready(function(){

listarproyectos();
mostrarlineas();
var editar=false;

//cambiar entre el boton guardar y actualizar
$("#nuevo").click(function() {
  $("#actualizar").attr('disabled', true);
  $("#guardar").attr('disabled', false);
  $('#add-project').trigger('reset');
});

//guardar datos de proyecto
$("#add-project").submit(function(e){
var info = {
  titulo: $("#titulo").val(),
  descripcion: $("#descripcion").val(),
  id: $("#idproyecto").val(),
  linea: $("#linea").val(),
};

var url='';
if (editar === false) {
  url ="controlador/guardar-proyecto.php";
} else if(editar === true) {
  url ="controlador/actualizar-proyecto.php";
}

$.post(url,info, function(response){
  console.log(response);
  alert(response);
  $('#add-project').trigger('reset');
  listarproyectos();
  editar=false;
  $('#modalproyecto').modal('toggle');
});
e.preventDefault();
});

//mostrar todos los proyectos
function listarproyectos(){

  $.ajax({
  url: 'controlador/listarproyectos.php',
  type: 'GET',
  cache: false,
  success: function(response){
    var proyectos = JSON.parse(response);
    var listar = '';
    proyectos.forEach(function(proyectos) {
      listar += "<tr myidproyecto='".concat(proyectos.proyecto_id, "'>",
        "<td>", proyectos.proyecto_id, "</td>",
        "<td>", proyectos.titulo, "</td>",
        "<td>", proyectos.descripcion, "</td>",
        "<td><button class='btn btn-danger eliminar'><b>X</b></button></td>",
        "<td><button class='btn btn-success editar' data-bs-toggle='modal' data-bs-target='#modalproyecto'><b>A</b></button></td>",
        "</tr>");
    });
    $('#datos').html(listar);
  }
  });

}

//mostrar todos las líneas
function mostrarlineas(){

  $.ajax({
  url: 'controlador/listarlineas.php',
  type: 'GET',
  cache: false,
  success: function(response){
    var mline = JSON.parse(response);
    var listar = '';
    mline.forEach(function(mline) {
       listar += '<option value="'+ mline.linea_id +'">'+ mline.titulo +'</option>';
    });
    $("#linea").html(listar);
  }
  });

}

//eliminar proyecto
$(document).on('click', '.eliminar', function(e) {
  if(confirm('¿Estás seguro que deseas dar de baja este proyecto?')) {
    var element = document.activeElement.parentElement.parentElement;
    var id = $(element).attr('myidproyecto');
    $.post('controlador/eliminar-proyecto.php', {id:id}, function(response){
      console.log(response);
      alert(response);
      listarproyectos();
    });
  }
});

//editar proyecto
$(document).on('click', '.editar', function(e) {
  $("#actualizar").attr('disabled', false);
  $("#guardar").attr('disabled', true);
  var element = document.activeElement.parentElement.parentElement;
  var id = $(element).attr('myidproyecto');
  $.post('controlador/cargarproyecto.php', {id:id}, function(response) {
    var mostrarproyecto = JSON.parse(response);
    $('#titulo').val(mostrarproyecto.titulo);
    $('#descripcion').val(mostrarproyecto.descripcion);
    $('#idproyecto').val(mostrarproyecto.proyecto_id);
    editar=true;
  });
});

});