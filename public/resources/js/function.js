$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    // $("#select_area").select2
    startSelect2({
        id: "select_area",
        route: "inicio",
    });

    startCamera();
    $("#save_note").on("click", function () {
        updateNote(id_usuario_active);
    });
    $("#id_modulo").on("change", function (elem, item) {
        // window.location.href = absolute_route + "/crearPermiso/"+$("#id_modulo").val();
        var slug = $("#id_modulo").val();
    
    let url = "{{ route('crearPermiso', ':id_modulo') }}";
    url = url.replace(':id_modulo', slug);
    // debugger;
    document.location.href= absolute_route + "/crearPermiso/"+$("#id_modulo").val()+"/"+$("#id_roll").val();
        
    });
    // $('#id_modulo').on('change', function() {
    //     var data = {
    //         'id': $(this).val()
    //     };
    //     console.log(data);
    //     $.get('{{ route("crearPermiso") }}', data, function(data, textStatus, xhr) {
    //         /*optional stuff to do after success */
    //         console.log(data);
    //         $('#id_modulo').html(data.id);
    //         // $('#email').html(data.email);
    //     });
    // });
});

var absolute_route = "";
function validarCheck(id_cedula, id_check) {
    var status_chec = $(`#md_checkbox_${id_check}_${id_cedula}`).prop(
        "checked"
    );

    switch (id_check) {
        case "p":
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_n_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
            console.log("Cedula" + id_cedula);
            updateAsistence(id_cedula, id_check, enable);
            break;
        case "r":
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_n_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
            updateAsistence(id_cedula, id_check, enable);
            break;
        case "e":
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_n_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("checked", enable);
            updateAsistence(id_cedula, id_check, enable);
            break;
        case "n":
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_f_${id_cedula}`).prop("checked", enable);
            updateAsistence(id_cedula, id_check, enable);
            break;
        case "f":
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            $(`#md_checkbox_p_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_r_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_e_${id_cedula}`).prop("disabled", enable);
            $(`#md_checkbox_n_${id_cedula}`).prop("disabled", enable);
            updateAsistence(id_cedula, id_check, enable);
            // $(`#md_checkbox_f_${id_cedula}`).prop("checked", enable);
            break;

        default:
            break;
    }
}

var id_usuario_active = "";
function openModalNote(id_cedula) {
    id_usuario_active = id_cedula;
    $.ajax({
        url: absolute_route + "/getNoteId",
        type: "POST",
        dataType: "json",
        data: {
            id_asistencia: $("#id_asistencia").val(),
            id_cedula: id_cedula,
        },
        complete: function (data) {
            // console.log(data.detail);
            // alert('termina');
        },
        error: function () {
            console.log();
        },
    }).done((data) => {
        $("#nota_md").val(data.detail);
    });
}

function updateNote(id_cedula = "") {
    $.ajax({
        url: absolute_route + "/updateNote",
        type: "POST",
        data: {
            id_asistencia: $("#id_asistencia").val(),
            value_note: getDate() + $(`#nota_md`).val() + "\n",
            id_cedula: id_cedula,
        },
        complete: function () {
            /*
            $.toast({
                heading: 'Registro de nota',
                text: 'Registro de nota terminó exitoso',
                position: 'top-right',
                loaderBg:'#ff6849',
                icon: 'success',
                hideAfter: 3500, 
                stack: 6
              });
              */
        },
        error: function () {
            console.log();
        },
    });
}


function validarCheckAssign(id_form, id_check) {
    var status_chec = $(`#md_checkbox_${id_check}_${id_form}`).prop(
        "checked"
    );

    switch (id_check) {
        case "r":
            var enable = true;
            if (!status_chec) {
                enable = false;
            }
            updateAssign(id_form, id_check, enable);
            break;
        case "f":
            var enable = false;
            if (status_chec) {
                enable = true;
                $(`#md_checkbox_r_${id_form}`).prop("checked", false);
                $(`#md_checkbox_r_${id_form}`).prop("disabled", false);
            }else{
                $(`#md_checkbox_r_${id_form}`).prop("checked", false);
                $(`#md_checkbox_r_${id_form}`).prop("disabled", true);
            }
            insertAssign(id_form, id_check, enable);
            break;

        default:
            break;
    }
}

function insertAssign(id_formulario, id_check, check_status) {
    var data_collected = {
        id_rol: $("#id_rol").val(),
        id_modulo: $("#id_modulo").val(),
        id_formulario: id_formulario,
        id_check: id_check,
        check_status: check_status,
        flag_check: true,
    };
    $.ajax({
        url: absolute_route + "/insertAssign",
        type: "POST",
        data: data_collected,
        complete: function () {
            // alert('termina');
        },
        error: function () {
            console.log();
        },
    });
}

function updateAssign(id_formulario, id_check, check_status) {
    $.ajax({
        url: absolute_route + "/updateAssign",
        type: "POST",
        data: {
            id_rol: $("#id_rol").val(),
            id_modulo: $("#id_modulo").val(),
            id_formulario: id_formulario,
            id_check: id_check,
            check_status: check_status,
            flag_check: true,
        },
        complete: function () {
            // alert('termina');
        },
        error: function () {
            console.log();
        },
    });
}

function updateAsistence(id_cedula, id_check, check_status) {
    $.ajax({
        url: absolute_route + "/updateAsistence",
        type: "POST",
        data: {
            id_asistencia: $("#id_asistencia").val(),
            id_ambiente: $("#id_ambiente").val(),
            id_cedula: id_cedula,
            id_check: id_check,
            check_status: check_status,
            flag_check: true,
        },
        complete: function () {
            // alert('termina');
        },
        error: function () {
            console.log();
        },
    });
}

function startCamera() {
    let scanner = new Instascan.Scanner({
        video: document.getElementById("preview"),
    });
    scanner.addListener("scan", function (content) {
        $.ajax({
            url: absolute_route + "/updateAsistence",
            type: "POST",
            data: {
                id_asistencia: $("#id_asistencia").val(),
                id_ambiente: $("#id_ambiente").val(),
                id_cedula: content,
                flag_qr: true,
            },
            complete: function () {
                $.toast({
                    heading: "Registro de asistencia",
                    text: "Registro a traves de QR exitoso",
                    position: "top-right",
                    loaderBg: "#ff6849",
                    icon: "success",
                    hideAfter: 3500,
                    stack: 6,
                });
            },
            error: function () {
                $.toast({
                    heading: "Registro de asistencia",
                    text: "Falló al momento de leer el QR",
                    position: "top-right",
                    loaderBg: "#ff6849",
                    icon: "error",
                    hideAfter: 3500,
                });
            },
        });
    });
    Instascan.Camera.getCameras().then((cameras) => {
        if (cameras.length > 0) {
            scanner.start(cameras[0]);
        } else {
            console.error("No existe el usuario");
        }
    });
}

function updateStatus(route, id) {
    $.ajax({
        url: route,
        type: "POST",
        data: { id: id },
        complete: function () {
            // alert('termina');
        },
        error: function () {
            console.log();
        },
    });
}

function startSelect2(options) {
    var elemen = $(`#${options.id}`);
    elemen.select2({
        dropdownPartent: $(`#${options.id}_content`),
        dropdownAutoWidth: true,
        width: "auto",
        delay: 500,
        language: {
            noResults: function (params) {
                return "No hay registros";
            },
            searching: function () {
                return "Buscando...";
            },
            inputTooShort: function () {
                if (options.tooshort) {
                    return options.tooshort;
                }
            },
        },
        ajax: {
            url: options.route,
            dataType: "json",
            type: "POST",
            quietMillis: 500,
            data: function (params) {
                var queryParameters = {
                    term: params.term,
                };
                return queryParameters;
            },
            processResults: function (data) {
                return {
                    results: data.detail,
                };
            },
        },
    });
}
