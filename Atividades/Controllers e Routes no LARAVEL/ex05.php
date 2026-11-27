public function alterarStatus(Request $request, int $id): JsonResponse
{
    $cliente = \App\Models\Cliente::findOrFail($id);

    $cliente->status = $cliente->status === 'ATIVO'
        ? 'SUSPENSO' : 'ATIVO';

    $cliente->save();

    return response()->json([
        'mensagem' => 'Status alterado!',
        'status' => $cliente->status
    ]);
}
