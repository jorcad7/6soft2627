function ajax_buscar_clientes(vldato)
{
    var fd= new FormData();
    fd.append('valor', vldato);
    $.ajax({
        type: 'POST',
        url: '../php/buscar_clientes.php',
        data:fd,
        cache:false,
        contentType:false,
        processData:false
    })
    .done(function(data){
        $("#tabla").html(data);
    })
    .fail(function ()
    {
        alert("error al procesar la informacion");
    });
    return false;
}

function ajax_eli_clientes(vldato) {
    $("#txt_codigo").val(vldato);
    
    var fd = new FormData();
    fd.append('codigo', vldato);
    $.ajax({
        type: 'POST',
        url: '../php/cargardatos.php',
        data: fd,
        cache: false,
        contentType: false,
        processData: false
    })
        .done(function (data) {
            var datos = JSON.parse(data);
            $("#txt_nombre").val(datos.v_nombre);
            $("#txt_observ").val(datos.v_observ);
            })
        .fail(function () {
            alert("error al procesar la informacion");
        });
    return false;
}