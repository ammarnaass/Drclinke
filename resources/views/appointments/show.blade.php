<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Appointment') }} #{{ $appointment->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-2 text-sm">
                <div><span class="text-gray-500">{{ __('Patient') }}:</span> {{ $appointment->patient->full_name }}</div>
                <div><span class="text-gray-500">{{ __('Doctor') }}:</span> {{ $appointment->doctor->name }}</div>
                <div><span class="text-gray-500">{{ __('Start') }}:</span> {{ $appointment->scheduled_start->format('Y-m-d H:i') }}</div>
                <div><span class="text-gray-500">{{ __('End') }}:</span> {{ $appointment->scheduled_end->format('Y-m-d H:i') }}</div>
                <div><span class="text-gray-500">{{ __('Status') }}:</span> {{ ucfirst($appointment->status) }}</div>

                <div class="pt-4">
                    <a class="text-indigo-600 hover:underline" href="{{ route('appointments.edit', $appointment) }}">{{ __('Edit') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
