@props(['href' => '#'])

<a href="{{ $href }}" 
   {{ $attributes->merge(['class' => 'inline-flex items-center px-4 py-2 border border-green-300 
          rounded-md font-semibold text-xs text-green-700 uppercase tracking-widest 
          hover:bg-green-50 active:bg-green-100 focus:outline-none focus:border-green-300 
          focus:ring ring-green-200 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</a>