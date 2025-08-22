<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileService
{
    /**
     * @var UserRepository
     */
    protected UserRepository $userRepository;

    /**
     * ProfileService constructor.
     *
     * @param UserRepository $userRepository
     */
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * ユーザープロフィールを更新します。
     *
     * @param User $user
     * @param array $data
     * @return User
     */
    public function updateProfile(User $user, array $data): User
    {
        return $this->userRepository->update($user, $data);
    }

    /**
     * ユーザーアカウントを削除します。
     *
     * @param User $user
     * @param string $password
     * @return void
     * @throws ValidationException
     */
    public function deleteAccount(User $user, string $password): void
    {
        if (!Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        Auth::logout();

        $this->userRepository->delete($user);

        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
