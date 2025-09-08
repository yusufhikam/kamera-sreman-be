<div class="bg-red-500">
    @foreach ($getRecord()->rentItems as $item)
    <div class="flex">
        <p class="text-sm">
            {{$item->unit->category->name}} {{$item->unit->brand->name}} {{$item->unit->name}}
        </p>
    </div>
    @endforeach
</div>