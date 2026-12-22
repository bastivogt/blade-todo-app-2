@props([
    'title' => ''
])


<div {{ $attributes->class([
    'card bg-base-100 dark:bg-base-200 shadow-sm w-full card-xl'
]) }}>

    <div class="card-body">
        <div class="card-title">
            <h2>{{ $title }}</h2>
        </div>
        {{ $slot }}
    </div>
</div>