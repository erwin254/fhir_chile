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
                'description' => 'Para profesionales de la salud: por qué se comparte la ficha, qué significa interoperar, cómo se reconoce al paciente y qué datos acuerda Chile. El JSON va al final.',
                'objectives' => "1) Explicar por qué la ficha debe acompañar al paciente entre establecimientos\n2) Distinguir la Ley 21.668 de la Norma Técnica 231 y la guía EIS del Core Chileno\n3) Leer una ficha FHIR por sus secciones y sus identificadores\n4) Entender el primer JSON como una ficha llena, no como código",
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
Ejemplo con datos inventados. Una persona de 68 años se atiende el lunes en su CESFAM. Le diagnostican hipertensión, le indican un medicamento y le piden un hemograma. En la ficha queda anotada una alergia a la penicilina. El viernes llega a la urgencia de otro hospital con fiebre y tos.

La médica de urgencia necesita saber qué medicamentos usa, qué exámenes se hizo y qué alergias registra. Si el sistema de urgencia no puede leer la ficha del CESFAM, esa información no está a la vista. Se puede llamar por teléfono, pedir un resumen en papel o confiar en lo que la persona recuerde. En una urgencia eso cuesta tiempo y aumenta el riesgo de error: la persona no siempre sabe el nombre del remedio ni la dosis.

La ficha clínica está pensada para acompañar a la persona entre establecimientos. Que el hospital pueda leer y usar lo que el CESFAM registró es lo que llamamos interoperabilidad. El objetivo es la continuidad del cuidado: que la atención de hoy no empiece de cero.

Qué no es interoperar

No es mandar un PDF ni una foto de la ficha. Un PDF se puede abrir en cualquier computador, pero el sistema del hospital no puede leer esos datos como datos: no puede compararlos, ordenarlos ni usarlos, por ejemplo, para advertir que la persona tiene una alergia.

Interoperar es que dos sistemas intercambien información y que el segundo la entienda y la pueda usar. Para eso hacen falta tres acuerdos:

- La estructura: los dos ordenan la información de la misma forma. Una sección para la persona, otra para la atención, otra para el examen.
- El lenguaje: los dos usan el mismo código para lo mismo. Un sistema puede escribir "HTA" y otro "hipertensión arterial"; si no hay un código común, el computador no sabe que hablan de lo mismo. Lo mismo pasa con el número de ficha, que no es el RUN.
- La conexión: una forma de pedir los datos y recibirlos. El sistema de urgencia consulta al del CESFAM y el otro responde.

En Chile ese lenguaje común es HL7 FHIR, versión R4. FHIR no es una base de datos única ni un sistema central: cada establecimiento conserva su ficha, y FHIR es la manera acordada de escribirla y de compartirla.

Quién se conecta con quién

Los nodos son los establecimientos e instituciones que tienen información clínica: un CESFAM, un hospital, una urgencia, un laboratorio, una farmacia, una plataforma de resultados. Cada uno guarda su propia ficha.

Cuando el sistema de urgencia necesita datos, consulta al sistema del otro establecimiento o a un nodo central, y recibe solo lo que le corresponde: la persona, sus atenciones recientes, sus medicamentos, sus alergias. No se mueve la ficha completa de un lado a otro.

En el centro de la red está el NID (Núcleo de Interoperabilidad de Datos) del MINSAL. Es un índice maestro de pacientes y un directorio de prestadores de salud: sirve para reconocer a la persona y saber en qué establecimientos hay registros suyos, para pedir la ficha donde corresponde. No guarda la ficha clínica ni la reemplaza. Tampoco es el nodo del decreto 12 de la Administración del Estado ni tiene relación con el nodo laboral de Previsión Social. Y el NID todavía no tiene una versión oficial publicada: lo que circula es un borrador y un build continuo, que no es publicación autorizada.

El mismo paciente, varios números

Cada establecimiento le pone a la persona un número interno para su ficha: el folio del hospital, el número de ficha del CESFAM. Ese número sirve dentro de ese establecimiento y no dice quién es la persona en otra parte. El RUN es distinto: es nacional y acompaña a la persona. Una misma persona puede tener su RUN y además el número de ficha de cada establecimiento. Para que el otro sistema no los confunda, cada número tiene que decir qué es. Eso se ve en la lección del identificador.

Qué dice la ley

La Ley 21.668 obliga a los prestadores a interoperar la ficha clínica para la continuidad del cuidado, a conservarla al menos quince años y a cumplir la Ley 19.628 sobre datos personales. La ley no nombra HL7 ni FHIR: redacta deberes, no un formato.

La Norma Técnica N° 231 v4.0 sí nombra HL7 FHIR como estándar de interoperabilidad sintáctica. La aprobó el Decreto Exento N° 74 del 20 de noviembre de 2026, se publicó en el Diario Oficial N° 44.619 del 9 de diciembre de 2026 y es obligatoria para todos los establecimientos e instituciones de salud, públicos y privados.

La guía que traduce esa norma a perfiles y códigos es la Guía EIS del MINSAL, v1.0.0 STU 1, sobre FHIR R4. No es el Core Chileno: la EIS es del MINSAL y describe los datos y sus códigos; el Core Chileno 1.9.3 es de HL7 Chile y perfila los recursos, como CL Paciente. Se usan juntos. El lineamiento de arquitectura del Ministerio también eligió FHIR R4.

El estándar técnico que la Ley 21.668 encarga al reglamento del artículo 13 no consta publicado. La Norma 231 no es ese reglamento.

Por qué el JSON va al final

Un JSON es la forma en que el computador escribe una ficha: una lista de etiquetas y valores, como un formulario que la máquina puede leer. No se entiende mirando solo el formulario. Primero hay que saber qué información se comparte, por qué, quién es el paciente y cómo se le reconoce en otra parte. Por eso este módulo deja el JSON para la última lección.
TEXT,
                'learning_objectives' => "1) Explicar, con un caso clínico, por qué la ficha debe poder leerse entre establecimientos\n2) Distinguir interoperar de enviar un PDF o una foto\n3) Ubicar a los nodos que intercambian y al NID como índice, no como ficha\n4) Separar la Ley 21.668 de la Norma 231, la guía EIS y el Core Chileno",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => 'Una persona tiene una alergia a la penicilina anotada en su CESFAM y llega a la urgencia de otro hospital. ¿Qué permite que el sistema de urgencia use ese dato?',
                        'options' => ['Que ambos sistemas intercambien la información con la misma estructura y el mismo significado, por ejemplo con FHIR y códigos comunes.', 'Que el CESFAM envíe un PDF de la ficha por correo.', 'Que la persona diga de memoria sus alergias.', 'Que ambos establecimientos usen la misma base de datos.'],
                        'correct_answer' => 0,
                        'explanation' => 'Interoperar es intercambiar datos que el otro sistema entiende y puede usar. Un PDF se abre, pero no se lee como datos; compartir la base no es necesario.'
                    ],
                    [
                        'question' => '¿La Ley 21.668 exige usar FHIR?',
                        'options' => ['No. Obliga a interoperar la ficha y no nombra HL7 ni FHIR; la Norma Técnica 231 sí nombra HL7 FHIR.', 'Sí, la ley nombra FHIR R4.', 'Sí, la ley nombra el Core Chileno 1.9.3.', 'No, ninguna norma chilena nombra FHIR.'],
                        'correct_answer' => 0,
                        'explanation' => 'La ley no nombra HL7 ni FHIR. La Norma Técnica 231 v4.0 lo nombra como estándar de interoperabilidad sintáctica, y la guía EIS lo traduce a perfiles y códigos.'
                    ],
                    [
                        'question' => '¿Qué es el NID del MINSAL?',
                        'options' => ['Un índice maestro de pacientes y directorio de prestadores: ayuda a reconocer a la persona y saber dónde hay registros suyos, pero no reemplaza la ficha clínica.', 'La ficha clínica única de todos los habitantes del país.', 'El nodo de la Administración del Estado del decreto 12.', 'Una base de datos con todos los exámenes del país.'],
                        'correct_answer' => 0,
                        'explanation' => 'El NID es el Núcleo de Interoperabilidad de Datos del MINSAL: índice maestro de pacientes y directorio de prestadores. No es la ficha clínica ni el nodo del decreto 12.'
                    ],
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
La Ley 21.668 dice que hay que interoperar la ficha, pero no dice de qué manera. La Norma Técnica N° 231, Estándares de Información en Salud (EIS), versión 4.0, es la norma del MINSAL que baja eso a datos concretos: qué información mínima debe poder intercambiarse y con qué estándar.

La aprobó el Decreto Exento N° 74, del 20 de noviembre de 2026, y se publicó en el Diario Oficial N° 44.619 del 9 de diciembre de 2026. Deja sin efecto el Decreto Exento N° 9 de 2023. Es obligatoria para todos los establecimientos e instituciones de salud del país, públicos y privados.

No es la Ley 21.668, no es el reglamento del artículo 13 de esa ley, no es el nodo del decreto 12 y no es el NID. Tampoco reemplaza al Core Chileno.

Qué acuerda

La norma fija los conjuntos de datos y sus estándares semánticos: cómo se identifica a las personas y a los prestadores, qué datos sociodemográficos se registran, cómo se codifican los diagnósticos y los exámenes, cómo se ordena la dirección y cómo se registra la trazabilidad logística.

Para cada dato define dos reglas, parecidas a las de un formulario clínico:

- Exigencia: Obligatorio u Opcional. Si es obligatorio, el dato debe estar; si es opcional, puede no estar.
- Ocurrencia: Única o Múltiple. Si es única, se registra una sola vez; si es múltiple, puede registrarse más de una vez.

Un dato obligatorio y único debe aparecer una vez. Cuando más adelante veas la ficha escrita para computador, eso se escribe 1..1. Un dato opcional y múltiple puede no aparecer o aparecer varias veces; se escribe 0..*. Es la misma idea que verás en la lección "El árbol de nodos".

En la sección XII.A, la norma llama a HL7 FHIR el estándar de interoperabilidad sintáctica. La exigencia y la ocurrencia de cada dato se leen con la semántica de las guías de implementación FHIR.

La guía EIS

La Guía EIS del MINSAL, v1.0.0 STU 1, sobre FHIR R4, traduce la norma a artefactos que un sistema puede usar: listas de códigos (CodeSystem y ValueSet), perfiles de tipo de dato, extensiones y modelos lógicos. Por ejemplo, su perfil de identificador de paciente usa un catálogo que incluye RUN, NIP, Número de Historia Clínica e IPE.

Ese catálogo no es el CSTipoIdentificador del Core Chileno. Son listas distintas y no se mezclan. La guía EIS no fija una dirección (system) para el RUN, así que no se inventa una.

La guía EIS no es el Core Chileno. La EIS es del MINSAL y describe los datos y sus códigos. El Core Chileno 1.9.3 es de HL7 Chile y perfila los recursos, como Patient o Encounter. Se usan juntos: la norma y la EIS definen qué datos y con qué códigos; el Core define cómo se escriben los recursos clínicos.

La propia norma dice que no debe usarse como material de formación en fundamentos. Este curso explica los fundamentos y cita la norma; no la reemplaza. La fuente oficial es:
https://interoperabilidad.minsal.cl/fhir/ig/eis/es/marco-normativo.html

Enlaces: guía EIS https://interoperabilidad.minsal.cl/fhir/ig/eis/ ; listas oficiales https://deis.minsal.cl/centrofic/#documentacion
TEXT,
                'learning_objectives' => "1) Explicar qué acuerda la Norma 231 y a quién obliga\n2) Leer exigencia y ocurrencia como las reglas de un formulario clínico\n3) Separar la guía EIS del MINSAL del Core Chileno",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => '¿Qué norma nombra HL7 FHIR como estándar de interoperabilidad sintáctica?',
                        'options' => ['La Norma Técnica 231 v4.0, obligatoria para todos los establecimientos e instituciones de salud.', 'La Ley 21.668.', 'El decreto 12 de la Administración del Estado.', 'El NID del MINSAL.'],
                        'correct_answer' => 0,
                        'explanation' => 'La Ley 21.668 no nombra HL7. Lo nombra la Norma Técnica 231 v4.0, obligatoria para todos los establecimientos e instituciones de salud, públicos y privados.'
                    ],
                    [
                        'question' => 'En la Norma 231, un dato es Obligatorio y Único. ¿Qué significa?',
                        'options' => ['Debe aparecer a lo menos una vez y no se repite.', 'Puede no aparecer y puede repetirse.', 'Debe aparecer una sola vez y puede repetirse.', 'No tiene regla de exigencia.'],
                        'correct_answer' => 0,
                        'explanation' => 'Obligatorio pide al menos un valor; Único permite hasta uno. Es la misma idea de 1..1 en FHIR.'
                    ],
                    [
                        'question' => '¿La guía EIS es el Core Chileno?',
                        'options' => ['No. La EIS es del MINSAL y describe los datos y sus códigos; el Core 1.9.3 es de HL7 Chile y perfila los recursos clínicos.', 'Sí, la EIS es el Core 1.9.3 con otro nombre.', 'Sí, el MINSAL publica el Core Chileno.', 'No, la EIS es una ley.'],
                        'correct_answer' => 0,
                        'explanation' => 'La EIS es del MINSAL y traduce la Norma 231 a perfiles de tipo de dato y terminologías. El Core 1.9.3 es de HL7 Chile. Se complementan.'
                    ],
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
En una ficha de papel, todo está en la misma hoja: el nombre, el motivo de consulta, los exámenes, las indicaciones. En FHIR la información se separa en fichas más pequeñas, cada una sobre un aspecto de la atención. A esas fichas se les llama recursos.

Los recursos que verás en el curso

- Patient: los datos de la persona, como nombre, identificadores, sexo registral, fecha de nacimiento y dirección. No lleva el diagnóstico ni el encuentro.
- Encounter: una atención o encuentro clínico. Dice a qué persona atendió, cuándo y dónde.
- Observation: un examen o una medición, por ejemplo un hemograma o la presión arterial.
- Condition: un diagnóstico o un problema de salud.
- MedicationRequest: una indicación de medicamento.

Las fichas se apuntan entre sí, no se copian. La ficha de la atención dice "esta atención es del paciente X"; el paciente está escrito una sola vez. Un examen apunta a la persona y a la atención en que se hizo.

Qué es el perfil

Un recurso tiene un formato acordado para todos: qué datos lleva, cómo se llaman y cuántas veces pueden aparecer. Ese formato acordado se llama perfil. El perfil es la regla que permite que el sistema del hospital entienda la ficha que escribió el CESFAM.

El perfil chileno que usamos se llama CL Paciente. Es el perfil del recurso Patient y pertenece al Core Chileno 1.9.3, de HL7 Chile. Su dirección es:
https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePacienteCl

Esa dirección es la forma de nombrar el perfil. No se inventa ni se cambia. En el Core publicado no existe un perfil con otro nombre, como ClPatient; si aparece, está mal nombrado.

Qué es una instancia

Una instancia es la ficha de una persona concreta, llena según ese perfil. El perfil dice "cómo es una ficha de paciente chilena"; la instancia es "la ficha de esta persona".

Cuando una instancia declara el perfil, lo hace en un campo llamado meta.profile, con la dirección de CL Paciente. Declararlo es como escribir "formulario oficial" en la parte de arriba: dice que pretende seguir ese perfil, pero no demuestra que todos los datos estén bien. Cumplir el perfil es otra revisión.

El id no es el RUN

Cuando un sistema guarda la ficha de una persona, le asigna un número interno: Patient.id. Sirve para que, dentro de ese mismo sistema, la ficha de la atención apunte a esa persona.

Ese número no es el RUN. Otro establecimiento puede usar otro número para la misma persona, y no pasa nada: el RUN y el número de ficha viajan aparte, como identificadores. El id local no sirve para que otro sistema reconozca a la persona.
TEXT,
                'learning_objectives' => "1) Distinguir recurso, perfil e instancia con ejemplos clínicos\n2) Reconocer CL Paciente como el perfil chileno de Patient y su dirección\n3) Separar el número interno del sistema (Patient.id) del RUN",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => '¿Qué es CL Paciente?',
                        'options' => ['El perfil chileno del recurso Patient, del Core Chileno 1.9.3.', 'Un JSON de ejemplo.', 'El número interno del paciente en el servidor.', 'La Ley 21.668.'],
                        'correct_answer' => 0,
                        'explanation' => 'CL Paciente es el perfil. Su dirección canónica es CorePacienteCl en el Core 1.9.3.'
                    ],
                    [
                        'question' => '¿Qué es Patient.id?',
                        'options' => ['El número interno que un sistema le asigna a la ficha de la persona; no es el RUN.', 'El RUN de la persona.', 'El nombre oficial.', 'El perfil del paciente.'],
                        'correct_answer' => 0,
                        'explanation' => 'Patient.id es local de ese servidor. Otro servidor puede usar otro id para la misma persona.'
                    ],
                    [
                        'question' => 'Una instancia declara en meta.profile el perfil CL Paciente. ¿Qué significa?',
                        'options' => ['Que dice seguir ese perfil, pero no garantiza que cumpla todas sus reglas.', 'Que el recurso ya fue validado por el servidor.', 'Que la persona está identificada por su RUN.', 'Que el paciente fue atendido.'],
                        'correct_answer' => 0,
                        'explanation' => 'Declarar el perfil no es cumplirlo. Cumplir es otra revisión.'
                    ],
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
Una ficha de FHIR se organiza como secciones dentro de secciones. Por ejemplo, la ficha de la persona tiene una lista de identificadores; cada identificador tiene su tipo, su número y quién lo emitió. En el ambiente técnico, cada una de esas secciones se llama nodo. Toda la ficha es un árbol de nodos.

Para cada nodo, el perfil dice cuántas veces puede aparecer. Esa regla se llama cardinalidad. Se lee así:

- 0..1: puede no estar, o estar una vez. Es opcional.
- 1..1: debe estar una vez. Es obligatorio.
- 0..*: es una lista que puede venir vacía. Pueden ser cero, uno o varios.
- 1..*: es una lista con al menos un elemento.

Es la misma lógica de un formulario clínico cuando dice "complete este dato" o "marque todos los que correspondan". Solo que ahora está escrito de forma que el computador también lo entiende.

Ejemplos en CL Paciente 1.9.3

Se leyó en el perfil publicado:

- Patient.identifier es 0..*. Es la lista de identificadores de la persona. Puede no venir ninguno, y pueden venir varios.
- Patient.name es 0..*. Es la lista de nombres. En el perfil, el nombre no es obligatorio. Eso no significa que en la práctica no se pida: el perfil técnico no lo exige.
- Si se usa el apartado NombreOficial, el campo use debe valer official. Si se usa NombreSocial, use debe valer usual. En ambos, use aparece exactamente una vez (1..1).
- Dentro de un identificador, use, type, system, value y assigner son 0..1. Son hijos de un identificador, no hermanos de Patient. Un hijo no flota solo: vive dentro de su padre.
- family es el primer apellido y vive dentro de un nombre. El segundo apellido no es otro family: va en la extensión SegundoApellido, sobre el family del nombre oficial:
https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/SegundoApellido

El texto del perfil agrega una regla: si la persona tiene cédula de identidad con RUN vigente, el RUN debe ser ingresado. Eso no cambia la cardinalidad a 1..1: la lista identifier sigue siendo 0..*. La regla se aplica cuando existe cédula con RUN vigente.

Por qué importa

Cuando más adelante leas el JSON, cada nodo será una etiqueta. Un nodo 0..1 o 1..1 será una sección o un valor; un nodo 0..* o 1..* será una lista entre corchetes. Si falta un dato 1..1, el sistema o el validador lo va a rechazar. La cardinalidad no es un detalle de programación: es lo que el perfil acordó que debe estar siempre y lo que puede faltar.
TEXT,
                'learning_objectives' => "1) Entender una ficha FHIR como secciones dentro de secciones\n2) Leer las cuatro cardinalidades con palabras del formulario clínico\n3) Ubicar el RUN, el segundo apellido y los hijos de un identificador en su lugar",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => 'En CL Paciente 1.9.3, ¿cuál es la cardinalidad de Patient.name?',
                        'options' => ['0..*', '1..1', '1..*', '0..0'],
                        'correct_answer' => 0,
                        'explanation' => 'En el perfil, el nombre no es obligatorio: la lista puede venir vacía.'
                    ],
                    [
                        'question' => '¿Dónde vive el segundo apellido en CL Paciente?',
                        'options' => ['En la extensión SegundoApellido, sobre family del nombre oficial.', 'En un segundo family.', 'En identifier.', 'En Patient.id.'],
                        'correct_answer' => 0,
                        'explanation' => 'El primer apellido va en family. El segundo va en la extensión SegundoApellido.'
                    ],
                    [
                        'question' => 'Un dato tiene cardinalidad 1..1. ¿Qué significa?',
                        'options' => ['Debe aparecer exactamente una vez.', 'Puede no aparecer.', 'Puede aparecer varias veces.', 'Es una lista vacía.'],
                        'correct_answer' => 0,
                        'explanation' => '1..1 es obligatorio y único: debe estar una vez.'
                    ],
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
Una misma persona se atiende en el CESFAM, en el hospital y en el laboratorio. Cada establecimiento tiene su propia ficha y su propio número interno. El sistema del hospital no recibe la base del CESFAM: recibe datos. Para saber que las dos fichas son de la misma persona necesita un identificador que ambos entiendan.

Ese identificador no es Patient.id. El id interno solo sirve dentro del servidor que lo creó. El RUN, el número de ficha local y el pasaporte son otra cosa: son identificadores que viajan con la ficha.

Cómo se escribe un identificador

En FHIR, identifier es una lista. Cada elemento de la lista es un identificador, con sus propias partes:

- value: el número o el texto del documento. Por ejemplo, el RUN o el número de ficha.
- type: qué documento es. El Core Chileno usa el catálogo CSTipoIdentificador. Algunos códigos leídos: 01 RUN, 02 RUN provisorio, 03 RUN madre, 05 pasaporte y 12 número de ficha clínica del sistema local.
- system: el espacio o registro al que pertenece ese número. El mismo número en dos sistemas distintos es otro identificador. En el perfil, system es 0..1 y no tiene un valor fijo: la guía no obliga a usar una dirección determinada para el RUN, así que no se inventa una.
- use: para qué se usa: official, usual, temp, secondary u old, entre otros. Es 0..1. Si hay cédula de identidad nacional, la guía sugiere usarla como identificador oficial.
- assigner: quién emitió el identificador. Es 0..1.

El sistema de ese catálogo de tipos es:
https://hl7chile.cl/fhir/ig/clcore/CodeSystem/CSTipoIdentificador

Qué está mal mezclar

Si la persona no tiene documento, el perfil permite otro tipo: el código MR del catálogo v2-0203, que significa número de registro clínico abierto en el establecimiento. MR no es el RUN.

Si la persona tiene RUN y además ficha local, son dos identificadores hermanos dentro de la lista identifier: uno con el RUN y otro con el número de ficha. No se arma uno solo con el tipo MR y un número que parece RUN: el sistema que recibe no puede saber qué recibió. Tampoco se pone el RUN en Patient.id.

Cómo se conectan las fichas

Los otros recursos no copian al paciente: lo apuntan. Por ejemplo, Encounter.subject es una referencia al paciente. Dentro de un mismo servidor, la referencia usa el id local, como Patient/ejemplo. Entre dos servidores, el que recibe busca a la persona por su identificador y usa el id que él mismo tiene guardado. El RUN viaja en el identifier, no en el id.

El catálogo de la Norma 231

La Norma Técnica 231 v4.0 trae otro catálogo de tipos de identificador, en la guía EIS. Incluye RUN (1), RUN Materno/Progenitor (2), Número de Pasaporte (4), Número de Documento Identificador de País de Origen (5), Número de Identificador Provisorio (NIP, 6), Número de Historia Clínica (7) e Identificación Provisoria del Estudiante (IPE, 8).

Es un catálogo del MINSAL, distinto del CSTipoIdentificador del Core. No se mezclan. La guía EIS no fija una dirección (system) para el RUN. El perfil de la EIS se llama DEIS Identificador Paciente; el que agrega el dígito verificador es DEIS Identificador Paciente con dígito y usa la extensión http://hl7.org/fhir/StructureDefinition/identifier-checkDigit.

El ejemplo publicado del Core, Patient/PacienteCL

El ejemplo publicado del Core hace algo distinto en el tipo del documento: usa el código NNCHL, del catálogo CSCodigoDNI, y agrega la extensión CodigoPaises con el código 152. Para el RUN usa la dirección http://regcivil.cl/Validacion/RUN. El perfil no obliga a usar esa dirección. No se enseña como dirección oficial y el número de ese ejemplo no se copia en este curso.
TEXT,
                'learning_objectives' => "1) Leer las partes de un identificador y separar RUN de ficha local\n2) Reconocer cómo otro recurso apunta al paciente sin copiarlo\n3) Separar el catálogo de tipos de la EIS del CSTipoIdentificador del Core\n4) No confundir Patient.id con el RUN ni inventar direcciones de system",
                'interactive_examples' => null,
                'quiz_questions' => [
                    [
                        'question' => '¿Qué hace único a un número de identificador (value)?',
                        'options' => ['El sistema (system) al que pertenece. El número por sí solo no alcanza.', 'El número, en cualquier sistema.', 'Patient.id.', 'El nombre de la persona.'],
                        'correct_answer' => 0,
                        'explanation' => 'system es el espacio de nombres. El mismo número en otro sistema es otro identificador.'
                    ],
                    [
                        'question' => 'La persona tiene RUN y también número de ficha local. ¿Cómo se registran?',
                        'options' => ['En dos identificadores hermanos: uno para el RUN y otro para la ficha local.', 'En un solo identificador, con el tipo MR y el número de RUN.', 'No se registra el RUN, basta el número de ficha.', 'En Patient.id y en el nombre.'],
                        'correct_answer' => 0,
                        'explanation' => 'Son dos identificadores distintos. MR y el código 12 hablan de la ficha local, no del RUN.'
                    ],
                    [
                        'question' => '¿Cuál es la relación entre el catálogo de identificadores de la EIS y el CSTipoIdentificador del Core?',
                        'options' => ['Son catálogos distintos; no se mezclan.', 'La EIS reemplaza al CSTipoIdentificador del Core.', 'Son el mismo catálogo con otro nombre.', 'El Core usa los códigos de la EIS.'],
                        'correct_answer' => 0,
                        'explanation' => 'La EIS es un catálogo del MINSAL; el CSTipoIdentificador es del Core Chileno. Son listas distintas y no se mezclan. La EIS no fija una dirección para el RUN.'
                    ],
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
Recién ahora vas a ver el JSON. Un JSON es la forma en que el computador escribe una de esas fichas: una lista de etiquetas y valores, agrupada con llaves. Se lee como un formulario: cada línea dice cómo se llama un dato y qué valor tiene. No es código de programador: es la ficha escrita para que la máquina la lea.

Este es el primer JSON del curso. Cada etiqueta corresponde a una sección (un nodo) de las lecciones anteriores. Aquí se presenta en la tarjeta de abajo; primero leemos qué hay en él.

Los datos de la persona

- resourceType dice que la ficha es Patient: los datos de una persona.
- id es ejemplo. Es el número interno de esta ficha en el servidor de práctica. No es el RUN.
- meta.profile declara el perfil CL Paciente con la dirección del Core 1.9.3. Declararlo no valida la ficha.

Los dos identificadores

La lista identifier trae dos identificadores hermanos. Es el mismo paciente con dos documentos distintos.

1. El RUN. Tiene use official. Su type usa el código 01, con la palabra RUN, del catálogo CSTipoIdentificador. system es la dirección que usa el ejemplo publicado Patient/PacienteCL; el perfil no la exige, porque identifier.system es 0..1 y no tiene un valor fijo. value es la palabra ejemplo: no es un RUN real.
2. La ficha local. Tiene use usual. Su type usa el código 12 del mismo catálogo, que dice "Número de Ficha Clínica Sistema Local". system es urn:ejemplo:ficha-local. Esa dirección no está en la guía: es un espacio de nombre de práctica, para mostrar que la ficha local no vive en el mismo sistema que el RUN. value es ejemplo-ficha.

El nombre

name tiene un solo nombre. use official coincide con el apartado NombreOficial, que en el perfil exige use 1..1.

- family es el primer apellido: Demo.
- El segundo apellido, Ejemplo, va en la extensión SegundoApellido, dentro del family. No va en otro family.
- given es Paciente.

Lo que no está

No vienen gender, birthDate ni address. En el perfil son 0..1: pueden faltar. Para esta lección no hacen falta para entender la identidad.

El ejemplo publicado Patient/PacienteCL agrega, en el tipo del documento, el código NNCHL y la extensión CodigoPaises. No está en este JSON a propósito. Se puede leer en https://hl7chile.cl/fhir/ig/clcore/Patient-PacienteCL.json cuando se necesite el documento de otro país o el país de emisión.

Cómo se lee

Se lee de afuera hacia adentro: primero la ficha (Patient), después las secciones (identifier, name), después los datos de cada sección (value, system, family). Las llaves agrupan; los corchetes indican listas, como los dos identificadores. Con las lecciones anteriores ya sabes qué significa cada sección; el JSON solo las escribe.
TEXT,
                'learning_objectives' => "1) Leer un JSON como una ficha llena, no como código\n2) Reconocer en él los identificadores, el perfil y el nombre\n3) Separar id, RUN y ficha local\n4) No tomar las direcciones de ejemplo como direcciones oficiales",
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
                        'options' => ['El número interno de la ficha en el servidor de práctica.', 'El RUN de la persona.', 'El número de ficha local.', 'El perfil del paciente.'],
                        'correct_answer' => 0,
                        'explanation' => 'El RUN está en el primer identifier, con value ejemplo. id no es el RUN.'
                    ],
                    [
                        'question' => '¿Por qué hay dos objetos dentro de identifier?',
                        'options' => ['Porque el RUN y la ficha local son dos identificadores distintos.', 'Porque el nombre se parte en dos.', 'Porque Patient.id se repite.', 'Porque name es 1..1.'],
                        'correct_answer' => 0,
                        'explanation' => 'Cada objeto es un identificador. El system de cada uno es distinto.'
                    ],
                    [
                        'question' => '¿Dónde aparece el segundo apellido en el JSON?',
                        'options' => ['En la extensión SegundoApellido, dentro del family del nombre oficial.', 'En otro family.', 'En identifier.', 'En meta.profile.'],
                        'correct_answer' => 0,
                        'explanation' => 'El primer apellido va en family; el segundo va en la extensión SegundoApellido.'
                    ],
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
