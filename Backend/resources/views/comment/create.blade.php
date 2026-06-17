<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Comment') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <form action="{{ route('commentCRUD.store') }}" method="post" enctype="multipart/form-data">
                        @csrf <!-- Security Token -->

                        <div class="mb-3">
                            <label for="comment">Comment</label>
                            <textarea id="editor" name="comment" minlength="5" maxlength="500"
                                style="@error('comment') border-color:RED; @enderror"
                                class="mt-1 block w-full"></textarea>
                            @error('comment')
                                <div>{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="score">Score</label>
                            <input type="numeric" name="score" minlength="1" maxlength="1" pattern="[0-5]"
                                inputmode="numeric" class="mt-1 block w-full @error('score') border-red-500 @enderror">
                            @error('comment')
                                <div>{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select name="status" class="mt-1 block w-full">
                                <option value="y">Yes</option>
                                <option value="n">No</option>
                            </select>
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="user_id">Users</label>
                            <select name="user_id" class="mt-1 block w-full">
                                @foreach ($users as $name => $id)
                                    <option value="{{$id}}">{{$name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="meeting_id">Meetings</label>
                            <select name="meeting_id" class="mt-1 block w-full">
                                @foreach ($meetings as $name => $id)
                                    <option value="{{$id}}">{{$name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="url">Image</label>
                            <input type="file" name="url" class="mt-1 block w-full mb-2">
                            @error('url')
                                <div class="text-red-500 mt-1">{{ $message }}</div>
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