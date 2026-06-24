{{-- Shared form fields for Create & Edit --}}

<div class="form-group">
    <label for="title">Task Title <span class="required">*</span></label>
    <input type="text" id="title" name="title"
           value="{{ old('title', $task->title ?? '') }}"
           placeholder="e.g. Finish the project report"
           class="{{ $errors->has('title') ? 'input-error' : '' }}"
           required maxlength="255">
    @error('title') <span class="error-msg">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"
              placeholder="Add more details about this task…"
              class="{{ $errors->has('description') ? 'input-error' : '' }}"
              maxlength="2000">{{ old('description', $task->description ?? '') }}</textarea>
    @error('description') <span class="error-msg">{{ $message }}</span> @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="priority">Priority <span class="required">*</span></label>
        <select id="priority" name="priority" class="{{ $errors->has('priority') ? 'input-error' : '' }}" required>
            @foreach(['low','medium','high'] as $p)
                <option value="{{ $p }}" {{ old('priority', $task->priority ?? 'medium') === $p ? 'selected' : '' }}>
                    {{ ucfirst($p) }}
                </option>
            @endforeach
        </select>
        @error('priority') <span class="error-msg">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="status">Status <span class="required">*</span></label>
        <select id="status" name="status" class="{{ $errors->has('status') ? 'input-error' : '' }}" required>
            @foreach(['pending','in_progress','completed'] as $s)
                <option value="{{ $s }}" {{ old('status', $task->status ?? 'pending') === $s ? 'selected' : '' }}>
                    {{ str_replace('_',' ', ucwords($s)) }}
                </option>
            @endforeach
        </select>
        @error('status') <span class="error-msg">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="category">Category <span class="required">*</span></label>
        <select id="category" name="category" class="{{ $errors->has('category') ? 'input-error' : '' }}" required>
            @foreach(['personal','work','study','health','other'] as $c)
                <option value="{{ $c }}" {{ old('category', $task->category ?? 'personal') === $c ? 'selected' : '' }}>
                    {{ ucfirst($c) }}
                </option>
            @endforeach
        </select>
        @error('category') <span class="error-msg">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="due_date">Due Date</label>
        <input type="date" id="due_date" name="due_date"
               value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
               class="{{ $errors->has('due_date') ? 'input-error' : '' }}">
        @error('due_date') <span class="error-msg">{{ $message }}</span> @enderror
    </div>
</div>
