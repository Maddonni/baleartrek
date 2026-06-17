<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Interesting Place #') }} {{ $interestingPlace->id }} {{ __('with name: ') }}
            {{ $interestingPlace->name  }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">

                    <form
                        action="{{ route('interestingPlaceCRUD.update', ['interestingPlaceCRUD' => $interestingPlace->id]) }}"
                        method="post">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name">Name</label>
                            <textarea id="editor" name="name" minlength="3" maxlength="30"
                                class="mt-1 block w-full @error('name') border-red-500 @enderror">{{$interestingPlace->name}}</textarea>
                            @error('name')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="gps">GPS</label>
                            <textarea id="editor" name="gps" minlength="10" maxlength="20"
                                class="mt-1 block w-full @error('gps') border-red-500 @enderror">{{$interestingPlace->gps}}</textarea>
                            @error('gps')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="place_type_id">Place Type</label>
                            <select name="place_type_id" class="mt-1 block w-full">
                                @foreach ($place_types as $name => $id)
                                    @if ($interestingPlace->place_type_id == $id)
                                        <option selected value="{{$id}}">{{$name}}</option>
                                    @else
                                        <option value="{{$id}}">{{$name}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <br />

                        <div>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update
                            </button>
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
                licenseKey: '....',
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