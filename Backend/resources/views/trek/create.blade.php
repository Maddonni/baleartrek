<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Trek') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <form action="{{ route('trekCRUD.store') }}" method="post">
                        @csrf <!-- Security Token -->
                        <div class="mb-3">
                            <label for="name">Name</label>
                            <textarea id="editor" name="name" minlength="5" maxlength="40"
                                class="mt-1 block w-full @error('name') border-red-500 @enderror"></textarea>
                            @error('name')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="regNumber">Region Number</label>
                            <textarea id="editor" name="regNumber" minlength="2" maxlength="4"
                                class="mt-1 block w-full @error('regNumber') border-red-500 @enderror"></textarea>
                            @error('regNumber')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select name="status" class="mt-1 block w-full @error('status') border-red-500 @enderror">
                                <option value="">-</option>
                                <option value="y">Yes</option>
                                <option value="n">No</option>
                            </select>
                            @error('status')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="municipality_id">Municipality</label>
                            <select name="municipality_id"
                                class="mt-1 block w-full @error('island_id') border-red-500 @enderror">
                                <option value="">-</option>
                                @foreach ($municipalities as $name => $id)
                                    <option value="{{$id}}">{{$name}}</option>
                                @endforeach
                            </select>
                            @error('municipality_id')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />


                        <!-- Bloque de Interesting Places -->
                        <div class="mb-3">
                            <label for="interestingPlaces">Interesting Places</label>
                            <div class="mt-1 block w-full border rounded p-2 h-64 overflow-y-auto">

                                <!-- Definimos tabla para mostrar interesting places del trek correspondiente -->
                                <table class="table-auto w-full border-collapse border border-gray-300">
                                    <thead class="bg-gray-100 sticky top-0">
                                        <tr>
                                            <th class="border px-2 py-1 text-left w-8">#</th>
                                            <th class="border px-2 py-1 text-left">Place</th>
                                            <th class="border px-2 py-1 text-left w-20">Order</th>
                                            <th class="border px-2 py-1 text-left w-20">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody id="interestingPlacesTable">

                                        <!-- Esta es la fila que saldrá vacía al principio -->
                                        <tr class="placeRow">
                                            <td class="border px-2 py-1 text-center rowNumber">1</td>
                                            <td class="border px-2 py-1">
                                                <select name="interestingPlaces[1][id]"
                                                    class="w-full border rounded px-1 py-1">
                                                    <option value="">-- Select --</option>
                                                    @foreach ($interestingPlaces as $id => $name)
                                                        <option value="{{ $id }}">{{ $name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td class="border px-2 py-1 text-center">
                                                <input type="number" name="interestingPlaces[1][order]"
                                                    class="orderInput w-full border rounded px-1 py-1 text-center"
                                                    value="1" readonly>
                                            </td>

                                            <td class="border px-2 py-1 text-center">
                                                <button type="button"
                                                    class="removePlace bg-yellow-500 hover:bg-yellow-700 text-white px-2 py-1 rounded text-sm">
                                                    Delete
                                                </button>
                                            </td>

                                            <input type="hidden" name="interestingPlaces[1][selected]" value="1">
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Botón para añadir más filas -->
                                <button type="button" id="addPlaceBtn"
                                    class="mt-2 bg-green-500 hover:bg-green-700 text-white px-4 py-1 rounded">
                                    Add Row
                                </button>

                            </div>
                        </div>
                        <br>

                        <div>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Esta tabla estará escondida, la usaremos para seleccionar la row que tiene y poder añadir nuevas filas con el botón "Add Row", sería como un "boceto" -->
    <!-- Los valores que están como __VALOR__ serán reemplazados mas tarde en JS -->
    <table class="hidden">
        <tr id="rowTable" class="placeRow hidden">
            <td class="border px-2 py-1 text-center rowNumber">__NUM__</td>

            <td class="border px-2 py-1">
                <select name="interestingPlaces[__ID__][id]" class="w-full border rounded px-1 py-1">
                    <option value="">-- Select --</option>
                    @foreach ($interestingPlaces as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </td>

            <td class="border px-2 py-1 text-center">
                <input type="number" name="interestingPlaces[__ID__][order]"
                    class="orderInput w-full border rounded px-1 py-1 text-center" value="__NUM__" readonly>
            </td>

            <td class="border px-2 py-1 text-center">
                <button type="button"
                    class="removePlace bg-yellow-500 hover:bg-yellow-700 text-white px-2 py-1 rounded text-sm">
                    Delete
                </button>
            </td>

            <input type="hidden" name="interestingPlaces[__ID__][selected]" value="1">
        </tr>
    </table>

    <script>
        const {
            ClassicEditor,
            Essentials,
            Bold,
            Italic,
            Font,
            Paragraph
        } = CKEDITOR;
        ClassicEditor
            .create(document.querySelector('#editor'), {
                licenseKey: '...' 
                plugins: [Essentials, Bold, Italic, Font, Paragraph],
                toolbar: [
                    'undo', 'redo', '|', 'bold', 'italic', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', '|'
                ]
            })
            .then( /* ... */)
            .catch( /* ... */);
    </script>

    <script>
        // Ejecutamos todo este script una vez que haya cargado el html
        document.addEventListener("DOMContentLoaded", () => {

            // Cargamos variables, por una parte la tabla que se muestra al usuario, el boceto de fila nueva, y el botón de añadir fila.
            const table = document.getElementById("interestingPlacesTable");
            const bocetoFila = document.getElementById("rowTable");
            const addBtn = document.getElementById("addPlaceBtn");

            // Definimos contador
            let counter = 0;


            // Esta funcion se ejecutará cada vez que modifiquemos la tabla, cuando agreguemos o eliminemos filas.
            // Sirve para mantener los campos de order correctos, el ID, etc.
            function recalculateOrder() {

                // Esta linea lo que hace es buscarnos todas las filas que hay en la tabla que se muestra al usuario
                const rows = document.querySelectorAll("#interestingPlacesTable .placeRow");

                // Recorremos cada fila que tiene la tabla
                // A continuacion, dentro de la funcion, lo que haremos sera por cada elemento de la fila, editar sus valores, en este caso cambiaremos los valores de <select>, el orderInput, y el input hidden
                rows.forEach((row, index) => {

                    // El index comienza en 0, es lo que vendría a ser el ID, por eso lo incrementos por cada fila que haya en la tabla.
                    const newIndex = index + 1;

                    // Actualizamos el número visible de ID # por el index
                    row.querySelector(".rowNumber").textContent = newIndex;

                    // Seleccionamos el orden de la linea actual
                    const orderInput = row.querySelector(".orderInput");
                    // Le damos el valor de index al order, ya que los dos coinciden
                    orderInput.value = newIndex;
                    // Con esta fila lo que hacemos es que en caso de eliminar una row, se reduzca el order, para que no hayan saltos de 3 a 5, actualizando y reemplazando el orden actual
                    orderInput.name = `interestingPlaces[${newIndex}][order]`;

                    // Aqui seleccionamos la la parte de select
                    const select = row.querySelector("select");
                    // Reemplazamos la informacion que hay actual
                    select.name = `interestingPlaces[${newIndex}][id]`;


                    // Esta linea captura el input oculto de la fila actual
                    const hidden = row.querySelector('input[type="hidden"]');
                    // Actualiza su atributo name para reflejar la posición actual (newIndex)
                    hidden.name = `interestingPlaces[${newIndex}][selected]`;
                });
            }

            // Funcion que define que se hará cuando se clique en añadir fila.
            addBtn.addEventListener("click", () => {
                // Incrementamos contador
                counter++;

                // Creamos nueva fila a partir del boceto
                let newRow = bocetoFila.cloneNode(true);
                // Se borra el ID de la fila para tratarla de 0
                newRow.id = "";
                // Hacemos la fila visible eliminando el atributo hidden
                newRow.classList.remove("hidden");

                // Reemplazamos las variables modificables del boceto por el contador, ya que el order y el ID coinciden
                newRow.innerHTML = newRow.innerHTML
                    .replace(/__ID__/g, counter)
                    .replace(/__NUM__/g, counter);

                // Aquí añadimos la nueva fila a la tabla que mostramos al usuario.
                table.appendChild(newRow);

                // Ejecutamos funcion para recalcular los order
                recalculateOrder();
            });

            // En esta funcion lo que hacesmos es que en caso de que hagamos click en un boton de la tabla y la clase sea removePlace, se borrará la fila.
            table.addEventListener("click", (e) => {
                if (e.target.classList.contains("removePlace")) {
                    e.target.closest("tr").remove();

                    // Se ejecuta la funcion de recalcular el order.
                    recalculateOrder();
                }
            });

            recalculateOrder();
        });
    </script>

</x-app-layout>