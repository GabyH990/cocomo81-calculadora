<?php
// logic/Cocomo.php
declare(strict_types=1);

final class Cocomo
{
    // Redondeo a 2 decimales, HALF_DOWN: .005 NO sube; >.005 sí sube
    private static function r2(float $n): float {
        return round($n, 2, PHP_ROUND_HALF_DOWN);
    }

    public static function modos(): array {
        return [
            'organico' => [
                'label' => 'Orgánico',
                'a' => 2.4, 'b' => 1.05, 'c' => 2.5, 'd' => 0.38,
                'fases' => [
                    'Planificación y requisitos'     => 0.06,
                    'Diseño del producto'            => 0.16,
                    'Diseño detallado'               => 0.26,
                    'Codificación y prueba unitaria' => 0.42,
                    'Integración y prueba final'     => 0.10,
                ],
            ],
            'semi' => [
                'label' => 'Semiacoplado',
                'a' => 3.0, 'b' => 1.12, 'c' => 2.5, 'd' => 0.35,
                'fases' => [
                    'Planificación y requisitos'     => 0.08,
                    'Diseño del producto'            => 0.18,
                    'Diseño detallado'               => 0.25,
                    'Codificación y prueba unitaria' => 0.40,
                    'Integración y prueba final'     => 0.09,
                ],
            ],
            'empotrado' => [
                'label' => 'Empotrado',
                'a' => 3.6, 'b' => 1.20, 'c' => 2.5, 'd' => 0.32,
                'fases' => [
                    'Planificación y requisitos'     => 0.10,
                    'Diseño del producto'            => 0.18,
                    'Diseño detallado'               => 0.24,
                    'Codificación y prueba unitaria' => 0.36,
                    'Integración y prueba final'     => 0.12,
                ],
            ],
        ];
    }

    public static function drivers(): array {
        return [
            'RELY' => ['grupo'=>'Producto','label'=>'Confiabilidad requerida del software (RELY)',
                'niveles'=>['Muy Bajo'=>0.75,'Bajo'=>0.88,'Nominal'=>1.00,'Alto'=>1.15,'Muy Alto'=>1.40]],
            'DATA' => ['grupo'=>'Producto','label'=>'Tamaño de la base de datos (DATA)',
                'niveles'=>['Bajo'=>0.94,'Nominal'=>1.00,'Alto'=>1.08,'Muy Alto'=>1.16]],
            'CPLX' => ['grupo'=>'Producto','label'=>'Complejidad del producto (CPLX)',
                'niveles'=>['Muy Bajo'=>0.70,'Bajo'=>0.85,'Nominal'=>1.00,'Alto'=>1.15,'Muy Alto'=>1.30,'Extra Alto'=>1.65]],
            'TIME' => ['grupo'=>'Hardware','label'=>'Restricciones de tiempo de ejecución (TIME)',
                'niveles'=>['Nominal'=>1.00,'Alto'=>1.11,'Muy Alto'=>1.30,'Extra Alto'=>1.66]],
            'STOR' => ['grupo'=>'Hardware','label'=>'Restricciones de memoria (STOR)',
                'niveles'=>['Nominal'=>1.00,'Alto'=>1.06,'Muy Alto'=>1.21,'Extra Alto'=>1.56]],
            'VIRT' => ['grupo'=>'Hardware','label'=>'Volatilidad del entorno virtual (VIRT)',
                'niveles'=>['Bajo'=>0.87,'Nominal'=>1.00,'Alto'=>1.15,'Muy Alto'=>1.30]],
            'TURN' => ['grupo'=>'Hardware','label'=>'Tiempo de respuesta requerido (TURN)',
                'niveles'=>['Bajo'=>0.87,'Nominal'=>1.00,'Alto'=>1.07,'Muy Alto'=>1.15]],
            'ACAP' => ['grupo'=>'Personal','label'=>'Capacidad de los analistas (ACAP)',
                'niveles'=>['Muy Bajo'=>1.46,'Bajo'=>1.19,'Nominal'=>1.00,'Alto'=>0.86,'Muy Alto'=>0.71]],
            'PCAP' => ['grupo'=>'Personal','label'=>'Capacidad de los programadores (PCAP)',
                'niveles'=>['Muy Bajo'=>1.42,'Bajo'=>1.17,'Nominal'=>1.00,'Alto'=>0.86,'Muy Alto'=>0.70]],
            'AEXP' => ['grupo'=>'Personal','label'=>'Experiencia en la aplicación (AEXP)',
                'niveles'=>['Muy Bajo'=>1.29,'Bajo'=>1.13,'Nominal'=>1.00,'Alto'=>0.91,'Muy Alto'=>0.82]],
            'VEXP' => ['grupo'=>'Personal','label'=>'Experiencia en la máquina/plataforma (VEXP)',
                'niveles'=>['Muy Bajo'=>1.21,'Bajo'=>1.10,'Nominal'=>1.00,'Alto'=>0.90,'Muy Alto'=>0.80]],
            'LEXP' => ['grupo'=>'Personal','label'=>'Experiencia en el lenguaje (LEXP)',
                'niveles'=>['Muy Bajo'=>1.14,'Bajo'=>1.07,'Nominal'=>1.00,'Alto'=>0.95,'Muy Alto'=>0.91]],
            'MODP' => ['grupo'=>'Proyecto','label'=>'Uso de prácticas modernas (MODP)',
                'niveles'=>['Muy Bajo'=>1.24,'Bajo'=>1.10,'Nominal'=>1.00,'Alto'=>0.91,'Muy Alto'=>0.82]],
            'TOOL' => ['grupo'=>'Proyecto','label'=>'Uso de herramientas / reutilización (TOOL)',
                'niveles'=>['Bajo'=>0.95,'Nominal'=>1.00,'Alto'=>1.07,'Muy Alto'=>1.15]],
            'SCED' => ['grupo'=>'Proyecto','label'=>'Restricciones de cronograma (SCED)',
                'niveles'=>['Nominal'=>1.00,'Alto'=>1.04,'Muy Alto'=>1.10,'Extra Alto'=>1.23]],
        ];
    }

    public static function f(string $s): float {
        $s = str_replace(['.',','],['','.'],$s);
        return (float)$s;
    }

    // ---------------------------------------------------------
    // FUNCIÓN CALCULAR (Costo = P × salario; EAF redondeado antes del PM)
    // ---------------------------------------------------------
    public static function calcular(array $input): array
    {
        $modos = self::modos();
        $drivers = self::drivers();

        $errors = [];
        $modoKey = $input['modo'] ?? 'organico';
        if (!isset($modos[$modoKey])) $errors[] = 'Modo inválido.';

        $ksloc = isset($input['ksloc']) ? self::f((string)$input['ksloc']) : 0.0;
        if ($ksloc <= 0) $errors[] = 'KSLOC debe ser > 0.';

        $salario = isset($input['salario']) ? self::f((string)$input['salario']) : 0.0;
        if ($salario <= 0) $errors[] = 'El salario debe ser > 0.';

        $usaDrivers = ($input['tiene_cd'] ?? 'si') === 'si';

        // EAF exacto (producto de EMs)
        $eaf_full = 1.0;
        $emsUsados = [];

        if ($usaDrivers) {
            foreach ($drivers as $k => $def) {
                $incluido = isset($input['include'][$k]) && $input['include'][$k] === '1';
                if (!$incluido) continue;
                $nivel = $input['nivel'][$k] ?? null;
                if (!$nivel || !isset($def['niveles'][$nivel])) {
                    $errors[] = "Nivel inválido para {$def['label']}";
                    continue;
                }
                $em = (float)$def['niveles'][$nivel];
                $eaf_full *= $em;
                $emsUsados[$k] = ['label'=>$def['label'],'nivel'=>$nivel,'valor'=>$em];
            }
        }

        if ($errors) return ['ok' => false, 'errors' => $errors];

        $m = $modos[$modoKey];
        $a = $m['a']; $b = $m['b']; $c = $m['c']; $d = $m['d'];

        // ===== Cálculo en doble precisión =====
        $pm_nominal_full = $a * pow($ksloc, $b);

        // *** CLAVE PARA COINCIDIR CON EL PRÁCTICO ***
        // Usar EAF redondeado a 2 decimales ANTES de calcular PM
        $eaf_calc       = self::r2($eaf_full);        // p.ej. 1.08
        $pm_full        = $pm_nominal_full * $eaf_calc;

        $tdev_full      = $c * pow($pm_full, $d);
        $equipo_full    = $tdev_full > 0 ? $pm_full / $tdev_full : 0.0;

        // ===== Redondeo SOLO para salida (HALF_DOWN) =====
        $eaf        = $eaf_calc;                      // ya está con 2 decimales
        $pm_nominal = self::r2($pm_nominal_full);
        $pm         = self::r2($pm_full);
        $tdev       = self::r2($tdev_full);
        $equipo     = self::r2($equipo_full);

        // Costo total = P × salario
        $costo      = self::r2(($salario > 0 ? $equipo * $salario : 0.0));

        $nombreProyecto = $input['nombre_proyecto'] ?? 'Sin nombre';
        $fechaInforme   = date('d/m/Y H:i:s');

        // PM por fases (desde PM redondeado, para que sume consistente)
        $pm_fases = [];
        foreach ($m['fases'] as $fase => $pct) {
            $pm_fases[$fase] = self::r2($pm * $pct);
        }

        return [
            'ok' => true,
            'tipo' => $usaDrivers ? 'Intermedia (con factores de costo)' : 'Inicial/Básica (sin factores de costo)',
            'modo' => $m['label'],
            'ksloc' => $ksloc,
            'coef' => compact('a','b','c','d'),
            'eaf' => $eaf,                // 2 dec
            'pm_nominal' => $pm_nominal,  // 2 dec
            'pm' => $pm,                  // 2 dec → con Semi/50KLOC sale 259,05
            'tdev' => $tdev,
            'equipo' => $equipo,
            'salario' => $salario,
            'costo' => $costo,            // P × salario
            'ems' => $emsUsados,
            'pm_fases' => $pm_fases,
            'nombre_proyecto' => $nombreProyecto,
            'fecha_informe' => $fechaInforme,
        ];
    }
}
