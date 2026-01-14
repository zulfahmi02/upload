<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-admin
                            {email : Email address for the admin user}
                            {password : Password for the admin user}
                            {--name= : Full name of the admin user}
                            {--company= : Company name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user with properly hashed password';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $password = $this->argument('password');
        $name = $this->option('name') ?: 'Admin';
        $company = $this->option('company') ?: 'Lintas Jaringan Nusantara';

        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            $this->error("User with email {$email} already exists!");

            if ($this->confirm('Do you want to update the password for this user?')) {
                $user = User::where('email', $email)->first();
                $user->update([
                    'password' => Hash::make($password),
                    'name' => $name,
                    'company_name' => $company,
                ]);

                $this->info("Password updated successfully for {$email}");
                $this->displayUserInfo($user, $password);
                return Command::SUCCESS;
            }

            return Command::FAILURE;
        }

        // Create new user using Eloquent
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'company_name' => $company,
            'company_location' => 'Pangatikan',
            'theme' => 'light',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->info("Admin user created successfully!");
        $this->displayUserInfo($user, $password);

        return Command::SUCCESS;
    }

    private function displayUserInfo($user, $plainPassword)
    {
        $this->newLine();
        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->line("  <fg=green>USER CREDENTIALS</>");
        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->line("  Name     : <fg=cyan>{$user->name}</>");
        $this->line("  Email    : <fg=cyan>{$user->email}</>");
        $this->line("  Password : <fg=cyan>{$plainPassword}</>");
        $this->line("  Role     : <fg=cyan>{$user->role}</>");
        $this->line("  Company  : <fg=cyan>{$user->company_name}</>");
        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->newLine();
        $this->info("You can now login with these credentials!");
    }
}
