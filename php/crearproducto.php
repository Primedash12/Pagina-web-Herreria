<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREA TU PRODUCTO</title>
    <link rel="stylesheet" href="../css/creacion.css">
    <link rel="shortcut icon" href="../imagenes/favicon.png">
    
</head>

<a href="../php/menu.php">
    <img src="../imagenes/flecha-hacia-atras.png" alt="" width="40" heigth="20" class="img">
</a>

<body>
    <body>
        <div id="sidebar">
            <div class="colorButtons">
                <h3>COLOR HERRERIA</h3>
                <input type="color" id="colorpicker" value="#c81464" class="colorpicker">
            </div>
            <div class="colorButtons">
                <h3>COLOR FONDO</h3>
                <input type="color" value="#ffffff" id="bgcolorpicker" class="colorpicker">
            </div>
    
            <div class="toolsButtons">
                <h3>HERRAMIENTAS</h3>
                <button id="eraser" class="btn btn-default"><span class="glyphicon glyphicon-erase" aria-hidden="true"></span></button>
                <button id="clear" class="btn btn-danger"> <span class="glyphicon glyphicon-repeat" aria-hidden="true"></span></button>
            </div>
    
            <div class="buttonSize">
                <h3>TAMAÑO LINEA (<span id="showSize">5</span>)</h3>
                <input type="range" min="1" max="50" value="5" step="1" id="controlSize">
            </div>
    
            <div class="canvasSize">
                <h3>MEDIDAS</h3>
                <div class="input-group">
                    <span class="input-group-addon">X</span>
                    <input type="number" id="sizeX" class="form-control" placeholder="sizeX" value="800" class="size">
                </div>
                <div class="input-group">
                    <span class="input-group-addon">Y</span>
                    <input type="number" id="sizeY" class="form-control" placeholder="sizeY" value="800" class="size">
                </div>
                <input type="button" class="updateSize btn btn-success" value="Actualizar" id="canvasUpdate">
            </div>
            <div class="Storage">
                <h3>ACCIONES</h3>
                <input type="button" value="Guardar" class="btn btn-warning" id="guardar">
                <input type="button" value="Descarga" class="btn btn-warning" id="load">
                <input type="button" value="Limpiar" class="btn btn-warning" id="clearCache">
            </div>
            <div class="extra">
                <h3>Extra</h3>
                <a id="saveToImage" class="btn btn-warning">Descargar</a>
            </div>
            
        </div>
        
      </body>
      <script src="../Scrips/creacion.js"></script>
</body>
</html>