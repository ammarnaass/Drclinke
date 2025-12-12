<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Appointments') }}</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('appointments.calendar') }}" class="text-sm text-indigo-600 hover:underline">{{ __('Calendar') }}</a>
                @can('create', \App\Models\Appointment::class)
                    <a href="{{ route('appointments.create') }}" class="text-sm text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-2 rounded">{{ __('New Appointment') }}</a>
                @endcan
            </div>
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
                                <th class="py-2">{{ __('Patient') }}</th>
                                <th class="py-2">{{ __('Doctor') }}</th>
                                <th class="py-2">{{ __('Start') }}</th>
                                <th class="py-2">{{ __('End') }}</th>
                                <th class="py-2">{{ __('Status') }}</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appointments as $appointment)
                                <tr class="border-b">
                                    <td class="py-2">
                                        <a class="text-indigo-600 hover:underline" href="{{ route('patients.show', $appointment->patient) }}">{{ $appointment->patient->full_name }}</a>
                                    </td>
                                    <td class="py-2">{{ $appointment->doctor->name }}</td>
                                    <td class="py-2">{{ $appointment->scheduled_start->format('Y-m-d H:i') }}</td>
                                    <td class="py-2">{{ $appointment->scheduled_end->format('Y-m-d H:i') }}</td>
                                    <td class="py-2">{{ ucfirst($appointment->status) }}</td>
                                    <td class="py-2 text-right">
                                        @can('update', $appointment)
                                            <a class="text-indigo-600 hover:underline" href="{{ route('appointments.edit', $appointment) }}">{{ __('Edit') }}</a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">{{ $appointments->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
