<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInventoryUnitSupport extends Migration
{
    /**
     * Kolom ini sudah ada di database produksi tetapi belum dideklarasikan di
     * migration mana pun. Tambahkan hanya jika belum ada agar instalasi bersih
     * tetap bisa menjalankan migrate tanpa error duplicate column.
     */
    public function up()
    {
        $stockColumns = [
            'nomorInventaris'   => ['string', 255],
            'nomorSeri'         => ['string', 255],
            'harga'             => ['integer'],
            'merk'              => ['string', 255],
            'type'              => ['string', 255],
            'keterangan'        => ['text'],
            'kondisiPembelian'  => ['string', 255],
            'tanggalPembelian'  => ['date'],
            'tanggalPenerimaan' => ['date'],
        ];

        foreach ($stockColumns as $column => $definition) {
            if (Schema::hasColumn('stock_barangs', $column)) {
                continue;
            }

            Schema::table('stock_barangs', function (Blueprint $table) use ($column, $definition) {
                $type = $definition[0];

                if ($type === 'string') {
                    $table->string($column, $definition[1])->nullable();
                } elseif ($type === 'integer') {
                    $table->integer($column)->nullable();
                } elseif ($type === 'text') {
                    $table->text($column)->nullable();
                } else {
                    $table->date($column)->nullable();
                }
            });
        }

        if (!Schema::hasColumn('perawatan_barangs', 'kondisi_id')) {
            Schema::table('perawatan_barangs', function (Blueprint $table) {
                $table->unsignedBigInteger('kondisi_id')->nullable()->after('status');
                $table->index('kondisi_id');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('perawatan_barangs', 'kondisi_id')) {
            Schema::table('perawatan_barangs', function (Blueprint $table) {
                $table->dropIndex(['kondisi_id']);
                $table->dropColumn('kondisi_id');
            });
        }

        foreach (['nomorInventaris', 'nomorSeri', 'harga', 'merk', 'type',
                  'keterangan', 'kondisiPembelian', 'tanggalPembelian', 'tanggalPenerimaan'] as $column) {
            if (Schema::hasColumn('stock_barangs', $column)) {
                Schema::table('stock_barangs', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
}
