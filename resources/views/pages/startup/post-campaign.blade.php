@extends('layouts.dashboard')
@section('title', 'Post Kaam — KalakarBharat')
@section('page-title', 'Post Kaam')

@section('content')
<div class="container-narrow">
    <div class="page-head">
        <div>
            <h2>Post a new kaam</h2>
            <p>Describe the work and creators will apply.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('brand.store') }}" class="form">
                @csrf
                <div class="field">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="e.g. Brand identity for FinLeap">
                </div>
                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" required placeholder="Describe the work needed…">{{ old('description') }}</textarea>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="craft">Craft</label>
                        <select id="craft" name="craft">
                            @foreach(['illustration' => 'Illustration', 'animation' => 'Animation', 'uiux' => 'UI/UX', 'writing' => 'Writing', 'brand' => 'Brand Design', 'photo' => 'Photography'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('craft') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="budget">Budget (₹)</label>
                        <input type="number" id="budget" name="budget" value="{{ old('budget') }}" required min="1000" placeholder="45000">
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="deadline">Deadline</label>
                        <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}" required>
                    </div>
                    <div class="field">
                        <label for="tags">Tags</label>
                        <input type="text" id="tags" name="tags" value="{{ old('tags') }}" placeholder="Logo, Brand Guidelines">
                        <div class="hint">Separate with commas.</div>
                    </div>
                </div>
                <div class="field">
                    <label for="deliverables">Deliverables</label>
                    <textarea id="deliverables" name="deliverables" rows="3" placeholder="Logo (primary + variations)&#10;Color palette&#10;Brand guidelines PDF">{{ old('deliverables') }}</textarea>
                    <div class="hint">One per line.</div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Post kaam</button>
            </form>
        </div>
    </div>
</div>
@endsection
