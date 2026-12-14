<?php

return [
    /*
    | Ongkos jemput barang per kilometer (metode serah "jemput").
    */
    'ongkos_jemput_per_km' => (float) env('UNITIP_ONGKOS_JEMPUT_PER_KM', 2000),

    /*
    | Pengali harga harian untuk denda keterlambatan pengambilan.
    | Denda = hari terlambat x total harga per hari x faktor.
    */
    'faktor_denda' => (float) env('UNITIP_FAKTOR_DENDA', 1.5),

    /*
    | Metode pembayaran yang diterima.
    */
    'metode_pembayaran' => ['transfer', 'qris', 'tunai'],
];
