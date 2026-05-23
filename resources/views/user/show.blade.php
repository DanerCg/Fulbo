<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold fs-4">Detalles del Usuario</h2>
    </x-slot>

    <div class="container py-4">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Nombre</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Rol</th>
                    <td>{{ $user->role ? $user->role->nombre : '-' }}</td>
                </tr>
            </tbody>
        </table>
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</x-app-layout>
