<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'eclipse:admin {email : Email нового администратора} {name=Администратор : Отображаемое имя}';
    protected $description = 'Создаёт администратора с безопасно захэшированным паролем';

    public function handle(): int
    {
        $password = $this->secret('Придумайте пароль (минимум 8 символов, буквы и цифры)');
        $confirmation = $this->secret('Повторите пароль');

        $validator = Validator::make([
            'email' => $this->argument('email'),
            'name' => $this->argument('name'),
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'email' => ['required', 'email', 'unique:users,email'],
            'name' => ['required', 'string', 'min:2', 'max:60'],
            'password' => ['required', 'min:8', 'confirmed', 'regex:/[A-Za-zА-Яа-яЁё]/', 'regex:/[0-9]/'],
        ]);

        if ($validator->fails()) {
            collect($validator->errors()->all())->each(fn (string $error) => $this->error($error));
            return self::FAILURE;
        }

        User::create([
            'name' => $this->argument('name'),
            'email' => $this->argument('email'),
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info('Администратор успешно создан.');
        return self::SUCCESS;
    }
}
