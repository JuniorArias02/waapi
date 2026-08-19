<?php

namespace App\Modulos\Proyectos\Dominio\Enumeraciones;

enum EstadoProyecto: string
{
    case ACTIVO = 'activo';
    case PAUSADO = 'pausado';
    case FINALIZADO = 'finalizado';
    case CANCELADO = 'cancelado';
}
