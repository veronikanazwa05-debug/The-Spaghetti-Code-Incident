<label>Judul</label>
<input name="title" maxlength="200" required value="{{ old('title', $project?->title) }}">

<label>Deskripsi</label>
<textarea name="description" maxlength="5000" required>{{ old('description', $project?->description) }}</textarea>

<label>Kategori</label>
<input name="category" maxlength="50" placeholder="Web, Mobile, Desain, Data, AI..." required value="{{ old('category', $project?->category) }}">

<div class="row">
    <div>
        <label>Budget minimum (Rp)</label>
        <input type="number" name="budget_min" min="0" required value="{{ old('budget_min', $project?->budget_min) }}">
    </div>
    <div>
        <label>Budget maksimum (Rp)</label>
        <input type="number" name="budget_max" min="0" required value="{{ old('budget_max', $project?->budget_max) }}">
    </div>
    <div>
        <label>Batas lelang</label>
        <input type="date" name="bid_deadline" required value="{{ old('bid_deadline', $project?->bid_deadline?->format('Y-m-d')) }}">
    </div>
</div>
