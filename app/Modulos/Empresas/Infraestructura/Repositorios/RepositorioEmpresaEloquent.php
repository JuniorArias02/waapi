<?php

namespace App\Modulos\Empresas\Infraestructura\Repositorios;

use App\Modulos\Empresas\Dominio\Entidades\Empresa;
use App\Modulos\Empresas\Dominio\Interfaces\RepositorioEmpresa;
use App\Modulos\Empresas\Infraestructura\Modelos\EmpresaModelo;

class RepositorioEmpresaEloquent implements RepositorioEmpresa
{
    public function obtenerTodas(): array
    {
        $modelos = EmpresaModelo::orderBy('id', 'desc')->get();
        
        return $modelos->map(function (EmpresaModelo $modelo) {
            return $this->mapearADominio($modelo);
        })->toArray();
    }

    public function buscarPorId(int $id): ?Empresa
    {
        $modelo = EmpresaModelo::find($id);

        if (!$modelo) {
            return null;
        }

        return $this->mapearADominio($modelo);
    }

    public function guardar(Empresa $empresa): Empresa
    {
        if ($empresa->getId()) {
            $modelo = EmpresaModelo::find($empresa->getId());
        } else {
            $modelo = new EmpresaModelo();
        }

        $modelo->nombre = $empresa->getNombre();
        $modelo->identificacion = $empresa->getIdentificacion();
        $modelo->contacto = $empresa->getContacto();
        $modelo->email = $empresa->getEmail();
        $modelo->telefono = $empresa->getTelefono();
        $modelo->observaciones = $empresa->getObservaciones();
        $modelo->activo = $empresa->estaActiva();

        $modelo->save();

        return $this->mapearADominio($modelo);
    }

    public function eliminar(int $id): void
    {
        EmpresaModelo::where('id', $id)->delete();
    }

    private function mapearADominio(EmpresaModelo $modelo): Empresa
    {
        return new Empresa(
            $modelo->id,
            $modelo->nombre,
            $modelo->identificacion,
            $modelo->contacto,
            $modelo->email,
            $modelo->telefono,
            $modelo->observaciones,
            (bool) $modelo->activo,
            $modelo->created_at ? clone $modelo->created_at : null,
            $modelo->updated_at ? clone $modelo->updated_at : null
        );
    }
}
