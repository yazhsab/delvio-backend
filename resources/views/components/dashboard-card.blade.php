<div class="flex items-center p-3 md:p-5 {{ $bg ?? 'bg-red-100' }} border rounded shadow-lg">
    <div class="flex-1 min-w-0">
        <p class="text-xs font-medium md:text-sm">{{ $title }}</p>
        <p class="text-lg font-semibold truncate md:text-2xl">{{ $value }}</p>
    </div>
    <div class="flex-shrink-0 ml-2">
        {{ $slot }}
    </div>
</div>
