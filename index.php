<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aplicación de Empleo</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: linear-gradient(135deg, #03297c, #83067d);
            height: 100vh;
        }

        .card {
            border-radius: 15px;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-custom {
            border-radius: 10px;
            font-weight: bold;
        }

        .card-header {
            border-radius: 15px 15px 0 0 !important;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-5">

        <div class="card shadow-lg">
            
            <div class="card-header text-center bg-dark text-white">
                <h4><i class="bi bi-person-badge"></i> Aplicación de Empleo</h4>
            </div>

            <div class="card-body p-4">

                <form id="formAplicacion">

                    
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" id="nombre" class="form-control" placeholder="Ingrese su nombre" required>
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label">Edad</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                            <input type="number" id="edad" class="form-control" placeholder="Ej: 25" required>
                        </div>
                    </div>

                  
                    <div class="mb-4">
                        <label class="form-label">Sueldo Pretendido</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" id="sueldo" step="0.01" class="form-control" placeholder="Ej: 500.00" required>
                        </div>
                    </div>

                 
                    <div class="d-grid">
                        <button type="button" id="btnProcesar" class="btn btn-primary btn-custom">
                            <i class="bi bi-send"></i> Procesar Aplicación
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
$(document).ready(function(){

    $("#btnProcesar").click(function(){

        let nombre = $("#nombre").val();
        let edad = $("#edad").val();
        let sueldo = $("#sueldo").val();

        $.ajax({
            url: "json.php",
            type: "POST",
            data: {
                nombre: nombre,
                edad: edad,
                sueldo: sueldo
            },
            dataType: "json",
            success: function(response){

                if(response.status){
                    Swal.fire({
                        icon: 'success',
                        title: 'Aprobado',
                        text: response.mensaje,
                        confirmButtonColor: '#3085d6'
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Rechazado',
                        text: response.mensaje,
                        confirmButtonColor: '#d33'
                    });
                }

            },
            error: function(){
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un problema con la solicitud.'
                });
            }
        });

    });

});
</script>

</body>
</html>