<?php

namespace Database\Seeders;

use App\Models\Pregunta;
use App\Models\OpcionPregunta;
use Illuminate\Database\Seeder;

class PreguntaSeeder extends Seeder
{
    public function run(): void
    {
        $preguntasFaciles = [
            [
                'texto' => '¿Qué significa RRHH?',
                'opciones' => [
                    ['texto' => 'Recursos Humanos', 'correcta' => true],
                    ['texto' => 'Relaciones Humanas', 'correcta' => false],
                    ['texto' => 'Registro de Horas Hábiles', 'correcta' => false],
                    ['texto' => 'Responsabilidad Humana', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Cuál es el objetivo principal de los recursos humanos?',
                'opciones' => [
                    ['texto' => 'Gestionar el talento de la organización', 'correcta' => true],
                    ['texto' => 'Vender productos', 'correcta' => false],
                    ['texto' => 'Administrar inventarios', 'correcta' => false],
                    ['texto' => 'Diseñar productos', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué es la nómina?',
                'opciones' => [
                    ['texto' => 'El registro de pagos a empleados', 'correcta' => true],
                    ['texto' => 'Un documento de contratación', 'correcta' => false],
                    ['texto' => 'Una carta de despido', 'correcta' => false],
                    ['texto' => 'Un plan de capacitación', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué documento firma un empleado al ingresar a una empresa?',
                'opciones' => [
                    ['texto' => 'Contrato laboral', 'correcta' => true],
                    ['texto' => 'Currículum vitae', 'correcta' => false],
                    ['texto' => 'Carta de renuncia', 'correcta' => false],
                    ['texto' => 'Evaluación de desempeño', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué significa CV?',
                'opciones' => [
                    ['texto' => 'Currículum Vitae', 'correcta' => true],
                    ['texto' => 'Contrato Vigente', 'correcta' => false],
                    ['texto' => 'Capacitación Virtual', 'correcta' => false],
                    ['texto' => 'Control de Vacaciones', 'correcta' => false],
                ],
            ],
        ];

        foreach ($preguntasFaciles as $data) {
            $pregunta = Pregunta::create([
                'texto_pregunta' => $data['texto'],
                'dificultad' => 'facil',
                'puntos' => 1,
            ]);

            foreach ($data['opciones'] as $opcion) {
                OpcionPregunta::create([
                    'pregunta_id' => $pregunta->id,
                    'texto_opcion' => $opcion['texto'],
                    'es_correcta' => $opcion['correcta'],
                ]);
            }
        }

        $preguntasMedias = [
            [
                'texto' => '¿Qué es el onboarding?',
                'opciones' => [
                    ['texto' => 'Proceso de integración de nuevos empleados', 'correcta' => true],
                    ['texto' => 'Proceso de despido', 'correcta' => false],
                    ['texto' => 'Evaluación anual de desempeño', 'correcta' => false],
                    ['texto' => 'Plan de jubilación', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué es el employer branding?',
                'opciones' => [
                    ['texto' => 'La imagen de la empresa como empleador', 'correcta' => true],
                    ['texto' => 'El logo de la empresa', 'correcta' => false],
                    ['texto' => 'La estrategia de marketing', 'correcta' => false],
                    ['texto' => 'El organigrama de la empresa', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué es el assessment center?',
                'opciones' => [
                    ['texto' => 'Método de evaluación de competencias de candidatos', 'correcta' => true],
                    ['texto' => 'Centro de atención médica', 'correcta' => false],
                    ['texto' => 'Oficina de recursos humanos', 'correcta' => false],
                    ['texto' => 'Sistema de gestión documental', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué significa KPI en recursos humanos?',
                'opciones' => [
                    ['texto' => 'Indicador Clave de Desempeño', 'correcta' => true],
                    ['texto' => 'Conocimiento Personal Interno', 'correcta' => false],
                    ['texto' => 'Kárdex de Personal Interno', 'correcta' => false],
                    ['texto' => 'Kit de Productividad Individual', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué es el feedback 360 grados?',
                'opciones' => [
                    ['texto' => 'Evaluación que incluye superiores, pares y subordinados', 'correcta' => true],
                    ['texto' => 'Reunión anual con el jefe directo', 'correcta' => false],
                    ['texto' => 'Sistema de rotación de personal', 'correcta' => false],
                    ['texto' => 'Programa de capacitación continua', 'correcta' => false],
                ],
            ],
        ];

        foreach ($preguntasMedias as $data) {
            $pregunta = Pregunta::create([
                'texto_pregunta' => $data['texto'],
                'dificultad' => 'medio',
                'puntos' => 2,
            ]);

            foreach ($data['opciones'] as $opcion) {
                OpcionPregunta::create([
                    'pregunta_id' => $pregunta->id,
                    'texto_opcion' => $opcion['texto'],
                    'es_correcta' => $opcion['correcta'],
                ]);
            }
        }

        $preguntasDificiles = [
            [
                'texto' => '¿Qué establece la teoría de las necesidades de McClelland?',
                'opciones' => [
                    ['texto' => 'Las personas tienen necesidades de logro, afiliación y poder', 'correcta' => true],
                    ['texto' => 'Los empleados necesitan supervisión constante', 'correcta' => false],
                    ['texto' => 'La motivación solo depende del salario', 'correcta' => false],
                    ['texto' => 'Las empresas deben enfocarse únicamente en resultados', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué es el modelo de competencias de Lominger?',
                'opciones' => [
                    ['texto' => 'Un sistema de 67 competencias para desarrollo de liderazgo', 'correcta' => true],
                    ['texto' => 'Una evaluación de habilidades técnicas', 'correcta' => false],
                    ['texto' => 'Un test de personalidad', 'correcta' => false],
                    ['texto' => 'Un programa de capacitación online', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué es el job crafting?',
                'opciones' => [
                    ['texto' => 'Rediseño proactivo del trabajo por parte del empleado', 'correcta' => true],
                    ['texto' => 'Proceso de reclutamiento especializado', 'correcta' => false],
                    ['texto' => 'Técnica de entrevista laboral', 'correcta' => false],
                    ['texto' => 'Sistema de evaluación de desempeño', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué propone la teoría de equidad de Adams?',
                'opciones' => [
                    ['texto' => 'Las personas comparan su esfuerzo-recompensa con otros', 'correcta' => true],
                    ['texto' => 'Todos los empleados deben ganar lo mismo', 'correcta' => false],
                    ['texto' => 'La equidad de género es lo más importante', 'correcta' => false],
                    ['texto' => 'Los bonos deben distribuirse equitativamente', 'correcta' => false],
                ],
            ],
            [
                'texto' => '¿Qué es el análisis de brechas de talento (talent gap analysis)?',
                'opciones' => [
                    ['texto' => 'Identificar diferencias entre competencias actuales y requeridas', 'correcta' => true],
                    ['texto' => 'Medir la rotación de personal', 'correcta' => false],
                    ['texto' => 'Evaluar el clima laboral', 'correcta' => false],
                    ['texto' => 'Calcular el ausentismo laboral', 'correcta' => false],
                ],
            ],
        ];

        foreach ($preguntasDificiles as $data) {
            $pregunta = Pregunta::create([
                'texto_pregunta' => $data['texto'],
                'dificultad' => 'dificil',
                'puntos' => 3,
            ]);

            foreach ($data['opciones'] as $opcion) {
                OpcionPregunta::create([
                    'pregunta_id' => $pregunta->id,
                    'texto_opcion' => $opcion['texto'],
                    'es_correcta' => $opcion['correcta'],
                ]);
            }
        }
    }
}
