<?php

namespace App\Service;

use App\Repository\PreordenRepuestoRepository;
use Illuminate\Support\Facades\DB;

class PreordenRepuestoService
{
    protected $preordenRepuestoRepository;

    public function __construct(
        PreordenRepuestoRepository $preordenRepuestoRepository
    ) {
        $this->preordenRepuestoRepository = $preordenRepuestoRepository;
    }

    public function listartodo()
    {
        return $this->preordenRepuestoRepository->listartodo();
    }

    public function listarPreordenes()
    {
        return $this->preordenRepuestoRepository->listarPreordenes();
    }

    public function listarRepuestos()
    {
        return $this->preordenRepuestoRepository->listarRepuestos();
    }

    public function store(array $datos)
    {
        return DB::transaction(function () use ($datos) {
            $repuesto = $this->preordenRepuestoRepository
                ->buscarRepuesto((int) $datos['id_repuesto']);

            $precioUnitario = (float) $repuesto->precio;

            $datos['precio_unitario'] = $precioUnitario;
            $datos['subtotal'] = round(
                (int) $datos['cantidad'] * $precioUnitario,
                2
            );

            $preordenRepuesto = $this->preordenRepuestoRepository
                ->store($datos);

            $this->actualizarTotalPreorden(
                (int) $datos['id_preorden']
            );

            return $preordenRepuesto;
        });
    }

    public function edit(int $id)
    {
        return $this->preordenRepuestoRepository->edit($id);
    }

    public function update(int $id, array $datos)
    {
        return DB::transaction(function () use ($id, $datos) {
            $preordenRepuesto = $this->preordenRepuestoRepository
                ->edit($id);

            $idPreordenAnterior = (int) $preordenRepuesto->id_preorden;

            // Se conserva el precio histórico de la línea.
            $precioHistorico = (float) $preordenRepuesto->precio_unitario;

            $datos['precio_unitario'] = $precioHistorico;
            $datos['subtotal'] = round(
                (int) $datos['cantidad'] * $precioHistorico,
                2
            );

            $idPreordenNueva = (int) $datos['id_preorden'];

            $resultado = $this->preordenRepuestoRepository
                ->update($id, $datos);

            // Se actualiza el total de la preorden anterior.
            $this->actualizarTotalPreorden($idPreordenAnterior);

            // Si la línea cambió de preorden, también se actualiza la nueva.
            if ($idPreordenNueva !== $idPreordenAnterior) {
                $this->actualizarTotalPreorden($idPreordenNueva);
            }

            return $resultado;
        });
    }

    public function destroy(int $id)
    {
        return DB::transaction(function () use ($id) {
            $preordenRepuesto = $this->preordenRepuestoRepository
                ->edit($id);

            $idPreorden = (int) $preordenRepuesto->id_preorden;

            $resultado = $this->preordenRepuestoRepository
                ->destroy($id);

            $this->actualizarTotalPreorden($idPreorden);

            return $resultado;
        });
    }

    private function actualizarTotalPreorden(int $idPreorden): void
    {
        $preorden = $this->preordenRepuestoRepository
            ->obtenerPreorden($idPreorden);

        $totalRepuestos = $this->preordenRepuestoRepository
            ->sumarSubtotalRepuestos($idPreorden);

        $total = round(
            (float) $preorden->mano_obra + (float) $totalRepuestos,
            2
        );

        $this->preordenRepuestoRepository
            ->actualizarTotalPreorden($idPreorden, $total);
    }
}