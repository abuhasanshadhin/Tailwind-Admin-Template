<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AccountSettingController extends Controller
{
    public function accountInfo()
    {
        $user = Auth::guard('admin')->user();

        return new JsonResponse($user);
    }

    public function updateAccountInfo(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('admins')->ignore($admin->id),
            ],
            'image' => 'nullable',
        ]);

        try {
            $newImages = [];
            $existingImages = [];

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $data['image'] = $image->storeImage('admin_images');
                $newImages[] = $data['image'];
                push_non_empty($existingImages, data_get($admin, 'image'));
            }

            $admin->update($data);
            Storage::delete($existingImages);

            return new JsonResponse(['message' => 'Account information updated successfully.']);
        } catch (Exception $e) {
            Storage::delete($newImages);
            throw $e;
        }
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|max:20',
            'confirm_password' => 'required|string|confirmed:new_password',
        ]);

        $admin = Auth::guard('admin')->user();

        if (!Hash::check($data['current_password'], $admin->password)) {
            return new JsonResponse(['message' => 'Current password does not matched.'], 400);
        }

        $admin->update(['password' => bcrypt($data['confirm_password'])]);

        return new JsonResponse(['message' => 'Password updated successfully.']);
    }
}
