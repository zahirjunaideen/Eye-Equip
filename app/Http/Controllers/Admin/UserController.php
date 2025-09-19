<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Mail\NewCustomerWelcomeMail;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function create()
    {
        return view('admin.users.create'); // create this blade file
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string',
    //         'email' => 'required|email|unique:users',
    //         'password' => 'required|string|confirmed',
    //     ]);

    //     // Create the user and store it in $user variable
    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'role' => 'customer',
    //         'password' => Hash::make($request->password),
    //     ]);

    //     // // ✅ Send welcome email
    //     // try {
    //     //     Mail::to($user->email)->send(new NewCustomerWelcomeMail($user));
    //     // } catch (\Exception $e) {
    //     //     // Optionally log the error or flash message
    //     //     return redirect()->back()->with('error', 'User created but email not sent: ' . $e->getMessage());
    //     // }

    //     return redirect()->route('admin.users.create')->with('success', 'Customer added!');
    // }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|confirmed',
        ]);

        // Store plain password temporarily for email (don't save this)
        $plainPassword = $request->password;

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'customer',
            'password' => Hash::make($plainPassword),
        ]);

        // 📧 Send welcome email using native PHP mail()
        $to = $user->email;
        $subject = "Welcome to Eye-Equip | Your Account Details";
        $message = "
            <html>
            <head>
                <title>Welcome to Eye-Equip</title>
            </head>
            <body style=\"font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\">
                <div style=\"background-color: #ffffff; padding: 20px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\">
                    <h2 style=\"color: #1d4ed8;\">Welcome, {$user->name}!</h2>
                    <p>We’re excited to have you on board. Your account has been created.</p>

                    <h4 style=\"margin-top: 20px;\">Login Credentials:</h4>
                    <ul style=\"font-size: 14px; color: #333;\">
                        <li><strong>Username:</strong> {$user->email}</li>
                        <li><strong>Password:</strong> {$plainPassword}</li>
                    </ul>

                    <p style=\"margin-top: 20px;\">You can now log in to the portal and start using your account.</p>

                    <p style=\"margin-top: 10px;\">
                        <a href=\"https://order.eye-equip.com/\" target=\"_blank\" style=\"display: inline-block; padding: 10px 20px; background-color: #1d4ed8; color: #ffffff; text-decoration: none; border-radius: 4px; font-weight: bold;\">
                            Login to Your Account
                        </a>
                    </p>

                    <p style=\"font-size: 14px; color: #666; margin-top: 30px;\">Regards,<br><strong>Eye-Equip Team</strong></p>
                </div>
            </body>
            </html>
        ";
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: Eye-Equip Ordering Portal <no-reply@eye-equip.com>\r\n";

        // Send email
        @mail($to, $subject, $message, $headers);

        return redirect()->route('admin.users.create')->with('success', 'Customer added!');
    }
}