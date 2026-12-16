<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\Module;
use App\Models\FhirResource;
use App\Models\Lesson;

class FhirElearningSeeder extends Seeder
{
    public function run()
    {
        if (Area::where('slug', 'hospitalizado')->exists()) {
            $this->sumarFundamentosEnBaseExistente();
            return;
        }

        // Crear áreas
        $fundamentos = Area::create([
            'name' => 'Fundamentos',
            'slug' => 'fundamentos',
            'description' => 'Lo que hay que saber antes de leer un JSON: el intercambio, el perfil y los nodos.',
            'icon' => 'fas fa-book-open',
            'color' => '#4F46E5',
            'order' => 0,
            'is_active' => true
        ]);

        $hospitalizado = Area::create([
            'name' => 'Hospitalizado',
            'slug' => 'hospitalizado',
            'description' => 'Módulos enfocados en el flujo de atención hospitalaria, desde el ingreso hasta el egreso del paciente.',
            'icon' => 'fas fa-hospital',
            'color' => '#3B82F6',
            'order' => 1,
            'is_active' => true
        ]);

        $urgencia = Area::create([
            'name' => 'Urgencia',
            'slug' => 'urgencia',
            'description' => 'Módulos para el manejo de pacientes en servicios de urgencia y emergencias médicas.',
            'icon' => 'fas fa-ambulance',
            'color' => '#EF4444',
            'order' => 2,
            'is_active' => true
        ]);

        $centroMedico = Area::create([
            'name' => 'Centro Médico',
            'slug' => 'centro-medico',
            'description' => 'Módulos para atención ambulatoria y consultas médicas en centros de salud.',
            'icon' => 'fas fa-user-md',
            'color' => '#10B981',
            'order' => 3,
            'is_active' => true
        ]);

        // Crear recursos FHIR
        $patientResource = FhirResource::create([
            'resource_type' => 'Patient',
            'name' => 'Paciente',
            'description' => 'Recurso que representa la información demográfica y administrativa de un paciente.',
            'example_data' => [
                'resourceType' => 'Patient',
                'id' => 'ejemplo-paciente',
                'identifier' => [
                    [
                        'value' => 'ejemplo'
                    ]
                ],
                'name' => [
                    [
                        'use' => 'official',
                        'family' => 'González',
                        'given' => ['Juan', 'Carlos']
                    ]
                ],
                'gender' => 'male',
                'birthDate' => '1985-03-15',
                'address' => [
                    [
                        'use' => 'home',
                        'line' => ['Av. Libertador Bernardo O\'Higgins 1234'],
                        'city' => 'Santiago',
                        'state' => 'Región Metropolitana',
                        'postalCode' => '8320000',
                        'country' => 'CL'
                    ]
                ]
            ],
            'explanation' => 'Ejemplo incompleto. El valor del identificador es la palabra ejemplo y no trae system: el Core 1.9.3 no fija una URI de RUN. Patient.name e identifier son 0..*. Si hay cédula con RUN vigente, el RUN va en identifier. No hay slice de RUN en este Core.',
            'chile_core_profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePacienteCl',
            'is_active' => true
        ]);

        $primerPatient = $this->primerPatientJson();

        $encounterResource = FhirResource::create([
            'resource_type' => 'Encounter',
            'name' => 'Encuentro',
            'description' => 'Recurso que representa una interacción entre un paciente y un proveedor de atención médica.',
            'example_data' => [
                'resourceType' => 'Encounter',
                'id' => 'example-encounter',
                'status' => 'in-progress',
                'class' => [
                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActCode'
                ],
                'subject' => [
                    'reference' => 'Patient/example-patient'
                ],
                'period' => [
                    'start' => '2024-01-15T08:00:00Z'
                ],
                'reasonCode' => [
                    [
                        'coding' => [
                            [
                                'system' => 'http://snomed.info/sct',
                                'code' => '22298006',
                                'display' => 'Myocardial infarction'
                            ]
                        ]
                    ]
                ]
            ],
            'explanation' => 'Ejemplo incompleto. status y class son 1..1 en EncounterCL. Este ejemplo no trae código de class: IMP, AMB y EMER no se afirman como códigos de class porque no se leyeron en ActCode. Los códigos de tipo leídos son PR Programada, SP Espontánea y CO Comité, con fuerza example.',
            'chile_core_profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/EncounterCL',
            'is_active' => true
        ]);

        // Crear más recursos FHIR
        $observationResource = FhirResource::create([
            'resource_type' => 'Observation',
            'name' => 'Observación',
            'description' => 'Recurso que representa una observación médica, resultado de laboratorio o medición vital.',
            'example_data' => [
                'resourceType' => 'Observation',
                'id' => 'example-observation',
                'status' => 'final',
                'category' => [
                    [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/observation-category',
                                'code' => 'vital-signs',
                                'display' => 'Vital Signs'
                            ]
                        ]
                    ]
                ],
                'code' => [
                    'coding' => [
                        [
                            'system' => 'http://loinc.org',
                            'code' => '8310-5',
                            'display' => 'Body temperature'
                        ]
                    ]
                ],
                'subject' => [
                    'reference' => 'Patient/example-patient'
                ],
                'effectiveDateTime' => '2024-01-15T10:30:00Z',
                'valueQuantity' => [
                    'value' => 37.2,
                    'unit' => '°C',
                    'system' => 'http://unitsofmeasure.org',
                    'code' => 'Cel'
                ]
            ],
            'explanation' => 'El recurso Observation captura datos clínicos como signos vitales, resultados de laboratorio, y otras mediciones médicas.',
            'chile_core_profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreObservacionCL',
            'is_active' => true
        ]);

        $practitionerResource = FhirResource::create([
            'resource_type' => 'Practitioner',
            'name' => 'Profesional de la Salud',
            'description' => 'Recurso que representa a un profesional de la salud que participa en la atención del paciente.',
            'example_data' => [
                'resourceType' => 'Practitioner',
                'id' => 'example-practitioner',
                'identifier' => [
                    [
                        'use' => 'official',
                        'value' => 'ejemplo'
                    ]
                ],
                'name' => [
                    [
                        'use' => 'official',
                        'family' => 'Rodríguez',
                        'given' => ['María', 'Elena']
                    ]
                ],
                'telecom' => [
                    [
                        'system' => 'phone',
                        'value' => '+56-2-2345-6789',
                        'use' => 'work'
                    ],
                    [
                        'system' => 'email',
                        'value' => 'maria.rodriguez@hospital.cl',
                        'use' => 'work'
                    ]
                ],
                'address' => [
                    [
                        'use' => 'work',
                        'line' => ['Av. Providencia 1234'],
                        'city' => 'Santiago',
                        'state' => 'Región Metropolitana',
                        'postalCode' => '7500000',
                        'country' => 'CL'
                    ]
                ]
            ],
            'explanation' => 'Ejemplo incompleto. El prestador del Core tiene slices run y rnpi. El system del RUN es el endpoint que valida el RUN. Este ejemplo no trae system: no se leyó una URI fija.',
            'chile_core_profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePrestadorCl',
            'is_active' => true
        ]);

        $medicationResource = FhirResource::create([
            'resource_type' => 'Medication',
            'name' => 'Medicamento',
            'description' => 'Recurso que representa un medicamento o sustancia farmacológica.',
            'example_data' => [
                'resourceType' => 'Medication',
                'id' => 'example-medication',
                'code' => [
                    'coding' => [
                        [
                            'system' => 'http://www.whocc.no/atc',
                            'code' => 'C09AA02',
                            'display' => 'Enalapril'
                        ]
                    ]
                ],
                'form' => [
                    'coding' => [
                        [
                            'system' => 'http://snomed.info/sct',
                            'code' => '385219001',
                            'display' => 'Tablet'
                        ]
                    ]
                ],
                'ingredient' => [
                    [
                        'itemCodeableConcept' => [
                            'coding' => [
                                [
                                    'system' => 'http://www.whocc.no/atc',
                                    'code' => 'C09AA02',
                                    'display' => 'Enalapril'
                                ]
                            ]
                        ],
                        'strength' => [
                            'numerator' => [
                                'value' => 10,
                                'unit' => 'mg',
                                'system' => 'http://unitsofmeasure.org',
                                'code' => 'mg'
                            ],
                            'denominator' => [
                                'value' => 1,
                                'unit' => 'tablet',
                                'system' => 'http://unitsofmeasure.org',
                                'code' => '{tblt}'
                            ]
                        ]
                    ]
                ]
            ],
            'explanation' => 'Ejemplo. En el Core 1.9.3, Medication.code liga a SNOMEDCTMedicationCodes con fuerza example. ATC no es ese binding. El código ATC de este ejemplo no representa el binding del perfil.',
            'chile_core_profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreMedicamentoCl',
            'is_active' => true
        ]);

        $diagnosticReportResource = FhirResource::create([
            'resource_type' => 'DiagnosticReport',
            'name' => 'Reporte Diagnóstico',
            'description' => 'Recurso que representa un reporte de resultados de estudios diagnósticos.',
            'example_data' => [
                'resourceType' => 'DiagnosticReport',
                'id' => 'example-diagnostic-report',
                'status' => 'final',
                'category' => [
                    [
                        'coding' => [
                            [
                                'system' => 'http://terminology.hl7.org/CodeSystem/v2-0074',
                                'code' => 'LAB',
                                'display' => 'Laboratory'
                            ]
                        ]
                    ]
                ],
                'code' => [
                    'coding' => [
                        [
                            'system' => 'http://loinc.org',
                            'code' => '24323-8',
                            'display' => 'Comprehensive metabolic panel'
                        ]
                    ]
                ],
                'subject' => [
                    'reference' => 'Patient/example-patient'
                ],
                'effectiveDateTime' => '2024-01-15T08:00:00Z',
                'issued' => '2024-01-15T10:00:00Z',
                'performer' => [
                    [
                        'reference' => 'Practitioner/example-practitioner'
                    ]
                ],
                'result' => [
                    [
                        'reference' => 'Observation/example-observation'
                    ]
                ],
                'conclusion' => 'Panel metabólico completo dentro de rangos normales.'
            ],
            'explanation' => 'Ejemplo de DiagnosticReport de FHIR R4. DiagnosticReport no está en el Core 1.9.3. Este ejemplo no usa un perfil chileno.',
            'chile_core_profile' => null,
            'is_active' => true
        ]);

        // Crear módulos para Hospitalizado
        $moduloIngreso = Module::create([
            'area_id' => $hospitalizado->id,
            'name' => 'Ingreso Hospitalario',
            'slug' => 'ingreso-hospitalario',
            'description' => 'Proceso de ingreso de pacientes al hospital, incluyendo admisión, evaluación inicial y asignación de cama.',
            'objectives' => 'Al finalizar este módulo, el estudiante será capaz de: 1) Identificar los recursos FHIR necesarios para el ingreso hospitalario, 2) Crear y estructurar un recurso Patient con información chilena, 3) Configurar un Encounter de tipo hospitalario.',
            'icon' => 'fas fa-door-open',
            'order' => 1,
            'is_active' => true
        ]);

        $moduloEgreso = Module::create([
            'area_id' => $hospitalizado->id,
            'name' => 'Egreso Hospitalario',
            'slug' => 'egreso-hospitalario',
            'description' => 'Proceso de alta hospitalaria, incluyendo plan de cuidados, medicamentos y seguimiento.',
            'objectives' => 'Al finalizar este módulo, el estudiante será capaz de: 1) Crear recursos Medication para prescripciones, 2) Estructurar DiagnosticReport para resúmenes de alta, 3) Configurar planes de seguimiento.',
            'icon' => 'fas fa-sign-out-alt',
            'order' => 2,
            'is_active' => true
        ]);

        $moduloMonitoreo = Module::create([
            'area_id' => $hospitalizado->id,
            'name' => 'Monitoreo de Pacientes',
            'slug' => 'monitoreo-pacientes',
            'description' => 'Seguimiento de signos vitales, observaciones clínicas y evolución del paciente hospitalizado.',
            'objectives' => 'Al finalizar este módulo, el estudiante será capaz de: 1) Crear recursos Observation para signos vitales, 2) Estructurar series temporales de observaciones, 3) Interpretar valores de referencia.',
            'icon' => 'fas fa-heartbeat',
            'order' => 3,
            'is_active' => true
        ]);

        // Crear módulos para Urgencia
        $moduloTriage = Module::create([
            'area_id' => $urgencia->id,
            'name' => 'Triage de Urgencia',
            'slug' => 'triage-urgencia',
            'description' => 'Clasificación de pacientes según nivel de prioridad en servicios de urgencia.',
            'objectives' => 'Al finalizar este módulo, el estudiante será capaz de: 1) Crear recursos Encounter para triage, 2) Aplicar códigos de prioridad, 3) Estructurar observaciones de triage.',
            'icon' => 'fas fa-sort-amount-down',
            'order' => 1,
            'is_active' => true
        ]);

        $moduloEmergencias = Module::create([
            'area_id' => $urgencia->id,
            'name' => 'Atención de Emergencias',
            'slug' => 'atencion-emergencias',
            'description' => 'Manejo de casos críticos y emergencias médicas con recursos FHIR.',
            'objectives' => 'Al finalizar este módulo, el estudiante será capaz de: 1) Crear recursos para emergencias, 2) Estructurar observaciones críticas, 3) Manejar referencias entre recursos.',
            'icon' => 'fas fa-exclamation-triangle',
            'order' => 2,
            'is_active' => true
        ]);

        // Crear módulos para Centro Médico
        $moduloConsulta = Module::create([
            'area_id' => $centroMedico->id,
            'name' => 'Consulta Ambulatoria',
            'slug' => 'consulta-ambulatoria',
            'description' => 'Proceso de consulta médica ambulatoria, anamnesis y examen físico.',
            'objectives' => 'Al finalizar este módulo, el estudiante será capaz de: 1) Crear recursos Encounter para consultas, 2) Estructurar anamnesis en Observation, 3) Documentar diagnósticos.',
            'icon' => 'fas fa-stethoscope',
            'order' => 1,
            'is_active' => true
        ]);

        $moduloSeguimiento = Module::create([
            'area_id' => $centroMedico->id,
            'name' => 'Seguimiento Ambulatorio',
            'slug' => 'seguimiento-ambulatorio',
            'description' => 'Control de pacientes crónicos y seguimiento de tratamientos ambulatorios.',
            'objectives' => 'Al finalizar este módulo, el estudiante será capaz de: 1) Crear recursos para seguimiento, 2) Estructurar planes de tratamiento, 3) Documentar evolución.',
            'icon' => 'fas fa-calendar-check',
            'order' => 2,
            'is_active' => true
        ]);

        // Crear lecciones para Ingreso Hospitalario
        Lesson::create([
            'module_id' => $moduloIngreso->id,
            'fhir_resource_id' => $patientResource->id,
            'title' => 'Creación de Recurso Patient',
            'slug' => 'creacion-recurso-patient',
            'content' => $this->textoIngresoPatient(),
            'learning_objectives' => $this->objetivosIngresoPatient(),
            'interactive_examples' => $this->ejemploIngresoPatient($primerPatient),
            'quiz_questions' => $this->quizIngresoPatient(),
            'estimated_duration' => 45,
            'order' => 1,
            'is_active' => true
        ]);

        Lesson::create([
            'module_id' => $moduloIngreso->id,
            'fhir_resource_id' => $encounterResource->id,
            'title' => 'Configuración de Encounter Hospitalario',
            'slug' => 'configuracion-encounter-hospitalario',
            'content' => 'Aprende a crear y configurar un recurso Encounter para el ingreso hospitalario, incluyendo clasificación, período y razón del encuentro.',
            'learning_objectives' => '1) Crear recursos Encounter para hospitalización\n2) Aplicar códigos de clasificación correctos\n3) Estructurar referencias a otros recursos',
            'interactive_examples' => [
                [
                    'title' => 'Encounter de ingreso hospitalario',
                    'description' => 'Configurar un encuentro de tipo hospitalario',
                    'fhir_data' => $encounterResource->example_data
                ]
            ],
            'quiz_questions' => [
                [
                    'question' => 'En EncounterCL, ¿qué elementos son 1..1?',
                    'options' => ['status y class', 'type e identifier', 'IMP y AMB', 'diagnosis y hospitalization'],
                    'correct_answer' => 0,
                    'explanation' => 'status y class son 1..1. class liga a ActCode, extensible. Los códigos de tipo leídos son PR, SP y CO, con fuerza example. IMP, AMB y EMER no son ese tipo, y no se afirman como códigos de class.'
                ]
            ],
            'estimated_duration' => 30,
            'order' => 2,
            'is_active' => true
        ]);

        Lesson::create([
            'module_id' => $moduloIngreso->id,
            'fhir_resource_id' => $practitionerResource->id,
            'title' => 'Registro de Profesionales de la Salud',
            'slug' => 'registro-profesionales-salud',
            'content' => 'Aprende a crear recursos Practitioner para registrar a los profesionales de la salud que participan en la atención del paciente.',
            'learning_objectives' => '1) Crear recursos Practitioner\n2) Aplicar identificadores profesionales chilenos\n3) Estructurar información de contacto',
            'interactive_examples' => [
                [
                    'title' => 'Prestador de ejemplo, incompleto',
                    'description' => 'Identificador con valor ejemplo y sin system. No hay una URI fija leída para el RUN.',
                    'fhir_data' => $practitionerResource->example_data
                ]
            ],
            'quiz_questions' => [
                [
                    'question' => 'En el prestador del Core, ¿qué se leyó sobre el system del RUN?',
                    'options' => ['Es el endpoint que valida el RUN; no hay una URI fija leída', 'Es un código de la Superintendencia de Salud', 'Es el RUT de la organización', 'Es obligatorio publicar el RNPI en name'],
                    'correct_answer' => 0,
                    'explanation' => 'El prestador tiene slices run y rnpi. El system del RUN es el endpoint que valida el RUN. No se leyó una URI fija.'
                ]
            ],
            'estimated_duration' => 35,
            'order' => 3,
            'is_active' => true
        ]);

        // Lecciones para Egreso Hospitalario
        Lesson::create([
            'module_id' => $moduloEgreso->id,
            'fhir_resource_id' => $medicationResource->id,
            'title' => 'Prescripción de Medicamentos',
            'slug' => 'prescripcion-medicamentos',
            'content' => 'Aprende a crear recursos Medication para prescripciones médicas en el egreso hospitalario.',
            'learning_objectives' => "1) Crear recursos Medication\n2) Estructurar ingredientes y concentraciones\n3) Recordar que el binding de Medication.code es SNOMEDCTMedicationCodes con fuerza example, no ATC",
            'interactive_examples' => [
                [
                    'title' => 'Medicamento de ejemplo',
                    'description' => 'El código ATC de este ejemplo no es el binding del Core',
                    'fhir_data' => $medicationResource->example_data
                ]
            ],
            'quiz_questions' => [
                [
                    'question' => '¿A qué liga Medication.code en el Core 1.9.3?',
                    'options' => ['SNOMEDCTMedicationCodes, con fuerza example', 'ATC, con fuerza required', 'LOINC', 'ICD-10'],
                    'correct_answer' => 0,
                    'explanation' => 'El binding es SNOMEDCTMedicationCodes con fuerza example. ATC no es el binding.'
                ]
            ],
            'estimated_duration' => 40,
            'order' => 1,
            'is_active' => true
        ]);

        Lesson::create([
            'module_id' => $moduloEgreso->id,
            'fhir_resource_id' => $diagnosticReportResource->id,
            'title' => 'Resumen de Alta Hospitalaria',
            'slug' => 'resumen-alta-hospitalaria',
            'content' => 'Este ejemplo usa DiagnosticReport de FHIR R4 para un resumen. DiagnosticReport no está en el Core 1.9.3, así que no se enseña un perfil chileno para este recurso. El diagnóstico del Core publicado es otro perfil.',
            'learning_objectives' => '1) Crear DiagnosticReport\n2) Estructurar conclusiones médicas\n3) Referenciar observaciones relacionadas',
            'interactive_examples' => [
                [
                    'title' => 'Reporte de alta con conclusiones',
                    'description' => 'Crear un resumen de alta con diagnósticos',
                    'fhir_data' => $diagnosticReportResource->example_data
                ]
            ],
            'quiz_questions' => [
                [
                    'question' => '¿Qué campo contiene las conclusiones del reporte?',
                    'options' => ['conclusion', 'result', 'category', 'code'],
                    'correct_answer' => 0,
                    'explanation' => 'El campo conclusion contiene las conclusiones médicas del reporte.'
                ]
            ],
            'estimated_duration' => 50,
            'order' => 2,
            'is_active' => true
        ]);

        // Lecciones para Monitoreo de Pacientes
        Lesson::create([
            'module_id' => $moduloMonitoreo->id,
            'fhir_resource_id' => $observationResource->id,
            'title' => 'Signos Vitales y Observaciones',
            'slug' => 'signos-vitales-observaciones',
            'content' => 'Aprende a crear recursos Observation para registrar signos vitales y observaciones clínicas del paciente hospitalizado. El perfil general de observación del Core 1.9.3 es CoreObservacionCL. Los signos vitales tienen además el perfil cl-core-signos-vitales. Este ejemplo no afirma que valide contra ninguno de los dos.',
            'learning_objectives' => "1) Crear recursos Observation\n2) Aplicar códigos LOINC\n3) Distinguir CoreObservacionCL del perfil de signos vitales",
            'interactive_examples' => [
                [
                    'title' => 'Observación de temperatura corporal',
                    'description' => 'Crear una observación de signo vital',
                    'fhir_data' => $observationResource->example_data
                ]
            ],
            'quiz_questions' => [
                [
                    'question' => '¿Qué sistema de codificación se usa para observaciones?',
                    'options' => ['LOINC', 'SNOMED', 'ATC', 'ICD-10'],
                    'correct_answer' => 0,
                    'explanation' => 'LOINC (Logical Observation Identifiers Names and Codes) es el estándar para observaciones.'
                ]
            ],
            'estimated_duration' => 35,
            'order' => 1,
            'is_active' => true
        ]);

        // Lecciones para Triage de Urgencia
        Lesson::create([
            'module_id' => $moduloTriage->id,
            'fhir_resource_id' => $encounterResource->id,
            'title' => 'Triage y Clasificación de Prioridad',
            'slug' => 'triage-clasificacion-prioridad',
            'content' => 'Aprende a crear recursos Encounter para el proceso de triage en urgencias, incluyendo clasificación de prioridad.',
            'learning_objectives' => '1) Crear Encounter para triage\n2) Aplicar códigos de prioridad\n3) Estructurar observaciones de triage',
            'interactive_examples' => [
                [
                    'title' => 'Encounter de triage de urgencia',
                    'description' => 'Configurar un encuentro de triage',
                    'fhir_data' => $encounterResource->example_data
                ]
            ],
            'quiz_questions' => [
                [
                    'question' => '¿Cuál es el objetivo principal del triage?',
                    'options' => ['Clasificar por prioridad', 'Diagnosticar', 'Tratar', 'Hospitalizar'],
                    'correct_answer' => 0,
                    'explanation' => 'El triage clasifica a los pacientes según su nivel de prioridad de atención.'
                ]
            ],
            'estimated_duration' => 30,
            'order' => 1,
            'is_active' => true
        ]);

        // Lecciones para Consulta Ambulatoria
        Lesson::create([
            'module_id' => $moduloConsulta->id,
            'fhir_resource_id' => $encounterResource->id,
            'title' => 'Consulta Médica Ambulatoria',
            'slug' => 'consulta-medica-ambulatoria',
            'content' => 'Aprende a crear recursos Encounter para consultas médicas ambulatorias, incluyendo anamnesis y examen físico.',
            'learning_objectives' => '1) Crear Encounter ambulatorio\n2) Estructurar anamnesis\n3) Documentar examen físico',
            'interactive_examples' => [
                [
                    'title' => 'Consulta ambulatoria',
                    'description' => 'Configurar una consulta médica ambulatoria',
                    'fhir_data' => $encounterResource->example_data
                ]
            ],
            'quiz_questions' => [
                [
                    'question' => '¿Cuáles son los códigos de tipo de encuentro leídos en el Core chileno?',
                    'options' => ['PR, SP y CO', 'AMB, IMP y EMER', 'AMB y VR', 'EMER e IMP'],
                    'correct_answer' => 0,
                    'explanation' => 'CSTiposEncuentroCL, fuerza example: PR Programada, SP Espontánea, CO Comité. IMP, AMB y EMER no son el tipo chileno.'
                ]
            ],
            'estimated_duration' => 40,
            'order' => 1,
            'is_active' => true
        ]);

        $this->sembrarNodoNid($hospitalizado, $patientResource);

        $this->sembrarLeccionesFundamentos($fundamentos, $patientResource, $primerPatient);
    }

    private function sembrarNodoNid($hospitalizado, $patientResource)
    {
        $moduloNid = Module::updateOrCreate(
            ['slug' => 'nodo-nid'],
            [
                'area_id' => $hospitalizado->id,
                'name' => 'Nodo NID',
                'slug' => 'nodo-nid',
                'description' => 'La Ley 21.668 obliga a interoperar la ficha para la continuidad del cuidado. La Norma Técnica 231 v4.0 nombra HL7 FHIR y su guía EIS es del MINSAL. El NID identifica a la persona y no reemplaza la ficha.',
                'objectives' => 'Leer los deberes de la Ley 21.668, sin tratar el reglamento del artículo 13 como publicado. Distinguir la Ley 21.668 de la Norma Técnica 231 y de su guía EIS. El NID identifica a la persona. Consultar el MPI por el slice RUN, leer el OperationOutcome si el servidor rechaza, y no confundir el Core publicado 1.9.3 con el build del NID.',
                'icon' => 'fas fa-project-diagram',
                'order' => 4,
                'is_active' => true
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'nodo-nid'],
            [
                'module_id' => $moduloNid->id,
                'fhir_resource_id' => $patientResource->id,
                'title' => 'Nodo NID',
                'slug' => 'nodo-nid',
                'content' => <<<'TEXT'
La Ley 21.668, Diario Oficial 28 de mayo de 2024, modifica la Ley 20.584. El texto está en https://www.bcn.cl/leychile/navegar?idNorma=1203827

La ficha es el instrumento obligatorio. La custodia es de uno o más prestadores, los que hicieron las atenciones. La finalidad es integrar la información y permitir una atención continua, coordinada y centrada en la persona (artículo 12).

Puede ser electrónica, en papel u otro soporte, si el registro es completo y se aseguran acceso oportuno, conservación, confidencialidad y autenticidad del contenido y de los cambios. En papel, el conjunto mínimo de datos lo fija el Ministerio por resolución (artículo 12).

El prestador conserva la ficha al menos quince años. Debe cumplir la Ley 19.628, adoptar medidas para interoperar con otros prestadores, y dar acceso oportuno a lo necesario para la continuidad del cuidado cuando lo pide un profesional que participa directamente en la atención (artículo 13).

El reglamento del Ministerio fija la forma de almacenamiento y las normas de administración, protección, eliminación e interoperabilidad (artículo 13). La ley no nombra FHIR, HL7, el Core ni el NID.

El acceso que la ley agrega: el Ministerio de Salud, la Superintendencia de Salud en su fiscalización, y el prestador individual y los profesionales que participan directamente en la atención, solo los datos esenciales para la continuidad (artículo 13, letras e, f y g).

La ley no exige FHIR ni el NID. El estándar técnico lo fija el reglamento del artículo 13. Esta lección no lo da por publicado.

La ley no exige HL7. Lo nombran la Norma Técnica 231 y el lineamiento del Ministerio, que ya eligió FHIR R4 y por eso el sitio lo enseña. La ley obliga a interoperar y no nombra HL7. El lineamiento de arquitectura dice que el Ministerio decidió usar FHIR R4 como estándar sintáctico, porque es la versión que HL7 revisó: https://interoperabilidad.minsal.cl/docs/especificacion-de-la-arquitectura/estandares-perfiles.html Eso no es la Ley 21.668. Esta lección no dice que la ley exija HL7.

La ley no exige HL7; la Norma Técnica 231 sí lo nombra. La guía EIS es v1.0.0 sobre FHIR R4 y no es el Core 1.9.3.

La Norma Técnica N° 231, Estándares de Información en Salud (EIS) v4.0, la aprueba el Decreto Exento N° 74 del 20 de noviembre de 2026, de la Subsecretaría de Salud Pública. Se publicó en el Diario Oficial N° 44.619 del 9 de diciembre de 2026 y deja sin efecto el Decreto Exento N° 9 de 2023. Es de aplicación obligatoria para todos los establecimientos e instituciones de salud, públicos y privados. En la sección XII.A define HL7 FHIR como estándar de interoperabilidad sintáctica y su guía es la Guía EIS del MINSAL, v1.0.0 STU 1 sobre FHIR R4 (https://interoperabilidad.minsal.cl/fhir/ig/eis/). No es el reglamento del artículo 13 de la Ley 21.668, no es el nodo del decreto 12 y no es el NID. Tampoco reemplaza al Core Chileno.

Dos prestadores intercambian solo lo necesario para la continuidad del cuidado, a quien el artículo 13 autoriza. El NID sirve para identificar a la persona, no reemplaza la ficha.

En salud, el núcleo de datos es el Núcleo de Interoperabilidad de Datos (NID) del MINSAL. No es el nodo del decreto 12. Cubre el índice maestro de pacientes (MPI) y el directorio de prestadores (HPD). No es el nodo laboral-previsional.

Para consultar el MPI se usa el slice RUN del identificador. En el paciente del build continuo, ese slice es 0..1. En todos los slices, identifier.type es 1..1. En el slice RUN, la extensión digitoVerificador es 1..1 y su URL es http://hl7.org/fhir/StructureDefinition/identifier-checkDigit. No se leyó un system fijo para el RUN: la consulta no debe inventar uno.

Si el servidor rechaza la consulta o el recurso, la respuesta que hay que leer es un OperationOutcome. En FHIR R4, OperationOutcome.issue es 1..*. No es un diagnóstico. Bundle.type, si la respuesta viene en un paquete, es 1..1.

El Core que esta plataforma enseña como publicado es el 1.9.3. El paciente MINSALPaciente del NID 0.4.9 es un build continuo: no es una publicación autorizada y se apoya en el Core del build continuo, no en el 1.9.3. No hay que confundirlos. La ficha de referencia está en /fhir/nodo.
TEXT,
                'learning_objectives' => "1) Leer los deberes de la Ley 21.668: continuidad del cuidado, quince años y Ley 19.628\n2) Distinguir la Ley 21.668 de la Norma Técnica 231: la ley no exige HL7; la norma sí lo nombra\n3) Saber que la guía EIS es v1.0.0 sobre FHIR R4 y no es el Core 1.9.3\n4) Consultar el MPI por el slice RUN, sin un system inventado\n5) Leer OperationOutcome.issue si el servidor rechaza",
                'interactive_examples' => [
                    [
                        'title' => 'Paciente de ejemplo, incompleto',
                        'description' => 'No es una consulta al MPI y no valida.',
                        'fhir_data' => $patientResource->example_data
                    ]
                ],
                'quiz_questions' => [
                    [
                        'question' => 'Según el texto publicado, ¿la Ley 21.668 nombra HL7?',
                        'options' => [
                            'No. La ley no exige HL7. Lo nombra la Norma Técnica 231 y el lineamiento del Ministerio eligió FHIR R4',
                            'Sí, el Diario Oficial nombra HL7',
                            'Sí, el artículo 13 nombra el NID',
                            'Sí, el artículo 12 nombra el Core 1.9.3',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'La ley no exige HL7. La Norma Técnica 231 v4.0 sí nombra HL7 FHIR como estándar de interoperabilidad sintáctica, y el lineamiento de arquitectura del Ministerio eligió FHIR R4. La ley no exige FHIR ni el NID.'
                    ],
                    [
                        'question' => 'Si el servidor rechaza la consulta al MPI, ¿qué se lee?',
                        'options' => ['OperationOutcome, con issue 1..*', 'Un Condition de diagnóstico', 'El Core 1.9.3 como si fuera el rechazo', 'Un Bundle sin type'],
                        'correct_answer' => 0,
                        'explanation' => 'La respuesta de error es un OperationOutcome. issue es 1..*. No es un diagnóstico. Bundle.type, cuando hay paquete, es 1..1.'
                    ],
                    [
                        'question' => 'El paciente del NID 0.4.9, ¿sobre qué guía está?',
                        'options' => ['El build continuo del NID, no el Core 1.9.3 publicado', 'El Core publicado 1.9.3', 'Una URI fija de RUN', 'El nodo laboral-previsional'],
                        'correct_answer' => 0,
                        'explanation' => '0.4.9 es build continuo, no publicación autorizada. Se apoya en el Core del build continuo, no en el 1.9.3.'
                    ],
                    [
                        'question' => '¿Qué norma sí nombra HL7 FHIR como estándar sintáctico?',
                        'options' => [
                            'La Norma Técnica 231 v4.0, obligatoria para los establecimientos',
                            'La Ley 21.668',
                            'El decreto 12 del Estado',
                            'El NID',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'La Ley 21.668 no nombra HL7. La Norma Técnica 231 v4.0 lo nombra en la sección XII.A y es obligatoria para todos los establecimientos e instituciones de salud, públicos y privados.'
                    ]
                ],
                'estimated_duration' => 20,
                'order' => 1,
                'is_active' => true
            ]
        );
    }

    private function sembrarLeccionesFundamentos($fundamentos, $patientResource, $primerPatient)
    {
        $moduloFundamentos = Module::updateOrCreate(
            ['slug' => 'fundamentos'],
            [
                'area_id' => $fundamentos->id,
                'name' => 'Antes del JSON',
                'slug' => 'fundamentos',
                'description' => 'El porqué, la Norma 231, el perfil, el árbol y el identificador. El JSON va al final.',
                'objectives' => "1) Decir por qué dos sistemas necesitan un paciente común\n2) Distinguir la Ley 21.668 de la Norma Técnica 231 y separar la guía EIS del Core\n3) Leer un recurso como árbol antes de escribir\n4) Ver un solo JSON al final",
                'icon' => 'fas fa-book-open',
                'order' => 1,
                'is_active' => true
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'por-que-interoperar'],
            [
                'module_id' => $moduloFundamentos->id,
                'fhir_resource_id' => $patientResource->id,
                'title' => 'Por qué se intercambia',
                'slug' => 'por-que-interoperar',
                'content' => <<<'TEXT'
Dos sistemas no comparten la misma base. El hospital tiene su ficha. El centro médico tiene otra. Si la persona llega a urgencia, el segundo sistema no ve la ficha del primero salvo que alguien se la entregue.

La Ley 21.668 obliga al prestador a interoperar la ficha para la continuidad del cuidado, a conservarla al menos quince años y a cumplir la Ley 19.628. El texto no nombra FHIR, HL7 ni el Core. El enlace es https://www.bcn.cl/leychile/navegar?idNorma=1203827. El estándar técnico lo fija el reglamento del artículo 13. Esta lección no lo da por publicado.

La Ley 21.668 no nombra FHIR, HL7 ni el Core: https://www.bcn.cl/leychile/navegar?idNorma=1203827 . El estándar técnico que la ley encarga al reglamento del artículo 13 no consta publicado. Aparte, el MINSAL aprobó la Norma Técnica 231 v4.0, obligatoria para todos los establecimientos, que sí nombra HL7 FHIR como estándar de interoperabilidad sintáctica. La aprueba el Decreto Exento N° 74 del 20 de noviembre de 2026 y su guía FHIR R4 es la Guía EIS: https://interoperabilidad.minsal.cl/fhir/ig/eis/ . El lineamiento de arquitectura del Ministerio también eligió FHIR R4.

El perfil nacional publicado que vamos a usar es el Core Chileno 1.9.3, CL Paciente: https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePacienteCl. Un JSON es solo la forma de escribir ese modelo. Antes de ver una llave hay que saber qué se está identificando y por qué el otro sistema lo puede reconocer.
TEXT,
                'learning_objectives' => "1) Decir por qué dos sistemas necesitan un paciente común\n2) Separar la ley, la Norma 231, el lineamiento y el Core\n3) Dejar el JSON para el final del módulo",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => '¿La Ley 21.668 exige FHIR?',
                        'options' => [
                            'No. Obliga a interoperar la ficha y no nombra FHIR.',
                            'Sí, nombra FHIR R4.',
                            'Sí, nombra el Core 1.9.3.',
                            'Sí, nombra el nodo del decreto 12.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'La ley no nombra FHIR. Sí lo hace la Norma Técnica 231 v4.0, obligatoria para los establecimientos, y el lineamiento de arquitectura eligió FHIR R4.'
                    ],
                    [
                        'question' => '¿Qué es el JSON en este módulo?',
                        'options' => [
                            'La escritura del modelo, y va al final.',
                            'El modelo mismo.',
                            'La ley.',
                            'El identificador de la persona.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'El JSON escribe un recurso. No reemplaza la razón del intercambio ni el perfil.'
                    ]
                ],
                'estimated_duration' => 20,
                'order' => 1,
                'is_active' => true
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'norma-231'],
            [
                'module_id' => $moduloFundamentos->id,
                'fhir_resource_id' => $patientResource->id,
                'title' => 'La Norma Técnica 231',
                'slug' => 'norma-231',
                'content' => <<<'TEXT'
La Ley 21.668 obliga a interoperar la ficha para la continuidad del cuidado. No nombra HL7 ni FHIR. Aparte de la ley existe una norma técnica del Ministerio de Salud que sí lo hace.

Se llama Norma Técnica N° 231, Estándares de Información en Salud (EIS), versión 4.0. La aprobó el Decreto Exento N° 74, del 20 de noviembre de 2026, y se publicó en el Diario Oficial N° 44.619 del 9 de diciembre de 2026. Deja sin efecto el Decreto Exento N° 9 de 2023.

La norma es de aplicación obligatoria para todos los establecimientos e instituciones de salud del país, públicos y privados. No es el reglamento del artículo 13 de la Ley 21.668, no es el nodo del decreto 12 y no es el NID. Tampoco reemplaza al Core Chileno.

¿Qué fija? Los conjuntos de datos y sus estándares semánticos: cómo se identifica a las personas y a los prestadores, qué datos sociodemográficos se registran, cómo se codifican los diagnósticos y exámenes, y cómo se ordenan la dirección y la trazabilidad logística.

En la sección XII.A la norma llama a HL7 FHIR el estándar de interoperabilidad sintáctica. Define cada elemento con tipo de dato, exigencia y ocurrencia:

- Exigencia: Obligatorio u Opcional.
- Ocurrencia: Única o Múltiple.

Esa es la misma idea que la cardinalidad de FHIR. Obligatorio pide al menos un valor; Opcional permite ninguno. Única permite hasta uno; Múltiple permite más de uno. La norma no escribe 0..1 ni 1..*: lo dice con palabras, y la guía EIS lo traduce a artefactos FHIR.

La guía EIS es v1.0.0 STU 1, sobre FHIR R4. Publica CodeSystem, ValueSet, perfiles de tipo de dato, extensiones y modelos lógicos. Por ejemplo, su perfil de identificador de paciente usa un catálogo que incluye RUN, NIP, Número de Historia Clínica e IPE. Ese catálogo no es el CSTipoIdentificador del Core Chileno: son listas distintas y no se mezclan. La guía EIS no fija un system para el RUN, así que no se inventa una URI.

La guía EIS no es el Core Chileno. La EIS es del MINSAL y describe los datos y sus códigos. El Core 1.9.3 es de HL7 Chile y perfila recursos como Patient o Encounter. Se usan juntos.

La propia norma dice que no debe usarse como material de formación en fundamentos. Por eso esta lección explica, y la fuente que manda es el texto oficial: https://interoperabilidad.minsal.cl/fhir/ig/eis/es/marco-normativo.html

Enlaces: guía EIS https://interoperabilidad.minsal.cl/fhir/ig/eis/ ; listas oficiales https://deis.minsal.cl/centrofic/#documentacion
TEXT,
                'learning_objectives' => "1) Decir quién aprueba la Norma 231 y a quién obliga\n2) Leer exigencia y ocurrencia como la cardinalidad que se verá en el JSON\n3) Separar la guía EIS del MINSAL del Core Chileno",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => '¿Qué norma sí nombra HL7 FHIR como estándar sintáctico?',
                        'options' => [
                            'La Norma Técnica 231 v4.0, obligatoria para los establecimientos.',
                            'La Ley 21.668.',
                            'El Decreto 12 del Estado.',
                            'El NID del MINSAL.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'La Ley 21.668 no nombra HL7. Lo nombra la Norma Técnica 231 v4.0, obligatoria para todos los establecimientos e instituciones de salud, públicos y privados.'
                    ],
                    [
                        'question' => 'En la Norma 231, ¿qué significa que un elemento sea Obligatorio y Único?',
                        'options' => [
                            'Debe aparecer a lo menos una vez y no se repite.',
                            'Puede no aparecer y puede repetirse.',
                            'Debe aparecer una sola vez y puede repetirse.',
                            'No tiene cardinalidad.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Obligatorio pide al menos un valor y Único permite hasta uno. Es la misma idea de 1..1 en FHIR.'
                    ],
                    [
                        'question' => '¿La guía EIS es el Core Chileno?',
                        'options' => [
                            'No. La EIS es del MINSAL y describe datos y códigos; el Core 1.9.3 es de HL7 Chile y perfila recursos.',
                            'Sí, la EIS es el Core 1.9.3 con otro nombre.',
                            'Sí, el MINSAL publica el Core Chileno.',
                            'No. La EIS es una ley.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'La EIS es del MINSAL y traduce la Norma 231 a perfiles de tipo de dato y terminologías. El Core 1.9.3 es de HL7 Chile. Se complementan.'
                    ]
                ],
                'estimated_duration' => 20,
                'order' => 2,
                'is_active' => true
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'recurso-perfil-instancia'],
            [
                'module_id' => $moduloFundamentos->id,
                'fhir_resource_id' => $patientResource->id,
                'title' => 'Recurso, perfil e instancia',
                'slug' => 'recurso-perfil-instancia',
                'content' => <<<'TEXT'
Un recurso es el tipo de cosa. Patient es la persona que recibe atención: datos demográficos y administrativos, no el diagnóstico ni el encuentro.

Un perfil aprieta ese tipo para un país o un caso. El perfil que usamos se llama CL Paciente. Su URL canónica, leída en la guía 1.9.3, es https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePacienteCl. No se usa el nombre ClPatient: esa URL no está en el Core publicado.

Una instancia es una persona concreta escrita según ese perfil. Cuando la instancia declara el perfil, lo hace en meta.profile con esa URL. Declararlo no demuestra que cumpla el perfil. Cumplir es otra revisión.

Patient.id es el id de esa instancia dentro de un servidor. Sirve para que, en ese servidor, un encuentro apunte a este paciente. No es el RUN. Otro servidor puede usar otro id para la misma persona. Por eso la identidad que viaja entre sistemas no es el id.
TEXT,
                'learning_objectives' => "1) Distinguir recurso, perfil e instancia\n2) Leer la URL canónica de CL Paciente\n3) Separar el id del servidor y la identidad de la persona",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => '¿Qué es CL Paciente?',
                        'options' => [
                            'El perfil chileno del recurso Patient.',
                            'Un JSON de ejemplo.',
                            'El id del servidor.',
                            'La Ley 21.668.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'CL Paciente es el perfil. La URL canónica es CorePacienteCl en el Core 1.9.3.'
                    ],
                    [
                        'question' => '¿Qué es Patient.id?',
                        'options' => [
                            'El id de la instancia en un servidor.',
                            'El RUN.',
                            'El nombre oficial.',
                            'El perfil.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'El id local no identifica a la persona fuera de ese servidor.'
                    ]
                ],
                'estimated_duration' => 20,
                'order' => 3,
                'is_active' => true
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'arbol-de-nodos'],
            [
                'module_id' => $moduloFundamentos->id,
                'fhir_resource_id' => $patientResource->id,
                'title' => 'El árbol de nodos',
                'slug' => 'arbol-de-nodos',
                'content' => <<<'TEXT'
Un recurso es un árbol. Cada nodo tiene nombre, cardinalidad y tipo.

La cardinalidad dice cuántas veces puede aparecer. 0..1 es opcional, una vez. 1..1 es obligatorio, una vez. 0..* es una lista que puede venir vacía. 1..* es una lista con al menos un elemento.

En CL Paciente 1.9.3 se leyó:

- Patient.identifier es 0..*. Es una lista de identificadores. Puede no venir ninguno, y pueden venir varios.
- Patient.name es 0..*. El nombre no es obligatorio.
- Si se usa el slice NombreOficial, name.use es 1..1 y el patrón es official.
- Si se usa el slice NombreSocial, name.use es 1..1 y el patrón es usual.
- Patient.identifier.use, type, system, value y assigner son 0..1. Son hijos de un identificador, no hermanos de Patient.

Un hijo no flota. system no es un dato del Patient: es un hijo de un identifier. family no es un dato suelto: es un hijo de un name. El segundo apellido no es otro family. Es la extensión SegundoApellido sobre el family del nombre oficial: https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/SegundoApellido

El texto del perfil, en identifier, dice además: de poseer una cédula de identidad con RUN vigente, este debe ser ingresado. Eso no cambia la cardinalidad a 1..1. La lista sigue siendo 0..*. La regla aparece cuando hay cédula con RUN vigente. El perfil no parte el RUN en un slice propio.

Cuando más adelante se escriba JSON, cada nodo de este árbol será una clave. Una cardinalidad con * será un arreglo. Una cardinalidad 0..1 será un objeto o un valor, o no estará.
TEXT,
                'learning_objectives' => "1) Leer un recurso como árbol\n2) Usar la cardinalidad antes de escribir\n3) Ver que un hijo solo existe dentro de su padre",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => 'En CL Paciente 1.9.3, ¿cuál es la cardinalidad de Patient.name?',
                        'options' => ['0..*', '1..1', '1..*', '0..0'],
                        'correct_answer' => 0,
                        'explanation' => 'El nombre no es obligatorio.'
                    ],
                    [
                        'question' => '¿Dónde vive el segundo apellido?',
                        'options' => [
                            'En la extensión SegundoApellido, sobre family del nombre oficial.',
                            'En un segundo family.',
                            'En identifier.',
                            'En Patient.id.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'El primer apellido va en family. El segundo va en la extensión.'
                    ]
                ],
                'estimated_duration' => 20,
                'order' => 4,
                'is_active' => true
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'identificador-entre-nodos'],
            [
                'module_id' => $moduloFundamentos->id,
                'fhir_resource_id' => $patientResource->id,
                'title' => 'El identificador y los otros nodos',
                'slug' => 'identificador-entre-nodos',
                'content' => <<<'TEXT'
El otro sistema no recibe la base. Recibe nodos. Para reconocer a la misma persona necesita un identificador que ambos entiendan, no el id interno de un servidor.

identifier es la lista. Cada elemento de la lista es un nodo identificador, con sus propios hijos:

- use dice el propósito: usual, official, temp, secondary u old. En el perfil es 0..1. Si hay cédula de identidad nacional, la guía sugiere usarla como identificador.
- type dice qué documento es. Es 0..1. El binding es extensible al ValueSet VSTiposDocumentos. Ese ValueSet incluye tres sistemas de códigos: CSTipoIdentificador, v2-0203 y CSCodigoDNI.
- system es el espacio de nombres. El value solo es único dentro de ese system. Dos fichas pueden tener el mismo número si el system es distinto. En el perfil, system es 0..1 y no hay un patrón obligatorio.
- value es el número o el texto del identificador. Es 0..1.
- assigner es quién emitió el identificador. Es 0..1.

En CSTipoIdentificador se leyeron, entre otros, estos códigos: 01 RUN, 02 RUN provisorio, 03 RUN madre, 05 pasaporte y 12 número de ficha clínica del sistema local. El sistema de ese código es https://hl7chile.cl/fhir/ig/clcore/CodeSystem/CSTipoIdentificador

El texto del perfil agrega otra regla para quien no tiene documento: el tipo usa v2-0203, que es extensible, y el código MR es el número de registro clínico abierto en el establecimiento. MR no es el RUN. Si la persona tiene RUN y además ficha local, son dos nodos dentro de identifier, no uno solo.

El ejemplo publicado del Core, Patient/PacienteCL, hace otra cosa en type: pone el código NNCHL del CodeSystem CSCodigoDNI, cuya glosa es Chile, y además la extensión CodigoPaises con el código 152. El system de ese ejemplo es http://regcivil.cl/Validacion/RUN. El perfil no fija esa URI. No se enseña como system oficial. El value de ese ejemplo no se copia en este curso.

La lección que está hoy en el sitio junta en un solo identificador el tipo MR, un system de hospital y un value con forma de RUN. Eso mezcla la ficha local y el RUN. El otro nodo no puede saber cuál de las dos cosas recibió.

Los otros recursos no copian al paciente. Lo apuntan. Encounter.subject es una referencia al paciente. Dentro de un servidor, la referencia usa el id local, por ejemplo Patient/ejemplo. Entre dos servidores, el que recibe busca por el identificador y después usa el id que él mismo guardó. Patient.id no viaja como RUN. El RUN viaja en un nodo identifier.

La Norma Técnica 231 v4.0 trae otro catálogo de tipos de identificador, publicado en la guía EIS. Incluye RUN (1), RUN Materno/Progenitor (2), Número de Pasaporte (4), Número de Documento Identificador de País de Origen (5), Número de Identificador Provisorio (NIP, 6), Número de Historia Clínica (7) e Identificación Provisoria del Estudiante (IPE, 8). Es un sistema de códigos del MINSAL, distinto del CSTipoIdentificador del Core. No se mezclan. La guía EIS no fija un system para el RUN; sigue sin inventarse una URI. El perfil de la EIS se llama DEIS Identificador Paciente; el que agrega el dígito verificador es DEIS Identificador Paciente con dígito y usa la extensión http://hl7.org/fhir/StructureDefinition/identifier-checkDigit.
TEXT,
                'learning_objectives' => "1) Leer los hijos de un identifier\n2) Separar el RUN de la ficha local\n3) Ver cómo otro recurso apunta al paciente\n4) Separar el catálogo de la EIS del CSTipoIdentificador del Core",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => '¿Qué hace único a un value?',
                        'options' => [
                            'El system donde vive. El value solo no alcanza.',
                            'El value, en cualquier system.',
                            'Patient.id.',
                            'El nombre.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'system es el espacio de nombres. El mismo número en otro system es otro identificador.'
                    ],
                    [
                        'question' => 'Si hay RUN y ficha local, ¿cuántos nodos identifier corresponden?',
                        'options' => [
                            'Dos, hermanos dentro de la lista.',
                            'Uno, con el RUN en el tipo MR.',
                            'Ninguno, porque name basta.',
                            'Uno, y el RUN va en Patient.id.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Son dos identificadores. MR y el código 12 hablan de la ficha local, no del RUN.'
                    ],
                    [
                        'question' => '¿Cuál es la relación entre el catálogo de identificadores de la EIS y el CSTipoIdentificador del Core?',
                        'options' => [
                            'Son catálogos distintos; no se mezclan.',
                            'La EIS reemplaza al CSTipoIdentificador del Core.',
                            'Son el mismo catálogo con otro nombre.',
                            'El Core usa los códigos de la EIS.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'La EIS es un catálogo del MINSAL, publicado en la guía EIS. El CSTipoIdentificador es del Core Chileno. Son listas distintas y no se mezclan. La EIS no fija un system para el RUN.'
                    ]
                ],
                'estimated_duration' => 20,
                'order' => 5,
                'is_active' => true
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'primer-json'],
            [
                'module_id' => $moduloFundamentos->id,
                'fhir_resource_id' => $patientResource->id,
                'title' => 'El primer JSON',
                'slug' => 'primer-json',
                'content' => <<<'TEXT'
Este es el primer JSON del curso. Cada clave es un nodo del árbol. El arreglo identifier tiene dos nodos hermanos.

id es ejemplo. Es el id de esta instancia en un servidor de práctica. No es el RUN.

meta.profile declara CL Paciente con la URL canónica del Core 1.9.3. Declararlo no valida el recurso.

El primer identifier tiene use official. Su type usa el código 01, glosa RUN, del CodeSystem CSTipoIdentificador. system es la URI que usa el ejemplo publicado Patient/PacienteCL. El perfil no la exige: identifier.system es 0..1 y no tiene patrón. value es la palabra ejemplo, no un RUN real.

El segundo identifier es la ficha local. type usa el código 12 del mismo CodeSystem. system es urn:ejemplo:ficha-local. Esa URI no está en la guía: es un espacio de nombres de práctica, para mostrar que la ficha no vive en el mismo system que el RUN. value es ejemplo-ficha.

name tiene un nodo. use official calza con el slice NombreOficial, donde use es 1..1. family es el primer apellido, Demo. El segundo apellido, Ejemplo, va en la extensión SegundoApellido, no en otro family. given es Paciente.

No vienen gender, birthDate ni address. En el perfil son 0..1. Esta lección no los necesita para ver la identidad.

El ejemplo publicado agrega, en el tipo del documento, el código NNCHL y la extensión CodigoPaises. No está en este JSON a propósito. Se lee en https://hl7chile.cl/fhir/ig/clcore/Patient-PacienteCL.json cuando haga falta el documento de otro país o el país de emisión.
TEXT,
                'learning_objectives' => "1) Reconocer en el JSON los nodos de las lecciones anteriores\n2) Separar id, RUN y ficha\n3) No tomar los system de ejemplo como URI oficiales",
                'interactive_examples' => [
                    [
                        'title' => 'JSON de esta lección',
                        'description' => '',
                        'fhir_text' => $primerPatient
                    ]
                ],
                'quiz_questions' => [
                    [
                        'question' => 'En este JSON, ¿qué es id?',
                        'options' => [
                            'El id local de la instancia.',
                            'El RUN.',
                            'La ficha.',
                            'El perfil.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'El RUN está en el primer identifier, con value ejemplo. id no es el RUN.'
                    ],
                    [
                        'question' => '¿Por qué hay dos objetos dentro de identifier?',
                        'options' => [
                            'Porque el RUN y la ficha local son dos nodos.',
                            'Porque el nombre se parte en dos.',
                            'Porque Patient.id se repite.',
                            'Porque name es 1..1.',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Cada objeto es un identificador. El system de cada uno es distinto.'
                    ]
                ],
                'estimated_duration' => 20,
                'order' => 6,
                'is_active' => true
            ]
        );
    }

    private function sumarFundamentosEnBaseExistente()
    {
        $patientResource = FhirResource::where('resource_type', 'Patient')->first();
        if (!$patientResource) {
            return;
        }

        $primerPatient = $this->primerPatientJson();
        $lesson = Lesson::where('slug', 'creacion-recurso-patient')->first();
        if ($lesson) {
            $lesson->content = $this->textoIngresoPatient();
            $lesson->learning_objectives = $this->objetivosIngresoPatient();
            $lesson->interactive_examples = $this->ejemploIngresoPatient($primerPatient);
            $lesson->quiz_questions = $this->quizIngresoPatient();
            $lesson->save();
        }

        $hospitalizado = Area::where('slug', 'hospitalizado')->first();
        if ($hospitalizado) {
            $this->sembrarNodoNid($hospitalizado, $patientResource);
        }

        $fundamentos = Area::where('slug', 'fundamentos')->first();
        if (!$fundamentos) {
            $fundamentos = Area::create([
                'name' => 'Fundamentos',
                'slug' => 'fundamentos',
                'description' => 'Lo que hay que saber antes de leer un JSON: el intercambio, el perfil y los nodos.',
                'icon' => 'fas fa-book-open',
                'color' => '#4F46E5',
                'order' => 0,
                'is_active' => true
            ]);
        }

        $this->sembrarLeccionesFundamentos($fundamentos, $patientResource, $primerPatient);
    }

    private function primerPatientJson()
    {
        return <<<'JSON'
{
  "resourceType": "Patient",
  "id": "ejemplo",
  "meta": {
    "profile": [
      "https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePacienteCl"
    ]
  },
  "identifier": [
    {
      "use": "official",
      "type": {
        "coding": [
          {
            "system": "https://hl7chile.cl/fhir/ig/clcore/CodeSystem/CSTipoIdentificador",
            "code": "01",
            "display": "RUN"
          }
        ]
      },
      "system": "http://regcivil.cl/Validacion/RUN",
      "value": "ejemplo"
    },
    {
      "use": "usual",
      "type": {
        "coding": [
          {
            "system": "https://hl7chile.cl/fhir/ig/clcore/CodeSystem/CSTipoIdentificador",
            "code": "12",
            "display": "Número de Ficha Clínica Sistema Local"
          }
        ]
      },
      "system": "urn:ejemplo:ficha-local",
      "value": "ejemplo-ficha"
    }
  ],
  "name": [
    {
      "use": "official",
      "family": "Demo",
      "_family": {
        "extension": [
          {
            "url": "https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/SegundoApellido",
            "valueString": "Ejemplo"
          }
        ]
      },
      "given": ["Paciente"]
    }
  ]
}
JSON;
    }

    private function textoIngresoPatient()
    {
        return <<<'TEXT'
Esta lección arma el paciente del ingreso. El porqué, el árbol y los identificadores están en Fundamentos. Aquí se usa eso.

El encuentro no copia estos datos. Los apunta. Dentro de este servidor la referencia es Patient/ejemplo, el id de esta instancia. El otro sistema, si no tiene ese id, busca el primer identifier: system más value. El value de práctica es la palabra ejemplo. El system es el del ejemplo publicado, y el perfil no lo fija.

La ficha del establecimiento es el segundo identifier. No se guarda dentro del RUN. El tipo MR de v2-0203, que el perfil nombra para quien no tiene documento, tampoco se usa para disfrazar un RUN.

El nombre oficial lleva el primer apellido en family y el segundo en la extensión. name sigue siendo 0..*. Este ejemplo lo trae para que el ingreso se pueda leer, no porque el perfil lo exija.
TEXT;
    }

    private function objetivosIngresoPatient()
    {
        return "1) Armar el paciente que el encuentro va a referenciar\n2) Mantener el RUN y la ficha en nodos distintos\n3) Usar el id local solo en la referencia";
    }

    private function ejemploIngresoPatient($primerPatient)
    {
        return [
            [
                'title' => 'JSON de esta lección',
                'description' => '',
                'fhir_text' => $primerPatient
            ]
        ];
    }

    private function quizIngresoPatient()
    {
        return [
            [
                'question' => 'Si hay cédula con RUN vigente, ¿dónde dice el Core 1.9.3 que va el RUN?',
                'options' => ['En Patient.identifier', 'En Patient.name', 'En Patient.address', 'En un system fijo que la guía publica'],
                'correct_answer' => 0,
                'explanation' => 'El RUN va en identifier. Patient.identifier es 0..* y no hay slice de RUN. No se leyó un system fijo.'
            ],
            [
                'question' => 'En el Core Paciente Cl 1.9.3, ¿cuál es la cardinalidad de Patient.name?',
                'options' => ['0..*', '1..1', '1..*', '0..0'],
                'correct_answer' => 0,
                'explanation' => 'El nombre no es obligatorio. Patient.name es 0..*.'
            ]
        ];
    }

}
