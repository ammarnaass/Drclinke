<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Surgery') }}</h2>
            @can('delete', $surgery)
                <form method="POST" action="{{ route('surgeries.destroy', $surgery) }}" onsubmit="return confirm('{{ __('Are you sure?') }}');">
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
                <form method="POST" action="{{ route('surgeries.update', $surgery) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="patient_id" :value="__('Patient')" />
                        <select id="patient_id" name="patient_id" class="mt-1 block w-full border-gray-300 rounded">
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}" @selected(old('patient_id', $surgery->patient_id) == $patient->id)>{{ $patient->full_name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('patient_id')" />
                    </div>

                    <div>
                        <x-input-label for="doctor_id" :value="__('Doctor')" />
                        <select id="doctor_id" name="doctor_id" class="mt-1 block w-full border-gray-300 rounded">
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}" @selected(old('doctor_id', $surgery->doctor_id) == $doctor->id)>{{ $doctor->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('doctor_id')" />
                    </div>

                    <div>
                        <x-input-label for="surgery_type" :value="__('Surgery Type')" />
                        <x-text-input id="surgery_type" name="surgery_type" class="mt-1 block w-full" :value="old('surgery_type', $surgery->surgery_type)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('surgery_type')" />
                    </div>

                    <div>
                        <x-input-label for="surgery_date" :value="__('Surgery Date')" />
                        <x-text-input id="surgery_date" name="surgery_date" type="datetime-local" class="mt-1 block w-full" :value="old('surgery_date', $surgery->surgery_date->format('Y-m-d\TH:i'))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('surgery_date')" />
                    </div>

                    <div>
                        <x-input-label for="recovery_status" :value="__('Recovery Status')" />
                        <select id="recovery_status" name="recovery_status" class="mt-1 block w-full border-gray-300 rounded">
                            @foreach (['planned' => 'Planned', 'in_progress' => 'In Progress', 'recovering' => 'Recovering', 'recovered' => 'Recovered', 'complications' => 'Complications'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('recovery_status', $surgery->recovery_status) === $value)>{{ __($label) }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('recovery_status')" />
                    </div>

                    <div>
                        <x-input-label for="results" :value="__('Results')" />
                        <textarea id="results" name="results" class="mt-1 block w-full border-gray-300 rounded" rows="4">{{ old('results', $surgery->results) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('results')" />
                    </div>

                    <div>
                        <x-input-label for="report_text" :value="__('Report')" />
                        <textarea id="report_text" name="report_text" class="mt-1 block w-full border-gray-300 rounded" rows="6">{{ old('report_text', $surgery->report_text) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('report_text')" />
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a class="text-sm text-gray-600 hover:underline" href="{{ route('surgeries.show', $surgery) }}">{{ __('Cancel') }}</a>
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
