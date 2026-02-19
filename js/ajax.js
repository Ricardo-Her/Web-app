console.log('Javascript funciona');
$(document).ready(function(){

//guardar datos de proyecto
$("#login-user").submit(function(e){
var info = {
  correo: $("#correo").val(),
  password: $("#password").val()
};

url ="controlador/login.php";

$.post(url,info, function(response){
  if (response){
    console.log(response);
    alert(response);
  } else {
    $('#login-user').trigger('reset');
    window.location.href = "add-line.html";
  }
});
e.preventDefault();
});



});