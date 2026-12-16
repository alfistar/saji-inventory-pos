<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    private const ASSIGNABLE_ROLES = [
        User::ROLE_SUPERVISOR => 'Supervisor',
        User::ROLE_STAFF_KITCHEN => 'Staf Kitchen',
        User::ROLE_KASIR => 'Kasir',
    ];

    public function index(Request $request): View
    {
        $query = User::whereIn('role', array_keys(self::ASSIGNABLE_ROLES));

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('username', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('role') && array_key_exists($request->input('role'), self::ASSIGNABLE_ROLES)) {
            $query->where('role', $request->input('role'));
        }

        $employees = $query->orderBy('name')->paginate(10)->withQueryString();
        $canManageEmployees = Auth::user()?->role === User::ROLE_SUPERVISOR;
        $waMessage = $canManageEmployees ? session('wa_message') : null;
        $waEmployee = $canManageEmployees ? session('wa_employee') : null;

        return view('employees.index', [
            'employees' => $employees,
            'roleOptions' => self::ASSIGNABLE_ROLES,
            'canManageEmployees' => $canManageEmployees,
            'waMessage' => $waMessage,
            'waEmployee' => $waEmployee,
        ]);
    }

    public function create(): View
    {
        $this->ensureSupervisor();

        return view('employees.create', [
            'roleOptions' => self::ASSIGNABLE_ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureSupervisor();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'role' => ['required', 'string', Rule::in(array_keys(self::ASSIGNABLE_ROLES))],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $name = trim($validated['name']);
        $username = trim($validated['username']);
        $plainPassword = $validated['password'];
        $role = $validated['role'];
        $isActive = $request->boolean('is_active', true);

        $employee = User::create([
            'name' => $name,
            'username' => $username,
            'password' => Hash::make($plainPassword),
            'role' => $role,
            'is_active' => $isActive,
        ]);

        $waText = $this->buildWaMessage(
            name: $name,
            username: $username,
            password: $plainPassword,
            roleLabel: self::ASSIGNABLE_ROLES[$role] ?? $role,
            isActive: $isActive
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Akun karyawan berhasil dibuat. Silakan salin format pesan WhatsApp di bawah.')
            ->with('wa_message', $waText)
            ->with('wa_employee', $employee->name);
    }

    public function edit(User $employee): View
    {
        $this->ensureSupervisor();
        abort_unless(in_array($employee->role, array_keys(self::ASSIGNABLE_ROLES), true), 404);

        return view('employees.edit', [
            'employee' => $employee,
            'roleOptions' => self::ASSIGNABLE_ROLES,
        ]);
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        $this->ensureSupervisor();
        abort_unless(in_array($employee->role, array_keys(self::ASSIGNABLE_ROLES), true), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($employee->id)],
            'password' => ['nullable', 'string', 'min:6', 'max:100'],
            'role' => ['required', 'string', Rule::in(array_keys(self::ASSIGNABLE_ROLES))],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $name = trim($validated['name']);
        $username = trim($validated['username']);
        $role = $validated['role'];
        $isActive = $request->boolean('is_active', false);
        $plainPassword = ! empty($validated['password']) ? $validated['password'] : null;

        $payload = [
            'name' => $name,
            'username' => $username,
            'role' => $role,
            'is_active' => $isActive,
        ];

        if ($plainPassword !== null) {
            $payload['password'] = Hash::make($plainPassword);
        }

        $employee->update($payload);

        $waText = $this->buildWaMessage(
            name: $name,
            username: $username,
            password: $plainPassword ?? '(password tidak diubah)',
            roleLabel: self::ASSIGNABLE_ROLES[$role] ?? $role,
            isActive: $isActive
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data & akun karyawan berhasil diperbarui.')
            ->with('wa_message', $waText)
            ->with('wa_employee', $employee->name);
    }

    public function waTemplate(User $employee): RedirectResponse
    {
        $this->ensureSupervisor();
        abort_unless(in_array($employee->role, array_keys(self::ASSIGNABLE_ROLES), true), 404);

        $waText = $this->buildWaMessage(
            name: $employee->name,
            username: $employee->username,
            password: '(gunakan password akun yang terdaftar / reset via Edit)',
            roleLabel: self::ASSIGNABLE_ROLES[$employee->role] ?? $employee->role_label,
            isActive: (bool) $employee->is_active
        );

        return redirect()
            ->route('employees.index')
            ->with('wa_message', $waText)
            ->with('wa_employee', $employee->name);
    }

    public function destroy(Request $request, User $employee): RedirectResponse
    {
        $this->ensureSupervisor();
        abort_unless(in_array($employee->role, array_keys(self::ASSIGNABLE_ROLES), true), 404);

        if (Auth::id() === $employee->id) {
            return back()->with('error', 'Akun yang sedang dipakai login tidak dapat dihapus.');
        }

        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }

    private function ensureSupervisor(): void
    {
        if (Auth::user()?->role !== User::ROLE_SUPERVISOR) {
            abort(403, 'Akses kelola data karyawan hanya untuk Supervisor.');
        }
    }

    private function buildWaMessage(
        string $name,
        string $username,
        string $password,
        string $roleLabel,
        bool $isActive
    ): string {
        $statusText = $isActive ? 'Aktif' : 'Nonaktif';

        return implode("\n", [
            'Halo ' . $name . ',',
            'Akun operasional SAJI kamu sudah disiapkan:',
            '- Peran : ' . $roleLabel,
            '- Username : ' . $username,
            '- Password : ' . $password,
            '- Status Akun : ' . $statusText,
            'Silakan login langsung di perangkat/komputer operasional resto saat bertugas.',
        ]);
    }
}