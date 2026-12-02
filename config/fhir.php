<?php

return [
    /*
    |--------------------------------------------------------------------------
    | FHIR Server Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for FHIR server connections and endpoints.
    | El servidor por defecto sigue siendo el HAPI público. No apunta a api.fhirchile.cl.
    |
    */

    'server_url' => env('FHIR_SERVER_URL', 'https://hapi.fhir.org/baseR4'),

    'chile_core_url' => env('FHIR_CHILE_CORE_URL', 'https://hl7chile.cl/fhir/ig/clcore/ImplementationGuide/hl7.fhir.cl.clcore'),

    'core_version' => '1.9.3',

    'core_artifacts_url' => 'https://hl7chile.cl/fhir/ig/clcore/artifacts.html',

    'artifacts_url' => env('FHIR_ARTIFACTS_URL', env('APP_URL') . '/fhir/artifacts'),

    'use_local_fallback' => env('FHIR_USE_LOCAL_FALLBACK', true),

    'timeout' => env('FHIR_TIMEOUT', 30),

    'headers' => [
        'Accept' => 'application/fhir+json',
        'Content-Type' => 'application/fhir+json',
    ],

    /*
    |--------------------------------------------------------------------------
    | Canonicals del Core publicado 1.9.3
    |--------------------------------------------------------------------------
    |
    | URLs leídas en https://hl7chile.cl/fhir/ig/clcore/artifacts.html
    | DiagnosticReport no está en este Core.
    |
    */

    'resources' => [
        'Patient' => [
            'profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePacienteCl',
            'description' => 'Paciente. name e identifier son 0..*. No hay slice de RUN. Si hay cédula con RUN vigente, el RUN va en identifier. No hay un system fijo leído.',
        ],
        'Encounter' => [
            'profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/EncounterCL',
            'description' => 'Encuentro. status y class son 1..1. El tipo liga a CSTiposEncuentroCL con fuerza example: PR, SP y CO.',
        ],
        'Observation' => [
            'profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreObservacionCL',
            'description' => 'Observación del Core 1.9.3.',
        ],
        'Organization' => [
            'profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreOrganizacionCl',
            'description' => 'Organización. Invariante org-1: nombre o identificador. El identificador se describe como DEIS, RUT u otro. No hay un system fijo leído.',
        ],
        'Practitioner' => [
            'profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePrestadorCl',
            'description' => 'Prestador, con slices run y rnpi. El system del RUN es el endpoint que lo valida. No hay una URI fija leída.',
        ],
        'Medication' => [
            'profile' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreMedicamentoCl',
            'description' => 'Medicamento. code liga a SNOMEDCTMedicationCodes con fuerza example. ATC no es el binding.',
        ],
    ],

    'profiles' => [
        'paciente' => [
            'title' => 'Paciente',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePacienteCl',
        ],
        'encuentro' => [
            'title' => 'Encuentro',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/EncounterCL',
        ],
        'observacion' => [
            'title' => 'Observación',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreObservacionCL',
        ],
        'organizacion' => [
            'title' => 'Organización',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreOrganizacionCl',
        ],
        'prestador' => [
            'title' => 'Prestador',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CorePrestadorCl',
        ],
        'medicamento' => [
            'title' => 'Medicamento',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreMedicamentoCl',
        ],
        'signos_vitales' => [
            'title' => 'Signos vitales',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/cl-core-signos-vitales',
        ],
        'diagnostico' => [
            'title' => 'Diagnóstico',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/CoreDiagnosticoCl',
        ],
        'documento' => [
            'title' => 'Documento',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/DocumentoCl',
        ],
        'segundo_apellido' => [
            'title' => 'Segundo apellido',
            'url' => 'https://hl7chile.cl/fhir/ig/clcore/StructureDefinition/SegundoApellido',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Chilean Healthcare System Configuration
    |--------------------------------------------------------------------------
    |
    | Sin systems de identificador: la guía leída no fija una URI de RUN, FONASA ni ISAPRE.
    |
    */

    'chile' => [
        'country_code' => 'CL',
        'regions' => [
            'Región de Arica y Parinacota',
            'Región de Tarapacá',
            'Región de Antofagasta',
            'Región de Atacama',
            'Región de Coquimbo',
            'Región de Valparaíso',
            'Región Metropolitana',
            'Región del Libertador General Bernardo O\'Higgins',
            'Región del Maule',
            'Región de Ñuble',
            'Región del Biobío',
            'Región de La Araucanía',
            'Región de Los Ríos',
            'Región de Los Lagos',
            'Región Aysén del General Carlos Ibáñez del Campo',
            'Región de Magallanes y de la Antártica Chilena',
        ],
        'encounter_type_codes' => [
            ['code' => 'PR', 'display' => 'Programada'],
            ['code' => 'SP', 'display' => 'Espontánea'],
            ['code' => 'CO', 'display' => 'Comité'],
        ],
        'encounter_type_page' => 'https://hl7chile.cl/fhir/ig/clcore/CodeSystem-CSTiposEncuentroCL.html',
    ],

    /*
    |--------------------------------------------------------------------------
    | Norma técnica del Estado (decreto 12 y decreto 876)
    |--------------------------------------------------------------------------
    |
    | El nodo de este decreto no es el NID. No nombra HL7, FHIR, ficha clínica ni la Ley 21.668.
    |
    */

    'decreto_estado' => [
        'name' => 'Norma técnica del Estado',
        'citation' => 'Texto leído en la versión LeyChile del decreto 12, última modificación 24 de diciembre de 2025 por el decreto 876. Promulgado el 21 de agosto de 2025. Lo firma Hacienda porque la Ley 21.658 pasó la Secretaría de Gobierno Digital a la Subsecretaría de Hacienda.',
        'decreto_12_url' => 'https://bcn.cl/OsIA4v',
        'decreto_876_url' => 'https://bcn.cl/IYK6c1',
        'decreto_876_note' => 'El 876 está en el Diario Oficial del 24 de diciembre de 2025, número 44.332, CVE 2743271.',
        'points' => [
            'Objeto, artículo 1: estándares, protocolos y herramientas para que los órganos de la Administración del Estado interoperen datos, documentos y expedientes electrónicos. Base: Ley 21.180 de transformación digital.',
            'Interoperar, artículo 2 número 7, texto del 876: poner a disposición datos e información en línea, con la mínima intervención humana y en base a estándares y protocolos comunes.',
            'Red, artículo 3: conexiones directas y seguras por internet, con nodos alojados en la infraestructura de cada órgano.',
            'Componentes, artículo 4: nodo, servicios centralizados, gestor de códigos del Estado, catálogo de procedimientos, y lo que se transmite. Los tres primeros los disponibiliza la Secretaría de Gobierno Digital.',
            'Nodo, artículo 6: componente de software del órgano. La Secretaría ofrece uno. El órgano puede hacer el suyo. Debe conectar de forma segura, enviar y recibir, registrar trazabilidad, hablar con el gestor de autorizaciones, ser la única vía de acceso, encriptar y validar el certificado del nodo consumidor. Los protocolos los autoriza la Secretaría y los detalla la guía técnica del artículo 27.',
            'El considerando 6 dice que la mesa técnica, donde estuvo el Fondo Nacional de Salud, trabajó con estándares internacionales de organismos reconocidos. No nombra HL7 ni FHIR.',
            'En las 389 líneas de esa versión no aparecen HL7, FHIR, ficha clínica ni la Ley 21.668.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Ley 21.668
    |--------------------------------------------------------------------------
    |
    | Texto leído en LeyChile, idNorma 1203827. El reglamento del artículo 13
    | no se trata como publicado.
    |
    */

    'ley_21668' => [
        'name' => 'Ley 21.668',
        'url' => 'https://www.bcn.cl/leychile/navegar?idNorma=1203827',
        'citation' => 'Texto leído en LeyChile, idNorma 1203827, versión 2024-05-28. Diario Oficial 28 de mayo de 2024, número 43861. Promulgada el 23 de mayo de 2024. Modifica la Ley 20.584.',
        'duties' => [
            'La ficha es el instrumento obligatorio. La custodia es de uno o más prestadores, los que hicieron las atenciones. La finalidad es integrar la información y permitir una atención continua, coordinada y centrada en la persona (artículo 12).',
            'Puede ser electrónica, en papel u otro soporte, si el registro es completo y se aseguran acceso oportuno, conservación, confidencialidad y autenticidad del contenido y de los cambios. En papel, el conjunto mínimo de datos lo fija el Ministerio por resolución (artículo 12).',
            'El prestador conserva la ficha al menos quince años. Debe cumplir la Ley 19.628, adoptar medidas para interoperar con otros prestadores, y dar acceso oportuno a lo necesario para la continuidad del cuidado cuando lo pide un profesional que participa directamente en la atención (artículo 13).',
            'El reglamento del Ministerio fija la forma de almacenamiento y las normas de administración, protección, eliminación e interoperabilidad (artículo 13). La ley no nombra FHIR, HL7, el Core ni el NID.',
            'El acceso que la ley agrega: el Ministerio de Salud, la Superintendencia de Salud en su fiscalización, y el prestador individual y los profesionales que participan directamente en la atención, solo los datos esenciales para la continuidad (artículo 13, letras e, f y g).',
            'El Ministerio debía actualizar ese reglamento en dieciocho meses desde la vigencia de la modificación. Contados desde el 28 de mayo de 2024, el plazo cae el 28 de noviembre de 2025.',
        ],
        'visible' => 'La ley no exige FHIR ni el NID.',
        'standard' => 'El estándar técnico lo fija el reglamento del artículo 13. Esta página no lo da por publicado.',
        'hl7' => [
            'law' => 'La ley no exige HL7.',
            'guideline' => 'El lineamiento del Ministerio ya eligió FHIR R4, y por eso el sitio lo enseña.',
            'url' => 'https://interoperabilidad.minsal.cl/docs/especificacion-de-la-arquitectura/estandares-perfiles.html',
            'detail' => 'Quien sí nombra HL7 es el lineamiento de arquitectura del Ministerio, no la ley. Dice que el Ministerio decidió usar FHIR R4 como estándar sintáctico, porque es la versión que HL7 revisó. El mismo texto pide adoptar estándares internacionales de organismos reconocidos. Eso no es la Ley 21.668. En la tramitación, un documento del Ministerio de marzo de 2024 propuso que los estándares consideraran versiones de organismos internacionales. Esa frase no está en la ley publicada.',
            'teaches' => 'La página enseña HL7 FHIR R4 y el Core como la vía que el Ministerio ya eligió para cumplir el deber de la ley. Esta página no dice que la ley exija HL7.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Nodo NID (MINSAL)
    |--------------------------------------------------------------------------
    |
    | Solo URLs y cardinalidades leídas. 0.4.9 es build continuo, no publicación autorizada.
    |
    */

    'nid' => [
        'name' => 'Núcleo de Interoperabilidad de Datos (NID)',
        'package' => 'hl7.fhir.cl.minsal.nid',
        'summary' => 'En salud, el núcleo de datos es el Núcleo de Interoperabilidad de Datos (NID) del MINSAL. No es el nodo del decreto 12. Cubre el índice maestro de pacientes (MPI) y el directorio de prestadores (HPD), dentro de la Arquitectura Nacional de Interoperabilidad. Paquete hl7.fhir.cl.minsal.nid. Estándar FHIR R4.',
        'out_of_scope' => 'No es el nodo laboral-previsional de la Subsecretaría de Previsión Social.',
        'ci_notice' => '0.4.9 es un build continuo. No es una publicación autorizada. El paciente de ese build se apoya en el Core del build continuo, no en el Core 1.9.3 publicado.',
        'version_disagreement' => 'No hay una sola versión oficial vigente que estas páginas acuerden.',
        'patient_page' => 'https://build.fhir.org/ig/Minsal-CL/NID/StructureDefinition-MINSALPaciente.html',
        'patient_canonical' => 'StructureDefinition/MINSALPaciente',
        'pixm_patient' => 'https://profiles.ihe.net/ITI/PIXm/3.0.4/StructureDefinition-IHE.PIXm.Patient.html',
        'check_digit' => 'http://hl7.org/fhir/StructureDefinition/identifier-checkDigit',
        'restriction_note' => 'También declara cumplir el perfil PIXm Patient constraints for Feed. Hay una restricción mpi-pat-enlaceEstado. El texto de esa restricción no se leyó.',
        'no_run_system' => 'No se leyó un system fijo para el RUN.',
        'artifacts' => [
            'MINSALPaciente',
            'NIDAddress',
            'PaisOrigenMPI',
            'PueblosAfrodescendiente',
            'Religion',
            'SituacionCalle',
            'ValorDeLaClase',
        ],
        'artifacts_note' => 'El changelog 0.4.0 habla de perfiles HPD, pero la lista de artefactos del CI 0.4.9 no los muestra. No se agregan hasta leerlos en la versión que se vaya a enseñar.',
        'urls' => [
            'ig' => 'https://interoperabilidad.minsal.cl/fhir/ig/nid/ImplementationGuide/hl7.fhir.cl.minsal.nid',
            'draft_0_4_6' => 'https://interoperabilidad.minsal.cl/fhir/ig/nid/0.4.6/',
            'changes_0_4_7' => 'https://interoperabilidad.minsal.cl/fhir/ig/nid/0.4.7/changes.html',
            'history' => 'https://interoperabilidad.minsal.cl/fhir/ig/nid/history.html',
            'ci_0_4_9' => 'https://build.fhir.org/ig/Minsal-CL/NID/artifacts.html',
            'repo' => 'https://github.com/Minsal-CL/NID/',
            'bundle' => 'https://hl7.org/fhir/R4/bundle.html',
            'operation_outcome' => 'https://hl7.org/fhir/R4/operationoutcome.html',
        ],
        'versions' => [
            [
                'where' => 'NID 0.4.6',
                'url' => 'https://interoperabilidad.minsal.cl/fhir/ig/nid/0.4.6/',
                'says' => 'Borrador publicado, fecha 2025-02-04. La URL oficial de la guía es https://interoperabilidad.minsal.cl/fhir/ig/nid/ImplementationGuide/hl7.fhir.cl.minsal.nid',
            ],
            [
                'where' => 'Cambios 0.4.7',
                'url' => 'https://interoperabilidad.minsal.cl/fhir/ig/nid/0.4.7/changes.html',
                'says' => 'Dice que todavía no hay una versión oficial publicada.',
            ],
            [
                'where' => 'Historial',
                'url' => 'https://interoperabilidad.minsal.cl/fhir/ig/nid/history.html',
                'says' => 'La página no listó versiones en la lectura.',
            ],
            [
                'where' => 'CI 0.4.9',
                'url' => 'https://build.fhir.org/ig/Minsal-CL/NID/artifacts.html',
                'says' => 'Build continuo, no es publicación autorizada. Generado 2026-10-14. Repositorio https://github.com/Minsal-CL/NID/. Cambia seguido.',
            ],
        ],
        'cardinalities' => [
            ['path' => 'Patient.extension', 'card' => '2..*', 'note' => ''],
            ['path' => 'extension:sexoRegistral', 'card' => '1..1', 'note' => 'Binding requerido al value set Sexo Registral de la guía EIS (build).'],
            ['path' => 'extension:nacionalidad', 'card' => '1..*', 'note' => ''],
            ['path' => 'Patient.identifier', 'card' => '1..*', 'note' => 'Con slice.'],
            ['path' => 'identifier.type (en todos los slices)', 'card' => '1..1', 'note' => ''],
            ['path' => 'identifier:RUN', 'card' => '0..1', 'note' => 'Tipo DEISIdentificadorDigito de la guía EIS (build). Texto de la página: RUN del paciente.'],
            ['path' => 'identifier:RUN.extension:digitoVerificador', 'card' => '1..1', 'note' => 'URL http://hl7.org/fhir/StructureDefinition/identifier-checkDigit'],
            ['path' => 'identifier:RUN.type', 'card' => '1..1', 'note' => 'Binding requerido al value set Tipo de Identificador de EIS (build).'],
        ],
        'example_patient' => [
            'resourceType' => 'Patient',
            'id' => 'ejemplo-incompleto',
            'meta' => [
                'profile' => ['StructureDefinition/MINSALPaciente'],
            ],
            'identifier' => [
                ['value' => 'ejemplo'],
            ],
        ],
        'example_note' => 'Ejemplo incompleto, solo para mostrar la forma. No valida. Faltan las extensiones obligatorias, el tipo de identificador y el dígito verificador. No trae system de identificador: no se leyó una URI fija para el RUN.',
    ],
];
