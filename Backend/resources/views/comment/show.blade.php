<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Show Comment:') }} {{ $comment->id }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Llamada al componente card-comments pasándole el objeto $comment para maquetar el comentario -->
                    <x-card-comments :comment="$comment" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>