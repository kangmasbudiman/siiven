<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\StockBarang;

class SplitStockBarangsIntoUnits extends Migration
{
    private const UNIQUE_INDEX = 'stock_barangs_nomor_inventaris_unique';

    /**
     * Ubah baris batch (jumlah > 1) menjadi satu baris per unit fisik.
     * Nomor inventaris lama dipakai sebagai prefix dengan suffix -01, -02, ...
     */
    public function up()
    {
        DB::transaction(function () {
            StockBarang::where('jumlah', '>', 1)
                ->orderBy('id')
                ->chunkById(100, function ($batch) {
                    foreach ($batch as $row) {
                        $base = trim((string) $row->nomorInventaris);
                        if ($base === '') {
                            $base = 'UNIT-' . $row->id;
                        }

                        $total = (int) $row->jumlah;
                        $attributes = $row->getAttributes();
                        unset($attributes['id']);
                        $attributes['jumlah'] = 1;
                        $attributes['created_at'] = $row->created_at;
                        $attributes['updated_at'] = date('Y-m-d H:i:s');

                        for ($i = 1; $i <= $total; $i++) {
                            $attributes['nomorInventaris'] = StockBarang::nomorUnit($base, $i);

                            if ($i === 1) {
                                DB::table('stock_barangs')->where('id', $row->id)->update($attributes);
                            } else {
                                DB::table('stock_barangs')->insert($attributes);
                            }
                        }
                    }
                });
        });

        $duplikat = DB::table('stock_barangs')
            ->select('nomorInventaris', DB::raw('COUNT(*) as total'))
            ->groupBy('nomorInventaris')
            ->having('total', '>', 1)
            ->first();

        $sudahAdaIndex = collect(DB::select('SHOW INDEX FROM stock_barangs'))
            ->contains('Key_name', self::UNIQUE_INDEX);

        if (!$duplikat && !$sudahAdaIndex) {
            Schema::table('stock_barangs', function (Blueprint $table) {
                $table->unique('nomorInventaris', self::UNIQUE_INDEX);
            });
        }
    }

    /**
     * Pemisahan batch tidak bisa dibatalkan dengan aman karena identitas unit
     * sudah tersebar ke QR, perawatan, dan laporan.
     */
    public function down()
    {
        throw new \RuntimeException(
            'Migrasi pemisahan unit tidak bisa di-rollback. Pulihkan dari backup database jika diperlukan.'
        );
    }
}
