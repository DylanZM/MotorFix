
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Servicios</h1>
        <a href="{{ route('services.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg">Agregar Servicio</a>
    </div>
    <table class="w-full">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $service->id }}</td>
                <td>{{ $service->name }}</td>
                <td>{{ $service->description }}</td>
                <td>${{ $service->price }}</td>
                <td>
                    <a href="{{ route('services.edit', $service->id) }}" class="text-blue-600">Editar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $services->links() }}
</div>