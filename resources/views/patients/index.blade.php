<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Patients') }}</h2>
            @can('create', \App\Models\Patient::class)
                <a href="{{ route('patients.create') }}" class="text-sm text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-2 rounded">{{ __('New Patient') }}</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-4 rounded shadow">
                <form method="GET" class="flex gap-2">
                    <input name="q" value="{{ $search }}" class="w-full border-gray-300 rounded" placeholder="{{ __('Search name, MRN, phone, email...') }}" />
                    <button class="bg-gray-800 text-white px-4 rounded">{{ __('Search') }}</button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="py-2">{{ __('MRN') }}</th>
                                <th class="py-2">{{ __('Name') }}</th>
                                <th class="py-2">{{ __('Gender') }}</th>
                                <th class="py-2">{{ __('Age') }}</th>
                                <th class="py-2">{{ __('Phone') }}</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($patients as $patient)
                                <tr class="border-b">
                                    <td class="py-2">{{ $patient->medical_record_number }}</td>
                                    <td class="py-2">
                                        <a class="text-indigo-600 hover:underline" href="{{ route('patients.show', $patient) }}">
                                            {{ $patient->full_name }}
                                        </a>
                                    </td>
                                    <td class="py-2">{{ ucfirst($patient->gender) }}</td>
                                    <td class="py-2">{{ $patient->age }}</td>
                                    <td class="py-2">{{ $patient->phone }}</td>
                                    <td class="py-2 text-right">
                                        @can('update', $patient)
                                            <a class="text-indigo-600 hover:underline" href="{{ route('patients.edit', $patient) }}">{{ __('Edit') }}</a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">{{ $patients->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
