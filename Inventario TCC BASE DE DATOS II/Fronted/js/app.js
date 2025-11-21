// En la función cargarSelectsModal,
async function cargarSelectsModal() {
    const selectCategoria = document.getElementById('categoria-producto');
    const selectProveedor = document.getElementById('proveedor-producto');

    selectCategoria.innerHTML = '<option value="">Seleccionar categoría</option>';
    selectProveedor.innerHTML = '<option value="">Seleccionar proveedor</option>';

    try {
        // Cargar categorías
        if (estadoApp.categorias.length === 0) {
            const responseCat = await fetch(`${API_BASE_URL}/categorias.php`);
            const dataCat = await responseCat.json();
            if (dataCat.success) estadoApp.categorias = dataCat.categorias;
        }

        // Cargar proveedores
        if (estadoApp.proveedores.length === 0) {
            const responseProv = await fetch(`${API_BASE_URL}/proveedores.php`);
            const dataProv = await responseProv.json();
            if (dataProv.success) estadoApp.proveedores = dataProv.proveedores;
        }

        // Llenar categorías
        estadoApp.categorias.forEach(categoria => {
            const option = document.createElement('option');
            option.value = categoria.id_categoria;
            option.textContent = categoria.nombre;
            selectCategoria.appendChild(option);
        });

        // Llenar proveedores
        estadoApp.proveedores.forEach(proveedor => {
            const option = document.createElement('option');
            option.value = proveedor.id_proveedor;
            option.textContent = proveedor.nombre;
            selectProveedor.appendChild(option);
        });

        // Si estamos editando, seleccionar los valores actuales
        if (estadoApp.modoEdicion && estadoApp.productoEditando) {
            selectCategoria.value = estadoApp.productoEditando.id_categoria;
            selectProveedor.value = estadoApp.productoEditando.id_proveedor;
        }
    } catch (error) {
        console.error('Error cargando selects:', error);
    }
}

// En realizarLogin, usa las credenciales exactas de tu BD:
async function realizarLogin() {
    const usuario = document.getElementById('usuario').value;
    const clave = document.getElementById('clave').value;

    try {
        const response = await fetch(`${API_BASE_URL}/auth.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ usuario, clave })
        });

        const data = await response.json();

        if (data.success) {
            localStorage.setItem('usuario_ferremas', JSON.stringify(data.usuario));
            location.reload();
        } else {
            alert('Credenciales incorrectas. Usa: admin/admin123 o consulta/consulta123');
        }
    } catch (error) {
        console.error('Error en login:', error);
        alert('Error al conectar con el servidor');
    }
}