<div class="block rounded-lg bg-white shadow-secondary-1">
    <div class="p-6 text-surface">

        <h5 class="mb-2 text-xl font-medium leading-tight">{!! $interestingPlace->name !!}</h5>

        <p class="mb-4 text-sm">GPS: {{$interestingPlace->gps}}</p>
        <p class="mb-4 text-sm">Place Type: {{$interestingPlace->placeType->name}}</p>

        <a href="{{route('interestingPlaceCRUD.show', ['interestingPlaceCRUD' => $interestingPlace->id])}}"
            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Show</a>
        <a href="{{route('interestingPlaceCRUD.edit', ['interestingPlaceCRUD' => $interestingPlace->id])}}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>
        <form action="{{route('interestingPlaceCRUD.destroy', ['interestingPlaceCRUD' => $interestingPlace->id])}}"
            method="POST" class="float-right">
            @method('DELETE')
            @csrf
            <button type="submit"
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Delete</button>
        </form>
    </div>
</div>