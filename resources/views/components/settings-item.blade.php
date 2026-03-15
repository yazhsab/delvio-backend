<div class="flex items-center p-3 text-base bg-white border rounded cursor-pointer md:p-4 md:text-lg hover:shadow-md" @if(!empty($wireClick)) wire:click='{{ $wireClick }}' @endif >
    {{ $slot ?? '' }}
    <span class="break-words">{{ $title }}</span>
</div>
