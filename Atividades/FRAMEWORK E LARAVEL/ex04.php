php artisan tinker

config('app.timezone');

$ativo = new \App\Models\Ativo();

$ativo->toArray();