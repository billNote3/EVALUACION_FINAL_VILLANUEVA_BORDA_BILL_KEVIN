<?php

namespace Database\Seeders;

use App\Models\Donacion;
use App\Models\Organizacion;
use App\Models\User;
use App\Models\Voluntariado;
use Illuminate\Database\Seeder;

/**
 * Datos de DEMOSTRACIÓN. Reemplazarlos por datos reales de las
 * organizaciones y beneficiarios identificados en las entrevistas.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // La contraseña se encripta automáticamente (cast "hashed" del modelo).
        User::forceCreate([
            'name' => 'Administrador', 'email' => 'admin@respaldosur.pe',
            'password' => 'Admin12345', 'role' => 'admin',
        ]);

        $orgUser = User::forceCreate([
            'name' => 'Coordinación Demo', 'email' => 'org@respaldosur.pe',
            'password' => 'Org12345', 'role' => 'organizacion', 'telefono' => '900000001',
        ]);

        $voluntario = User::forceCreate([
            'name' => 'Voluntario Demo', 'email' => 'vol@respaldosur.pe',
            'password' => 'Vol12345', 'role' => 'voluntario', 'telefono' => '900000002',
        ]);

        $comedor = $orgUser->organizaciones()->create([
            'nombre' => 'Comedor Solidario (demo)',
            'descripcion' => 'Organización de demostración que prepara y reparte raciones de comida a familias afectadas por el alza de precios.',
            'distrito' => 'Huancayo', 'direccion' => 'Dirección de ejemplo',
            'telefono' => '900000001', 'email_contacto' => 'comedor@ejemplo.pe', 'estado' => 'activa',
        ]);

        $red = $orgUser->organizaciones()->create([
            'nombre' => 'Red de Apoyo Rural (demo)',
            'descripcion' => 'Organización de demostración que apoya a comunidades con abrigo, agua segura e insumos agrícolas frente a heladas y lluvias.',
            'distrito' => 'Huancayo', 'direccion' => 'Dirección de ejemplo',
            'telefono' => '900000001', 'email_contacto' => 'red@ejemplo.pe', 'estado' => 'activa',
        ]);

        $canasta = $comedor->campanias()->create([
            'titulo' => 'Canastas de alimentos para familias vulnerables',
            'descripcion' => 'Reunimos alimentos no perecibles y aportes económicos para armar canastas básicas para las familias más afectadas por el alza de precios.',
            'tipo_apoyo' => 'alimentos', 'ubicacion' => 'Huancayo, Junín',
            'meta' => 100, 'unidad_meta' => 'canastas', 'fecha_limite' => now()->addMonths(2), 'estado' => 'abierta',
        ]);

        $red->campanias()->create([
            'titulo' => 'Agua segura para el hogar',
            'descripcion' => 'Entrega de depósitos y filtros para mejorar la calidad del agua de consumo en familias de zonas rurales.',
            'tipo_apoyo' => 'agua', 'ubicacion' => 'Zonas rurales de Huancayo',
            'meta' => 50, 'unidad_meta' => 'filtros', 'fecha_limite' => now()->addMonths(3), 'estado' => 'abierta',
        ]);

        $red->campanias()->create([
            'titulo' => 'Abrigo contra las heladas',
            'descripcion' => 'Recolección de frazadas y ropa de abrigo para proteger a niños y adultos mayores durante las heladas.',
            'tipo_apoyo' => 'abrigo', 'ubicacion' => 'Comunidades altoandinas',
            'meta' => 200, 'unidad_meta' => 'frazadas', 'fecha_limite' => now()->addMonth(), 'estado' => 'abierta',
        ]);

        $red->campanias()->create([
            'titulo' => 'Semillas y forraje para la siembra',
            'descripcion' => 'Apoyo con semillas, abonos y pacas de heno para pequeños productores afectados por granizadas y lluvias.',
            'tipo_apoyo' => 'semillas_forraje', 'ubicacion' => 'Huancayo, Junín',
            'meta' => 30, 'unidad_meta' => 'familias', 'fecha_limite' => now()->addMonths(4), 'estado' => 'abierta',
        ]);

        $donacion = new Donacion([
            'campania_id' => $canasta->id, 'tipo' => 'alimentos',
            'descripcion' => 'Arroz, menestras y aceite', 'cantidad' => 10, 'unidad' => 'kg',
        ]);
        $donacion->user_id = $voluntario->id;
        $donacion->save();

        $inscripcion = new Voluntariado([
            'campania_id' => $canasta->id, 'disponibilidad' => 'Sábados por la mañana',
            'mensaje' => 'Puedo ayudar a armar y repartir las canastas.',
        ]);
        $inscripcion->user_id = $voluntario->id;
        $inscripcion->save();
    }
}
