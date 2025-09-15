<?php

return [
    'nama_koperasi' => 'Koperasi Merah Putih Indonesia',
    'alamat_koperasi' => 'Jl. Merdeka No. 123, Jakarta Pusat',
    'telepon_koperasi' => '021-12345678',
    'email_koperasi' => 'info@koperasi-merahputih.co.id',
    'website_koperasi' => 'https://koperasi-merahputih.co.id',
    
    // Settings
    'adminEmail' => 'admin@koperasi-merahputih.co.id',
    'senderEmail' => 'noreply@koperasi-merahputih.co.id',
    'senderName' => 'Koperasi Merah Putih',
    
    // POS Settings
    'pajak_persen' => 10,
    'mata_uang' => 'IDR',
    'simbol_mata_uang' => 'Rp',
    
    // Financial Settings
    'bunga_simpanan_default' => 2.5,
    'bunga_pinjaman_default' => 12.0,
    'denda_keterlambatan_persen' => 2.0,
    
    // System Settings
    'items_per_page' => 20,
    'max_file_size' => 2048, // KB
    'allowed_file_types' => ['jpg', 'jpeg', 'png', 'pdf'],
    
    // Security
    'session_timeout' => 3600, // seconds
    'password_min_length' => 6,
    
    // Backup
    'backup_retention_days' => 30,
];