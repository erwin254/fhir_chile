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
        // Crear áreas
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
            'content' => 'En esta lección se revisa el paciente del Core publicado 1.9.3. Patient.name es 0..*: el nombre no es obligatorio. Patient.identifier también es 0..* y no hay slice de RUN. Si hay cédula con RUN vigente, el texto de la guía dice que el RUN va en identifier. Si se usa el slice NombreOficial, name.use es 1..1 con patrón official. El segundo apellido va en la extensión SegundoApellido. El ejemplo de esta lección deja el identificador con el valor ejemplo y sin system, porque no se leyó una URI fija.',
            'learning_objectives' => "1) Leer la cardinalidad de Patient.name y Patient.identifier en el Core 1.9.3\n2) Ubicar el RUN en identifier cuando hay cédula con RUN vigente, sin inventar un system\n3) Distinguir el nombre oficial y el segundo apellido",
            'interactive_examples' => [
                [
                    'title' => 'Paciente de ejemplo, incompleto',
                    'description' => 'Identificador con valor ejemplo y sin system. No valida contra el Core.',
                    'fhir_data' => $patientResource->example_data
                ]
            ],
            'quiz_questions' => [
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
            ],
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

        $moduloNid = Module::create([
            'area_id' => $hospitalizado->id,
            'name' => 'Nodo NID',
            'slug' => 'nodo-nid',
            'description' => 'La Ley 21.668 obliga a interoperar la ficha para la continuidad del cuidado. El NID identifica a la persona y no reemplaza la ficha.',
            'objectives' => 'Leer los deberes de la Ley 21.668, sin tratar el reglamento del artículo 13 como publicado. El NID identifica a la persona. Consultar el MPI por el slice RUN, leer el OperationOutcome si el servidor rechaza, y no confundir el Core publicado 1.9.3 con el build del NID.',
            'icon' => 'fas fa-project-diagram',
            'order' => 4,
            'is_active' => true
        ]);

        Lesson::create([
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

La ley obliga a interoperar y no nombra HL7. El lineamiento del Ministerio ya eligió FHIR R4, y por eso el sitio enseña HL7. Quien sí lo nombra es el lineamiento de arquitectura, no la ley: https://interoperabilidad.minsal.cl/docs/especificacion-de-la-arquitectura/estandares-perfiles.html Ahí dice que el Ministerio decidió usar FHIR R4 como estándar sintáctico, porque es la versión que HL7 revisó. Eso no es la Ley 21.668. Esta lección no dice que la ley exija HL7.

Dos prestadores intercambian solo lo necesario para la continuidad del cuidado, a quien el artículo 13 autoriza. El NID sirve para identificar a la persona, no reemplaza la ficha.

El nodo nacional de salud es el Núcleo de Interoperabilidad de Datos (NID) del MINSAL. Cubre el índice maestro de pacientes (MPI) y el directorio de prestadores (HPD). No es el nodo laboral-previsional.

Para consultar el MPI se usa el slice RUN del identificador. En el paciente del build continuo, ese slice es 0..1. En todos los slices, identifier.type es 1..1. En el slice RUN, la extensión digitoVerificador es 1..1 y su URL es http://hl7.org/fhir/StructureDefinition/identifier-checkDigit. No se leyó un system fijo para el RUN: la consulta no debe inventar uno.

Si el servidor rechaza la consulta o el recurso, la respuesta que hay que leer es un OperationOutcome. En FHIR R4, OperationOutcome.issue es 1..*. No es un diagnóstico. Bundle.type, si la respuesta viene en un paquete, es 1..1.

El Core que esta plataforma enseña como publicado es el 1.9.3. El paciente MINSALPaciente del NID 0.4.9 es un build continuo: no es una publicación autorizada y se apoya en el Core del build continuo, no en el 1.9.3. No hay que confundirlos. La ficha de referencia está en /fhir/nodo.
TEXT,
            'learning_objectives' => "1) Leer los deberes de la Ley 21.668: continuidad del cuidado, quince años y Ley 19.628\n2) La ley obliga a interoperar y no nombra HL7; el lineamiento del Ministerio ya eligió FHIR R4\n3) Consultar el MPI por el slice RUN, sin un system inventado\n4) Leer OperationOutcome.issue si el servidor rechaza",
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
                        'No. Obliga a interoperar y no nombra HL7. El lineamiento del Ministerio ya eligió FHIR R4',
                        'Sí, el Diario Oficial nombra HL7',
                        'Sí, el artículo 13 nombra el NID',
                        'Sí, el artículo 12 nombra el Core 1.9.3',
                    ],
                    'correct_answer' => 0,
                    'explanation' => 'La ley obliga a interoperar y no nombra HL7. El lineamiento del Ministerio ya eligió FHIR R4, y por eso el sitio enseña HL7. La ley no exige FHIR ni el NID.'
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
                ]
            ],
            'estimated_duration' => 20,
            'order' => 1,
            'is_active' => true
        ]);
    }
}

