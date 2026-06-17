<div class="block rounded-lg bg-white shadow-secondary-1">
    <div class="p-6 text-surface">
        <h5 class="mb-2 text-xl font-medium leading-tight">{!! $comment->user->name !!}</h5>
        <h6 class="mb-2 text-base font-medium leading-tight ">Trek Name: {!! $comment->meeting->trek->name !!}</h6>
        <h6 class="mb-2 text-base font-medium leading-tight ">Meeting ID: {!! $comment->meeting_id !!}</h6>

        <p class="mb-4 text-sm">Comment: {{$comment->comment}}</p>
        <p class="mb-4 text-sm">Score: {{$comment->score}}</p>
        <p class="mb-4 text-sm">Status: {{$comment->status}}</p>
        <br />

        <!-- Mostrar imágenes -->
        @if($comment->images->count())
            <div class="flex gap-3 mb-4 flex-wrap">
                @foreach($comment->images as $image)
                    <img src="{{ asset($image->url) }}" style="width: 150px; height: 150px; object-fit: cover;"
                        class="rounded shadow-sm">
                @endforeach
            </div>
        @endif


        <a href="{{route('commentCRUD.show', ['commentCRUD' => $comment->id])}}"
            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Show</a>
        <a href="{{route('commentCRUD.edit', ['commentCRUD' => $comment->id])}}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>
    </div>
</div>