@extends('layouts.app')

@section('title', __('Patients'))
@section('page-title', __('Patients Management'))

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-user-injured me-2"></i>{{ __('All Patients') }}</h5>
            <a href="{{ route('patients.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>{{ __('Add New Patient') }}
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="{{ __('Search by name, phone, or medical number...') }}" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="gender" class="form-select">
                    <option value="">{{ __('All Genders') }}</option>
                    <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>{{ __('Male') }}</option>
                    <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>{{ __('Female') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">{{ __('All Status') }}</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="fas fa-search me-2"></i>{{ __('Search') }}
                </button>
            </div>
        </form>
        
        @if($patients->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('Medical Number') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Age') }}</th>
                            <th>{{ __('Gender') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Last Visit') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patients as $patient)
                            <tr>
                                <td>
                                    <strong>{{ $patient->medical_number }}</strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-2">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-size: 14px;">
                                                {{ substr($patient->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <a href="{{ route('patients.show', $patient) }}" class="text-decoration-none">
                                            {{ $patient->name }}
                                        </a>
                                    </div>
                                </td>
                                <td>{{ $patient->age }} {{ __('years') }}</td>
                                <td>
                                    @if($patient->gender == 'male')
                                        <i class="fas fa-mars text-primary"></i> {{ __('Male') }}
                                    @else
                                        <i class="fas fa-venus text-danger"></i> {{ __('Female') }}
                                    @endif
                                </td>
                                <td>{{ $patient->phone }}</td>
                                <td>
                                    @if($patient->appointments->count() > 0)
                                        {{ $patient->appointments->sortByDesc('appointment_date')->first()->appointment_date->format('Y-m-d') }}
                                    @else
                                        <span class="text-muted">{{ __('No visits') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($patient->is_active)
                                        <span class="badge bg-success">{{ __('Active') }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('Inactive') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-outline-primary" title="{{ __('View') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-outline-warning" title="{{ __('Edit') }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="btn btn-sm btn-outline-success" title="{{ __('Book Appointment') }}">
                                            <i class="fas fa-calendar-plus"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $patients->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-user-injured fa-4x text-muted mb-3"></i>
                <p class="text-muted">{{ __('No patients found') }}</p>
                <a href="{{ route('patients.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>{{ __('Add First Patient') }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
