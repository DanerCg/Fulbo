@props(['href' => '#'])

<a href="{{ $href }}" 
   {{ $attributes->merge(['class' => 'inline-flex items-center px-4 py-2 border border-blue-300 
          rounded-md font-semibold text-xs text-blue-700 uppercase tracking-widest 
          hover:bg-blue-50 active:bg-blue-100 focus:outline-none focus:border-blue-300 
          focus:ring ring-blue-200 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</a>