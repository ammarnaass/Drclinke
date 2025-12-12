<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Surgeries') }}</h2>
            @can('create', \App\Models\Surgery::class)
                <a href="{{ route('surgeries.create') }}" class="text-sm text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-2 rounded">{{ __('New Surgery') }}</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="py-2">{{ __('Date') }}</th>
                                <th class="py-2">{{ __('Patient') }}</th>
                                <th class="py-2">{{ __('Doctor') }}</th>
                                <th class="py-2">{{ __('Type') }}</th>
                                <th class="py-2">{{ __('Recovery') }}</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($surgeries as $surgery)
                                <tr class="border-b">
                                    <td class="py-2">{{ $surgery->surgery_date->format('Y-m-d') }}</td>
                                    <td class="py-2">
                                        <a class="text-indigo-600 hover:underline" href="{{ route('patients.show', $surgery->patient) }}">{{ $surgery->patient->full_name }}</a>
                                    </td>
                                    <td class="py-2">{{ $surgery->doctor->name }}</td>
                                    <td class="py-2">
                                        <a class="text-indigo-600 hover:underline" href="{{ route('surgeries.show', $surgery) }}">{{ $surgery->surgery_type }}</a>
                                    </td>
                                    <td class="py-2">{{ ucfirst(str_replace('_', ' ', $surgery->recovery_status)) }}</td>
                                    <td class="py-2 text-right">
                                        @can('update', $surgery)
                                            <a class="text-indigo-600 hover:underline" href="{{ route('surgeries.edit', $surgery) }}">{{ __('Edit') }}</a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">{{ $surgeries->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
