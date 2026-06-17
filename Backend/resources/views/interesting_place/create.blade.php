<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Interesting Place') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">

                    <form action="{{ route('interestingPlaceCRUD.store') }}" method="post">
                        @csrf <!-- Security Token -->

                        <div class="mb-3">
                            <label for="name">Name</label>
                            <textarea id="editor" name="name" minlength="3" maxlength="30"
                                class="mt-1 block w-full @error('name') border-red-500 @enderror"></textarea>
                            @error('name')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="gps">GPS</label>
                            <textarea id="editor" name="gps" minlength="10" maxlength="20"
                                class="mt-1 block w-full @error('gps') border-red-500 @enderror"></textarea>
                            @error('gps')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="place_type_id">Place Type</label>
                            <select name="place_type_id"
                                class="mt-1 block w-full @error('place_type_id') border-red-500 @enderror">
                                <option value="">-</option>
                                @foreach ($place_types as $name => $id)
                                    <option value="{{$id}}">{{$name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <br />

                        <div>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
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

</x-app-layout>