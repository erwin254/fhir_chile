@extends('layouts.app')

@section('title', $lesson->title . ' - FHIR E-Learning Chile')

@section('content')
<div class="hero mb-6">
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('areas.show', $lesson->module->area->slug) }}" class="btn btn-secondary me-3">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
                <div class="flex-grow-1">
                    <h1 class="mb-3" style="color: {{ $lesson->module->area->color }};">{{ $lesson->title }}</h1>
                    <p class="mb-0" style="color: #64748b; font-size: 1.1rem;">
                        <i class="{{ $lesson->module->area->icon }} me-2" style="color: {{ $lesson->module->area->color }};"></i>
                        {{ $lesson->module->area->name }} - {{ $lesson->module->name }}
                    </p>
                </div>
            </div>
        
            @if($userProgress)
                <div class="d-flex align-items-center p-4" style="background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <div class="flex-grow-1 me-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold">Progreso:</span>
                            <span class="fw-bold" style="color: #10b981;">{{ $userProgress->progress_percentage }}%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: {{ $userProgress->progress_percentage }}%"></div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="mb-1" style="font-size: 0.875rem; color: #64748b;">
                            <i class="fas fa-clock me-1"></i> {{ $userProgress->time_spent }} min
                        </div>
                        <div style="font-size: 0.875rem; color: #64748b;">
                            Estado: 
                            @if($userProgress->status === 'completed')
                                <span class="badge bg-success">Completado</span>
                            @elseif($userProgress->status === 'in_progress')
                                <span class="badge bg-warning">En progreso</span>
                            @else
                                <span class="badge bg-secondary">No iniciado</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@php
    $examples = is_array($lesson->interactive_examples) ? $lesson->interactive_examples : [];
    $hasExamples = count($examples) > 0;
    $normalizeJson = function ($value) use (&$normalizeJson) {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map($normalizeJson, $value);
        }
        ksort($value);
        foreach ($value as $key => $item) {
            $value[$key] = $normalizeJson($item);
        }
        return $value;
    };
    $examplesRepeatResource = false;
    if ($hasExamples && $lesson->fhirResource && !collect($examples)->contains(fn ($example) => !empty($example['fhir_text']))) {
        $resourceJson = json_encode($normalizeJson($lesson->fhirResource->example_data));
        $examplesRepeatResource = collect($examples)->every(function ($example) use ($resourceJson, $normalizeJson) {
            return json_encode($normalizeJson($example['fhir_data'] ?? null)) === $resourceJson;
        });
    }
@endphp

<div class="card">
    <div class="card-body">
        <h2 class="mb-4">
            <i class="fas fa-book me-2" style="color: {{ $lesson->module->area->color }};"></i>
            Contenido de la Lección
        </h2>

        <div class="mb-4" style="white-space: pre-line; line-height: 1.8; color: #374151; font-size: 1.05rem;">
            {{ $lesson->content }}
        </div>

        @if($lesson->learning_objectives)
            <div class="p-4" style="background: #f0f9ff; border-radius: 12px; border-left: 4px solid {{ $lesson->module->area->color }};">
                <h3 class="mb-3" style="color: {{ $lesson->module->area->color }};">
                    <i class="fas fa-bullseye me-2"></i> Objetivos de Aprendizaje
                </h3>
                <div style="white-space: pre-line; color: #374151; line-height: 1.6;">
                    {{ $lesson->learning_objectives }}
                </div>
            </div>
        @endif
    </div>
</div>

@if($hasExamples && $examplesRepeatResource && $lesson->fhirResource)
    <div class="mt-6">
        <div class="card">
            <div class="card-body">
                <h2 class="mb-4">
                    <i class="fas fa-notes-medical me-2" style="color: {{ $lesson->module->area->color }};"></i>
                    Recurso FHIR: {{ $lesson->fhirResource->name }}
                </h2>

                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-primary fs-6 px-3 py-2">
                        {{ $lesson->fhirResource->resource_type }}
                    </span>
                    <span class="text-muted">{{ $lesson->fhirResource->name }}</span>
                </div>

                <p class="text-muted mb-3">{{ $lesson->fhirResource->description }}</p>

                @if($lesson->fhirResource->explanation)
                    <div class="p-3 mb-3" style="background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <h5 class="mb-2" style="color: #1e293b;">Explicación:</h5>
                        <p class="mb-0" style="color: #374151;">{{ $lesson->fhirResource->explanation }}</p>
                    </div>
                @endif

                @if($lesson->fhirResource->chile_core_profile)
                    <a href="{{ $lesson->fhirResource->chile_core_profile }}" target="_blank" class="btn btn-primary">
                        <i class="fas fa-external-link-alt me-2"></i> Ver Perfil Chileno
                    </a>
                @endif
            </div>
        </div>
    </div>
@endif

@if($hasExamples)
    <div class="mt-6">
        <div class="card">
            <div class="card-body">
                @if(count($examples) > 1)
                    <h2 class="mb-4">
                        <i class="fas fa-file-code me-2" style="color: {{ $lesson->module->area->color }};"></i>
                        Ejemplos
                    </h2>
                @endif

                @foreach($examples as $example)
                    <div class="mb-4 border rounded-3 overflow-hidden">
                        <div class="p-3" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <h2 class="mb-2" style="color: #1e293b; font-size: 1.25rem;">
                                <i class="fas fa-file-code me-2" style="color: {{ $lesson->module->area->color }};"></i>
                                {{ $example['title'] }}
                            </h2>
                            @if(!empty($example['description']))
                                <p class="mb-0 text-muted">{{ $example['description'] }}</p>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="p-3 rounded" style="background: #1e293b; color: #e2e8f0; overflow-x: auto;">
                                <pre class="mb-0" style="font-size: 0.875rem; line-height: 1.5;"><code>@if(!empty($example['fhir_text'])){{ $example['fhir_text'] }}@else{{ json_encode($example['fhir_data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}@endif</code></pre>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

@if($lesson->quiz_questions && count($lesson->quiz_questions) > 0)
    @php
        $preguntasQuiz = array_values($lesson->quiz_questions);
        $totalPreguntasQuiz = count($preguntasQuiz);
    @endphp
    <div class="mt-6" id="quizSection">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                    <h2 class="mb-0">
                        <i class="fas fa-question-circle me-2" style="color: {{ $lesson->module->area->color }};"></i>
                        Evaluación
                    </h2>
                    <span class="badge bg-secondary fs-6" id="quizProgress">Pregunta 1 de {{ $totalPreguntasQuiz }}</span>
                </div>

                @foreach($preguntasQuiz as $index => $question)
                    <div class="quiz-question mb-5 p-4 border rounded-3 {{ $index === 0 ? '' : 'd-none' }}" data-question-index="{{ $index }}">
                        <h4 class="mb-3" style="color: #1e293b;">{{ $index + 1 }}. {{ $question['question'] }}</h4>

                        <div class="mb-3 quiz-options">
                            @foreach($question['options'] as $optionIndex => $option)
                                <label class="d-flex align-items-center p-3 mb-2 rounded-3 border quiz-option" style="background: #f8fafc; cursor: pointer; transition: all 0.3s ease;">
                                    <input type="radio" name="question_{{ $index }}" value="{{ $optionIndex }}" class="me-3" data-correct="{{ $optionIndex === $question['correct_answer'] ? '1' : '0' }}">
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="quiz-result d-none alert mb-3" role="status"></div>

                        <div class="quiz-explanation d-none p-3 rounded-3 mb-3" style="background: #f0f9ff; border-left: 4px solid {{ $lesson->module->area->color }};">
                            <p class="mb-0" style="color: #374151;"><strong>Explicación:</strong> {{ $question['explanation'] }}</p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" onclick="checkAnswer({{ $index }})" class="btn btn-primary quiz-check-btn">
                                <i class="fas fa-check me-2"></i> Verificar Respuesta
                            </button>
                            <button type="button" onclick="nextQuestion({{ $index }})" class="btn btn-success quiz-next-btn d-none">
                                @if($index + 1 < $totalPreguntasQuiz)
                                    <i class="fas fa-arrow-right me-2"></i> Continuar
                                @else
                                    <i class="fas fa-flag-checkered me-2"></i> Finalizar evaluación
                                @endif
                            </button>
                        </div>
                    </div>
                @endforeach

                <div class="quiz-summary d-none alert alert-info mt-3 mb-0" role="status"></div>
            </div>
        </div>
    </div>
@endif

<div class="mt-6 text-center">
    <div class="card">
        <div class="card-body">
            <h3 class="mb-3">¿Has completado esta lección?</h3>
            <p class="mb-4 text-muted">Marca como completada para actualizar tu progreso</p>
            <button onclick="markAsCompleted()" class="btn btn-success btn-lg">
                <i class="fas fa-check-circle me-2"></i> Marcar como Completada
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
var quizState = {
    total: {{ $totalPreguntasQuiz ?? (($lesson->quiz_questions && count($lesson->quiz_questions) > 0) ? count($lesson->quiz_questions) : 0) }},
    current: 0,
    correct: 0,
    answered: 0
};

function checkAnswer(questionIndex) {
    var block = document.querySelector('.quiz-question[data-question-index="' + questionIndex + '"]');
    if (!block || block.dataset.verified === '1') {
        return;
    }

    var selectedAnswer = block.querySelector('input[type="radio"]:checked');
    if (!selectedAnswer) {
        showWarningModal('Selecciona una respuesta', 'Por favor selecciona una respuesta antes de continuar.');
        return;
    }

    block.dataset.verified = '1';
    var isCorrect = selectedAnswer.dataset.correct === '1';
    quizState.answered++;
    if (isCorrect) {
        quizState.correct++;
    }

    block.querySelectorAll('input[type="radio"]').forEach(function (input) {
        input.disabled = true;
    });
    block.querySelectorAll('.quiz-option').forEach(function (label) {
        var input = label.querySelector('input[type="radio"]');
        label.style.cursor = 'default';
        if (input.dataset.correct === '1') {
            label.classList.add('border-success');
            label.style.background = 'rgba(16, 185, 129, 0.1)';
        } else if (input.checked) {
            label.classList.add('border-danger');
            label.style.background = 'rgba(239, 68, 68, 0.08)';
        }
    });

    var result = block.querySelector('.quiz-result');
    if (result) {
        result.classList.remove('d-none', 'alert-success', 'alert-danger');
        result.classList.add(isCorrect ? 'alert-success' : 'alert-danger');
        result.innerHTML = isCorrect
            ? '<strong>¡Correcto!</strong> Tu respuesta es correcta.'
            : '<strong>Incorrecto.</strong> Tu respuesta no es correcta. Revisa la explicación.';
    }

    var explanation = block.querySelector('.quiz-explanation');
    if (explanation) {
        explanation.classList.remove('d-none');
    }

    var checkButton = block.querySelector('.quiz-check-btn');
    if (checkButton) {
        checkButton.classList.add('d-none');
    }
    var nextButton = block.querySelector('.quiz-next-btn');
    if (nextButton) {
        nextButton.classList.remove('d-none');
    }
}

function nextQuestion(questionIndex) {
    var block = document.querySelector('.quiz-question[data-question-index="' + questionIndex + '"]');
    if (!block || block.dataset.verified !== '1') {
        return;
    }

    if (questionIndex + 1 < quizState.total) {
        block.classList.add('d-none');
        var nextBlock = document.querySelector('.quiz-question[data-question-index="' + (questionIndex + 1) + '"]');
        if (nextBlock) {
            nextBlock.classList.remove('d-none');
            quizState.current = questionIndex + 1;
            var progress = document.getElementById('quizProgress');
            if (progress) {
                progress.textContent = 'Pregunta ' + (quizState.current + 1) + ' de ' + quizState.total;
            }
            nextBlock.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        return;
    }

    var summary = document.querySelector('.quiz-summary');
    if (summary) {
        summary.classList.remove('d-none');
        summary.innerHTML = '<strong>Evaluación finalizada.</strong> Respuestas correctas: ' + quizState.correct + ' de ' + quizState.total + '.';
        summary.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    var lastNextButton = block.querySelector('.quiz-next-btn');
    if (lastNextButton) {
        lastNextButton.disabled = true;
        lastNextButton.innerHTML = '<i class="fas fa-check me-2"></i> Evaluación finalizada';
    }
    var progress = document.getElementById('quizProgress');
    if (progress) {
        progress.textContent = 'Pregunta ' + quizState.total + ' de ' + quizState.total + ' · Finalizada';
    }
}

function markAsCompleted() {
    showConfirmModal(
        'Completar Lección', 
        '¿Estás seguro de que has completado esta lección? Tu progreso será actualizado.',
        function() {
            // Mostrar loading
            const button = document.querySelector('[onclick="markAsCompleted()"]');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Actualizando...';
            button.disabled = true;
            
            axios.post('{{ route("lessons.progress", $lesson->slug) }}', {
                progress_percentage: 100,
                time_spent: {{ $userProgress ? $userProgress->time_spent + 1 : 1 }}
            })
            .then(response => {
                showLessonCompletedModal();
                setTimeout(() => {
                    location.reload();
                }, 2000);
            })
            .catch(error => {
                console.error('Error:', error);
                showErrorModal('Error al actualizar', 'Error al actualizar el progreso. Inténtalo de nuevo.');
                // Restaurar botón
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
    );
}
</script>
@endpush

