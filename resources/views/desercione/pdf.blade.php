<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            color: #333;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }
        .header { 
            background-color: #2c3e50; 
            color: white; 
            padding: 8px; 
            text-align: center;
            border-radius: 3px;
            margin-bottom: 10px;
        }
        .logo { height: 40px; }
        .footer {
            background-color: #f8f9fa;
            padding: 5px;
            text-align: center;
            font-size: 8px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        table {
            width: 100%;
            border-collapse: separate; /* Cambiado de collapse a separate */
            border-spacing: 0 5px; /* Añade espacio vertical entre filas */
            margin-bottom: 10px;
            font-size: 9px;
        }
        th {
            background-color: rgb(12, 134, 39);
            color: white;
            padding: 5px;
            text-align: left;
            width: 30%;
            font-size: 9px;
            border-radius: 3px; /* Añade bordes redondeados para mejor apariencia */
        }
        td {
            padding: 5px;
            border-bottom: 1px solid #ddd;
            font-size: 9px;
        }
        .title {
            color: #2c3e50;
            border-bottom: 1px solid rgb(12, 134, 39);
            padding-bottom: 3px;
            margin-top: 10px;
            font-size: 11px;
        }
        .text-area-content {
            white-space: pre-wrap;
            padding: 5px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 3px;
            margin-top: 3px;
            font-size: 8px;
            line-height: 1.2;
        }
        .content-wrapper {
            padding: 0 15px;
            margin-bottom: 20px;
        }
        h1 {
            font-size: 16px;
            margin: 5px 0;
        }
        h2 {
            font-size: 14px;
            margin: 5px 0;
        }
        h3 {
            font-size: 12px;
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <!-- Encabezado compacto -->
    <div class="header">
        <img src="{{ asset('assets/images/logo_sena_pdf.png') }}" class="logo" alt="Logo">
        <h1>Centro de Automatización Industrial - SENA Regional Caldas</h1>
        <h2>Reporte Ruta de Deserción del Aprendíz</h2>
    </div>

    <!-- Contenido principal compacto -->
    <div class="content-wrapper">
        <h3 class="title">Información Básica</h3>
        <table>
            <tr>
                <th>ID Deserción</th>
                <td>{{ $desercion->id_desercion }}</td>
            </tr>
            <tr>
                <th>Aprendiz Vinculado</th>
                <td>
                    @if($desercion->id_usuario)
                        {{ $desercion->usuario->id_usuario }} - {{ $desercion->usuario->nombre }} {{ $desercion->usuario->apellido }}
                    @else
                        N/A
                    @endif
                </td>
            </tr>
        </table>

        <h3 class="title">Situación del Aprendiz</h3>
        <table>
            <tr>
                <th>Situación de riesgo</th>
                <td>
                    <div class="text-area-content">
                        {{ $desercion->situacion_riesgo ?? 'N/A' }}
                    </div>
                </td>
            </tr>
            <tr>
                <th>Causas de la situación</th>
                <td>
                    <div class="text-area-content">
                        {{ $desercion->causa_situacion_riesgo ?? 'N/A' }}
                    </div>
                </td>
            </tr>
        </table>

        <h3 class="title">Escalamiento del Caso</h3>
        <table>
            <tr>
                <th>¿Escaló el caso?</th>
                <td>{{ $desercion->escala_caso == 'S' ? 'Sí' : ($desercion->escala_caso == 'N' ? 'No' : 'N/A') }}</td>
            </tr>
            <tr>
                <th>¿A quién lo escaló?</th>
                <td>{{ $desercion->persona_recibe_caso ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Acciones adelantadas</th>
                <td>
                    <div class="text-area-content">
                        {{ $desercion->acciones_adelantadas ?? 'N/A' }}
                    </div>
                </td>
            </tr>
        </table>

        <h3 class="title">Estado Final del Aprendiz</h3>
        <table>
            <tr>
                <th>Estado al finalizar</th>
                <td>
                    <div class="text-area-content">
                        {{ $desercion->estado_aprendiz_final_trimestre ?? 'N/A' }}
                    </div>
                </td>
            </tr>
            <tr>
                <th>Fecha de registro</th>
                <td>{{ $desercion->fecha_desercion ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <!-- Pie de página compacto -->
    <div class="footer">
        Reporte generado el {{ $empresa['fecha'] }} | SENA - Centro de Automatización Industrial | Página 1 de 1
    </div>
</body>
</html>