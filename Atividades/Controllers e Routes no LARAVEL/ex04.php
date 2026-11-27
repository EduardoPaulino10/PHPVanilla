public function auditoriaClientes(): JsonResponse
{
    $total = \App\Models\Cliente::where('status', 'ATIVO')->count();

    return response()->json([
        'parceiros_ativos' => $total
    ]);
}
