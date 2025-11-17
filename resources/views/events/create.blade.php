<x-app-layout>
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
                <div></div>
                    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="event_id" value="{{ $event->id ?? '' }}">

                        <div>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Crear nuevo evento') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __("Rellena el siguiente formulario para crear un nuevo evento.") }}
                            </p>
                        </div>

                        @csrf
                        <div class="grid grid-cols-6 gap-4 mt-4">
                            <div class="col-span-6">
                                <div class="flex items-center justify-start w-full">
                                    <img src="{{ 
                                        isset($event) && $event->avatar ? 
                                            asset('storage/' . $event->avatar) : 
                                            Vite::asset('resources/images/Image-not-found.png') 
                                    }}" 
                                        alt="Event Avatar"
                                        class="h-32 w-32 object-cover rounded-full"
                                        id="avatarPreview"
                                    >

                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300 ms-3" for="avatar">
                                        {{ __('Imagen del evento') }}
                                        <input type="file" name="avatar" id="avatar" class="mt-1 block w-full" accept="image/*">
                                    </label>
                                </div>
                            </div>

                            <div class="col-span-3">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="name">
                                        {{ __('Nombre') }}
                                    </label>
                                    <input 
                                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" 
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ $event->name ?? old('name') ?? '' }}"
                                        required="required"
                                        autofocus="autofocus"
                                        autocomplete="name"
                                    >
                                </div>
                            </div>
                            
                            <div class="col-span-3">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="date">
                                        {{ __('Fecha') }}
                                    </label>
                                    <input 
                                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" 
                                        id="datetimepicker"
                                        name="date"
                                        type="text"
                                        value="{{ $event->date ?? old('date') ?? '' }}"
                                        required="required"
                                        autofocus="off"
                                    >
                                </div>
                            </div>

                            <div class="col-span-3">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="location">
                                        {{ __('Locación') }}
                                    </label>
                                    <input 
                                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" 
                                        id="location"
                                        name="location"
                                        type="text"
                                        value="{{ $event->location ?? old('location') ?? '' }}"
                                        required="required"
                                        autofocus="autofocus"
                                        autocomplete="location"
                                    >
                                </div>
                            </div>

                            <div class="col-span-3">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="status">
                                        {{ __('Estado del evento') }}
                                    </label>
                                    <select name="status" id="status" class="py-2 px-2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" >
                                        <option value="upcoming" {{ (isset($event) && $event->status == 'upcoming') ? 'selected' : '' }}>Próximo</option>
                                        <option value="ongoing" {{ (isset($event) && $event->status == 'ongoing') ? 'selected' : '' }}>En curso</option>
                                        <option value="completed" {{ (isset($event) && $event->status == 'completed') ? 'selected' : '' }}>Completado</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-span-6">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="email">
                                        {{ __('Descripción') }}
                                    </label>
                                    <textarea 
                                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 px-2 py-2 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" 
                                        name="description"
                                        id="" 
                                        rows="4">{{ $event->description ?? old('description') ?? '' }}</textarea>
                                </div>
                            </div>


                        </div>

                        <div class="flex items-center gap-4 mt-5">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src={{ Vite::asset('resources/js/events-create.js') }}></script>
    @endpush
</x-app-layout>
