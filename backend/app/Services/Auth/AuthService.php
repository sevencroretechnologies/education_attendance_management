<?php

namespace App\Services\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * @return array{token: string, user: User}
     */
    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['These credentials do not match our records.'],
            ]);
        }

        if (! $user->status) {
            throw new AuthenticationException('Your account has been deactivated.');
        }

        $this->assertTenantActive($user);

        $token = $user->createToken('auth', $this->abilitiesFor($user->role))->plainTextToken;

        return ['token' => $token, 'user' => $user];
    }

    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();
        if ($token !== null) {
            $token->delete();
        }
    }

    public function updateProfile(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $user->fill(array_intersect_key($data, array_flip(['name', 'email'])));
            $user->save();

            return $user->refresh();
        });
    }

    public function changePassword(User $user, string $current, string $new): void
    {
        if (! Hash::check($current, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        DB::transaction(function () use ($user, $new) {
            $user->update(['password' => $new]);
            // Revoke all other tokens for safety.
            $user->tokens()->delete();
        });
    }

    public function sendResetLink(string $email): void
    {
        Password::sendResetLink(['email' => $email]);
    }

    public function resetPassword(array $credentials): void
    {
        $status = Password::reset($credentials, function (User $user, string $password) {
            $user->update(['password' => $password]);
            $user->tokens()->delete();
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }
    }

    /**
     * Super Admin resets an institution admin's password, returning a temporary one.
     */
    public function resetInstitutionPassword(User $institutionAdmin): string
    {
        $temp = Str::password(12);

        DB::transaction(function () use ($institutionAdmin, $temp) {
            $institutionAdmin->update(['password' => $temp]);
            $institutionAdmin->tokens()->delete();
        });

        return $temp;
    }

    private function assertTenantActive(User $user): void
    {
        if ($user->role === Role::SuperAdmin) {
            return;
        }

        if ($user->institution && ! $user->institution->status) {
            throw new AuthenticationException('Your institution has been deactivated.');
        }

        if ($user->campus && ! $user->campus->status) {
            throw new AuthenticationException('Your campus has been deactivated.');
        }
    }

    /** @return array<int, string> */
    private function abilitiesFor(Role $role): array
    {
        return match ($role) {
            Role::SuperAdmin => ['institutions:*', 'institution-types:*', 'analytics:read'],
            Role::InstitutionAdmin => ['campuses:*', 'institution-data:read'],
            Role::CampusAdmin => ['campus:*'],
            Role::Faculty => ['attendance:mark', 'own:read'],
            Role::Student => ['own:read'],
        };
    }
}
