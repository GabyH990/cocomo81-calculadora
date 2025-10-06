<?php
// logic/Cocomo.php
declare(strict_types=1);

final class Cocomo
{
    public static function modos(): array {
        return [
            'organico' => [
                'label' => 'Orgánico',
                'a' => 3.2, 'b' => 1.05, 'c' => 2.5, 'd' => 0.38,
                'fases' => [
                    'Planificación y requisitos' => 0.06,
                    'Diseño del producto'        => 0.16,
                    'Diseño detallado'           => 0.26,
                    'Codificación y prueba unitaria' => 0.42,
                    'Integración y prueba final'     => 0.10,
                ],
            ],
            'semi' => [
                'label' => 'Semiacoplado',
                'a' => 3.0, 'b' => 1.12, 'c' => 2.5, 'd' => 0.35,
                'fases' => [
                    'Planificación y requisitos' => 0.08,
                    'Diseño del producto'        => 0.18,
                    'Diseño detallado'           => 0.25,
                    'Codificación y prueba unitaria' => 0.40,
                    'Integración y prueba final'     => 0.09,
                ],
            ],
            'empotrado' => [
                'label' => 'Empotrado',
                'a' => 2.8, 'b' => 1.20, 'c' => 2.5, 'd' => 0.32,
                'fases' => [
                    'Planificación y requisitos' => 0.10,
                    'Diseño del producto'        => 0.18,
                    'Diseño detallado'           => 0.24,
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

        $eaf = 1.0; $emsUsados = [];
        if ($usaDrivers) {
            forEach ($drivers as $k => $def) {
                $incluido = isset($input['include'][$k]) && $input['include'][$k] === '1';
                if (!$incluido) continue;
                $nivel = $input['nivel'][$k] ?? null;
                if (!$nivel || !isset($def['niveles'][$nivel])) {
                    $errors[] = "Nivel inválido para {$def['label']}";
                    continue;
                }
                $em = (float)$def['niveles'][$nivel];
                $eaf *= $em;
                $emsUsados[$k] = ['label'=>$def['label'], 'nivel'=>$nivel, 'valor'=>$em];
            }
        }

        if ($errors) return ['ok'=>false,'errors'=>$errors];

        $m = $modos[$modoKey];
        $a=$m['a']; $b=$m['b']; $c=$m['c']; $d=$m['d'];

        $pm_nominal = $a * pow($ksloc, $b);
        $pm = $pm_nominal * $eaf;
        $tdev = $c * pow($pm, $d);
        $equipo = $tdev > 0 ? $pm / $tdev : 0.0;
        $costo = $salario > 0 ? $pm * $salario : 0.0;
        $nombreProyecto = $input['nombre_proyecto'] ?? 'Sin nombre';
        $fechaInforme = date('d/m/Y H:i:s'); // formato: 04/10/2025 11:35:20
        $pm_fases = [];
        foreach ($m['fases'] as $fase => $pct) $pm_fases[$fase] = $pm * $pct;

        return [
            'ok' => true,
            'tipo' => $usaDrivers ? 'Intermedia (con factores de costo)' : 'Inicial/Básica (sin factores de costo)',
            'modo' => $m['label'],
            'ksloc' => $ksloc,
            'coef' => compact('a','b','c','d'),
            'eaf' => $eaf,
            'pm_nominal' => $pm_nominal,
            'pm' => $pm,
            'tdev' => $tdev,
            'equipo' => $equipo,
            'salario' => $salario,
            'costo' => $costo,
            'ems' => $emsUsados,
            'pm_fases' => $pm_fases,
            'nombre_proyecto' => $nombreProyecto,
            'fecha_informe' => $fechaInforme,

        ];
    }
}
