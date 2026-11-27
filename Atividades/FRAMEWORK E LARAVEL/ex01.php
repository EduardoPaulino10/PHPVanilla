
<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class AtivoController extends Controller
{
    public function setores(): JsonResponse
    {
        return response()->json([
            ['setor' => 'Usinagem', 'maquinas' => 20, 'eficiencia' => 90],
            ['setor' => 'Estamparia', 'maquinas' => 15, 'eficiencia' => 85],
            ['setor' => 'Montagem Robotica', 'maquinas' => 10, 'eficiencia' => 95]
        ]);
    }
}
