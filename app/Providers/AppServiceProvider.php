<?php

namespace App\Providers;

use App\Models\BatchObat;
use App\Models\Hutang;
use App\Models\Obat;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::useTailwind();

        View::composer('layouts.app', function ($view) {
            if (! Schema::hasTable('obat')) {
                $view->with('globalAlerts', [
                    'stok_menipis' => 0,
                    'segera_ed' => 0,
                    'kedaluwarsa' => 0,
                    'hutang_terlambat' => 0,
                    'total' => 0,
                ]);

                return;
            }

            $today = Carbon::today()->toDateString();
            $limit90 = Carbon::today()->addDays(90)->toDateString();

            $stokMenipis = Obat::where('status', 'Aktif')
                ->whereColumn('stok', '<=', 'minimum_stok')
                ->count();

            $segeraEd = BatchObat::query()
                ->join('detail_pembelian', 'batch_obat.id_detail_pembelian', '=', 'detail_pembelian.id_detail_pembelian')
                ->where('batch_obat.stok_batch', '>', 0)
                ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '>', $today)
                ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '<=', $limit90)
                ->count();

            $kedaluwarsa = BatchObat::query()
                ->join('detail_pembelian', 'batch_obat.id_detail_pembelian', '=', 'detail_pembelian.id_detail_pembelian')
                ->where('batch_obat.stok_batch', '>', 0)
                ->whereDate('detail_pembelian.tanggal_kedaluwarsa', '<=', $today)
                ->count();

            $hutangTerlambat = Hutang::where('status', '!=', 'Lunas')
                ->whereDate('tanggal_jatuh_tempo', '<', $today)
                ->count();

            $view->with('globalAlerts', [
                'stok_menipis' => $stokMenipis,
                'segera_ed' => $segeraEd,
                'kedaluwarsa' => $kedaluwarsa,
                'hutang_terlambat' => $hutangTerlambat,
                'total' => $stokMenipis + $segeraEd + $kedaluwarsa + $hutangTerlambat,
            ]);
        });
    }
}
