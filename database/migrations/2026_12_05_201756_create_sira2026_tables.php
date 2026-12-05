<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rol', function (Blueprint $table) {
            $table->integer('id_rol')->primary();
            $table->string('tipo_rol', 20)->nullable();
        });

        Schema::create('usuario', function (Blueprint $table) {
            $table->integer('idUsuario')->primary();
            $table->string('cedula', 12)->nullable();
            $table->string('apellido', 50)->nullable();
            $table->string('nombres', 50)->nullable();
            $table->string('email', 50)->nullable();
            $table->string('celular', 15)->nullable();
            $table->integer('id_rol')->nullable();
            $table->string('clave', 200)->nullable();
        });

        Schema::create('cliente', function (Blueprint $table) {
            $table->integer('idCliente')->primary();
            $table->string('nit_cliente', 15)->nullable();
            $table->string('razon_social', 80)->nullable();
            $table->string('ubicacion_ppal', 30)->nullable();
        });

        Schema::create('ciudad', function (Blueprint $table) {
            $table->integer('id_Ciudad')->primary();
            $table->string('codigo_ciudad', 6)->nullable();
            $table->string('nombre_ciudad', 80)->nullable();
            $table->integer('id_cliente')->nullable();
        });

        Schema::create('regional', function (Blueprint $table) {
            $table->integer('id_Regional')->primary();
            $table->string('codigo_reg', 5)->nullable();
            $table->string('nombre_reg', 60)->nullable();
            $table->integer('id_ciudad')->nullable();
        });

        Schema::create('puesto', function (Blueprint $table) {
            $table->integer('idPuesto')->primary();
            $table->string('nombre_puesto', 20)->nullable();
            $table->string('ubicacion_puesto', 50)->nullable();
            $table->integer('id_cliente')->nullable();
        });

        Schema::create('tipo_arma', function (Blueprint $table) {
            $table->integer('idTipo_arma')->primary();
            $table->string('nombre_Tipoarma', 45)->nullable();
        });

        Schema::create('arma', function (Blueprint $table) {
            $table->integer('idArma')->primary();
            $table->string('serial', 8)->nullable();
            $table->string('calibre', 5)->nullable();
            $table->integer('id_puesto')->nullable();
            $table->integer('id_Tipoarma')->nullable();
        });

        Schema::create('tipo_novedad', function (Blueprint $table) {
            $table->integer('idTipo_novedad')->primary();
            $table->string('nombre_Tiponovedad', 45)->nullable();
        });

        Schema::create('novedad', function (Blueprint $table) {
            $table->integer('id_novedad')->primary();
            $table->string('estado', 10)->nullable();
            $table->integer('idUsuario')->nullable();
            $table->integer('id_Arma')->nullable();
            $table->integer('idTipo_novedad')->nullable();
            $table->string('descripcion', 200)->nullable();
            $table->date('fecha')->nullable();
        });

        Schema::create('auditoria', function (Blueprint $table) {
            $table->integer('id_Auditoria')->primary();
            $table->string('codigo_auditoria', 7)->nullable();
            $table->date('fecha_modificacion')->nullable();
            $table->string('campo_modificado', 60)->nullable();
            $table->integer('idUsuario')->nullable();
            $table->integer('id_novedad')->nullable();
        });

        Schema::create('revista', function (Blueprint $table) {
            $table->integer('idRevista')->primary();
            $table->dateTime('fechahora_revista')->nullable();
            $table->string('aseo_arma', 2)->nullable();
            $table->string('observaciones', 100)->nullable();
            $table->string('impronta_img', 100)->nullable();
            $table->string('municion', 2)->nullable();
            $table->integer('id_arma')->nullable();
            $table->integer('idusuario')->nullable();
            $table->integer('id_puesto')->nullable();
        });

        Schema::create('inventario_armamento', function (Blueprint $table) {
            $table->integer('idInventario_armamento')->primary();
            $table->date('fecha')->nullable();
            $table->integer('id_Arma')->nullable();
            $table->integer('id_Revista')->nullable();
        });

        Schema::create('inventario_general', function (Blueprint $table) {
            $table->integer('idInventario_general')->primary();
            $table->date('fecha')->nullable();
            $table->integer('idinventario_armamento')->nullable();
        });

        // Inserción de los datos reales de sira2026
        DB::table('rol')->insert([
            ['id_rol' => 1, 'tipo_rol' => 'Administrador'],
            ['id_rol' => 2, 'tipo_rol' => 'Supervisor'],
            ['id_rol' => 3, 'tipo_rol' => 'Encargado Logistica'],
        ]);

        DB::table('usuario')->insert([
            ['idUsuario' => 1, 'cedula' => '1088287039', 'apellido' => 'Moreno Bautista', 'nombres' => 'Maria Victoria', 'email' => 'mvmoreno@gmail.com', 'celular' => '3187770021', 'id_rol' => 1, 'clave' => '1234'],
            ['idUsuario' => 2, 'cedula' => '1088287040', 'apellido' => 'Vallejo Bravo', 'nombres' => 'Maria Juliana ', 'email' => 'mjvallejo@gmail.com', 'celular' => '3124445676', 'id_rol' => 1, 'clave' => '1234'],
            ['idUsuario' => 4, 'cedula' => '1234578', 'apellido' => 'Hernandez', 'nombres' => 'Lucho', 'email' => 'lucholocha@gmail.com', 'celular' => '3112234343', 'id_rol' => 3, 'clave' => '$2y$12$wzC/zG556bvgvb3edJa9yuYgSaObQwYc/U.6S2tDNKPNWklnD48Eu'],
            ['idUsuario' => 5, 'cedula' => '12201522', 'apellido' => 'Perez Rodriguez', 'nombres' => 'Julian Alberto', 'email' => 'julian@gmail.com', 'celular' => '3187704381', 'id_rol' => 2, 'clave' => '$2y$12$x1GpTtnuHJDrmsneYBb1HuRsfwVnYsW3F57Zt34X1zJxA.auE7LZ6'],
        ]);

        DB::table('cliente')->insert([
            ['idCliente' => 1, 'nit_cliente' => '890901001', 'razon_social' => 'La Lucerna S.A.S', 'ubicacion_ppal' => 'Av.30 de Agosto 48-42'],
            ['idCliente' => 2, 'nit_cliente' => '900333121', 'razon_social' => 'Empanadas Master Ltda.', 'ubicacion_ppal' => 'Avenida Circunvalar 8-26'],
            ['idCliente' => 3, 'nit_cliente' => '890309556', 'razon_social' => 'Almacén Exito Ltda.', 'ubicacion_ppal' => 'Calle 40 D #43 Sur'],
        ]);

        DB::table('ciudad')->insert([
            ['id_Ciudad' => 1, 'codigo_ciudad' => '101', 'nombre_ciudad' => 'Pereira', 'id_cliente' => 1],
            ['id_Ciudad' => 2, 'codigo_ciudad' => '201', 'nombre_ciudad' => 'Manizales', 'id_cliente' => 2],
            ['id_Ciudad' => 3, 'codigo_ciudad' => '301', 'nombre_ciudad' => 'Cartago', 'id_cliente' => 3],
        ]);

        DB::table('regional')->insert([
            ['id_Regional' => 1, 'codigo_reg' => '100', 'nombre_reg' => 'Regional Antina', 'id_ciudad' => 1],
            ['id_Regional' => 2, 'codigo_reg' => '200', 'nombre_reg' => 'Regional Centro', 'id_ciudad' => 2],
            ['id_Regional' => 3, 'codigo_reg' => '300', 'nombre_reg' => 'Regional Oriente', 'id_ciudad' => 3],
        ]);

        DB::table('puesto')->insert([
            ['idPuesto' => 1, 'nombre_puesto' => 'Porteria Principal', 'ubicacion_puesto' => 'Av 30 de Agosto 48-42', 'id_cliente' => 1],
            ['idPuesto' => 2, 'nombre_puesto' => 'Rondero', 'ubicacion_puesto' => 'Av.Circunvalar Calle 8', 'id_cliente' => 2],
            ['idPuesto' => 3, 'nombre_puesto' => 'Recepcion', 'ubicacion_puesto' => 'Calle 40D#43 Sur Entrada', 'id_cliente' => 3],
        ]);

        DB::table('tipo_arma')->insert([
            ['idTipo_arma' => 1, 'nombre_Tipoarma' => 'Revolver'],
            ['idTipo_arma' => 2, 'nombre_Tipoarma' => 'Escopeta'],
            ['idTipo_arma' => 3, 'nombre_Tipoarma' => 'Pistola'],
        ]);

        DB::table('arma')->insert([
            ['idArma' => 1, 'serial' => 'AB3456', 'calibre' => '12', 'id_puesto' => 2, 'id_Tipoarma' => 2],
            ['idArma' => 2, 'serial' => 'CA4321', 'calibre' => '36', 'id_puesto' => 1, 'id_Tipoarma' => 1],
        ]);

        DB::table('tipo_novedad')->insert([
            ['idTipo_novedad' => 1, 'nombre_Tiponovedad' => 'Arma no corresponde al puesto'],
            ['idTipo_novedad' => 2, 'nombre_Tiponovedad' => 'Pendiente de mantenimiento'],
            ['idTipo_novedad' => 3, 'nombre_Tiponovedad' => 'Daño fisico'],
            ['idTipo_novedad' => 4, 'nombre_Tiponovedad' => 'Otra'],
        ]);

        DB::table('novedad')->insert([
            ['id_novedad' => 1, 'estado' => 'Gestionada', 'idUsuario' => 1, 'id_Arma' => 1, 'idTipo_novedad' => 1, 'descripcion' => 'el puesto debe ser Pepito Perez', 'fecha' => '2026-12-05'],
            ['id_novedad' => 2, 'estado' => 'Gestionada', 'idUsuario' => 1, 'id_Arma' => 1, 'idTipo_novedad' => 1, 'descripcion' => 'El arma AB3356, no corresponde al puesto Empanadas Master. Esta en el puesto La lucerna porteria', 'fecha' => '2026-12-05'],
        ]);

        DB::table('auditoria')->insert([
            ['id_Auditoria' => 2, 'codigo_auditoria' => 'AUD-683', 'fecha_modificacion' => '2026-12-02', 'campo_modificado' => 'Creó arma', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 3, 'codigo_auditoria' => 'AUD-261', 'fecha_modificacion' => '2026-12-02', 'campo_modificado' => 'Editó arma', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 4, 'codigo_auditoria' => 'AUD-908', 'fecha_modificacion' => '2026-12-02', 'campo_modificado' => 'Editó arma', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 5, 'codigo_auditoria' => 'AUD-654', 'fecha_modificacion' => '2026-12-02', 'campo_modificado' => 'Editó arma', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 6, 'codigo_auditoria' => 'AUD-222', 'fecha_modificacion' => '2026-12-02', 'campo_modificado' => 'Editó usuario', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 7, 'codigo_auditoria' => 'AUD-960', 'fecha_modificacion' => '2026-12-02', 'campo_modificado' => 'Creó usuario', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 8, 'codigo_auditoria' => 'AUD-733', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Editó usuario', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 9, 'codigo_auditoria' => 'AUD-135', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Editó usuario', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 10, 'codigo_auditoria' => 'AUD-450', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Creó usuario', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 11, 'codigo_auditoria' => 'AUD-408', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Eliminó usuario', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 12, 'codigo_auditoria' => 'AUD-271', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Editó usuario', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 13, 'codigo_auditoria' => 'AUD-793', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Creó usuario', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 14, 'codigo_auditoria' => 'AUD-954', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Editó arma', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 15, 'codigo_auditoria' => 'AUD-640', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Creó arma', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 16, 'codigo_auditoria' => 'AUD-275', 'fecha_modificacion' => '2026-12-03', 'campo_modificado' => 'Eliminó arma', 'idUsuario' => 1, 'id_novedad' => null],
            ['id_Auditoria' => 17, 'codigo_auditoria' => 'AUD-115', 'fecha_modificacion' => '2026-12-05', 'campo_modificado' => 'Registró novedad', 'idUsuario' => 1, 'id_novedad' => 1],
            ['id_Auditoria' => 18, 'codigo_auditoria' => 'AUD-436', 'fecha_modificacion' => '2026-12-05', 'campo_modificado' => 'Gestionó novedad', 'idUsuario' => 1, 'id_novedad' => 1],
            ['id_Auditoria' => 19, 'codigo_auditoria' => 'AUD-523', 'fecha_modificacion' => '2026-12-05', 'campo_modificado' => 'Registró novedad', 'idUsuario' => 1, 'id_novedad' => 2],
            ['id_Auditoria' => 20, 'codigo_auditoria' => 'AUD-846', 'fecha_modificacion' => '2026-12-05', 'campo_modificado' => 'Gestionó novedad', 'idUsuario' => 1, 'id_novedad' => 2],
        ]);
        }
        public function down(): void
        {
        Schema::dropIfExists('inventario_general');
        Schema::dropIfExists('inventario_armamento');
        Schema::dropIfExists('revista');
        Schema::dropIfExists('auditoria');
        Schema::dropIfExists('novedad');
        Schema::dropIfExists('tipo_novedad');
        Schema::dropIfExists('arma');
        Schema::dropIfExists('tipo_arma');
        Schema::dropIfExists('puesto');
        Schema::dropIfExists('regional');
        Schema::dropIfExists('ciudad');
        Schema::dropIfExists('cliente');
        Schema::dropIfExists('usuario');
        Schema::dropIfExists('rol');
        }
        };