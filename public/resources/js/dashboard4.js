/*
Template Name: Admin Pro Admin
Author: Wrappixel
Email: niravjoshi87@gmail.com
File: js
*/
$(function() {
    "use strict";
    // ============================================================== 
    // Sales overview
    // ============================================================== 
<<<<<<< HEAD
    if (!document.querySelector('#sales-overview2')) return;

=======
    if ($('#sales-overview2').length){
>>>>>>> Despliegue_render
    new Chartist.Line('#sales-overview2', {
        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul'],
        series: [
            { meta: "Earning ($)", data: [10, 150, 110, 240, 200, 200, 300] }
        ]
    }, {
        low: 0,
        high: 400,
        showArea: true,
        divisor: 10,
        lineSmooth: false,
        fullWidth: true,
        showLine: true,
        chartPadding: 30,
        axisX: {
            showLabel: true,
            showGrid: false,
            offset: 20
        },
        plugins: [
            Chartist.plugins.tooltip()
        ],
        // As this is axis specific we need to tell Chartist to use whole numbers only on the concerned axis
        axisY: {
            onlyInteger: true,
            showLabel: true,
            scaleMinSpace: 50,
            showGrid: true,
            offset: 10,
            labelInterpolationFnc: function(value) {
                return (value / 100) + 'k'
            },

        }

    });
}
    // ============================================================== 
    // Sales overview 2
    // ============================================================== 
<<<<<<< HEAD
    if (!document.querySelector('#ct-sales3-chart')) return;

=======
    
    if ($('#ct-sales3-chart').length){
>>>>>>> Despliegue_render
    new Chartist.Bar('#ct-sales3-chart', {
        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
        series: [
            [400, 120, 140, 130, 200, 150, 140, 130, 300, 120, 140, 150],
            [200, 188, 242, 300, 200, 400, 230, 300, 200, 400, 180, 300],
            [100, 200, 400, 600, 100, 200, 400, 370, 240, 200, 280, 330]
        ]
    }, {
        stackBars: true,
        axisX: {
            showGrid: false
        },
        axisY: {
            labelInterpolationFnc: function(value) {
                return (value);
            },
            showGrid: true
        }, plugins: [
        	Chartist.plugins.tooltip()
      	],
    }).on('draw', function(data) {
        if (data.type === 'bar') {
            data.element.attr({
                style: 'stroke-width: 15px'
            });
        }
    });
   }
});