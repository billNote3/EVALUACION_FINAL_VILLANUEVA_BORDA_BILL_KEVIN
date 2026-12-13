<?php

namespace App\Support;

/**
 * Catálogos fijos de la aplicación (tipos de apoyo, estados y roles).
 * Los tipos de apoyo parten de las necesidades reportadas en la encuesta
 * aplicada a la comunidad (agua, alimentos, abrigo, semillas/forraje, etc.).
 */
class Catalogo
{
    public static function tiposApoyo(): array
    {
        return [
            'agua'             => 'Agua potable y sistemas de riego',
            'alimentos'        => 'Alimentos y asistencia alimentaria',
            'economico'        => 'Apoyo económico directo',
            'abrigo'           => 'Abrigo y protección contra heladas',
            'semillas_forraje' => 'Semillas, abonos y forraje',
            'veterinaria'      => 'Atención veterinaria y kits sanitarios',
            'otros'            => 'Otros',
        ];
    }

    public static function estadosCampania(): array
    {
        return ['abierta' => 'Abierta', 'cerrada' => 'Cerrada'];
    }

    public static function estadosOrganizacion(): array
    {
        return ['activa' => 'Activa', 'inactiva' => 'Inactiva'];
    }

    public static function estadosDonacion(): array
    {
        return ['pendiente' => 'Pendiente', 'recibida' => 'Recibida', 'cancelada' => 'Cancelada'];
    }

    public static function estadosVoluntariado(): array
    {
        return ['pendiente' => 'Pendiente', 'aceptado' => 'Aceptado', 'rechazado' => 'Rechazado'];
    }

    public static function roles(): array
    {
        return [
            'voluntario'   => 'Voluntario / donante',
            'organizacion' => 'Organización social',
            'admin'        => 'Administrador',
        ];
    }
}
