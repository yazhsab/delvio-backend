<?php

namespace App\Livewire\Auth;

use App\Livewire\BaseLivewireComponent;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginLivewire extends BaseLivewireComponent
{
    public $email;
    public $password;
    public $remember = false;

    protected $rules = [
        "email" => "required|email|exists:users",
        "password" => "required|string",
    ];

    protected $messages = [
        "email.exists" => "Email not associated with any account"
    ];

    public function loadAccount(int $type = 0)
    {
        if ($type == 0) {
            $this->email = "admin@demo.app";
        } else if ($type == 1) {
            $this->email = "manager.food@demo.app";
        } else if ($type == 2) {
            $this->email = "manager.courier@demo.app";
        } else {
            $this->email = "customer@demo.app";
        }
        $this->password = "password";
    }

    public function login()
    {


        $this->validate();

        //
        $user = User::where('email', $this->email)->first();

        if ($user->hasAnyRole('client', 'driver')) {
            $this->showErrorAlert("Unauthorized Access");
            return;
        }

        if (Hash::check($this->password, $user->password) && Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            //
            $user->syncFCMToken($this->fcmToken);
            return redirect()->route('dashboard');
        } else {
            $this->showErrorAlert("Invalid Credentials. Please check your credentials and try again");
        }
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.auth');
    }
}
