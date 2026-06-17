<div class="block rounded-lg bg-white shadow-secondary-1">
    <div class="p-6 text-surface">
        <h5 class="mb-2 text-xl font-medium leading-tight">{!! $meeting->trek->name !!}</h5>
        <h6 class="mb-2 text-base font-medium leading-tight ">Day: {!! $meeting->day !!}</h6>
        <h6 class="mb-2 text-base font-medium leading-tight ">Time: {!! $meeting->time !!}</h6>

        <p class="mb-4 text-sm">App Date Initial: {{$meeting->appDateIni}}</p>
        <p class="mb-4 text-sm">App Date End: {{$meeting->appDateEnd}}</p>
        <p class="mb-4 text-sm">User Guide: {{ $meeting->user->name }}</p>

        <a href="{{route('meetingCRUD.show', ['meetingCRUD' => $meeting->id])}}"
            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Show</a>
        <a href="{{route('meetingCRUD.edit', ['meetingCRUD' => $meeting->id])}}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>
        <form action="{{route('meetingCRUD.destroy', ['meetingCRUD' => $meeting->id])}}" method="POST"
            class="float-right">
            @method('DELETE')
            @csrf
            <button type="submit"
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Delete</button>
        </form>
    </div>
</div>