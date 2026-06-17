<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Meeting') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <form action="{{ route('meetingCRUD.store') }}" method="post">
                        @csrf <!-- Security Token -->

                        <div class="mb-3">
                            <label for="appDateIni">App Date Init</label>
                            <input type="date" name="appDateIni" value="{{ old('appDateIni') }}"
                                class="mt-1 block w-full @error('appDateIni') border-red-500 @enderror">
                            @error('appDateIni')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="appDateEnd">App Date End</label>
                            <input type="date" name="appDateEnd" value="{{ old('appDateEnd') }}"
                                class="mt-1 block w-full @error('appDateEnd') border-red-500 @enderror">
                            @error('appDateEnd')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="day">Day</label>
                            <input type="date" name="day" value="{{ old('day') }}"
                                class="mt-1 block w-full @error('day') border-red-500 @enderror">
                            @error('day')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="time">Time</label>
                            <input type="time" name="time" value="{{ old('time') }}"
                                class="mt-1 block w-full @error('time') border-red-500 @enderror">
                            @error('time')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="user_id">User Guide</label>
                            <select name="user_id" class="mt-1 block w-full @error('user_id') border-red-500 @enderror">
                                <option value="">-</option>
                                @foreach ($users as $name => $id)
                                    <option value="{{$id}}">{{$name}}</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="trek_id">Trek</label>
                            <select name="trek_id" class="mt-1 block w-full @error('trek_id') border-red-500 @enderror">
                                <option value="">-</option>
                                @foreach ($treks as $name => $id)
                                    <option value="{{$id}}">{{$name}}</option>
                                @endforeach
                            </select>
                            @error('trek_id')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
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