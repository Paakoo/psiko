@extends('layouts.app')

@section('title', 'Tes Psikotes')

@section('content')
<h1 style="margin-bottom: 24px;">Tes Psikotes</h1>

<div class="card">
    <form action="{{ route('peserta.submit-test') }}" method="POST">
        @csrf

        @foreach($questions as $index => $question)
        <div style="margin-bottom: 32px; padding: 20px; background: #f9fafb; border-radius: 8px;">
            <h3 style="margin-bottom: 16px;">Soal {{ $index + 1 }}</h3>
            <p style="font-size: 1.1rem; margin-bottom: 20px;">{{ $question->question }}</p>

            @if($question->category)
                <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 16px;">Kategori: {{ $question->category }}</p>
            @endif

            <div style="display: flex; flex-direction: column; gap: 12px;">
                <label style="display: flex; align-items: start; gap: 12px; cursor: pointer; padding: 12px; background: white; border-radius: 6px; border: 2px solid #e5e7eb;">
                    <input type="radio" name="answers[{{ $question->id }}]" value="A" required style="margin-top: 4px;">
                    <span><strong>A.</strong> {{ $question->option_a }}</span>
                </label>

                <label style="display: flex; align-items: start; gap: 12px; cursor: pointer; padding: 12px; background: white; border-radius: 6px; border: 2px solid #e5e7eb;">
                    <input type="radio" name="answers[{{ $question->id }}]" value="B" required style="margin-top: 4px;">
                    <span><strong>B.</strong> {{ $question->option_b }}</span>
                </label>

                <label style="display: flex; align-items: start; gap: 12px; cursor: pointer; padding: 12px; background: white; border-radius: 6px; border: 2px solid #e5e7eb;">
                    <input type="radio" name="answers[{{ $question->id }}]" value="C" required style="margin-top: 4px;">
                    <span><strong>C.</strong> {{ $question->option_c }}</span>
                </label>

                <label style="display: flex; align-items: start; gap: 12px; cursor: pointer; padding: 12px; background: white; border-radius: 6px; border: 2px solid #e5e7eb;">
                    <input type="radio" name="answers[{{ $question->id }}]" value="D" required style="margin-top: 4px;">
                    <span><strong>D.</strong> {{ $question->option_d }}</span>
                </label>
            </div>
        </div>
        @endforeach

        <div style="display: flex; gap: 10px; margin-top: 32px;">
            <button type="submit" class="btn btn-success" onclick="return confirm('Yakin ingin submit jawaban?')">Submit Jawaban</button>
            <a href="{{ route('peserta.dashboard') }}" class="btn">Kembali</a>
        </div>
    </form>
</div>

<style>
    input[type="radio"]:checked + span {
        color: #2563eb;
    }
    label:has(input[type="radio"]:checked) {
        border-color: #2563eb !important;
        background: #eff6ff !important;
    }
</style>
@endsection
