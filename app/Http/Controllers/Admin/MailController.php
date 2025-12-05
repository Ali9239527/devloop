<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\AllUsersMail;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class MailController extends Controller
{

    public function index()
    {
        return view('admin.module.announcement.index');
    }
    public function mail(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $subject = $request->input('subject');
        $message = $request->input('message');
        $users = User::all();

        foreach ($users as $user) {
            Mail::to($user->email)->send(new AllUsersMail($subject, $message, $user));
        }

        return redirect()->back()->with('success', 'Email sent to all users successfully.');
    }
}
