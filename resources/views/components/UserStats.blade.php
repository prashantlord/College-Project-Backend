@props(['status'])

<div class="px-4 py-2">
    <div class="flex gap-2 items-center justify-center">
        @foreach($status as $key => $value)
         
                <div class="text-2xl font-bold text-center">
                    {{ ucfirst($key) }}
                </div>
                <div class="text-4xl font-bold text-center">
                    {{ $value }}
                </div>
     
        @endforeach
    </div>
</div>