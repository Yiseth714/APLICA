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

function validarCheck(id_cedula, id_check){
    var status_chec = $(`#md_checkbox_${id_check}_${id_cedula}`).prop("checked");
    
    console.log(status_chec);
    switch (id_check) {
        case 'p':
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
            break;
        case 'r':
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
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
            break;
        case 'f':
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            // $(`#md_checkbox_f_${id_cedula}`).prop("checked", enable);
            break;
    
        default:
            break;
    }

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