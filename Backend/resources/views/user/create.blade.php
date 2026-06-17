<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create User') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <form action="{{ route('userCRUD.store') }}" method="post">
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
                            <label for="lastname">Lastname</label>
                            <textarea id="editor" name="lastname" minlength="3" maxlength="30"
                                class="mt-1 block w-full @error('lastname') border-red-500 @enderror"></textarea>
                            @error('lastname')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="dni">DNI</label>
                            <textarea id="editor" name="dni" minlength="9" maxlength="9"
                                class="mt-1 block w-full @error('dni') border-red-500 @enderror"></textarea>
                            @error('dni')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="email">Email</label>
                            <textarea id="editor" name="email" minlength="11" maxlength="40"
                                class="mt-1 block w-full @error('email') border-red-500 @enderror"></textarea>
                            @error('email')
                                <div class="text-red-500">{{$message}}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" minlength="9" maxlength="9" pattern="[0-9]{9}"
                                inputmode="numeric" class="mt-1 block w-full @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="password1">Password</label>
                            <input type="password" id="password1" name="password1" minlength="6"
                                class="mt-1 block w-full @error('password1') border-red-500 @enderror">
                            @error('password1')
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="password2">Confirm Password</label>
                            <input type="password" id="password2" name="password2" minlength="6"
                                class="mt-1 block w-full @error('password2') border-red-500 @enderror">
                            @error('password2')
                                <div class="text-red-500">{{ $message }}</div>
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
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <br />


                        <div class="mb-3">
                            <label for="role_id">Role</label>
                            <select name="role_id" class="mt-1 block w-full @error('role_id') border-red-500 @enderror">
                                <option value="">-</option>
                                @foreach ($roles as $name => $id)
                                    <option value="{{$id}}">{{$name}}</option>
                                @endforeach
                            </select>
                            @error('role_id')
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