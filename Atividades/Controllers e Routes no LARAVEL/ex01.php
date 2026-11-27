
<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class ClienteController extends Controller
{
    public function contratosPorAno(int $cliente, int $ano): JsonResponse
    {
        return response()->json([
            'cliente' => $cliente,
            'ano' => $ano,
            'contratos' => [
                ['numero' => 1, 'valor' => 1500],
                ['numero' => 2, 'valor' => 2500]
            ]
        ]);
    }
}
