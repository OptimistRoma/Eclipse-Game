<div class="simple-form">
<label class="field"><span>Название</span><input name="name" value="{{ old('name', $category->name ?? '') }}" required minlength="2" maxlength="80" placeholder="Например, Инди">@error('name')<span class="field-error">{{ $message }}</span>@enderror</label>
<label class="field"><span>Адрес (slug)</span><input name="slug" value="{{ old('slug', $category->slug ?? '') }}" required pattern="[A-Za-z0-9_-]+" maxlength="90" placeholder="indi">@error('slug')<span class="field-error">{{ $message }}</span>@enderror<small class="field-hint">Латинские буквы, цифры, дефис и подчёркивание.</small></label>
<label class="field"><span>Описание</span><textarea name="description" rows="4" maxlength="300" placeholder="Что читатель найдёт в этой рубрике">{{ old('description', $category->description ?? '') }}</textarea>@error('description')<span class="field-error">{{ $message }}</span>@enderror</label>
<button class="button button--accent" type="submit">Сохранить категорию<x-icon name="arrow" /></button>
</div>
