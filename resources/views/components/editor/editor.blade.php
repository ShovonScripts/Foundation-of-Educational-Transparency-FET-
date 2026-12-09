@props([
 'name' => 'content',
 'value' => '',
 'title' => '',
 'titlePlaceholder' => 'Document title...',
 'placeholder' => 'Start writing...',
 'id' => null,
 'editorId' => null,
 'showTitle' => true,
 'showStats' => true,
 'fullscreen' => true,
 'sourceMode' => true,
 'minHeight' => '400px',
 'maxHeight' => null,
 'autosave' => true,
 'autosavePrefix' => 'fet-editor-draft',
 'restoreDraft' => true,
 'stickyToolbar' => true,
 'floatingToolbar' => true,
 'uploadUrl' => null,
 'class' => '',
])

@php
 $editorId = $editorId ?? ($id ?? 'editor-' . Str::random(8));
 $uploadUrl = $uploadUrl ?? route('admin.pages.upload-image');
 $editorConfig = json_encode([
 'id' => $editorId,
 'restoreDraft' => $autosave && $restoreDraft,
 'autosavePrefix' => $autosavePrefix,
 'uploadUrl' => $uploadUrl,
 ]);
@endphp

@once
 @push('styles')
 @vite('resources/js/editor/index.js')
 @endpush
 @push('scripts')
 @vite('resources/js/editor/index.js')
 @endpush
@endonce

<div x-data="{
 editorId: '{{ $editorId }}',
 init() {
 this.$nextTick(() => {
 const el = document.getElementById(this.editorId);
 if (el && !el.__fetEditor) {
 const Editor = window.Editor;
 if (Editor) {
 const config = JSON.parse(el.getAttribute('data-fet-editor-config') || '{}');
 new Editor(el, config);
 }
 }
 });
 }
}"
 x-init="init()"
 class="fet-editor {{ $class }}">

 <div id="{{ $editorId }}"
 data-fet-editor
 data-fet-editor-config='{{ $editorConfig }}'
 class="fet-editor-container"
 role="application"
 aria-label="Rich text editor"
 @if($minHeight) style="--editor-min-height: {{ $minHeight }}" @endif>

 {{-- Toolbar --}}
 <x-editor.toolbar
 :fullscreen="$fullscreen"
 :sourceMode="$sourceMode" />

 {{-- Floating Toolbar --}}
 @if($floatingToolbar)
 <x-editor.toolbar
 :floating="true"
 :fullscreen="false"
 :sourceMode="false" />
 @endif

 {{-- Document Title --}}
 @if($showTitle)
 <input type="text"
 class="fet-editor-title"
 value="{{ $title }}"
 placeholder="{{ $titlePlaceholder }}"
 aria-label="Document title">
 @endif

 {{-- Content Area --}}
 <div class="fet-editor-content"
 data-placeholder="{{ $placeholder }}"
 aria-label="Editor content"
 role="textbox"
 aria-multiline="true"
 @if($maxHeight) style="max-height: {{ $maxHeight }}" @endif>
 {!! $value !!}
 </div>

 {{-- Hidden Textarea for Form Sync --}}
 <textarea name="{{ $name }}"
 class="fet-editor-textarea sr-only"
 aria-hidden="true"
 tabindex="-1">{{ $value }}</textarea>

 {{-- Stats Bar --}}
 @if($showStats)
 <div class="fet-editor-stats flex items-center gap-4 px-8 py-2 text-xs text-gray-400 border-t border-gray-100 ">
 <span data-stat="words">0 words</span>
 <span data-stat="chars">0 characters</span>
 <span data-stat="paragraphs">0 paragraphs</span>
 <span data-stat="reading-time">1 min read</span>
 </div>
 @endif
 </div>

 {{-- Modals --}}
 <x-editor.editor-modal type="link" />
 <x-editor.editor-modal type="table" />
 <x-editor.editor-modal type="notice" />
</div>
