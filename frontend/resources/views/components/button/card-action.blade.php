@props(['href', 'icon', 'color' => 'blue'])

@php
    $colors = [
        'blue' => 'bg-blue-50 text-blue-700 hover:bg-blue-100 border-blue-200',
        'green' => 'bg-green-50 text-green-700 hover:bg-green-100 border-green-200',
        'purple' => 'bg-purple-50 text-purple-700 hover:bg-purple-100 border-purple-200',
        'indigo' => 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border-indigo-200',
        'yellow' => 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100 border-yellow-200',
        'red' => 'bg-red-50 text-red-700 hover:bg-red-100 border-red-200',
        'gray' => 'bg-gray-50 text-gray-700 hover:bg-gray-100 border-gray-200',
    ];
    $colorClass = $colors[$color] ?? $colors['blue'];
@endphp

<a href="{{ $href ?? '#' }}" 
   class="block p-4 rounded-lg border {{ $colorClass }} transition-colors duration-200 hover-lift">
    <div class="flex items-center">
        <div class="mr-3">
            <i class="fas fa-{{ $icon }} text-lg"></i>
        </div>
        <div>
            {{ $slot }}
        </div>
    </div>
</a>