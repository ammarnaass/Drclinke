@extends('layouts.app')

@section('title', __('Dashboard'))
@section('page-title', __('Dashboard'))

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-2">{{ __('Total Patients') }}</h6>
                    <h2 class="mb-0 fw-bold">{{ $stats['total_patients'] }}</h2>
                    <small>{{ __('Active:') }} {{ $stats['active_patients'] }}</small>
                </div>
                <i class="fas fa-user-injured fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-2">{{ __('Today Appointments') }}</h6>
                    <h2 class="mb-0 fw-bold">{{ $stats['today_appointments'] }}</h2>
                    <small>{{ __('Upcoming:') }} {{ $stats['upcoming_appointments'] }}</small>
                </div>
                <i class="fas fa-calendar-check fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-2">{{ __('Surgeries') }}</h6>
                    <h2 class="mb-0 fw-bold">{{ $stats['pending_surgeries'] }}</h2>
                    <small>{{ __('Completed:') }} {{ $stats['completed_surgeries'] }}</small>
                </div>
                <i class="fas fa-procedures fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-2">{{ __('Revenue') }}</h6>
                    <h2 class="mb-0 fw-bold">{{ number_format($stats['total_revenue'], 0) }}</h2>
                    <small>{{ __('Pending:') }} {{ number_format($stats['pending_revenue'], 0) }} {{ __('SAR') }}</small>
                </div>
                <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>{{ __('Today Appointments') }}</h5>
            </div>
            <div class="card-body">
                @if($todayAppointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ __('Time') }}</th>
                                    <th>{{ __('Patient') }}</th>
                                    <th>{{ __('Doctor') }}</th>
                                    <th>{{ __('Type') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayAppointments as $appointment)
                                    <tr>
                                        <td>{{ $appointment->appointment_date->format('H:i') }}</td>
                                        <td>
                                            <a href="{{ route('patients.show', $appointment->patient) }}">
                                                {{ $appointment->patient->name }}
                                            </a>
                                        </td>
                                        <td>{{ $appointment->doctor->user->name }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ __($appointment->type) }}</span>
                                        </td>
                                        <td>
                                            @if($appointment->status == 'scheduled')
                                                <span class="badge bg-info">{{ __('Scheduled') }}</span>
                                            @elseif($appointment->status == 'confirmed')
                                                <span class="badge bg-primary">{{ __('Confirmed') }}</span>
                                            @elseif($appointment->status == 'completed')
                                                <span class="badge bg-success">{{ __('Completed') }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ __('Cancelled') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                        <p>{{ __('No appointments scheduled for today') }}</p>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>{{ __('Monthly Appointments') }}</h5>
            </div>
            <div class="card-body">
                <canvas id="appointmentsChart" height="80"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-procedures me-2"></i>{{ __('Upcoming Surgeries') }}</h5>
            </div>
            <div class="card-body">
                @if($upcomingSurgeries->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($upcomingSurgeries as $surgery)
                            <a href="{{ route('surgeries.show', $surgery) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $surgery->patient->name }}</h6>
                                    <small>{{ $surgery->scheduled_date->format('M d') }}</small>
                                </div>
                                <p class="mb-1 small">{{ $surgery->surgery_type }}</p>
                                <small class="text-muted">{{ $surgery->doctor->user->name }}</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-procedures fa-2x mb-2"></i>
                        <p class="small">{{ __('No upcoming surgeries') }}</p>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>{{ __('Recent Patients') }}</h5>
            </div>
            <div class="card-body">
                @if($recentPatients->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentPatients as $patient)
                            <a href="{{ route('patients.show', $patient) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            {{ substr($patient->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $patient->name }}</h6>
                                        <small class="text-muted">{{ $patient->medical_number }}</small>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-user-injured fa-2x mb-2"></i>
                        <p class="small">{{ __('No recent patients') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('appointmentsChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyAppointments->pluck('date')) !!},
                datasets: [{
                    label: '{{ __("Appointments") }}',
                    data: {!! json_encode($monthlyAppointments->pluck('count')) !!},
                    borderColor: 'rgb(102, 126, 234)',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
</script>
@endpush
