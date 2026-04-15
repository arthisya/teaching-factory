<?php
namespace App\Http\Controllers;

use App\Models\Prod;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('prod')->get();
        $prods = Prod::all();
        return view('admin.user', compact('users', 'prods'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'username' => 'required|string|max:100|unique:user,username',
            'password' => 'required|string|min:5',
            'level'    => 'required|integer|in:1,2,3',
            'prod_id'  => 'nullable|exists:prod,prod_id',
        ]);

        User::create([
            'username' => $request->username,
            'password' => $request->password,
            'level'    => $request->level,
            'prod_id'  => $request->prod_id,
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|max:100|unique:user,username,' . $user->user_id . ',user_id',
            'password' => 'nullable|string|min:6',
            'level'    => 'required|integer|in:1,2,3',
            'prod_id'  => 'nullable|exists:prod,prod_id',
        ]);

        $user->username = $request->username;
        if ($request->password) {
            $user->password = $request->password; // otomatis hash
        }
        $user->level   = $request->level;
        $user->prod_id = $request->prod_id;
        $user->save();

        return redirect()->back()->with('success', 'User berhasil diupdate.');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }
}
