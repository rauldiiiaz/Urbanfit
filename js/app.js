document.addEventListener("DOMContentLoaded", () => {
    //menu
    const btnMenu = document.getElementById("menu-desplegable");
    const menu    = document.getElementById("menu");

    if (btnMenu && menu) {
        btnMenu.addEventListener("click", () => {
            menu.classList.toggle("show");
        });
    }

    //validacion del checkout
    const form = document.getElementById("form-checkout");
    if (!form) {
        return;
    }

    //error debajo de cada campo
    const errorNombre    = document.getElementById("error-nombre");
    const errorEmail     = document.getElementById("error-email");
    const errorDireccion = document.getElementById("error-direccion");
    const errorMetodo    = document.getElementById("error-metodo");

    form.addEventListener("submit", function (e) {
        //limpiar errores anteriores
        if (errorNombre)    errorNombre.textContent    = "";
        if (errorEmail)     errorEmail.textContent     = "";
        if (errorDireccion) errorDireccion.textContent = "";
        if (errorMetodo)    errorMetodo.textContent    = "";

        let hayErrores = false;

        const nombre    = form.nombre.value.trim();
        const email     = form.email.value.trim();
        const direccion = form.direccion.value.trim();
        const metodo    = form.metodo.value;

        if (nombre.length < 3 && errorNombre) {
            errorNombre.textContent = "Introduce tu nombre completo ";
            hayErrores = true;
        }

        const reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!reEmail.test(email) && errorEmail) {
            errorEmail.textContent = "Introduce un email válido.";
            hayErrores = true;
        }

        if (direccion.length < 5 && errorDireccion) {
            errorDireccion.textContent = "Introduce una dirección de envío más detallada.";
            hayErrores = true;
        }

        if (!metodo && errorMetodo) {
            errorMetodo.textContent = "Selecciona un método de pago.";
            hayErrores = true;
        }

        //cancelar envio formulario si hay errores
        if (hayErrores) {
            e.preventDefault();

            //llevar foco al primer cmpo
            if (errorNombre && errorNombre.textContent) {
                form.nombre.focus();
            } else if (errorEmail && errorEmail.textContent) {
                form.email.focus();
            } else if (errorDireccion && errorDireccion.textContent) {
                form.direccion.focus();
            } else if (errorMetodo && errorMetodo.textContent) {
                form.metodo.focus();
            }
        }
    });
});
