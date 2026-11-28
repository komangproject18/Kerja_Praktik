<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class FotoSiswa extends Model
{
    protected $table = 'foto_siswa';

    protected $fillable = [
        'siswa_id',
        'foto',
        'mime_type',
        'ukuran',
    ];

    protected $hidden = [
        'foto',
    ];

    protected $casts = [
        'ukuran' => 'integer',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public static function simpan(
        Siswa $siswa,
        UploadedFile $file
    ): self {
        $binary = $file->get();
        $mimeType = $file->getMimeType();

        if ($binary === '' || $binary === false) {
            throw new RuntimeException(
                'File foto tidak dapat dibaca.'
            );
        }

        if (!in_array($mimeType, [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true)) {
            throw new RuntimeException(
                'Format foto tidak didukung.'
            );
        }

        return self::updateOrCreate(
            [
                'siswa_id' => $siswa->id,
            ],
            [
                'foto' => $binary,
                'mime_type' => $mimeType,
                'ukuran' => strlen($binary),
            ]
        );
    }
}
