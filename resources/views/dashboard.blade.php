<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded shadow">
                    <div class="text-sm text-gray-500">{{ __('Patients') }}</div>
                    <div class="text-2xl font-semibold">{{ $patientsCount }}</div>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <div class="text-sm text-gray-500">{{ __('Upcoming Appointments') }}</div>
                    <div class="text-2xl font-semibold">{{ $upcomingAppointmentsCount }}</div>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <div class="text-sm text-gray-500">{{ __('Surgeries') }}</div>
                    <div class="text-2xl font-semibold">{{ $surgeriesCount }}</div>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <div class="text-sm text-gray-500">{{ __('Outstanding Balance') }}</div>
                    <div class="text-2xl font-semibold">{{ number_format($outstandingBalance, 2) }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">{{ __('Next Appointments') }}</h3>
                        <a class="text-sm text-indigo-600 hover:underline" href="{{ route('appointments.calendar') }}">{{ __('Calendar') }}</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2">{{ __('Patient') }}</th>
                                    <th class="py-2">{{ __('Doctor') }}</th>
                                    <th class="py-2">{{ __('Start') }}</th>
                                    <th class="py-2">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($upcomingAppointments as $appointment)
                                    <tr class="border-b">
                                        <td class="py-2">
                                            <a class="text-indigo-600 hover:underline" href="{{ route('patients.show', $appointment->patient) }}">
                                                {{ $appointment->patient->full_name }}
                                            </a>
                                        </td>
                                        <td class="py-2">{{ $appointment->doctor->name }}</td>
                                        <td class="py-2">{{ $appointment->scheduled_start->format('Y-m-d H:i') }}</td>
                                        <td class="py-2">{{ ucfirst($appointment->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-4 text-gray-500" colspan="4">{{ __('No upcoming appointments.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
