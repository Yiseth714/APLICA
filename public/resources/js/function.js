$(document).ready(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    // $("#select_area").select2
    startSelect2({
        id:'select_area',
        route:'inicio'
    });

});

function updateStatus(route,id){
    $.ajax({
        url: route,
        type: 'POST',
        data: {id:id},
        complete:function(){
            // alert('termina');
        },
        error:function(){
            console.log()
        }
    });
}

function startSelect2(options){
    var elemen = $(`#${options.id}`);
    elemen.select2({
        dropdownPartent: $(`#${options.id}_content`),
        dropdownAutoWidth: true,
        width: 'auto',
        delay: 500,
        language: {
            noResults: function(params) {
                return "No hay registros";
            },
            searching: function() {
                return "Buscando...";
            },
            inputTooShort: function() {
                if (options.tooshort) {
                    return options.tooshort;
                }

            }
        },
        ajax: {
            url: options.route,
            dataType: "json",
            type: "POST",
            quietMillis: 500,
            data: function(params) {

                var queryParameters = {
                    term: params.term
                }
                return queryParameters;
            },
            processResults: function(data) {
                return {
                    results: data.detail
                };
            }
        }
    });
}