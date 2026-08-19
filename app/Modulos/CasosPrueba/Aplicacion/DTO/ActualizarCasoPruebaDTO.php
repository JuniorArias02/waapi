<?php

namespace App\Modulos\CasosPrueba\Aplicacion\DTO;

use App\Modulos\CasosPrueba\Dominio\Enumeraciones\EstadoCasoPrueba;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\Prioridad;
use App\Modulos\CasosPrueba\Dominio\Enumeraciones\TipoCasoPrueba;

class ActualizarCasoPruebaDTO
{
    private int $id;
    private int $proyectoId;
    private ?int $requerimientoId;
    private string $codigo;
    private string $titulo;
    private ?string $descripcion;
    private ?string $precondiciones;
    private ?string $resultadoEsperado;
    private ?Prioridad $prioridad;
    private ?TipoCasoPrueba $tipo;
    private EstadoCasoPrueba $estado;
    /** @var PasoDTO[] */
    private array $pasos;

    /**
     * @param PasoDTO[] $pasos
     */
    public function __construct(
        int $id,
        int $proyectoId,
        ?int $requerimientoId,
        string $codigo,
        string $titulo,
        ?string $descripcion,
        ?string $precondiciones,
        ?string $resultadoEsperado,
        ?Prioridad $prioridad,
        ?TipoCasoPrueba $tipo,
        EstadoCasoPrueba $estado,
        array $pasos = []
    ) {
        $this->id = $id;
        $this->proyectoId = $proyectoId;
        $this->requerimientoId = $requerimientoId;
        $this->codigo = $codigo;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->precondiciones = $precondiciones;
        $this->resultadoEsperado = $resultadoEsperado;
        $this->prioridad = $prioridad;
        $this->tipo = $tipo;
        $this->estado = $estado;
        $this->pasos = $pasos;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getProyectoId(): int
    {
        return $this->proyectoId;
    }

    public function getRequerimientoId(): ?int
    {
        return $this->requerimientoId;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getPrecondiciones(): ?string
    {
        return $this->precondiciones;
    }

    public function getResultadoEsperado(): ?string
    {
        return $this->resultadoEsperado;
    }

    public function getPrioridad(): ?Prioridad
    {
        return $this->prioridad;
    }

    public function getTipo(): ?TipoCasoPrueba
    {
        return $this->tipo;
    }

    public function getEstado(): EstadoCasoPrueba
    {
        return $this->estado;
    }

    /**
     * @return PasoDTO[]
     */
    public function getPasos(): array
    {
        return $this->pasos;
    }
}
