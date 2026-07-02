<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $guarded = [];

    public static function log($action, $category, $details, $status = 'info')
    {
        $user = auth()->user();
        
        $userId = $user ? $user->id : null;
        $username = $user ? $user->nama_lengkap : 'System Bot';
        $userRole = $user ? ($user->peran === 'owner' ? 'Owner' : ($user->peran === 'admin' ? 'Admin' : 'Warga')) : 'Sistem';

        return self::create([
            'user_id' => $userId,
            'username' => $username,
            'user_role' => $userRole,
            'action' => $action,
            'category' => $category,
            'details' => $details,
            'status' => $status,
        ]);
    }
}
