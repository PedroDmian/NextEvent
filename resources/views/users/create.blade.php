<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Lista de usuarios') }}
            </h2>

            <div>
                <a href="{{ route('users.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full">
                    {{ __('Crear nuevo usuario') }}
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
                <div></div>
                    <form action="{{ route('users.store') }}" method="POST">
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Crear nuevo usuario') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __("Rellena el siguiente formulario para crear un nuevo usuario.") }}
                            </p>
                        </div>

                        @csrf
                        <div class="grid grid-cols-5 gap-4 mt-4">
                            <div class="col-span-6">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="name">
                                        {{ __('Nombre') }}
                                    </label>
                                    <input class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" id="name" name="name" type="text" value="" required="required" autofocus="autofocus" autocomplete="name">
                                </div>
                            </div>
                            <div class="col-span-6">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="email">
                                        {{ __('Correo electrónico') }}
                                    </label>
                                    <input class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" id="email" name="email" type="email" placeholder="correo@example.com" required="required" autofocus="autofocus" autocomplete="email">
                                </div>
                            </div>
                            <div class="col-span-6">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="password">
                                        {{ __('Contraseña') }}
                                    </label>
                                    <input class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" id="password" name="password" type="password" required="required" autocomplete="new-password">
                                </div>
                            </div>
                            <div class="col-span-6">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="password_confirmation">
                                        {{ __('Repetir contraseña') }}
                                    </label>
                                    <input class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" id="password_confirmation" name="password_confirmation" type="password" required="required" autocomplete="new-password">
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
</x-app-layout>
