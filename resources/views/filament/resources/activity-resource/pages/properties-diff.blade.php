@php
    $properties = $getState() ?? collect();
    $old = $properties->get('old', []);
    $attributes = $properties->get('attributes', []);
@endphp

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <h4 class="text-sm font-semibold text-gray-500 dark:text-gray-400">Before</h4>
        <pre class="mt-1 overflow-x-auto rounded-lg bg-gray-50 p-3 text-xs dark:bg-gray-800">{{ $old ? json_encode($old, JSON_PRETTY_PRINT) : '—' }}</pre>
    </div>
    <div>
        <h4 class="text-sm font-semibold text-gray-500 dark:text-gray-400">After</h4>
        <pre class="mt-1 overflow-x-auto rounded-lg bg-gray-50 p-3 text-xs dark:bg-gray-800">{{ $attributes ? json_encode($attributes, JSON_PRETTY_PRINT) : '—' }}</pre>
    </div>
</div>
