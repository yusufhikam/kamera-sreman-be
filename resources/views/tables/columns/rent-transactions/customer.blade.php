<div class="bg-red-500 flex flex-col gap-1 py-2 px-2">
   <p class="font-semibold">{{$getRecord()->user->name}}</p>
   <p class="text-xs text-orange-500 flex gap-1 items-center" style="color: orange;">
      <x-heroicon-s-envelope class="w-3 h-3 text-blue-500"/>
      {{$getRecord()->user->email}}
   </p>
   <p class="text-xs text-orange-500 flex gap-1 items-center" style="color: orange;">
      <x-heroicon-s-phone class="w-3 h-3 text-blue-500"/>
      {{$getRecord()->user->phone}}
   </p>
</div>
