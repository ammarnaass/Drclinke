<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateStaffRequest;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:Admin']);
    }

    public function index(Request $request)
    {
        $query = User::query()->with(['roles', 'staffProfile'])->orderBy('name');

        if ($role = $request->string('role')->toString()) {
            $query->role($role);
        }

        $staff = $query->paginate(20)->withQueryString();

        return view('staff.index', [
            'staff' => $staff,
        ]);
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(UpdateStaffRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'] ?? 'password'),
        ]);

        $user->syncRoles([$data['role']]);

        if ($data['role'] !== 'Patient') {
            $profileData = $data['staff_profile'] ?? [];

            StaffProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'staff_type' => $profileData['staff_type'] ?? 'receptionist',
                    'phone' => $profileData['phone'] ?? null,
                    'specialization' => $profileData['specialization'] ?? null,
                    'working_hours' => $profileData['working_hours'] ?? null,
                    'biography' => $profileData['biography'] ?? null,
                    'active' => $profileData['active'] ?? true,
                ],
            );
        }

        return redirect()->route('staff.index')->with('success', __('Staff member created successfully.'));
    }

    public function show(User $staff)
    {
        return redirect()->route('staff.edit', $staff);
    }

    public function edit(User $staff)
    {
        $staff->load(['roles', 'staffProfile']);

        return view('staff.edit', [
            'staffMember' => $staff,
        ]);
    }

    public function update(UpdateStaffRequest $request, User $staff)
    {
        $data = $request->validated();

        $staff->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if (! empty($data['password'])) {
            $staff->update(['password' => Hash::make($data['password'])]);
        }

        $staff->syncRoles([$data['role']]);

        if ($data['role'] !== 'Patient') {
            $profileData = $data['staff_profile'] ?? [];

            StaffProfile::updateOrCreate(
                ['user_id' => $staff->id],
                [
                    'staff_type' => $profileData['staff_type'] ?? 'receptionist',
                    'phone' => $profileData['phone'] ?? null,
                    'specialization' => $profileData['specialization'] ?? null,
                    'working_hours' => $profileData['working_hours'] ?? null,
                    'biography' => $profileData['biography'] ?? null,
                    'active' => $profileData['active'] ?? true,
                ],
            );
        } else {
            $staff->staffProfile()?->delete();
        }

        return redirect()->route('staff.index')->with('success', __('Staff member updated successfully.'));
    }

    public function destroy(User $staff)
    {
        $staff->delete();

        return redirect()->route('staff.index')->with('success', __('Staff member deleted successfully.'));
    }
}
