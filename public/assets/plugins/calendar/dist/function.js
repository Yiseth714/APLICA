$(document).ready(function() {
    var date = new Date();
    var d = date.getDate();
    var m = date.getMonth();
    var y = date.getFullYear();
    var form = '';
    var today = new Date($.now());
    $('#calendar_2').fullCalendar({
        header: {
            left: 'prev,next',
            center: 'title',
            right: 'month,agendaWeek,agendaDay'
        },
        defaultDate: today,
        buttonIcons: true,
        weekNumbers: false,
        editable: true,
        eventLimit: true,
        events: function(start, end, timezone, callback){
            jQuery.ajax({
                url: 'returnDataCaledar',
                type: 'POST',
                dataType: 'json',
                success:function(data){
                    let events = [];
                    if(!!data.result[0]){
                        $.map(data.result, function(r){
                            events.push({
                                title: `${r.id_comite_comite} - ${r.id_usuario_usuario} - ${r.nombre_usuario} ${r.apellido_usuario}`,
                                start: r.fecha,
                                // end: r.ffin,
                                className: r.className,
                            });
                        });
                    }
                    callback(events);
                },
                error: function(){
                    console.log("falla");
                }
            });
        },
        dayClick: function (date, jsEvent, view) {
            // alert('Has hecho click en: '+ date.format());
            location.href = absolute_route + '/agendaCrear/'+date.format(); 
        }, 
        eventClick: function (calEvent, jsEvent, view) {
            $('#event-title').text(calEvent.title);
            $('#event-description').html(calEvent.description);
            $('#modal-event').modal();
        },  
    });
});