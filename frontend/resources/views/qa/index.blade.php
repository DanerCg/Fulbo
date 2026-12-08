<x-app-layout>
    <x-slot name="header">
        <h2 class="mb-0">QA · Automatización de pruebas</h2>
    </x-slot>

    <iframe
        src="{{ config('services.qa.url', 'http://127.0.0.1:5000') }}"
        title="Plataforma QA"
        style="width:100%; height:calc(100vh - 170px); border:0; border-radius:10px; background:#181818;">
    </iframe>

    <p class="mt-2" style="color:#a0a09a; font-size:.85rem;">
        Si la pantalla aparece en blanco, inicia la plataforma con
        <code>python app.py</code> en la carpeta <code>qa</code>.
    </p>
</x-app-layout>