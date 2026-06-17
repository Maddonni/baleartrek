<div class="block rounded-lg bg-white shadow-secondary-1">
    <div class="p-6 text-surface">
        <h5 class="mb-2 text-xl font-medium leading-tight">{!! $trek->name  !!}</h5>

        <p class="mb-4 text-sm">Region Number: {{$trek->regNumber}}</p>
        <p class="mb-4 text-sm">Status: {{$trek->status}}</p>
        <p class="mb-4 text-sm">Municipality: {{ $trek->municipality->name }}</p>
        <p class="mb-4 text-sm">
            Interesting Places:
            @if($trek->interestingPlaces->isNotEmpty())
                {{ $trek->interestingPlaces->pluck('name')->join(', ') }}
            @else
                <span class="italic text-gray-500">No Interesting Places assigned</span>
            @endif
        </p>

        <a href="{{route('trekCRUD.show', ['trekCRUD' => $trek->id])}}"
            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Show</a>
        <a href="{{route('trekCRUD.edit', ['trekCRUD' => $trek->id])}}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>
        <form action="{{route('trekCRUD.destroy', ['trekCRUD' => $trek->id])}}" method="POST" class="float-right">
            @method('DELETE')
            @csrf
            <button type="submit"
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Delete</button>
        </form>
    </div>
</div>