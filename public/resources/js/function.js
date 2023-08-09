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
var absolute_route = '';
function validarCheck(id_cedula, id_check){
    var status_chec = $(`#md_checkbox_${id_check}_${id_cedula}`).prop("checked");
    
    switch (id_check) {
        case 'p':
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
            updateAsistence(id_cedula,id_check,enable);
            break;
        case 'r':
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
            updateAsistence(id_cedula,id_check,enable);
            break;
        case 'e':
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("checked", enable);
            updateAsistence(id_cedula,id_check,enable);
            break;
        case 'f':
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            updateAsistence(id_cedula,id_check,enable);
            // $(`#md_checkbox_f_${id_cedula}`).prop("checked", enable);
            break;
    
        default:
            break;
    }

}

function updateNote(id_cedula){
    $.ajax({
        url: absolute_route + '/updateNote',
        type: 'POST',
        data: {
            id_asistencia:$("#id_asistencia").val(),
            value_note:$(`#md_nota_${id_cedula}`).val(),
            id_cedula:id_cedula,
        },
        complete:function(){
            // alert('termina');
        },
        error:function(){
            console.log()
        }
    });
}

function updateAsistence(id_cedula,id_check,check_status){
    $.ajax({
        url: absolute_route + '/updateAsistence',
        type: 'POST',
        data: {
            id_asistencia:$("#id_asistencia").val(),
            id_ambiente:$("#id_ambiente").val(),
            id_cedula:id_cedula,
            id_check:id_check,
            check_status:check_status,
        },
        complete:function(){
            // alert('termina');
        },
        error:function(){
            console.log()
        }
    });
}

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