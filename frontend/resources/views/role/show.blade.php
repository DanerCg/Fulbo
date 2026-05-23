<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold fs-4">Mostrar Usuario</h2>
    </x-slot>

<div class="container py-4">
    <table class="table table-bordered">
        <tbody>
            <tr>
                <th>Nombre</th>
                <td>{{ $role->nombre}}</td>
            </tr>

        </tbody>
    </table>
    <a href="{{ route('role.index') }}" class="btn btn-secondary">Volver</a>
</div>
</x-app-layout>
