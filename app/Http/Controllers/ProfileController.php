<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.image' => 'ছবির ফাইল দিন (JPG, PNG বা WebP)।',
            'photo.max' => 'ছবি সর্বোচ্চ ২ MB হতে পারবে।',
        ]);

        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? null;

        if ($request->hasFile('photo')) {
            \App\Models\User::ensureAvatarColumn();
            $dir = public_path('uploads/avatars');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $name = $user->id . '-' . Str::random(16) . '.jpg';
            $this->saveSquarePhoto($request->file('photo')->getRealPath(), $dir . '/' . $name);
            if ($user->avatar && file_exists(public_path($user->avatar))) {
                @unlink(public_path($user->avatar));
            }
            $user->avatar = 'uploads/avatars/' . $name;
        }
        $user->save();

        return back()->with('success', 'প্রোফাইল সেভ হয়েছে।');
    }

    public function removePhoto(Request $request)
    {
        $user = $request->user();
        \App\Models\User::ensureAvatarColumn();
        if ($user->avatar && file_exists(public_path($user->avatar))) {
            @unlink(public_path($user->avatar));
        }
        $user->avatar = null;
        $user->save();
        return back()->with('success', 'প্রোফাইল ছবি মুছে ফেলা হয়েছে।');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'বর্তমান পাসওয়ার্ড মেলেনি।',
            'password.confirmed' => 'নতুন পাসওয়ার্ড দুইবার একরকম হয়নি।',
            'password.min' => 'নতুন পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
        ]);
        $request->user()->forceFill(['password' => Hash::make($request->password)])->save();
        return back()->with('success', 'পাসওয়ার্ড বদলে গেছে। পরেরবার নতুন পাসওয়ার্ড দিয়ে লগইন করুন।');
    }

    /** Center-crop to a 400x400 JPEG (GD); fall back to plain copy. */
    private function saveSquarePhoto(string $src, string $dest): void
    {
        if (!extension_loaded('gd')) { copy($src, $dest); return; }
        $info = @getimagesize($src);
        $img = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($src),
            IMAGETYPE_PNG => @imagecreatefrompng($src),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false,
            default => false,
        };
        if (!$img) { copy($src, $dest); return; }
        $w = imagesx($img); $h = imagesy($img); $side = min($w, $h);
        $out = imagecreatetruecolor(400, 400);
        $white = imagecolorallocate($out, 255, 255, 255);
        imagefill($out, 0, 0, $white);
        imagecopyresampled($out, $img, 0, 0, intdiv($w - $side, 2), intdiv($h - $side, 2), 400, 400, $side, $side);
        imagejpeg($out, $dest, 88);
        imagedestroy($img); imagedestroy($out);
    }
}
