tahap 1 :

tabel

model

controller

route

navigasi



card :

header 	index blade (kategori, item, transaksi)



count di card :

route



seeder :

php artisan make:seeder CategorySeeder

database/factories/CategoryFactory.php

DatabaseSeeder.php

php artisan migrate:fresh --seed

php artisan db:seed



buat proyek laravel :

composer create-project laravel/laravel nama\_proyek



atur env :

ubah -> db\_connection, db\_database



autentikasi :

composer require laravel/breeze --dev

php artisan breeze:install



front end :

npm run install

npm run dev



back end :

php artisan migrate

php artisan serve



membuat migration, model, dan controller:

php artisan make:model nama\_model -mcr



cara membuat kolom di tabel :

$table->tipe\_data('nama\_kolom');



foreign id :

$table->foreignId('nama\_kolom')->constrained('nama\_tabel\_tujuan')->onDelete('cascade');



$casts :

mengubah tipe data datetime dari database jadi format yang lebih enak dipakai di PHP



bulat -> garis tiga :

public function nama\_tabel\_tujuan()

{

&#x09;return $this->hasMany(nama\_tabel::class);

}



garis tiga -> bulat :

public function nama\_tabel\_tujuan()

{

&#x09;return $this->belongsTo(nama\_model::class);

}



routes :

Route::resource('nama\_tabel', nama\_controllernya::class);



nav :

navigation

dashboard

categories

items

transactions



card :

web

dashboard



kategori \& item :

index blade





tahap 2 :

implementasi login

buat controller

mengubungkan route ke controller

implementasi crud kategori \& item

dashboard dinamis

implementasi keranjang

validasi stok

implementasi pembayaran

implementasi history

implementasi struk

implementasi notifikasi

testing semua fitur

membuat laporan eksekusi



langkah" ku :

migrasi -> model, controller, routes

