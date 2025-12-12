<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Diagnosis;
use App\Models\Invoice;
use App\Models\MedicalFile;
use App\Models\Message;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Surgery;
use App\Observers\AppointmentObserver;
use App\Observers\InvoiceObserver;
use App\Observers\PatientObserver;
use App\Observers\SurgeryObserver;
use App\Policies\AppointmentPolicy;
use App\Policies\DiagnosisPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\MedicalFilePolicy;
use App\Policies\MessagePolicy;
use App\Policies\PatientPolicy;
use App\Policies\PrescriptionPolicy;
use App\Policies\SurgeryPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Patient::class, PatientPolicy::class);
        Gate::policy(Appointment::class, AppointmentPolicy::class);
        Gate::policy(Surgery::class, SurgeryPolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
        Gate::policy(MedicalFile::class, MedicalFilePolicy::class);
        Gate::policy(Message::class, MessagePolicy::class);
        Gate::policy(Diagnosis::class, DiagnosisPolicy::class);
        Gate::policy(Prescription::class, PrescriptionPolicy::class);

        Patient::observe(PatientObserver::class);
        Appointment::observe(AppointmentObserver::class);
        Surgery::observe(SurgeryObserver::class);
        Invoice::observe(InvoiceObserver::class);
    }
}
