<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Comment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('commentCRUD.update', $comment->id) }}" method="post">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="font-bold">Comment</label>
                            <div class="mt-1 p-2 bg-gray-50 border rounded text-gray-600">
                                {!! $comment->comment !!}
                            </div>
                        </div>
                        <br />

                        <div class="mb-3">
                            <label class="font-bold">Score</label>
                            <p class="mt-1 p-2 bg-gray-50 border rounded text-gray-600">{{ $comment->score }}</p>
                        </div>
                        <br />

                        <div class="mb-3">
                            <label for="status" class="font-bold">Status</label>
                            <select name="status" class="mt-1 block w-full border-blue-500">
                                <option value="y" {{ $comment->status == 'y' ? 'selected' : '' }}>Yes</option>
                                <option value="n" {{ $comment->status == 'n' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <br />

                        <div class="mb-3">
                            <label class="font-bold">User</label>
                            <div class="mt-1 p-2 bg-gray-50 border rounded text-gray-600">
                                {!! $comment->user->name !!}
                            </div>
                        </div>
                        <br />

                        <div class="mb-3">
                            <label class="font-bold">Meeting ID</label>
                            <div class="mt-1 p-2 bg-gray-50 border rounded text-gray-600">
                                {!! $comment->meeting_id !!}
                            </div>
                        </div>
                        <br />

                        <!-- Mostrar imágenes -->
                        @if($comment->images->count())
                            <div class="flex gap-2 mb-4">
                                @foreach($comment->images as $image)
                                    <img src="{{ asset($image->url) }}" class="w-10 h-10 object-cover rounded-md border">
                                @endforeach
                            </div>
                        @endif

                        <div>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>