<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'fotos';
    protected $primaryKey = 'FotoID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['JudulFoto', 'DeskripsiFoto', 'TanggalUnggah', 'LokasiFile', 'AlbumID', 'UserID'];

    public function album()
    {
        return $this->belongsTo(Album::class, 'AlbumID', 'AlbumID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'id');
    }

    public function comments()
    {
        return $this->hasMany(KomentarFoto::class, 'FotoID', 'FotoID');
    }

    public function likes()
    {
        return $this->hasMany(LikeFoto::class, 'FotoID', 'FotoID');
    }
}
