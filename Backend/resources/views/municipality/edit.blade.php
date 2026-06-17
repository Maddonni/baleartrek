<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Municipality #') }} {{ $municipality->id }} {{ __('with name: ') }} {{ $municipality->name  }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <form action="{{ route('municipalityCRUD.update', ['municipalityCRUD' => $municipality->id]) }}"
                        method="post">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name">Name</label>
                            <textarea id="editor" name="name" minlength="3" maxlength="30"
                                class="mt-1 block w-full @error('name') border-red-500 @enderror">{{$municipality->name}}</textarea>
                            @error('name')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="zone_id">Zones</label>
                            <select name="zone_id" class="mt-1 block w-full">
                                @foreach ($zones as $name => $id)
                                    @if ($municipality->zone_id == $id)
                                        <option selected value="{{$id}}">{{$name}}</option>
                                    @else
                                        <option value="{{$id}}">{{$name}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="island_id">Islands</label>
                            <select name="island_id" class="mt-1 block w-full">
                                @foreach ($islands as $name => $id)
                                    @if ($municipality->island_id == $id)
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