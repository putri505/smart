<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'reports';

    protected $fillable = [
        'user_id', 'title', 'category', 'content',
        'status', 'is_archived', 'tanggapan', 'ditanggapi_at',
    ];

    protected $casts = [
        'is_archived'   => 'boolean',
        'ditanggapi_at' => 'datetime',
    ];

    public function getJudulAttribute() { return $this->title; }
    public function getKategoriAttribute() { return $this->category; }
    public function getDeskripsiAttribute() { return $this->content; }

    public static function kategoriList(): array
    {
        return ['Fasilitas', 'Kebersihan', 'Keamanan', 'Akademik', 'Lainnya'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
