<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Comments list') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('status'))
                        <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                            <span class="font-medium">{{ session('status') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-end mb-4 space-x-8">

                        <a href="{{ route('commentCRUD.index') }}"
                            class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded">
                            All
                        </a>

                        <a href="{{ route('commentCRUD.index', ['status' => 'y']) }}"
                            class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded">
                            Active (Y)
                        </a>

                        <a href="{{ route('commentCRUD.index', ['status' => 'n']) }}"
                            class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded">
                            Inactive (N)
                        </a>

                    </div>
                    @each('components.card-comments', $comments, 'comment')
                    {{ $comments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>