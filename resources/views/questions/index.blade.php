<!DOCTYPE html>
<html>
<head>
    <title>Questionnaire</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">Questionnaire</h2>

    @if (session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('questionnaire.store') }}">
        @csrf

        @foreach ($questions as $question)
            <div class="mb-3">
                <label class="form-label fw-bold">{{ $question->question_text }}</label>
                <input type="text" name="answers[{{ $question->id }}]" class="form-control" placeholder="Type your answer here">
            </div>
        @endforeach

        <div class="text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>
</body>
</html>
