@extends('layouts.app')

@section('title', 'Marco normativo: nodo del Estado, Ley 21.668, Norma 231 y NID - FHIR')
@section('page-title', 'Marco normativo: nodo del Estado, Ley 21.668, Norma 231 y NID')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h1 class="card-title mb-0">{{ $decreto['name'] }}</h1>
                </div>
                <div class="card-body">
                    <p>{{ $decreto['citation'] }}</p>
                    <p>{{ $decreto['decreto_876_note'] }}</p>
                    <ul>
                        <li><a href="{{ $decreto['decreto_12_url'] }}" target="_blank" rel="noopener">Decreto 12</a>: {{ $decreto['decreto_12_url'] }}</li>
                        <li><a href="{{ $decreto['decreto_876_url'] }}" target="_blank" rel="noopener">Decreto 876</a>: {{ $decreto['decreto_876_url'] }}</li>
                    </ul>
                    <ul>
                        @foreach($decreto['points'] as $point)
                        <li>{{ $point }}</li>
                        @endforeach
                    </ul>

                    <h2>{{ $ley['name'] }}</h2>
                    <p>{{ $ley['citation'] }}</p>
                    <p>
                        <a href="{{ $ley['url'] }}" target="_blank" rel="noopener">{{ $ley['url'] }}</a>
                    </p>
                    <ul>
                        @foreach($ley['duties'] as $duty)
                        <li>{{ $duty }}</li>
                        @endforeach
                    </ul>
                    <div class="alert alert-warning">
                        <strong>{{ $ley['visible'] }}</strong>
                        {{ $ley['standard'] }}
                    </div>
                    <div class="alert alert-info">
                        <p class="mb-2"><strong>{{ $ley['hl7']['law'] }}</strong> {{ $ley['hl7']['guideline'] }}</p>
                        <p class="mb-2">{{ $ley['hl7']['detail'] }}
                            <a href="{{ $ley['hl7']['url'] }}" target="_blank" rel="noopener">Estándares y perfiles</a>.
                        </p>
                        <p class="mb-0">{{ $ley['hl7']['teaches'] }}</p>
                    </div>

                    <h2>{{ $norma['name'] }}</h2>
                    <p>{{ $norma['citation'] }}</p>
                    <p>{{ $norma['scope'] }}</p>
                    <div class="alert alert-warning">
                        <strong>{{ $norma['alert_title'] }}</strong>
                        {{ $norma['alert_text'] }}
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Punto</th>
                                    <th>Lo que dice la fuente</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($norma['rows'] as $row)
                                <tr>
                                    <td>{{ $row['point'] }}</td>
                                    <td>{{ $row['says'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p>{{ $norma['guide'] }}</p>
                    <ul>
                        <li><a href="{{ $norma['urls']['ig'] }}" target="_blank" rel="noopener">Guía EIS</a>: {{ $norma['urls']['ig'] }}</li>
                        <li><a href="{{ $norma['urls']['framework'] }}" target="_blank" rel="noopener">Marco normativo de la guía</a>: {{ $norma['urls']['framework'] }}</li>
                        <li><a href="{{ $norma['urls']['csv'] }}" target="_blank" rel="noopener">Listas y anexos CSV</a>: {{ $norma['urls']['csv'] }}</li>
                        <li><a href="{{ $norma['urls']['implementation_guide'] }}" target="_blank" rel="noopener">URL oficial de la guía</a>: {{ $norma['urls']['implementation_guide'] }}</li>
                    </ul>
                    <div class="alert alert-secondary">
                        {{ $norma['training_notice'] }}
                    </div>
                    <h3>Cambios v4</h3>
                    <ul>
                        @foreach($norma['v4_changes'] as $change)
                        <li>{{ $change }}</li>
                        @endforeach
                    </ul>

                    <h2>NID y Core en HL7 FHIR R4</h2>
                    <h3>{{ $nid['name'] }}</h3>
                    <p class="lead">{{ $nid['summary'] }}</p>
                    <p>Paquete <code>{{ $nid['package'] }}</code>.</p>
                    <div class="alert alert-secondary">{{ $nid['out_of_scope'] }}</div>
                    <div class="alert alert-warning">
                        <strong>Build continuo.</strong> {{ $nid['ci_notice'] }}
                        {{ $nid['version_disagreement'] }}
                    </div>

                    <h2>Versiones leídas</h2>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Dónde</th>
                                    <th>Qué dice la página</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($nid['versions'] as $version)
                                <tr>
                                    <td><a href="{{ $version['url'] }}" target="_blank" rel="noopener">{{ $version['where'] }}</a></td>
                                    <td>{{ $version['says'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <h2>Paciente del CI 0.4.9</h2>
                    <p>
                        Página:
                        <a href="{{ $nid['patient_page'] }}" target="_blank" rel="noopener">MINSAL Paciente</a>.
                        Canonical que muestra la página de artefactos: <code>{{ $nid['patient_canonical'] }}</code>.
                    </p>
                    <p>
                        También declara cumplir
                        <a href="{{ $nid['pixm_patient'] }}" target="_blank" rel="noopener">PIXm Patient constraints for Feed</a>.
                        {{ $nid['restriction_note'] }}
                    </p>
                    <p>{{ $nid['no_run_system'] }}</p>

                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Elemento</th>
                                    <th>Cardinalidad</th>
                                    <th>Nota</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($nid['cardinalities'] as $row)
                                <tr>
                                    <td><code>{{ $row['path'] }}</code></td>
                                    <td>{{ $row['card'] }}</td>
                                    <td>{{ $row['note'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="small">Dígito verificador: <a href="{{ $nid['check_digit'] }}" target="_blank" rel="noopener">{{ $nid['check_digit'] }}</a></p>

                    <h2>Artefactos que el CI 0.4.9 lista</h2>
                    <ul>
                        @foreach($nid['artifacts'] as $artifact)
                        <li>{{ $artifact }}</li>
                        @endforeach
                    </ul>
                    <p>{{ $nid['artifacts_note'] }}</p>

                    <h2>Ejemplo incompleto</h2>
                    <p>{{ $nid['example_note'] }}</p>
                    <pre class="bg-light p-3 border">{{ json_encode($nid['example_patient'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>

                    <h2>Core publicado {{ $coreVersion }}</h2>
                    <p>El Core que sí está publicado, y que no hay que confundir con este build, es el {{ $coreVersion }}.</p>
                    <ul>
                        <li><a href="{{ $coreArtifactsUrl }}" target="_blank" rel="noopener">Artefactos del Core</a></li>
                        <li><a href="{{ $coreIgUrl }}" target="_blank" rel="noopener">Guía del Core en la configuración de la app</a></li>
                        <li><a href="{{ route('fhir.chile-core') }}">Ficha del Core en esta plataforma</a></li>
                        <li><a href="{{ $nid['urls']['operation_outcome'] }}" target="_blank" rel="noopener">OperationOutcome R4</a>. issue es 1..*. No es un diagnóstico.</li>
                        <li><a href="{{ $nid['urls']['bundle'] }}" target="_blank" rel="noopener">Bundle R4</a>. type es 1..1.</li>
                        <li><a href="{{ $nid['urls']['ig'] }}" target="_blank" rel="noopener">Guía NID</a></li>
                        <li><a href="{{ $nid['urls']['repo'] }}" target="_blank" rel="noopener">Repositorio Minsal-CL/NID</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
