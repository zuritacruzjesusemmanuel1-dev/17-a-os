<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Configuración básica de la página -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título que aparece en la pestaña del navegador -->
    <title>Tienda de materias</title>

    <!-- Estilos CSS que dan diseño a la tienda -->
    <style>

        /* Diseño general de toda la página */
        body {
            font-family: Arial, sans-serif;
            background: #eaf2f8;
            text-align: center;
        }

        /* Color y diseño del título principal */
        h1 {
            color: #1e3c72;
        }

        /* Diseño de la barra de búsqueda */
        .buscador {
            padding: 12px;
            width: 70%;
            max-width: 400px;
            border: 2px solid #1e3c72;
            border-radius: 8px;
            margin: 15px;
        }

        /* Contenedor donde se muestran los libros */
        .contenedor {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            margin-top: 30px;
        }

        /* Diseño individual de cada producto */
        .producto {
            background: white;
            width: 230px;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 10px #aaa;
        }

        /* Tamaño y ajuste de las imágenes de los libros */
        .producto img {
            width: 100%;
            height: 160px;
            object-fit: contain;
        }

        /* Diseño del precio de cada libro */
        .precio {
            color: #16803c;
            font-size: 22px;
            font-weight: bold;
        }

        /* Diseño general de los botones */
        button {
            background: #1e3c72;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin: 5px;
        }

        /* Cambio de color cuando el cursor pasa por un botón */
        button:hover {
            background: #2a5298;
        }

        /* Diseño de la sección del carrito de compras */
        #carrito {
            background: white;
            margin: 40px auto;
            padding: 20px;
            max-width: 500px;
            border-radius: 12px;
            box-shadow: 0 4px 10px #aaa;
        }

        /* Oculta los productos que no coinciden con la búsqueda */
        .oculto {
            display: none;
        }

    </style>

</head>

<body>

    <!-- Título principal de la tienda -->
    <h1 id="tituloTienda">TIENDA DE MATERIAS</h1>

    <!-- Espacio donde aparece el nombre del alumno -->
    <h3 id="nombreAlumno"></h3>

    <!-- Barra que permite buscar libros por su nombre -->
    <input
        type="text"
        id="buscador"
        class="buscador"
        placeholder="Buscar un libro..."
        oninput="buscarProductos()"
    >

    <!-- Contenedor donde JavaScript coloca los libros disponibles -->
    <div class="contenedor" id="contenedorProductos">
    </div>

    <!-- Sección donde se muestran los productos seleccionados -->
    <div id="carrito">

        <h2>🛒 MI CARRITO</h2>

        <!-- Lista de libros agregados al carrito -->
        <div id="listaCarrito">
            <p>Tu carrito está vacío.</p>
        </div>

        <!-- Muestra el costo total de los productos -->
        <h3 id="total">Total: $0.00</h3>

        <!-- Botón para eliminar todos los productos del carrito -->
        <button onclick="vaciarCarrito()">
            Vaciar carrito
        </button>

    </div>

    <script>

        // Lista de libros disponibles para cada semestre
        const librosPorSemestre = {

            // Libros correspondientes al primer semestre
            "1": [[
                {
                    nombre: "Inglés",
                    precio: 100,
                    imagen: "c:\Users\\APV\Downloads\ingles.web"
                },
                {
                    nombre: "Matemáticas",
                    precio: 120,
                    imagen: "c:\Users\\APV\Desktop\mate.gifp"
                },
                {
                    nombre: "La energía",
                    precio: 80,
                    imagen: "c:\\sers\\APV\Downloads\\nergia.gif"
                },
                {
                    nombre: "Conciencia Histórica",
                    precio: 90,
                    imagen: "c:\Users\\APV\Downloads\conciencia.webp"
                },
                {
                    nombre: "Aplicaciones de la Administración",
                    precio: 110,
                    imagen: "c:\Users\\APV\Downloads\aplicaciones_administracion.png"
                }
            ]],

            // Libros correspondientes al segundo semestre
            "2": [[
                {
                    nombre: "Inglés",
                    precio: 100,
                    imagen: "c:\Users\\APV\Downloads\ingles.web"
                },
                {
                    nombre: "Matemáticas",
                    precio: 120,
                    imagen: "c:\Users\\APV\Desktop\mate.gifp"
                },
                {
                    nombre: "La energía",
                    precio: 80,
                    imagen: "c:\\sers\\APV\Downloads\\nergia.gif"
                },
                {
                    nombre: "Conciencia Histórica",
                    precio: 90,
                    imagen: "c:\Users\\APV\Downloads\conciencia.webp"
                },
                {
                    nombre: "Aplicaciones de la Administración",
                    precio: 110,
                    imagen: "c:\Users\\APV\Downloads\aplicaciones_administracion.png"
                }
            ]],

            // Libros correspondientes al tercer semestre
            "3": [[
                {
                    nombre: "Inglés",
                    precio: 100,
                    imagen: "c:\Users\\APV\Downloads\ingles.web"
                },
                {
                    nombre: "Matemáticas",
                    precio: 120,
                    imagen: "c:\Users\\APV\Desktop\mate.gifp"
                },
                {
                    nombre: "La energía",
                    precio: 80,
                    imagen: "c:\\sers\\APV\Downloads\\nergia.gif"
                },
                {
                    nombre: "Conciencia Histórica",
                    precio: 90,
                    imagen: "c:\Users\\APV\Downloads\conciencia.webp"
                },
                {
                    nombre: "Aplicaciones de la Administración",
                    precio: 110,
                    imagen: "c:\Users\\APV\Downloads\aplicaciones_administracion.png"
                }
            ]],

            // Libros correspondientes al cuarto semestre
            "4": [[
                {
                    nombre: "Inglés",
                    precio: 100,
                    imagen: "c:\Users\\APV\Downloads\ingles.web"
                },
                {
                    nombre: "Matemáticas",
                    precio: 120,
                    imagen: "c:\Users\\APV\Desktop\mate.gifp"
                },
                {
                    nombre: "La energía",
                    precio: 80,
                    imagen: "c:\\sers\\APV\Downloads\\nergia.gif"
                },
                {
                    nombre: "Conciencia Histórica",
                    precio: 90,
                    imagen: "c:\Users\\APV\Downloads\conciencia.webp"
                },
                {
                    nombre: "Aplicaciones de la Administración",
                    precio: 110,
                    imagen: "c:\Users\\APV\Downloads\aplicaciones_administracion.png"
                }
            ]],

            // Libros correspondientes al quinto semestre
            "5": [
                {
                    nombre: "Inglés",
                    precio: 100,
                    imagen: "c:\Users\\APV\Downloads\ingles.web"
                },
                {
                    nombre: "Matemáticas",
                    precio: 120,
                    imagen: "c:\Users\\APV\Desktop\mate.gifp"
                },
                {
                    nombre: "La energía",
                    precio: 80,
                    imagen: "c:\\sers\\APV\Downloads\\nergia.gif"
                },
                {
                    nombre: "Conciencia Histórica",
                    precio: 90,
                    imagen: "c:\Users\6APV\Downloads\conciencia.webp"
                },
                {
                    nombre: "Aplicaciones de la Administración",
                    precio: 110,
                    imagen: "c:\Users\\APV\Downloads\aplicaciones_administracion.png"
                }
            ],

            // Libros correspondientes al sexto semestre
            "6": [[
                {
                    nombre: "Inglés",
                    precio: 100,
                    imagen: "c:\Users\\APV\Downloads\ingles.web"
                },
                {
                    nombre: "Matemáticas",
                    precio: 120,
                    imagen: "c:\Users\\APV\Desktop\mate.gifp"
                },
                {
                    nombre: "La energía",
                    precio: 80,
                    imagen: "c:\\sers\\APV\Downloads\\nergia.gif"
                },
                {
                    nombre: "Conciencia Histórica",
                    precio: 90,
                    imagen: "c:\Users\\APV\Downloads\conciencia.webp"
                },
                {
                    nombre: "Aplicaciones de la Administración",
                    precio: 110,
                    imagen: "c:\Users\\APV\Downloads\aplicaciones_administracion.png"
                }
            ]]
        };

        // Recupera los datos del usuario que inició sesión
        const usuario = JSON.parse(
            localStorage.getItem("usuarioActual") || "null"
        );

        // Comprueba si existe un usuario registrado en la sesión
        if (!usuario) {

            // Si no hay usuario, muestra una alerta y regresa al inicio de sesión
            alert("Primero debes iniciar sesión.");
            window.location.href = "login.html";

        } else {

            // Obtiene el semestre guardado del usuario
            const semestre = String(
                usuario.semestre ||
                localStorage.getItem("semestreActual") ||
                ""
            ).trim();

            // Nombres que se mostrarán para cada semestre
            const nombresSemestres = {
                "1": "1ER",
                "2": "2DO",
                "3": "3ER",
                "4": "4TO",
                "5": "5TO",
                "6": "6TO"
            };

            // Busca el nombre correspondiente al semestre del usuario
            const nombreSemestre =
                nombresSemestres[semestre] ||
                semestre + "°";

            // Actualiza el título de la tienda con el semestre
            document.getElementById("tituloTienda").innerText =
                "TIENDA DE MATERIAS - " +
                nombreSemestre +
                " SEMESTRE";

            // Muestra el nombre del alumno que inició sesión
            document.getElementById("nombreAlumno").innerText =
                "Bienvenido, " + usuario.nombre;

            // Carga los libros que corresponden al semestre del usuario
            cargarLibros(semestre);

        }

        // Función que muestra los libros disponibles de un semestre
        function cargarLibros(semestre) {

            // Obtiene el contenedor donde aparecerán los productos
            const contenedor =
                document.getElementById("contenedorProductos");

            // Limpia los productos que se encontraban anteriormente
            contenedor.innerHTML = "";

            // Obtiene los libros del semestre seleccionado
            const libros = librosPorSemestre[semestre] || [];

            // Comprueba si existen libros disponibles
            if (libros.length === 0) {

                contenedor.innerHTML =
                    "<h2>Aún no hay libros disponibles para este semestre.</h2>";

                return;
            }

            // Recorre la lista de libros para crear cada producto
            libros.forEach((libro, index) => {

                // Crea un contenedor individual para el producto
                const producto = document.createElement("div");

                producto.className = "producto";

                // Guarda el nombre del libro en minúsculas y sin acentos
                // Esto facilita encontrarlo mediante la barra de búsqueda
                producto.dataset.nombre = libro.nombre
                    .toLowerCase()
                    .normalize("NFD")
                    .replace(/[\u0300-\u036f]/g, "");

                // Crea la imagen del libro
                const imagen = document.createElement("img");
                imagen.src = libro.imagen;
                imagen.alt = libro.nombre;

                // Crea el título con el nombre del libro
                const nombre = document.createElement("h2");
                nombre.textContent = libro.nombre;

                // Crea el texto que muestra el precio
                const precio = document.createElement("p");
                precio.className = "precio";
                precio.textContent = "$" + libro.precio.toFixed(2);

                // Crea el botón para agregar el libro al carrito
                const boton = document.createElement("button");
                boton.textContent = "Agregar al carrito";

                // Indica qué función se ejecutará al presionar el botón
                boton.onclick = function() {
                    agregarCarrito(libro.nombre, libro.precio);
                };

                // Agrega la imagen, el nombre, el precio y el botón al producto
                producto.appendChild(imagen);
                producto.appendChild(nombre);
                producto.appendChild(precio);
                producto.appendChild(boton);

                // Agrega el producto completo a la tienda
                contenedor.appendChild(producto);

            });

        }

        // Arreglo que almacena los productos agregados al carrito
        let carrito = [];

        // Función para agregar un libro al carrito de compras
        function agregarCarrito(nombre, precio) {

            // Comprueba si el libro ya se encuentra en el carrito
            let producto = carrito.find(p => p.nombre === nombre);

            if (producto) {

                // Evita que se agregue más de un libro de la misma materia
                alert("No puedes agregar más de un libro de esta materia.");

            } else {

                // Guarda el nuevo producto en el carrito
                carrito.push({
                    nombre: nombre,
                    precio: precio,
                    cantidad: 1
                });

                alert("Libro agregado correctamente.");

            }

            // Actualiza la información que aparece en el carrito
            mostrarCarrito();

        }

        // Función que muestra los productos y calcula el total
        function mostrarCarrito() {

            // Obtiene el espacio donde se muestra la lista del carrito
            let lista = document.getElementById("listaCarrito");

            // Limpia la lista antes de actualizarla
            lista.innerHTML = "";

            // Si no hay productos, muestra un mensaje
            if (carrito.length === 0) {
                lista.innerHTML = "<p>Tu carrito está vacío.</p>";
            }

            // Recorre los productos y los muestra en pantalla
            carrito.forEach((producto, index) => {

                lista.innerHTML += `
                    <p>
                        ${producto.nombre} -
                        $${producto.precio.toFixed(2)}
                        x ${producto.cantidad}

                        <button onclick="quitarProducto(${index})">
                            Quitar
                        </button>
                    </p>
                `;

            });

            // Suma los precios de todos los productos
            let total = carrito.reduce(
                (suma, producto) =>
                    suma + producto.precio * producto.cantidad,
                0
            );

            // Actualiza el total que aparece en la página
            document.getElementById("total").innerText =
                "Total: $" + total.toFixed(2);

        }

        // Función para quitar un producto del carrito
        function quitarProducto(index) {

            // Disminuye la cantidad del producto seleccionado
            carrito[index].cantidad--;

            // Si la cantidad llega a cero, elimina el producto
            if (carrito[index].cantidad === 0) {
                carrito.splice(index, 1);
            }

            // Actualiza el carrito después de quitar el producto
            mostrarCarrito();

        }

        // Función para vaciar completamente el carrito
        function vaciarCarrito() {

            // Reinicia el arreglo y elimina todos los productos
            carrito = [];

            // Actualiza la pantalla para mostrar el carrito vacío
            mostrarCarrito();

        }

        // Función que permite buscar productos por su nombre
        function buscarProductos() {

            // Obtiene el texto escrito en el buscador
            // También elimina los acentos para facilitar la búsqueda
            let texto = document.getElementById("buscador")
                .value.toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "");

            // Obtiene todos los productos que aparecen en la tienda
            let productos = document.querySelectorAll(".producto");

            // Revisa cada producto para comprobar si coincide con la búsqueda
            productos.forEach(producto => {

                let nombre = producto.dataset.nombre;

                // Muestra los productos cuyo nombre coincide con el texto
                if (nombre.includes(texto)) {

                    producto.classList.remove("oculto");

                } else {

                    // Oculta los productos que no coinciden
                    producto.classList.add("oculto");

                }

            });

        }

    </script>

</body>
</html>
