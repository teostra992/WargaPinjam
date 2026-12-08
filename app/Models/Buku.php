<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $guarded = ['id'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // Accessor aliases for Barang domain
    public function getNamaBarangAttribute()
    {
        return $this->judul_buku;
    }

    public function setNamaBarangAttribute($value)
    {
        $this->attributes['judul_buku'] = $value;
    }

    public function getMerkAttribute()
    {
        return $this->pengarang;
    }

    public function setMerkAttribute($value)
    {
        $this->attributes['pengarang'] = $value;
    }

    public function getKondisiAttribute()
    {
        return $this->penerbit;
    }

    public function setKondisiAttribute($value)
    {
        $this->attributes['penerbit'] = $value;
    }

    public function getKodeBarangAttribute()
    {
        return $this->isbn;
    }

    public function setKodeBarangAttribute($value)
    {
        $this->attributes['isbn'] = $value;
    }

    public function getTahunPengadaanAttribute()
    {
        return $this->tahun_terbit;
    }

    public function setTahunPengadaanAttribute($value)
    {
        $this->attributes['tahun_terbit'] = $value;
    }
}
