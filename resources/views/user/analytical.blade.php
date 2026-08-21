@extends('layouts.app')

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Analítica</strong></li>
            <li class="breadcrumb-item active"><strong>Consultas</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
<!-- visit charts-->
<!-- ============================================================== -->
<div class="row">
    <div class="col-12">
        <div class="card default">
            <div class="card-body">

            <form name="analytical" id="analytical" method="POST" action="{{ route('users.analytical1') }}" role="form">

                <div class="float-right">
                    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
                        class="fa fa-search"></i></button>
                    <a href="{{ route('users.analytical1') }}" class="btn btn-circle btn-success float-right mr-2"
                        data-placement="left" title="Limpiar"><i class="fa fa-fw fa-undo"></i></a>
                </div>
                <h4 class="card-title"><b>REPORTES Y CONSULTAS ANALITICAS</b></h4>
                <h6 class="card-subtitle">Generador de consultas e indicadores de comportamiento</h6>

                @csrf
                <div class="row">
                    <!-- Row -->
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label">Buscar Id (Ficha/Aprendíz)</label>
                            {{ Form::text('criterio', $criterio, ['class' => 'form-control' . ($errors->has('criterio') ? ' is-invalid' : ''), 'placeholder' => '', 'id' => 'criterio']) }}
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label style="font-weight: bold; color: #979b9b;" class="control-label">Instructor(Opcional)</label>
                            {{ Form::select('instructor', $instructores, $instructores, ['class' => 'form-control' . ($errors->has('instructor') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar instructor']) }}
                            {!! $errors->first('instructor', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="control-label">Desde</label>
                            {{ Form::date('finicio', $finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy', 'id' => 'finicio']) }}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="control-label">Hasta</label>
                            {{ Form::date('ffin',$ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy', 'id' => 'ffin']) }}
                        </div>
                    </div>
                </div>
            
            </form>
                
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><span class="lstick"></span>Consolidado</h4>
                <div id="visitor" style="height:290px; width:100%;"></div>
                @foreach ($EstaAsistencia as $est)
                <table class="table vm font-14">
                    <tr>
                        <td class="b-0 text-success">Asistió</td>
                        <td class="text-right font-medium b-0">{{ number_format($est->p, 1) }}%</td>
                    </tr>
                    <tr>
                        <td class="b-0 text-danger">No Asistió</td>
                        <td class="text-right font-medium">{{ number_format($est->f, 1) }}%</td>
                    </tr>
                    <tr>
                        <td class="b-0 text-primary">Retrasos</td>
                        <td class="text-right font-medium">{{ number_format($est->r, 1) }}%</td>
                    </tr>
                    <tr>
                        <td class="b-0 text-warning">Fugas</td>
                        <td class="text-right font-medium">{{ number_format($est->u, 1) }}%</td>
                    </tr>
                    <tr>
                        <td class="b-0 text-secondary">Excusas</td>
                        <td class="text-right font-medium">{{ number_format($est->e, 1) }}%</td>
                    </tr>
                </table>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex">
                    <h4 class="card-title"><span class="lstick"></span>Indicador de Comportamiento</h4>
                    <ul class="list-inline m-b-0 ml-auto">
                        <li>
                            <h6 class="text-muted text-success"><i class="fa fa-circle font-10 m-r-10 "></i>Presencia</h6> </li>
                        <li>
                            <h6 class="text-muted text-warning"><i class="fa fa-circle font-10 m-r-10"></i>Ausentismo</h6> </li>
                    </ul>
                </div>
                <div class="text-center m-t-30">
                    <div class="btn-group " role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-sm btn-secondary">REFRESH</button>
                        <button type="button" class="btn btn-sm btn-secondary">CLOSE</button>
                    </div>
                </div>
                <div class="website-visitor p-relative m-t-30" style="height:400px; width:100%;"></div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="table-responsive m-t-40 pb-2">
        <table id="example23" class="display nowrap table-hover table-striped table-bordered" cellspacing="0" width="100%">
            @php if($tipo === "Usuario"){  @endphp 
            <thead class="thead">
                <tr>
                    <th><b>Id Asistencia</b></th>
                    <th><b>Fecha</b></th>
                    <th><b>Hora</b></th>
                    <th><b>Instructor</b></th>
                    <th><b>Ambiente</b></th>
                    <th><b>Registro</b></th>
                    <th><b>Aprendiz</b></th>
                    <th><b>Asistió</b></th>
                    <th><b>No Asistió</b></th>
                    <th><b>Retraso</b></th>
                    <th><b>Fuga</b></th>
                    <th><b>Excusa</b></th>
                </tr>
            </thead>
            <tbody>
                @php
                $i= 0;
                @endphp
                @foreach ($dataAsistencia as $data)
                    <tr>
                        <td>{{ $data->id_asistencia  }}</td>
                        <td>{{ $data->fecha }}</td>
                        <td>{{ $data->hinicio . '/' . $data->hfin }}</td>
                        <td>{{ $data->instructor }}</td>
                        <td>{{ $data->id_ambiente }}</td>
                        <td>{{ $data->registro }}</td>
                        <td>{{ $data->aprendiz }}</td>
                        <td>{{ $data->participo }}</td>
                        <td>{{ $data->falto }}</td>
                        <td>{{ $data->retardo }}</td>
                        <td>{{ $data->fuga }}</td>
                        <td>{{ $data->excusa }}</td>
                    </tr>
                @endforeach
            </tbody>
            @php }else{ @endphp 
                <thead class="thead">
                <tr>
                    <th><b>Ficha Acádemica</b></th>
                    <th><b>Aprendiz</b></th>
                    <th><b>Asistió</b></th>´
                    <th><b>No Asistió</b></th>
                    <th><b>Retraso</b></th>
                    <th><b>Fuga</b></th>
                    <th><b>Excusa</b></th>
                </tr>
            </thead>
            <tbody>
                @php
                $i= 0;
                @endphp
                @foreach ($dataAsistencia as $data)
                    <tr>
                        <td>{{ $data->id_ficha_academica }}</td>
                        <td>{{ $data->aprendiz }}</td>
                        <td>{{ $data->participo }}</td>
                        <td>{{ $data->falto }}</td>
                        <td>{{ $data->retardo }}</td>
                        <td>{{ $data->fuga }}</td>
                        <td>{{ $data->excusa }}</td>
                    </tr>
                @endforeach
            </tbody>
            @php } @endphp                     
        </table>
    </div>
</div>

<script>
   /*
Template Name: Admin Pro Admin
Author: Wrappixel
Email: niravjoshi87@gmail.com
File: js
*/
$(function () {
    "use strict";
    // ============================================================== 
    // Sales overview
    // ============================================================== 
     new Chartist.Line('#sales-overview2', {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
        , series: [
          {meta:"Earning ($)", data: [0, 150, 110, 240, 200, 200, 300, 200, 380, 300, 400, 380]}
      ]
    }, {
        low: 0
        , high:400
        , showArea: true
        , divisor: 10
        , lineSmooth:false
        , fullWidth: true
        , showLine: true
        , chartPadding: 30
        , axisX: {
            showLabel: true
            , showGrid: false
            , offset: 50
        }
        , plugins: [
        	Chartist.plugins.tooltip()
      	], 
      	// As this is axis specific we need to tell Chartist to use whole numbers only on the concerned axis
        axisY: {
        	onlyInteger: true
            , showLabel: true
            , scaleMinSpace: 50 
            , showGrid: true
            , offset: 10,
            labelInterpolationFnc: function(value) {
		      return (value / 100) + 'k'
		    },

        }
        
    });
     // ============================================================== 
    // Visitor
    // ============================================================== 
    
    var chart = c3.generate({
        bindto: '#visitor',
        data: {
            columns: [
                ['Fallas', {!! json_encode($est->f, JSON_HEX_TAG) !!} ],
                ['Fugas', {!! json_encode($est->u, JSON_HEX_TAG) !!} ],
                ['Excusas', {!! json_encode($est->e, JSON_HEX_TAG) !!} ],
                ['Retrasos', {!! json_encode($est->r, JSON_HEX_TAG) !!} ],
                ['Participación', {!! json_encode($est->p, JSON_HEX_TAG) !!} ],
            ],
            
            type : 'donut',
            onclick: function (d, i) { console.log("onclick", d, i); },
            onmouseover: function (d, i) { console.log("onmouseover", d, i); },
            onmouseout: function (d, i) { console.log("onmouseout", d, i); }
        },
        donut: {
            label: {
                show: false
              },
            title:"Asistencia",
            width:20,
            
        },
        
        legend: {
          hide: true
          //or hide: 'data1'
          //or hide: ['data1', 'data2']
        },
        color: {
            // pattern: ['F', 'U', 'E', 'R','P']
                pattern: ['#C70039', '#F4D03F', '#99A3A4', '#1e88e5','#00b400']
        }
    });
  	
  	  
    // ============================================================== 
    // Website Visitor
    // ============================================================== 

    var chart = new Chartist.Line('.website-visitor', {
          labels: [1, 2, 3, 4, 5, 6, 7, 8],
          series: [
            [0, 5, 6, 8, 25, 9, 8, 24]
            , [0, 3, 1, 2, 8, 1, 5, 1]
          ]}, {
          low: 0,
          high: 28,
          showArea: true,
          fullWidth: true,
          plugins: [
            Chartist.plugins.tooltip()
          ],
            axisY: {
            onlyInteger: true
            , scaleMinSpace: 40    
            , offset: 20
            , labelInterpolationFnc: function (value) {
                return (value / 1) + 'k';
            }
        },
        });
    	// Offset x1 a tiny amount so that the straight stroke gets a bounding box
        // Straight lines don't get a bounding box 
        // Last remark on -> http://www.w3.org/TR/SVG11/coords.html#ObjectBoundingBox
        chart.on('draw', function(ctx) {  
          if(ctx.type === 'area') {    
            ctx.element.attr({
              x1: ctx.x1 + 0.001
            });
          }
        });

        // Create the gradient definition on created event (always after chart re-render)
        chart.on('created', function(ctx) {
          var defs = ctx.svg.elem('defs');
          defs.elem('linearGradient', {
            id: 'gradient',
            x1: 0,
            y1: 1,
            x2: 0,
            y2: 0
          }).elem('stop', {
            offset: 0,
            'stop-color': 'rgba(255, 255, 255, 1)'
          }).parent().elem('stop', {
            offset: 1,
            'stop-color': 'rgba(38, 198, 218, 1)'
          });
        });
});
</script>
@endsection