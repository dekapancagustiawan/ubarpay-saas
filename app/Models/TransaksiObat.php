<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use App\Traits\HasApotek;

class TransaksiObat extends Model
{
    use HasFactory, HasApotek;

    protected $fillable = [
        'obat_id', 'stok_id', 'id_transaksi', 'tipe', 'jumlah', 'keterangan', 'user_id', 'harga_satuan', 'total_harga', 'customer_id', 'metode_pembayaran_id', 'no_kartu'
    ];

    protected $casts = [
        'no_kartu' => 'encrypted'
    ];

    public function metodePembayaran()
    {
        return $this->belongsTo(MetodePembayaran::class, 'metode_pembayaran_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }

    public function stok()
    {
        return $this->belongsTo(Stok::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getGrafikPenjualanHarian($tanggalMulai, $tanggalSelesai)
    {
        try {
            return TransaksiObat::select(
                    DB::raw('DATE(created_at) as tanggal'),
                    DB::raw('SUM(total_harga) as total')
                )
                ->where('tipe', 'keluar')
                ->whereBetween('created_at', [$tanggalMulai, $tanggalSelesai])
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'ASC')
                ->get();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public static function getGrafikPembelianHarian($tanggalMulai, $tanggalSelesai)
    {
        try {
            return TransaksiObat::select(
                    DB::raw('DATE(created_at) as tanggal'),
                    DB::raw('SUM(total_harga) as total')
                )
                ->where('tipe', 'masuk')  // PEMBELIAN
                ->whereBetween('created_at', [$tanggalMulai, $tanggalSelesai])
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'ASC')
                ->get();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public static function getHarian($tanggalMulai, $tanggalSelesai)
    {
        try {
            return DB::table('transaksi_obats as t')
                ->join('stoks as o', 'o.id', '=', 't.stok_id')
                ->select(
                    DB::raw('DATE(t.created_at) as tanggal'),
                    DB::raw('SUM((t.harga_satuan - o.harga_beli) * t.jumlah) as total')
                )
                ->where('t.tipe', 'keluar')
                ->where('t.apotek_id', app(\App\Services\ApotekContext::class)->getApotekId())
                ->whereBetween(DB::raw('DATE(t.created_at)'), [$tanggalMulai, $tanggalSelesai])
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'ASC')
                ->get();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public static function getBulanan()
    {
        try {
            return DB::table('transaksi_obats as t')
            ->join('stoks as o', 'o.id', '=', 't.stok_id')
            ->select(
                DB::raw("TO_CHAR(t.created_at, 'YYYY-MM') as bulan"),
                DB::raw('SUM((t.harga_satuan - o.harga_beli) * t.jumlah) as total')
            )
            ->where('t.tipe', 'keluar')
            ->where('t.apotek_id', app(\App\Services\ApotekContext::class)->getApotekId())
            ->where('t.created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('bulan')
            ->orderBy('bulan', 'ASC')
            ->get();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public static function getPerObat()
    {
        try {
            return DB::table('transaksi_obats as t')
            ->join('stoks as o', 'o.id', '=', 't.stok_id')
            ->join('obats', 'obats.id', '=', 't.obat_id')
            ->select(
                'obats.nama as obat',
                DB::raw('SUM((t.harga_satuan - o.harga_beli) * t.jumlah) as total')
            )
            ->where('t.tipe', 'keluar')
            ->where('t.apotek_id', app(\App\Services\ApotekContext::class)->getApotekId())
            ->groupBy('obats.nama')
            ->orderBy('total', 'DESC')
            ->limit(10)
            ->get();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public static function getTransaksi()
    {
        $datas = array();
        try {
            $datas = DB::table('transaksi_obats')
            ->select(
                'id_transaksi',
                'customer_id',
                'metode_pembayaran_id',
                'status',
                DB::raw('SUM(total_harga) as total_harga'),
                DB::raw('MAX(created_at) as tanggal')
            )
            ->where('tipe', 'keluar')
            ->where('apotek_id', app(\App\Services\ApotekContext::class)->getApotekId())
            ->groupBy(
                'id_transaksi',
                'customer_id',
                'metode_pembayaran_id',
                'status'
            )
            ->orderBy('tanggal', 'desc')
            ->get();
    
            return $datas;
        } catch (\Throwable $th) {
            //throw $th;
        }
    } 

    public static function getById($id_transaksi)
    {
        try {
            $items = DB::table('transaksi_obats')
            ->select('metode_pembayaran.nama as nama_metode_pembayaran', 'transaksi_obats.*')
            ->join('metode_pembayaran', 'metode_pembayaran.id', 'transaksi_obats.metode_pembayaran_id')
            ->where('transaksi_obats.id_transaksi', $id_transaksi)
            ->where('transaksi_obats.apotek_id', app(\App\Services\ApotekContext::class)->getApotekId())
            ->get();

            return $items;
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
