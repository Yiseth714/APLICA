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
        var slug = $("#id_modulo").val();
        var id_rol = $("#id_rol").val() || 0;
        document.location.href = absolute_route + "/crearPermiso/" + slug + "/" + id_rol;
    });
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
            value_note: $(`#nota_md`).val(),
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
    if (window.event) {
        window.event.preventDefault();
    }

    if (updateStatus.enProceso) {
        return;
    }

    if (confirm("¿Está seguro de que desea eliminar / inactivar este registro?")) {
        var base_url = (window.absolute_route || window.location.origin || '').replace(/\/+$/, '');
        var url_target = route.startsWith('http') ? route : (base_url + (route.startsWith('/') ? '' : '/') + route);
        var token = $('meta[name="csrf-token"]').attr('content') || '';

        updateStatus.enProceso = true;

        $.ajax({
            url: url_target,
            type: "POST",
            data: { 
                id: id,
                _token: token
            },
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            timeout: 20000,
            success: function (response) {
                updateStatus.enProceso = false;
                if (response && typeof response === 'object' && typeof response.success !== 'undefined') {
                    if (response.success) {
                        sessionStorage.setItem('flashToast', JSON.stringify({
                            type: 'success',
                            message: response.message || 'Registro eliminado correctamente'
                        }));
                        location.reload();
                    } else {
                        mostrarToastStatus(false, response.message || 'No se pudo eliminar el registro');
                    }
                } else {
                    location.reload();
                }
            },
            error: function (xhr, status, error) {
                updateStatus.enProceso = false;
                console.error("Error al actualizar estado:", error, xhr.responseText);
                mostrarToastStatus(false, mensajeErrorStatus(xhr, status, error));
            },
        });
    }
}

function mensajeErrorStatus(xhr, status, error) {
    if (status === 'timeout') {
        return 'El servidor tardó demasiado en responder (puede estar iniciando). Espere unos segundos y intente de nuevo.';
    }
    if (xhr.status === 0) {
        return 'No se pudo conectar con el servidor, verifique su conexión e intente de nuevo.';
    }
    if (xhr.responseJSON && xhr.responseJSON.message) {
        return xhr.responseJSON.message;
    }
    if (xhr.status === 503 || xhr.status === 502 || xhr.status === 504) {
        return 'El servidor no está disponible en este momento (puede estar iniciando o actualizando). Espere unos segundos y recargue la página.';
    }
    if (xhr.status === 419) {
        return 'La sesión de seguridad expiró. Recargue la página e intente de nuevo.';
    }
    return 'Error del servidor' + (xhr.status ? ' (HTTP ' + xhr.status + ')' : '') + (error ? ': ' + error : '');
}

function mostrarToastStatus(esExito, mensaje) {
    $.toast({
        heading: esExito ? 'Éxito' : 'Error',
        text: mensaje,
        position: 'top-right',
        loaderBg: esExito ? '#2fbe4e' : '#ff6849',
        icon: esExito ? 'success' : 'error',
        hideAfter: esExito ? 3500 : 8000,
        stack: 6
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
