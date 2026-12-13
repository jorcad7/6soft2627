<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Nuevo</title>
        <link href="../../../Libs/bootstrap-5.3.0/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
        <script src="../../../bootstrap-5.3.0/js/bootstrap.min.js" crossorigin="anonymous"></script>
        <script src="../../../Libs/jquery.min.js"></script>
        <script src="../../../Libs/ajax.js"></script>
    </head>
<body>
    <form action="../php/controlador_insertar.php" method="post">
        <div>
            <h2 class="text-primary"> Nuevo</h2>
        </div>
        <div class="container">

            <div class="form-group row">
                <label class="col-2">Cedula</label>
                <input type="text" class="form-control col-4" name="txt_cedula" id="txt_cedula" maxlength="10" required>
            </div>

            <div class="form-group row">
                <label class="col-2">Nombres</label>
                <input type="text" class="form-control col-4" name="txt_nombres" id="txt_nombres" maxlength="20" required>
            </div>
            <div class="form-group row">
                <label class="col-2">Apellidos</label>
                <input type="text" class="form-control col-4" name="txt_apellidos" id="txt_apellidos" maxlength="50">
            </div>
      
            <div class="form-group row">
                <label class="col-12 text-center">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-secondary" onclick="location.href='index.php?page=movimcsn'">Cerrar</button>
                </label>
            </div>

        </div>
    </form>
</body>
</html>