<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Eventos') }}
            </h2>

            <div>
                <a href="{{ route('events.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full">
                    {{ __('Crear nuevo evento') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="alert alert-success bg-green-500 text-white font-bold p-4 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger bg-red-500 text-white font-bold p-4 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <table id="events-table" class="display">
                    <thead>
                        <tr>
                            <th></th>
                            <th class="fw-bold">Evento</th>
                            <th class="fw-bold">Descripción</th>
                            <th class="fw-bold">Fecha de creación</th>
                            <th class="fw-bold text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->events as $event)
                            <tr>
                                <td></td>
                                <td>{{ $event->name }}</td>
                                <td>{{ $event->description }}</td>
                                <td>{{ $event->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('events.edit', $event->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded-full">
                                            Editar
                                        </a>

                                        <form action="{{ route('events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este evento?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-full">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src={{ Vite::asset('resources/js/events.js') }}></script>
    @endpush
</x-app-layout>
