@props(['href' => '#'])

<a href="{{ $href }}" 
   {{ $attributes->merge(['class' => 'inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent 
          rounded-md font-semibold text-xs text-white uppercase tracking-widest 
          hover:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:border-yellow-700 
          focus:ring ring-yellow-300 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</a>