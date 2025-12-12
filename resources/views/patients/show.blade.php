<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $patient->full_name }}
            </h2>
            <div class="flex items-center gap-2">
                <a class="text-sm text-indigo-600 hover:underline" href="{{ route('patients.files.index', $patient) }}">{{ __('Files') }}</a>
                @can('update', $patient)
                    <a class="text-sm text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-2 rounded" href="{{ route('patients.edit', $patient) }}">{{ __('Edit') }}</a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">{{ __('MRN') }}:</span> {{ $patient->medical_record_number }}</div>
                    <div><span class="text-gray-500">{{ __('Gender') }}:</span> {{ ucfirst($patient->gender) }}</div>
                    <div><span class="text-gray-500">{{ __('Age') }}:</span> {{ $patient->age }}</div>
                    <div><span class="text-gray-500">{{ __('Date of Birth') }}:</span> {{ optional($patient->date_of_birth)->format('Y-m-d') }}</div>
                    <div><span class="text-gray-500">{{ __('Phone') }}:</span> {{ $patient->phone }}</div>
                    <div><span class="text-gray-500">{{ __('Email') }}:</span> {{ $patient->email }}</div>
                    <div class="md:col-span-2"><span class="text-gray-500">{{ __('Address') }}:</span> {{ $patient->address }}</div>
                    <div class="md:col-span-2"><span class="text-gray-500">{{ __('Notes') }}:</span> {{ $patient->notes }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold">{{ __('Diagnoses') }}</h3>
                    </div>

                    @if (auth()->user()->hasRole('Doctor'))
                        <form method="POST" action="{{ route('patients.diagnoses.store', $patient) }}" class="space-y-2 mb-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <x-text-input name="condition" class="w-full" placeholder="{{ __('Condition') }}" />
                                <x-text-input name="diagnosed_at" type="date" class="w-full" />
                            </div>
                            <textarea name="notes" class="w-full border-gray-300 rounded" rows="2" placeholder="{{ __('Notes') }}"></textarea>
                            <x-primary-button>{{ __('Add') }}</x-primary-button>
                        </form>
                    @endif

                    <ul class="space-y-2 text-sm">
                        @forelse ($patient->diagnoses as $diagnosis)
                            <li class="border rounded p-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-medium">{{ $diagnosis->condition }}</div>
                                        <div class="text-gray-500">{{ $diagnosis->diagnosed_at->format('Y-m-d') }}</div>
                                    </div>
                                    @can('delete', $diagnosis)
                                        <form method="POST" action="{{ route('diagnoses.destroy', $diagnosis) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline" type="submit">{{ __('Delete') }}</button>
                                        </form>
                                    @endcan
                                </div>
                                @if ($diagnosis->notes)
                                    <div class="mt-2 text-gray-700">{{ $diagnosis->notes }}</div>
                                @endif
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No diagnoses recorded.') }}</li>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-white shadow sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold">{{ __('Prescriptions') }}</h3>
                    </div>

                    @if (auth()->user()->hasRole('Doctor'))
                        <form method="POST" action="{{ route('patients.prescriptions.store', $patient) }}" class="space-y-2 mb-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <x-text-input name="medication" class="w-full" placeholder="{{ __('Medication') }}" />
                                <x-text-input name="prescribed_at" type="date" class="w-full" />
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <x-text-input name="dosage" class="w-full" placeholder="{{ __('Dosage') }}" />
                                <x-text-input name="duration" class="w-full" placeholder="{{ __('Duration') }}" />
                            </div>
                            <textarea name="instructions" class="w-full border-gray-300 rounded" rows="2" placeholder="{{ __('Instructions') }}"></textarea>
                            <x-primary-button>{{ __('Add') }}</x-primary-button>
                        </form>
                    @endif

                    <ul class="space-y-2 text-sm">
                        @forelse ($patient->prescriptions as $prescription)
                            <li class="border rounded p-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-medium">{{ $prescription->medication }}</div>
                                        <div class="text-gray-500">{{ $prescription->prescribed_at->format('Y-m-d') }}</div>
                                        <div class="text-gray-600">{{ $prescription->dosage }} {{ $prescription->duration ? ' · '.$prescription->duration : '' }}</div>
                                    </div>
                                    @can('delete', $prescription)
                                        <form method="POST" action="{{ route('prescriptions.destroy', $prescription) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline" type="submit">{{ __('Delete') }}</button>
                                        </form>
                                    @endcan
                                </div>
                                @if ($prescription->instructions)
                                    <div class="mt-2 text-gray-700">{{ $prescription->instructions }}</div>
                                @endif
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No prescriptions recorded.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-2">{{ __('Appointments') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2">{{ __('Start') }}</th>
                                    <th class="py-2">{{ __('Doctor') }}</th>
                                    <th class="py-2">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($patient->appointments as $appointment)
                                    <tr class="border-b">
                                        <td class="py-2">{{ $appointment->scheduled_start->format('Y-m-d H:i') }}</td>
                                        <td class="py-2">{{ $appointment->doctor->name ?? '' }}</td>
                                        <td class="py-2">{{ ucfirst($appointment->status) }}</td>
                                    </tr>
                                @empty
                                    <tr><td class="py-4 text-gray-500" colspan="3">{{ __('No appointments.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-2">{{ __('Surgeries') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2">{{ __('Date') }}</th>
                                    <th class="py-2">{{ __('Type') }}</th>
                                    <th class="py-2">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($patient->surgeries as $surgery)
                                    <tr class="border-b">
                                        <td class="py-2">{{ $surgery->surgery_date->format('Y-m-d') }}</td>
                                        <td class="py-2">
                                            <a class="text-indigo-600 hover:underline" href="{{ route('surgeries.show', $surgery) }}">{{ $surgery->surgery_type }}</a>
                                        </td>
                                        <td class="py-2">{{ ucfirst(str_replace('_', ' ', $surgery->recovery_status)) }}</td>
                                    </tr>
                                @empty
                                    <tr><td class="py-4 text-gray-500" colspan="3">{{ __('No surgeries.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold">{{ __('Billing') }}</h3>
                    <a class="text-sm text-indigo-600 hover:underline" href="{{ route('invoices.create', ['patient_id' => $patient->id]) }}">{{ __('New Invoice') }}</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="py-2">{{ __('Number') }}</th>
                                <th class="py-2">{{ __('Issue Date') }}</th>
                                <th class="py-2">{{ __('Total') }}</th>
                                <th class="py-2">{{ __('Balance') }}</th>
                                <th class="py-2">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($patient->invoices as $invoice)
                                <tr class="border-b">
                                    <td class="py-2"><a class="text-indigo-600 hover:underline" href="{{ route('invoices.show', $invoice) }}">{{ $invoice->number }}</a></td>
                                    <td class="py-2">{{ $invoice->issue_date->format('Y-m-d') }}</td>
                                    <td class="py-2">{{ number_format($invoice->total, 2) }}</td>
                                    <td class="py-2">{{ number_format($invoice->balance_due, 2) }}</td>
                                    <td class="py-2">{{ ucfirst($invoice->status) }}</td>
                                </tr>
                            @empty
                                <tr><td class="py-4 text-gray-500" colspan="5">{{ __('No invoices.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
