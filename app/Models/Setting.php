<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key'; public $incrementing = false; protected $keyType = 'string'; protected $guarded = [];
    public static function get(string $key, $default = null) { return static::find($key)?->value ?? $default; }
    public static function whatsapp(): \App\Services\WhatsAppService { return new \App\Services\WhatsAppService(static::get('whatsapp_number'), config('abf.whatsapp_number')); }
}
