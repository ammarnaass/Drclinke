<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Appointment') }}</h2>
            @can('delete', $appointment)
                <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" onsubmit="return confirm('{{ __('Are you sure?') }}');">
                    @csrf
                    @method('DELETE')
                    <button class="text-sm text-red-600 hover:underline" type="submit">{{ __('Delete') }}</button>
                </form>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('appointments.update', $appointment) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="patient_id" :value="__('Patient')" />
                        <select id="patient_id" name="patient_id" class="mt-1 block w-full border-gray-300 rounded">
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}" @selected(old('patient_id', $appointment->patient_id) == $patient->id)>
                                    {{ $patient->full_name }} ({{ $patient->medical_record_number }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('patient_id')" />
                    </div>

                    <div>
                        <x-input-label for="doctor_id" :value="__('Doctor')" />
                        <select id="doctor_id" name="doctor_id" class="mt-1 block w-full border-gray-300 rounded">
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}" @selected(old('doctor_id', $appointment->doctor_id) == $doctor->id)>
                                    {{ $doctor->name }}
                                    @if ($doctor->staffProfile?->specialization)
                                        ({{ $doctor->staffProfile->specialization }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('doctor_id')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="scheduled_start" :value="__('Start')" />
                            <x-text-input id="scheduled_start" name="scheduled_start" type="datetime-local" class="mt-1 block w-full" :value="old('scheduled_start', $appointment->scheduled_start->format('Y-m-d\TH:i'))" required />
                            <x-input-error class="mt-2" :messages="$errors->get('scheduled_start')" />
                        </div>
                        <div>
                            <x-input-label for="scheduled_end" :value="__('End')" />
                            <x-text-input id="scheduled_end" name="scheduled_end" type="datetime-local" class="mt-1 block w-full" :value="old('scheduled_end', $appointment->scheduled_end->format('Y-m-d\TH:i'))" required />
                            <x-input-error class="mt-2" :messages="$errors->get('scheduled_end')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded">
                            @foreach (['scheduled' => 'Scheduled', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'no_show' => 'No Show'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $appointment->status) === $value)>{{ __($label) }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status')" />
                    </div>

                    <div>
                        <x-input-label for="reason" :value="__('Reason')" />
                        <x-text-input id="reason" name="reason" type="text" class="mt-1 block w-full" :value="old('reason', $appointment->reason)" />
                        <x-input-error class="mt-2" :messages="$errors->get('reason')" />
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Notes')" />
                        <textarea id="notes" name="notes" class="mt-1 block w-full border-gray-300 rounded" rows="4">{{ old('notes', $appointment->notes) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a class="text-sm text-gray-600 hover:underline" href="{{ route('appointments.index') }}">{{ __('Back') }}</a>
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
